<?php
/**
 * The newsletter sign-up on the PadlX pages (the Newsletter section): checks the name and email,
 * then adds the person to the section's Klaviyo list through the BlueWorx theme.
 *
 * When the theme's Klaviyo connection is not there, not switched on, or the section names no list,
 * the sign-up is emailed to the site's notify address instead, so nobody is lost. Which list is
 * used is read from the section on the page, never from the form.
 */

namespace BlueWorx\PadlX;

defined( 'ABSPATH' ) || exit;

const NEWSLETTER_ACTION = 'bwpx_newsletter';

/**
 * The Klaviyo list named by the first newsletter section on a page, '' when it names none, or null
 * when the page has no newsletter section.
 *
 * @param int $post_id Page.
 * @return string|null
 */
function newsletter_list( $post_id ) {
	$post = get_post( $post_id );
	if ( ! $post ) {
		return null;
	}
	foreach ( parse_blocks( $post->post_content ) as $block ) {
		if ( 'padlx/section-newsletter' === $block['blockName'] ) {
			return Blocks::text( $block['attrs']['listId'] ?? '' );
		}
	}
	return null;
}

/**
 * Cleans what was sent. Returns array( values, errors ).
 *
 * @param array $raw What was posted.
 * @return array
 */
function clean_newsletter( array $raw ) {
	$values    = array( 'first_name' => sanitize_text_field( wp_unslash( (string) ( $raw['first_name'] ?? '' ) ) ) );
	$email_raw = trim( wp_unslash( (string) ( $raw['email'] ?? '' ) ) );
	$errors    = array();

	$values['email'] = sanitize_email( $email_raw );
	if ( ! is_email( $values['email'] ) ) {
		$errors['email'] = '' === $email_raw ? 'Please enter your email address.' : 'Please enter a valid email address.';
		// Give back what they typed, so they can correct it rather than start again.
		$values['email'] = sanitize_text_field( $email_raw );
	}
	return array( $values, $errors );
}

/**
 * Adds the person to the list, or emails the sign-up on when Klaviyo cannot take it.
 *
 * @param array  $values  Cleaned answers.
 * @param string $list_id Klaviyo list.
 * @param int    $post_id The page it came from.
 */
function save_newsletter( array $values, $list_id, $post_id ) {
	$added = false;
	if ( '' !== $list_id && function_exists( 'blueworx_klaviyo_subscribe' ) ) {
		$added = (bool) blueworx_klaviyo_subscribe(
			$values['email'],
			$list_id,
			array(
				'label'   => 'PADLX newsletter sign-up',
				'profile' => '' !== $values['first_name'] ? array( 'first_name' => $values['first_name'] ) : array(),
				'source'  => 'padlx-newsletter',
			)
		);
	}
	if ( $added ) {
		return;
	}

	wp_mail(
		setting( 'notify_email' ),
		'Newsletter sign-up: ' . $values['email'],
		sprintf(
			"Someone signed up for news on the %s page, but they could not be added to Klaviyo automatically (%s). Please add them by hand.\n\nFirst name: %s\nEmail: %s\n",
			get_the_title( $post_id ),
			'' === $list_id ? 'the newsletter section names no Klaviyo list' : 'the Klaviyo connection is not set up or did not take it',
			'' !== $values['first_name'] ? $values['first_name'] : 'not given',
			$values['email']
		)
	);
}

add_action(
	'template_redirect',
	function () {
		if ( isset( $_POST['bwpx_action'] ) && NEWSLETTER_ACTION === $_POST['bwpx_action'] && is_singular() ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- checked in handle_newsletter().
			handle_newsletter();
		}
	},
	1
);

/**
 * Handles a sent sign-up, then sends the person back to the page.
 */
function handle_newsletter() {
	$post_id = get_queried_object_id();
	$back    = get_permalink( $post_id );
	$anchor  = '#bwpx-newsletter';

	if ( ! isset( $_POST['_bwpx_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['_bwpx_nonce'] ), NEWSLETTER_ACTION ) ) {
		wp_safe_redirect( add_query_arg( 'bwpx_newsletter', 'expired', $back ) . $anchor );
		exit;
	}

	// Bots fill in the hidden field; people never see it.
	if ( ! empty( $_POST['bwpx_website'] ) ) {
		wp_safe_redirect( $back );
		exit;
	}

	$list_id = newsletter_list( $post_id );
	if ( null === $list_id ) {
		wp_safe_redirect( $back );
		exit;
	}

	$raw                     = isset( $_POST['bwpx'] ) && is_array( $_POST['bwpx'] ) ? $_POST['bwpx'] : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- cleaned per field in clean_newsletter().
	list( $values, $errors ) = clean_newsletter( $raw );

	// Blocked emails are quietly sent back to the page, with nothing sent anywhere.
	if ( ! $errors && blocked_email( $values['email'] ) ) {
		wp_safe_redirect( $back );
		exit;
	}

	$problem = human_check_problem();
	if ( $problem || $errors ) {
		$token = strtolower( wp_generate_password( 16, false ) );
		set_transient(
			'bwpx_newsletter_' . $token,
			array(
				'values'  => $values,
				'errors'  => $errors,
				'message' => $problem,
			),
			30 * MINUTE_IN_SECONDS
		);
		wp_safe_redirect( add_query_arg( 'bwpx_newsletter', $token, $back ) . $anchor );
		exit;
	}

	save_newsletter( $values, $list_id, $post_id );
	wp_safe_redirect( add_query_arg( 'bwpx_newsletter', 'sent', $back ) . $anchor );
	exit;
}

/**
 * What the sign-up shows: 'sent' after a sign-up, or the answers and problems to show again.
 *
 * @return array{sent: bool, values: array, errors: array, message: string}
 */
function newsletter_state() {
	$state = array(
		'sent'    => false,
		'values'  => array(),
		'errors'  => array(),
		'message' => '',
	);
	$key   = isset( $_GET['bwpx_newsletter'] ) ? sanitize_key( wp_unslash( $_GET['bwpx_newsletter'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only reads back this browser's own answers.
	if ( 'sent' === $key ) {
		$state['sent'] = true;
	} elseif ( 'expired' === $key ) {
		$state['message'] = 'The page had been open a long time, so please sign up again.';
	} elseif ( '' !== $key ) {
		$saved = get_transient( 'bwpx_newsletter_' . $key );
		if ( is_array( $saved ) ) {
			$state = array_merge( $state, $saved );
		}
	}
	return $state;
}
