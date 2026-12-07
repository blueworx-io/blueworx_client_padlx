<?php
/**
 * The Christmas parties page as it starts: the events layout in olive, with the signed-off words.
 * Words in [brackets] are still to come from PadlX.
 *
 * @package BlueWorx_Client_PadlX
 */

use BlueWorx\PadlX\Blocks;

defined( 'ABSPATH' ) || exit;

$padlx_event_page = include __DIR__ . '/parts/event-page.php';

return $padlx_event_page(
	array(
		'accent'           => 'olive',
		'tag'              => 'EVENTS · CHRISTMAS PARTIES',
		'heading'          => 'Christmas parties at PADLX',
		'intro'            => 'Celebrate the end of the year on court. Padel, food and drinks for teams, friends and families.',
		'hero'             => 'christmas-hero.jpg',
		'hero_alt'         => 'A group of friends laughing together on court at PADLX',
		'hero_extra'       => array(),
		'packages_heading' => 'Party packages',
		'packages_text'    => 'Pick a package, or tell us what you have in mind and we’ll put something together for your group.',
		'packages'         => array(
			array( 'On Court', 'Court hire for your group.', '[From $X pp]' ),
			array( 'Coach & Court', 'Court hire, with Coach Ryan running games and coaching.', '[From $X pp]' ),
			array( 'Set & Social', 'Everything in Coach & Court, plus food and drinks from our bar & cafe.', '[From $X pp]' ),
			array( 'Something custom', 'Tell us your numbers and budget and we’ll tailor it.', 'Any size' ),
		),
		'card_links'       => array( 'Enquire' ),
		'steps_heading'    => 'Booking your Christmas party',
		'plan_step'        => 'We’ll confirm availability, food and drinks, and the format.',
		'steps_note'       => '[Placeholder: party dates available, e.g. late November to mid-December.]',
		'details_heading'  => 'Everything in one place',
		'details_text'     => 'Courts, coaches, food and drinks, all at one venue.',
		'details'          => array(
			'Courts'        => '[Number of courts · hours]',
			'Coaching'      => 'Coach Ryan',
			'Food & drinks' => 'Our bar & cafe',
			'Group size'    => '7–30',
		),
		'feature'          => 'christmas-feature.jpg',
		'feature_alt'      => 'A drink resting on a padel racquet on court',
		'form_heading'     => 'Plan your Christmas party',
		'form_name'        => 'Christmas party enquiry',
		'faq_heading'      => 'Christmas party FAQs',
		// Answers to come from PadlX: a question with no answer stays hidden on the page.
		'faq'              => array(
			'How many people can we bring?'   => '8–50 guests.',
			'Do we need to know how to play?' => '',
			'Can we add food and drinks?'     => '',
			'How far ahead should we book?'   => '',
			'Is there a deposit?'             => '',
		),
		'band'             => 'olive',
		'band_heading'     => 'Book your Christmas party',
		'band_text'        => 'Spots fill fast in December. Send us an enquiry and we’ll hold a date for your group. [Placeholder copy]',
		'more'             => array(
			array( 'tone' => 'navy', 'imageId' => 0, 'imageUrl' => Blocks::photo( 'corporate-feature.jpg' ), 'imageAlt' => '', 'title' => 'Corporate Events', 'text' => 'Team days, client events and corporate padel at PADLX.', 'linkLabel' => 'View corporate events', 'linkUrl' => '/corporate-events/' ),
			array( 'tone' => 'tan', 'imageId' => 0, 'imageUrl' => Blocks::photo( 'vouchers-hero.jpg' ), 'imageAlt' => '', 'title' => 'Gift Vouchers', 'text' => 'Give the gift of padel, delivered by email.', 'linkLabel' => 'Buy a gift voucher', 'linkUrl' => '/gift-vouchers/' ),
		),
	)
);
