<?php
/**
 * Gift voucher requests from the Gift voucher section. Vouchers can't be paid for on the site yet,
 * so a request is kept with the enquiries, emailed to the team to take payment and send the voucher,
 * and the buyer is thanked by email.
 *
 * The amounts on offer and where a request goes are read from the section on the page it was sent
 * from, never from the form.
 */

namespace BlueWorx\PadlX;

defined( 'ABSPATH' ) || exit;

const VOUCHER_ACTION = 'bwpx_voucher';
const VOUCHER_MIN    = 20;
const VOUCHER_MAX    = 1000;

/**
 * The first gift voucher section on a page, cleaned, or null.
 *
 * @param int $post_id Page.
 * @return array|null
 */
function voucher_section( $post_id ) {
	$post = get_post( $post_id );
	if ( ! $post ) {
		return null;
	}
	foreach ( parse_blocks( $post->post_content ) as $block ) {
		if ( 'padlx/section-gift-voucher' === $block['blockName'] ) {
			return voucher_settings( $block['attrs'] );
		}
	}
	return null;
}

/**
 * A voucher section's attributes, cleaned.
 *
 * @param array $attributes Block attributes.
 * @return array{amounts: int[], default: int, form_name: string, send_to: string}
 */
function voucher_settings( array $attributes ) {
	$amounts = array();
	foreach ( Blocks::words( $attributes['amounts'] ?? array() ) as $word ) {
		$amount = (int) preg_replace( '/\D+/', '', $word );
		if ( $amount >= VOUCHER_MIN && $amount <= VOUCHER_MAX ) {
			$amounts[] = $amount;
		}
	}
	$amounts = array_values( array_unique( $amounts ) );
	$default = (int) preg_replace( '/\D+/', '', Blocks::text( $attributes['defaultAmount'] ?? '' ) );
	$send_to = sanitize_email( Blocks::text( $attributes['sendTo'] ?? '' ) );
	$name    = Blocks::text( $attributes['formName'] ?? '' );
	return array(
		'amounts'   => $amounts,
		'default'   => in_array( $default, $amounts, true ) ? $default : ( $amounts[0] ?? 0 ),
		'form_name' => '' !== $name ? $name : 'Gift voucher request',
		'send_to'   => is_email( $send_to ) ? $send_to : setting( 'notify_email' ),
	);
}

/**
 * Dollars as shown on the page: $100.
 *
 * @param int $amount Whole dollars.
 * @return string
 */
function voucher_money( $amount ) {
	return '$' . number_format_i18n( (int) $amount );
}

/**
 * Cleans what was sent. Returns array( values, errors ).
 *
 * @param array $raw      What was posted.
 * @param array $settings The section's settings.
 * @return array
 */
