<?php
/**
 * The events page layout, shared by the Christmas parties and Corporate events pages: the same
 * sections in the same order, with each page's own words, photos and colour.
 *
 * Returns a function that takes the page's words and gives back its sections.
 *
 * @package BlueWorx_Client_PadlX
 */

use BlueWorx\PadlX\Blocks;

defined( 'ABSPATH' ) || exit;

return static function ( array $page ) {
	$accent  = $page['accent'];
	$enquire = '#enquire';
	$links   = static function ( array $labels ) use ( $enquire ) {
		return array_map(
			static function ( $label ) use ( $enquire ) {
				return array( 'label' => $label, 'url' => $enquire );
			},
			$labels
		);
	};

	$cards = array();
	foreach ( $page['packages'] as $package ) {
		$cards[] = array(
			'title'  => $package[0],
			'text'   => $package[1],
			'detail' => $package[2],
			'links'  => $links( $page['card_links'] ),
		);
	}

	$faq = array();
	foreach ( $page['faq'] as $question => $answer ) {
		$faq[] = array( 'question' => $question, 'answer' => $answer );
	}

	$rows = array();
	foreach ( $page['details'] as $label => $value ) {
		$rows[] = array( 'label' => $label, 'value' => $value );
	}

	return array(
		array(
			'section-page-hero',
			array_merge(
				array(
					'accent'      => $accent,
					'tag'         => $page['tag'],
					'heading'     => $page['heading'],
					'text'        => $page['intro'],
					'buttonLabel' => 'Enquire now',
					'buttonUrl'   => $enquire,
					'imageUrl'    => Blocks::photo( $page['hero'] ),
					'imageAlt'    => $page['hero_alt'],
				),
				$page['hero_extra']
			),
		),
		array(
			'section-programme-grid',
			array(
				'anchor'  => 'packages',
				'accent'  => $accent,
				'heading' => $page['packages_heading'],
				'text'    => $page['packages_text'],
				'cards'   => $cards,
			),
		),
		array(
			'section-pathway',
			array(
				'eyebrow'     => 'HOW IT WORKS',
				'heading'     => $page['steps_heading'],
				'text'        => 'Three simple steps from first enquiry to game day.',
				'steps'       => array(
					array( 'number' => '01', 'title' => 'Enquire', 'text' => 'Send us your date, group size and centre.' ),
					array( 'number' => '02', 'title' => 'Plan', 'text' => $page['plan_step'] ),
					array( 'number' => '03', 'title' => 'Play', 'text' => 'Arrive, grab a racquet and enjoy. We’ll run the rest.' ),
				),
				'note'        => $page['steps_note'],
				'buttonLabel' => 'Enquire now',
				'buttonUrl'   => $enquire,
			),
		),
		array(
			'section-feature-split',
			array(
				'accent'      => $accent,
				'eyebrow'     => 'THE DETAILS',
				'heading'     => $page['details_heading'],
				'text'        => $page['details_text'],
				'rows'        => $rows,
				'buttonLabel' => 'Enquire now',
				'buttonUrl'   => $enquire,
				'imageUrl'    => Blocks::photo( $page['feature'] ),
				'imageAlt'    => $page['feature_alt'],
			),
		),
		array(
			'section-enquiry-form',
			array(
				'anchor'             => 'enquire',
				'accent'             => $accent,
				'eyebrow'            => 'ENQUIRE',
				'heading'            => $page['form_heading'],
				'text'               => 'Tell us a little about your group and we’ll come back to you with options, availability and pricing.',
				'formName'           => $page['form_name'],
				'replyName'          => 'Our events team',
				'emailRequired'      => true,
				'companyLabel'       => 'Company (optional)',
				'locationLabel'      => 'Preferred centre',
				'locations'          => array( 'Burleigh Heads', 'Arundel', 'Either' ),
				'groupLabel'         => 'Group size',
				'groupSizes'         => array( '8–12', '13–20', '21–30', '31–50', 'More than 50' ),
				'dateLabel'          => 'Preferred date',
				'messageLabel'       => 'Tell us about your event',
				'messagePlaceholder' => 'Occasion, timing, food and drinks, anything else we should know',
				'submitLabel'        => 'Send enquiry',
				'finePrint'          => 'We’ll only use your details to reply to your enquiry.',
				'thanksHeading'      => 'Thanks, we’ve got your enquiry',
				'thanksText'         => 'Our events team will be in touch within 24 hours with options, availability and pricing.',
			),
		),
		array(
			'section-venue-tiles',
			array(
				'heading' => 'Choose your centre',
				'tiles'   => array(
					array( 'tag' => 'NOW OPEN', 'name' => 'Burleigh Heads', 'text' => 'Four premium outdoor courts', 'imageId' => 0, 'imageUrl' => Blocks::photo( 'venue-burleigh.jpg' ), 'imageAlt' => 'The outdoor padel courts at PADLX Burleigh Heads' ),
					array( 'tag' => 'OPENING DECEMBER 2026', 'name' => 'Arundel', 'text' => 'Eight premium indoor courts', 'imageId' => 0, 'imageUrl' => Blocks::photo( 'venue-arundel.jpg' ), 'imageAlt' => 'The indoor padel courts at PADLX Arundel' ),
				),
			),
		),
		array(
			'section-faq',
			array(
				'heading' => $page['faq_heading'],
				'lede'    => 'Can’t see your question? Send us an enquiry and we’ll get back to you.',
				'items'   => $faq,
			),
		),
		array(
			'section-cta-band',
			array(
				'tone'        => $page['band'],
				'heading'     => $page['band_heading'],
				'text'        => $page['band_text'],
				'buttonLabel' => 'Enquire now',
				'buttonUrl'   => $enquire,
			),
		),
		array(
			'section-link-cards',
			array(
				'heading' => 'More ways to play',
				'cards'   => $page['more'],
			),
		),
	);
};
