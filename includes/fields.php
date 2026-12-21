<?php
/**
 * Questions on the founding member sign-up form.
 */

namespace BlueWorx\PadlX;

defined( 'ABSPATH' ) || exit;

function states() {
	return array( 'ACT', 'NSW', 'NT', 'QLD', 'SA', 'TAS', 'VIC', 'WA' );
}

/**
 * Every field, in the order it appears. Option fields list the values they accept.
 */
function fields() {
	return array(
		'first_name'      => array( 'label' => 'First name', 'type' => 'text', 'required' => true ),
		'last_name'       => array( 'label' => 'Last name', 'type' => 'text', 'required' => true ),
		'email'           => array( 'label' => 'Email', 'type' => 'email', 'required' => true ),
		'mobile'          => array( 'label' => 'Mobile', 'type' => 'tel', 'required' => true ),
		'dob'             => array( 'label' => 'Date of birth', 'type' => 'dob', 'required' => true ),
		'gender'          => array(
			'label'    => 'Gender',
			'type'     => 'select',
			'required' => false,
			'options'  => array( 'Female', 'Male', 'Non-binary', 'Prefer not to say' ),
		),
		'street'          => array( 'label' => 'Street address', 'type' => 'text', 'required' => true ),
		'suburb'          => array( 'label' => 'Suburb', 'type' => 'text', 'required' => true ),
		'state'           => array(
			'label'    => 'State',
			'type'     => 'select',
			'required' => true,
			'options'  => states(),
		),
		'postcode'        => array( 'label' => 'Postcode', 'type' => 'postcode', 'required' => true ),
		'ec_name'         => array( 'label' => 'Emergency contact name', 'type' => 'text', 'required' => true ),
		'ec_relationship' => array( 'label' => 'Emergency contact relationship', 'type' => 'text', 'required' => true ),
		'ec_mobile'       => array( 'label' => 'Emergency contact mobile', 'type' => 'tel', 'required' => true ),
		'notes'           => array( 'label' => 'Anything we should know?', 'type' => 'textarea', 'required' => false ),
		'venue'           => array(
			'label'    => 'Where will you play most?',
			'type'     => 'choice',
			'required' => true,
			'options'  => array( 'Burleigh Heads (outdoor)', 'Arundel (indoor)', 'Both, equally' ),
		),
		'level'           => array(
			'label'    => "Where's your game at?",
			'type'     => 'choice',
			'required' => true,
			'options'  => array( 'Brand new', 'Had a few hits', 'Social regular', 'Competitive' ),
		),
		'rating'          => array( 'label' => 'Playtomic rating', 'type' => 'text', 'required' => false ),
		'shot'            => array(
			'label'    => 'Your signature shot',
			'type'     => 'choice',
			'required' => true,
			'options'  => array( 'The Smash', 'The Bandeja', 'The Víbora', 'The Lob', 'The Chiquita', 'Still working it out' ),
			'hints'    => array( 'Go big or go home', 'Smooth and steady', 'All about the spin', 'Patience pays', 'Soft and sneaky', 'Best answer on the form' ),
		),
		'tshirt'          => array(
			'label'    => 'T-shirt size',
			'type'     => 'choice',
			'required' => true,
			'options'  => array( 'XS', 'S', 'M', 'L', 'XL', '2XL', '3XL' ),
		),
		'drink'           => array(
			'label'    => 'Post-match drink of choice',
			'type'     => 'choice',
			'required' => true,
			'options'  => array( 'Coffee', 'Smoothie or juice', 'Kombucha', 'Soft drink', 'Cold beer', 'Wine or spritz', 'Water, thanks', 'Other' ),
		),
		'membership'      => array(
			'label'    => 'Membership',
			'type'     => 'choice',
			'required' => true,
			'options'  => array_keys( passes() ),
		),
		'times'           => array(
			'label'    => 'Peak or off-peak',
			'type'     => 'choice',
			'required' => true,
			'options'  => array_keys( pass_times() ),
		),
	);
}

/**
 * The questions on the Founding Membership page: the same as for a pass, with a payment plan in place of
 * the pass and its times.
 */
function founding_fields() {
	$all = fields();
	unset( $all['membership'], $all['times'] );
	$all['plan'] = array(
		'label'    => 'Payment plan',
		'type'     => 'choice',
		'required' => true,
		'options'  => array( 'annual', 'monthly' ),
	);
	return $all;
}

/**
 * What can be bought on the sign-up page, with the words and prices it shows. Premier is not
 * here: it is shown as coming soon until its prices are set.
 */