function clean_voucher( array $raw, array $settings ) {
	$text   = static function ( $key ) use ( $raw ) {
		return sanitize_text_field( wp_unslash( (string) ( $raw[ $key ] ?? '' ) ) );
	};
	$values = array(
		'amount'          => $text( 'amount' ),
		'custom'          => $text( 'custom' ),
		'recipient_name'  => $text( 'recipient_name' ),
		'recipient_email' => '',
		'from'            => $text( 'from' ),
		'email'           => '',
		'message'         => mb_substr( sanitize_textarea_field( wp_unslash( (string) ( $raw['message'] ?? '' ) ) ), 0, 500 ),
		'when'            => 'date' === $text( 'when' ) ? 'date' : 'now',
		'send_on'         => $text( 'send_on' ),
	);
	$errors = array();

	// A typed amount wins over the chosen one, as the page shows.
	$custom = '' !== $values['custom'] ? preg_replace( '/[\s$,]+/', '', $values['custom'] ) : '';
	if ( '' !== $custom ) {
		if ( ! ctype_digit( $custom ) || (int) $custom < VOUCHER_MIN || (int) $custom > VOUCHER_MAX ) {
			$errors['custom'] = sprintf( 'Please enter a whole-dollar amount from %1$s to %2$s.', voucher_money( VOUCHER_MIN ), voucher_money( VOUCHER_MAX ) );
		}
		$values['total'] = (int) $custom;
	} elseif ( in_array( (int) $values['amount'], $settings['amounts'], true ) ) {
		$values['total'] = (int) $values['amount'];
	} else {
		$values['total']  = 0;
		$errors['amount'] = 'Please choose an amount, or enter your own.';
	}

	foreach ( array(
		'recipient_email' => array( 'Please enter their email, so we can send the voucher.', 'Please enter a valid email address for them.' ),
		'email'           => array( 'Please enter your email, so we can confirm your voucher.', 'Please enter a valid email address.' ),
	) as $key => list( $empty, $invalid ) ) {
		$typed          = trim( wp_unslash( (string) ( $raw[ $key ] ?? '' ) ) );
		$values[ $key ] = sanitize_email( $typed );
		if ( ! is_email( $values[ $key ] ) ) {
			$errors[ $key ] = '' === $typed ? $empty : $invalid;
			// Give back what they typed, so they can correct it rather than start again.
			$values[ $key ] = sanitize_text_field( $typed );
		}
	}

	if ( '' === $values['recipient_name'] ) {
		$errors['recipient_name'] = 'Please tell us who the voucher is for.';
	}
	if ( '' === $values['from'] ) {
		$errors['from'] = 'Please tell us who it is from.';
	}

	if ( 'date' === $values['when'] ) {
		$day = \DateTime::createFromFormat( '!Y-m-d', $values['send_on'], wp_timezone() );
		if ( ! $day || $day->format( 'Y-m-d' ) !== $values['send_on'] ) {
			$errors['send_on'] = 'Please choose the day to send it.';
		} elseif ( $values['send_on'] < wp_date( 'Y-m-d' ) ) {
			$errors['send_on'] = 'That date has passed. Please choose today or a day coming up.';
		}
	} else {
		$values['send_on'] = '';
	}

	return array( $values, $errors );
}

/**
 * When the voucher is to be sent, in words.
 *
 * @param array $values Cleaned answers.
 * @return string
 */
function voucher_when( array $values ) {
	if ( 'date' !== $values['when'] ) {
		return 'As soon as it is paid for';
	}
	$day = \DateTime::createFromFormat( '!Y-m-d', $values['send_on'], wp_timezone() );
	return $day ? 'On ' . $day->format( 'l j F Y' ) : $values['send_on'];
}

/**
 * Keeps a request with the enquiries, emails the team, and thanks the buyer.
 *
 * @param array $values   Cleaned answers.
 * @param array $settings The section's settings.
 * @param int   $post_id  The page it came from.
 */
function save_voucher( array $values, array $settings, $post_id ) {
	$money   = voucher_money( $values['total'] );
	$details = sprintf(
		"%s voucher for %s <%s>\nSend: %s%s",
		$money,
		$values['recipient_name'],
		$values['recipient_email'],
		voucher_when( $values ),
		'' !== $values['message'] ? "\nMessage: " . $values['message'] : ''
	);

	$list = enquiries();
	array_unshift(
		$list,
		array(
			'time'    => time(),
			'form'    => $settings['form_name'],
			'page'    => (int) $post_id,
			'name'    => $values['from'],
			'mobile'  => '',
			'email'   => $values['email'],
			'details' => $details,
		)
	);
	update_option( ENQUIRY_OPTION, array_slice( $list, 0, ENQUIRY_KEEP ), false );

	$from = str_replace( array( "\r", "\n", '<', '>', ',' ), '', $values['from'] );
	wp_mail(
		$settings['send_to'],
		sprintf( 'Gift voucher request: %s from %s', $money, $values['from'] ),
		sprintf(
			"Someone would like to buy a gift voucher on the %s page. Vouchers can't be paid for on the website yet, so please contact them to take payment, then send the voucher.\n\nAmount: %s\nFrom: %s\nTheir email: %s\n\nFor: %s\nRecipient's email: %s\nSend: %s\nMessage: %s\n\nEvery request is listed with the enquiries under Users > Founding Members:\n%s\n",
			get_the_title( $post_id ),
			$money,
			$values['from'],
			$values['email'],
			$values['recipient_name'],
			$values['recipient_email'],
			voucher_when( $values ),
			'' !== $values['message'] ? $values['message'] : 'none',
			admin_url( 'users.php?page=bwpx-settings#bwpx-enquiries' )
		),
		array( 'Reply-To: ' . $from . ' <' . $values['email'] . '>' )
	);

	wp_mail(
		$values['email'],
		'Your PADLX gift voucher request',
		sprintf(
			"Hi %s,\n\nThanks for your %s PADLX gift voucher request for %s. Our team will be in touch shortly to take payment, then we'll email the voucher to %s.\n\nSee you on court,\nThe PADLX team\n",
			strtok( $values['from'], ' ' ) ? strtok( $values['from'], ' ' ) : $values['from'],
			$money,
			$values['recipient_name'],
			$values['recipient_email']
		),
		array( 'Reply-To: PADLX <' . $settings['send_to'] . '>' )
	);
}

