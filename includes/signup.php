<?php
/**
 * Handles the sign-up form: check the answers, save them to the member's profile, then go to checkout.
 * The team is emailed once the member has paid, so people who stop at checkout don't reach their inbox.
 */

namespace BlueWorx\PadlX;

defined( 'ABSPATH' ) || exit;

const ACTION = 'bwpx_founding_signup';

// The form posts to its own page, because the site sends logged-out visitors away from wp-admin.
add_action(
	'template_redirect',
	function () {
		if ( isset( $_POST['bwpx_action'] ) && ACTION === $_POST['bwpx_action'] && is_signup_page() ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- checked in handle_signup().
			handle_signup();
		}
	},
	1
);

function handle_signup() {
	$back = get_permalink( get_queried_object_id() );

	if ( ! isset( $_POST['_bwpx_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['_bwpx_nonce'] ), ACTION ) ) {
		wp_safe_redirect( add_query_arg( 'bwpx', 'expired', $back ) . '#bwpx-form' );
		exit;
	}

	// Bots fill in the hidden field; people never see it.
	if ( ! empty( $_POST['bwpx_website'] ) ) {
		wp_safe_redirect( $back );
		exit;
	}

	// The old sign-up page is the Founding Membership page; Join PADLX sells the passes.
	$founding = TEMPLATE_SIGNUP === current_template();

	$raw    = isset( $_POST['bwpx'] ) && is_array( $_POST['bwpx'] ) ? $_POST['bwpx'] : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- cleaned per field below.
	$values = array();
	$errors = array();
	foreach ( ( $founding ? founding_fields() : fields() ) as $key => $field ) {
		list( $value, $error ) = clean_field( $field, $raw[ $key ] ?? '' );
		$values[ $key ]        = $value;
		if ( $error ) {
			$errors[ $key ] = $error;
		}
	}

	// Blocked emails are quietly sent back to the page, with nothing saved or emailed.
	if ( blocked_email( $raw['email'] ?? '' ) ) {
		wp_safe_redirect( $back );
		exit;
	}

	$problem = human_check_problem();
	if ( $problem ) {
		back_to_form( $back, $values, $problem, '#bwpx-form' );
	}

	if ( $errors ) {
		$token = strtolower( wp_generate_password( 16, false ) );
		set_transient( 'bwpx_form_' . $token, array( 'values' => $values, 'errors' => $errors ), 30 * MINUTE_IN_SECONDS );
		wp_safe_redirect( add_query_arg( 'bwpx', $token, $back ) . '#bwpx-form' );
		exit;
	}

	if ( $founding ) {
		$user_id = save_founding( $values );
		if ( is_wp_error( $user_id ) ) {
			wp_safe_redirect( add_query_arg( 'bwpx', 'failed', $back ) . '#bwpx-form' );
			exit;
		}
		set_member_cookie( $user_id );
		go_to_checkout( founding_checkout_url( $values['plan'] ), $values );
	}

	// Until a pass has a checkout link, nobody can pay for it here: say so rather than lose them at a dead end.
	$checkout = pass_checkout_url( $values['membership'], $values['times'] );
	if ( '' === $checkout ) {
		back_to_form(
			$back,
			$values,
			sprintf( "Sorry, %s can't be bought online just yet. Email info@padlx.com.au and we'll sort it out for you.", pass_label( $values['membership'], $values['times'] ) ),
			'#bwpx-form'
		);
	}

	$user_id = save_join( $values );
	if ( is_wp_error( $user_id ) ) {
		wp_safe_redirect( add_query_arg( 'bwpx', 'failed', $back ) . '#bwpx-form' );
		exit;
	}

	set_member_cookie( $user_id );
	go_to_checkout( $checkout, $values );
}

/**
 * Sends the person on to checkout with their name and email filled in.
 */
function go_to_checkout( $checkout, array $values ) {
	$checkout = add_query_arg(
		array(
			'email'      => rawurlencode( $values['email'] ),
			'first_name' => rawurlencode( $values['first_name'] ),
			'last_name'  => rawurlencode( $values['last_name'] ),
		),
		$checkout
	);

	wp_redirect( $checkout ); // phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect -- checkout link is set by an admin.
	exit;
}

// Emails the team when a pass or a Founding Membership is paid for. SureCart fires this when checkout
// finishes and again from its webhook, so each purchase is only emailed once.
add_action(
	'surecart/purchase_created',
	function ( $purchase ) {
		try {
			$product = $purchase->product ?? '';
			$product = is_object( $product ) ? ( $product->id ?? '' ) : (string) $product;
			$pass    = pass_for_price( $purchase->price ?? '' );
			if ( empty( $purchase->id ) || ( ! $pass && Documents\FOUNDING_PRODUCT !== $product ) ) {
				return;
			}
			// Test-mode payments are never real members.
			if ( isset( $purchase->live_mode ) && ! $purchase->live_mode ) {
				return;
			}
			if ( ! add_option( 'bwpx_paid_emailed_' . $purchase->id, time(), '', false ) ) {
				return;
			}

			$customer = $purchase->customer ?? '';
			$customer = is_object( $customer ) ? ( $customer->id ?? '' ) : (string) $customer;
			$found    = $customer ? \SureCart\Models\Customer::find( $customer ) : null;
			if ( ! $found || is_wp_error( $found ) || ! is_email( (string) ( $found->email ?? '' ) ) ) {
				return;
			}

			if ( $pass ) {
				notify_team_of_pass( $found, $pass );
			} else {
				notify_team( $found, Documents\plan_for_price( $purchase->price ?? '' ) );
			}
		} catch ( \Throwable $e ) {
			error_log( 'PadlX paid email failed: ' . $e->getMessage() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
		}
	},
	25
);

/**
 * The team email for one paid founding member, with their sign-up answers when they filled in the form.
 */
function notify_team( $customer, $plan ) {
	$to = setting( 'notify_email' );
	if ( ! is_email( $to ) ) {
		return;
	}

	$email  = strtolower( (string) $customer->email );
	$user   = get_user_by( 'email', $email );
	$values = $user ? get_user_meta( $user->ID, META_ANSWERS, true ) : '';
	$values = is_array( $values ) ? $values : array();
	if ( ! $plan ) {
		$plan = $values['plan'] ?? ( $user ? get_user_meta( $user->ID, META_PLAN, true ) : '' );
	}

	$first = $values['first_name'] ?? (string) ( $customer->first_name ?? '' );
	$last  = $values['last_name'] ?? (string) ( $customer->last_name ?? '' );
	$name  = trim( $first . ' ' . $last );
	if ( '' === $name ) {
		$name = trim( (string) ( $customer->name ?? '' ) );
	}

	$body = '';
	if ( $values ) {
		$values['plan'] = $plan ? $plan : ( $values['plan'] ?? '' );
		foreach ( answer_lines( $values ) as $label => $value ) {
			$body .= $label . ': ' . $value . "\n";
		}
	} else {
		$body .= "They paid without filling in the sign-up form first, so we only have their checkout details.\n\n";
		$body .= 'Name: ' . ( '' === $name ? '—' : $name ) . "\n";
		$body .= 'Email: ' . $email . "\n";
		$body .= 'Payment plan: ' . plan_label( $plan ) . "\n";
	}

	if ( $user ) {
		$number = member_number( $user->ID );
		if ( $number ) {
			$body .= "\nMember number: " . format_number( $number ) . "\n";
		} else {
			$body .= "\nMember number: Not assigned yet. Add it on their user profile:\n";
		}
		$body .= admin_url( 'user-edit.php?user_id=' . $user->ID ) . "\n";
	}
	$body .= "\nThey have paid for their Founding Membership.\n";

	wp_mail(
		$to,
		sprintf( 'Founding member sign-up: %s (%s)', '' === $name ? $email : $name, 'monthly' === $plan ? 'monthly' : 'annual' ),
		$body,
		array( 'Reply-To: ' . ( '' === $name ? '' : $name . ' ' ) . '<' . $email . '>' )
	);
}

/**
 * The team email for one paid pass, with the buyer's sign-up answers when they filled in the form.
 *
 * @param object $customer The SureCart customer.
 * @param array  $pass     The pass paid for: array( 'membership' => ..., 'times' => ... ).
 */
function notify_team_of_pass( $customer, array $pass ) {
	$to = setting( 'notify_email' );
	if ( ! is_email( $to ) ) {
		return;
	}

	$email  = strtolower( (string) $customer->email );
	$user   = get_user_by( 'email', $email );
	$values = $user ? get_user_meta( $user->ID, META_JOIN_ANSWERS, true ) : '';
	$values = is_array( $values ) ? $values : array();
	$label  = pass_label( $pass['membership'], $pass['times'] );

	$name = trim( ( $values['first_name'] ?? (string) ( $customer->first_name ?? '' ) ) . ' ' . ( $values['last_name'] ?? (string) ( $customer->last_name ?? '' ) ) );
	if ( '' === $name ) {
		$name = trim( (string) ( $customer->name ?? '' ) );
	}

	$body = 'Paid for: ' . $label . "\n\n";
	if ( $values ) {
		// What they paid for wins over what they ticked on the form.
		foreach ( answer_lines( array_merge( $values, $pass ) ) as $question => $answer ) {
			$body .= $question . ': ' . $answer . "\n";
		}
	} else {
		$body .= "There is no sign-up form for this email address, so we only have their checkout details.\n\n";
		$body .= 'Name: ' . ( '' === $name ? '—' : $name ) . "\n";
		$body .= 'Email: ' . $email . "\n";
	}
	if ( $user ) {
		$body .= "\nTheir profile: " . admin_url( 'user-edit.php?user_id=' . $user->ID ) . "\n";
	}

	wp_mail(
		$to,
		sprintf( 'Pass sold: %s (%s)', $label, '' === $name ? $email : $name ),
		$body,
		array( 'Reply-To: ' . ( '' === $name ? '' : $name . ' ' ) . '<' . $email . '>' )
	);
}

/**
 * The pass a link to the page asked for (?membership=xpass-off-peak, as the Home page's buttons do), or none.
 *
 * @return array
 */
function linked_choice() {
	$asked = isset( $_GET['membership'] ) ? sanitize_key( wp_unslash( $_GET['membership'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only picks which option starts ticked.
	foreach ( array_keys( passes() ) as $membership ) {
		foreach ( array_keys( pass_times() ) as $times ) {
			if ( $membership . '-' . $times === $asked ) {
				return array( 'membership' => $membership, 'times' => $times );
			}
		}
		if ( $membership === $asked ) {
			return array( 'membership' => $membership );
		}
	}
	return array();
}

/**
 * What to show when the form comes back: earlier answers and any problems with them.
 */
function form_state() {
	$state = array(
		'values'  => array_merge( array( 'membership' => '', 'times' => 'peak' ), linked_choice() ),
		'errors'  => array(),
		'message' => '',
	);

	$flag = isset( $_GET['bwpx'] ) ? sanitize_key( wp_unslash( $_GET['bwpx'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( 'expired' === $flag ) {
		$state['message'] = 'This page was open for a while, so please submit the form again.';
	} elseif ( 'failed' === $flag ) {
		$state['message'] = "Sorry, something went wrong saving your answers. Please try again, or email info@padlx.com.au.";
	} elseif ( $flag ) {
		$saved = get_transient( 'bwpx_form_' . $flag );
		if ( is_array( $saved ) ) {
			$state['values']  = $saved['values'];
			$state['errors']  = $saved['errors'];
			$state['message'] = $saved['message'] ?? 'A few answers need another look. They are marked below.';
		}
	}

	return $state;
}