function passes() {
	// Family and Corporate are the same pass under two names.
	$court_pass = array(
		'hours'  => 6,
		'rows'   => array(
			'Valid at'     => 'Burleigh Heads',
			'Who can come' => 'Up to 10 people, 4 playing at a time',
			'Expires'      => '12 months after purchase',
		),
		'note'   => 'Covers the court, not named people. No age limit, and anyone can buy it. Book up to 7 days in advance. If a booking is rained out, you aren’t charged and keep the hour. No cancellations or refunds, except where required by law.',
		'prices' => array(
			'peak'     => array( '$500', 'pay for 5' ),
			'off-peak' => array( '$400', 'pay for 5' ),
		),
	);

	return array(
		'xpass'     => array(
			'name'   => 'XPass',
			'blurb'  => 'Buy 10 one-hour court slots, get 12. Peak $1,000 or off-peak $800. Use them at Burleigh Heads.',
			'hours'  => 12,
			'rows'   => array(
				'Valid at' => 'Burleigh Heads',
				'Expires'  => '12 months after purchase',
			),
			'note'   => 'No refunds. Transferable. Book up to 7 days in advance.',
			'prices' => array(
				'peak'     => array( '$1,000', 'normally $1,200' ),
				'off-peak' => array( '$800', 'normally $960' ),
			),
		),
		'family'    => array(
			'name'  => 'Family',
			'blurb' => 'Buy 5 hours of court time, get the 6th included. Peak $500 or off-peak $400.',
		) + $court_pass,
		'corporate' => array(
			'name'  => 'Corporate',
			'blurb' => 'Court time for your team. Buy 5 hours, get the 6th included. Peak $500 or off-peak $400.',
		) + $court_pass,
	);
}

/**
 * Peak and off-peak: their names and when they apply.
 */
function pass_times() {
	return array(
		'peak'     => array( 'Peak', 'Weekdays 6am – 9am and 4pm – 10pm. Weekends and public holidays 9am – 10pm.' ),
		'off-peak' => array( 'Off-peak', 'Every other time: weekdays 5am – 6am and 9am – 4pm, weekend and public holiday mornings 5am – 9am.' ),
	);
}

/**
 * A pass and its times as one name, e.g. "XPass · Off-peak", or '' when either is unknown.
 */
function pass_label( $membership, $times ) {
	$passes = passes();
	$all    = pass_times();
	if ( ! isset( $passes[ $membership ], $all[ $times ] ) ) {
		return '';
	}
	return $passes[ $membership ]['name'] . ' · ' . $all[ $times ][0];
}

function plan_label( $plan ) {
	return 'monthly' === $plan ? 'Monthly ($229 a month)' : 'Annual ($2,519 a year)';
}

/**
 * Cleans one submitted value. Returns array( value, error ).
 */
function clean_field( $field, $raw ) {
	$raw = is_string( $raw ) ? wp_unslash( $raw ) : '';

	switch ( $field['type'] ) {
		case 'textarea':
			$value = sanitize_textarea_field( $raw );
			break;
		case 'email':
			$value = sanitize_email( $raw );
			if ( '' !== trim( $raw ) && ! is_email( $value ) ) {
				return array( $value, 'Please enter a valid email address.' );
			}
			break;
		default:
			$value = sanitize_text_field( $raw );
	}

	if ( '' === $value ) {
		return array( '', $field['required'] ? 'Please fill this in.' : '' );
	}

	if ( isset( $field['options'] ) && ! in_array( $value, $field['options'], true ) ) {
		return array( '', 'Please choose one of the options.' );
	}

	if ( 'dob' === $field['type'] ) {
		// Phone keypads have no slash, so eight digits in a row (DDMMYYYY) are accepted too.
		$digits = preg_replace( '/\D+/', '', $value );
		$parts  = 8 === strlen( $digits ) ? array( substr( $digits, 0, 2 ), substr( $digits, 2, 2 ), substr( $digits, 4 ) ) : preg_split( '/\D+/', $value, -1, PREG_SPLIT_NO_EMPTY );
		if ( count( $parts ) !== 3 || ! checkdate( (int) $parts[1], (int) $parts[0], (int) $parts[2] ) || (int) $parts[2] < 1900 ) {
			return array( $value, 'Please enter your date of birth as day, month, year, e.g. 14031990.' );
		}
		$value = sprintf( '%02d/%02d/%04d', $parts[0], $parts[1], $parts[2] );
	}

	if ( 'postcode' === $field['type'] && ! preg_match( '/^\d{4}$/', $value ) ) {
		return array( $value, 'Please enter a 4-digit postcode.' );
	}

	return array( $value, '' );
}