add_action(
	'template_redirect',
	function () {
		if ( isset( $_POST['bwpx_action'] ) && VOUCHER_ACTION === $_POST['bwpx_action'] && is_singular() ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- checked in handle_voucher().
			handle_voucher();
		}
	},
	1
);

/**
 * Handles a sent voucher request, then sends the person back to the page.
 */
function handle_voucher() {
	$post_id = get_queried_object_id();
	$back    = get_permalink( $post_id );
	$anchor  = '#bwpx-voucher';

	if ( ! isset( $_POST['_bwpx_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['_bwpx_nonce'] ), VOUCHER_ACTION ) ) {
		wp_safe_redirect( add_query_arg( 'bwpx_voucher', 'expired', $back ) . $anchor );
		exit;
	}

	// Bots fill in the hidden field; people never see it.
	if ( ! empty( $_POST['bwpx_website'] ) ) {
		wp_safe_redirect( $back );
		exit;
	}

	$settings = voucher_section( $post_id );
	if ( ! $settings ) {
		wp_safe_redirect( $back );
		exit;
	}

	$raw                     = isset( $_POST['bwpx'] ) && is_array( $_POST['bwpx'] ) ? $_POST['bwpx'] : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- cleaned per field in clean_voucher().
	list( $values, $errors ) = clean_voucher( $raw, $settings );

	// Blocked emails are quietly sent back to the page, with nothing saved or emailed.
	if ( ! isset( $errors['email'] ) && blocked_email( $values['email'] ) ) {
		wp_safe_redirect( $back );
		exit;
	}

	$problem = human_check_problem();
	if ( $problem || $errors ) {
		$token = strtolower( wp_generate_password( 16, false ) );
		set_transient(
			'bwpx_voucher_' . $token,
			array(
				'values'  => $values,
				'errors'  => $errors,
				'message' => $problem ? $problem : 'Please check the answers marked below.',
			),
			30 * MINUTE_IN_SECONDS
		);
		wp_safe_redirect( add_query_arg( 'bwpx_voucher', $token, $back ) . $anchor );
		exit;
	}

	save_voucher( $values, $settings, $post_id );
	wp_safe_redirect( add_query_arg( 'bwpx_voucher', 'sent', $back ) . $anchor );
	exit;
}

/**
 * What the form shows: 'sent' after a request, or the answers and problems to show again.
 *
 * @return array{sent: bool, values: array, errors: array, message: string}
 */
function voucher_state() {
	$state = array(
		'sent'    => false,
		'values'  => array(),
		'errors'  => array(),
		'message' => '',
	);
	$key   = isset( $_GET['bwpx_voucher'] ) ? sanitize_key( wp_unslash( $_GET['bwpx_voucher'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only reads back this browser's own answers.
	if ( 'sent' === $key ) {
		$state['sent'] = true;
	} elseif ( 'expired' === $key ) {
		$state['message'] = 'The page had been open a long time, so please send it again.';
	} elseif ( '' !== $key ) {
		$saved = get_transient( 'bwpx_voucher_' . $key );
		if ( is_array( $saved ) ) {
			$state = array_merge( $state, $saved );
		}
	}
	return $state;
}
