<?php
/**
 * The Corporate events page as it starts: the events layout in navy, with the signed-off words.
 * Words in [brackets] are still to come from PadlX.
 *
 * @package BlueWorx_Client_PadlX
 */

use BlueWorx\PadlX\Blocks;

defined( 'ABSPATH' ) || exit;

$padlx_event_page = include __DIR__ . '/parts/event-page.php';

return $padlx_event_page(
	array(
		'accent'           => 'navy',
		'tag'              => 'EVENTS · CORPORATE',
		'heading'          => 'Corporate events at PADLX',
		'intro'            => 'Team building, client days and end-of-year functions with a difference. Padel for every level, plus food, drinks and space to connect. [Placeholder copy]',
		'hero'             => 'corporate-hero.jpg',
		'hero_alt'         => 'Colleagues sharing a laugh on court at PADLX',
		'hero_extra'       => array(
			'buttonTwoLabel' => 'View packages',
			'buttonTwoUrl'   => '#packages',
		),
		'packages_heading' => 'Event packages',
		'packages_text'    => '[Placeholder] From a relaxed team hit to a full-day company tournament. Pick a package or tell us what you need.',
		'packages'         => array(
			array( '[Package name]', '[What’s included]', '[From $X pp]' ),
			array( '[Package name]', '[What’s included]', '[From $X pp]' ),
			array( '[Package name]', '[What’s included]', '[From $X pp]' ),
			array( 'Something custom', 'Tell us your numbers, timing and budget and we’ll tailor it.', 'Any size' ),
		),
		'card_links'       => array( 'Enquire', 'Register interest' ),
		'steps_heading'    => 'Booking your corporate event',
		'plan_step'        => 'We’ll confirm the format, coaching, food and drinks.',
		'steps_note'       => '[Placeholder: availability, e.g. weekday daytime and evening sessions.]',
		'details_heading'  => 'Built for teams',
		'details_text'     => 'Courts, coaches, food and drinks, all at one venue. [Placeholder copy]',
		'details'          => array(
			'Courts'        => '[Number of courts · hours]',
			'Coaching'      => '[Coach-led games and mini tournament]',
			'Food & drinks' => '[Catering and bar options]',
			'Facilities'    => '[Lounge · meeting space · AV]',
		),
		'feature'          => 'corporate-feature.jpg',
		'feature_alt'      => 'Two players relaxing courtside with drinks at PADLX',
		'form_heading'     => 'Plan your corporate event',
		'form_name'        => 'Corporate event enquiry',
		'faq_heading'      => 'Corporate event FAQs',
		// Answers to come from PadlX: a question with no answer stays hidden on the page.
		'faq'              => array(
			'How many people can we bring?'                => '',
			'Do our team need to know how to play?'        => '',
			'Can you invoice our company?'                 => '',
			'Is there space for a presentation or meeting?' => '',
			'How far ahead should we book?'                => '',
		),
		'band'             => 'navy',
		'band_heading'     => 'Bring your team to PADLX',
		'band_text'        => 'Send us an enquiry and we’ll come back with options for your group. [Placeholder copy]',
		'more'             => array(
			array( 'tone' => 'charcoal', 'imageId' => 0, 'imageUrl' => Blocks::photo( 'link-christmas.jpg' ), 'imageAlt' => '', 'title' => 'Christmas Parties', 'text' => 'Celebrate the season on court, with food and drinks after.', 'linkLabel' => 'View Christmas parties', 'linkUrl' => '/christmas-parties/' ),
			array( 'tone' => 'terracotta', 'imageId' => 0, 'imageUrl' => Blocks::photo( 'link-coaching.jpg' ), 'imageAlt' => '', 'title' => 'Coaching', 'text' => 'Group classes, private lessons and holiday camps with Ryan and the coaching team.', 'linkLabel' => 'View coaching', 'linkUrl' => '/coaching/' ),
		),
	)
);
