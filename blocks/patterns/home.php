<?php
/**
 * The Home page as it starts: its sections in order, with the signed-off words and photos.
 * Words in [square brackets] are still to come from PadlX.
 *
 * @package BlueWorx_Client_PadlX
 */

use BlueWorx\PadlX\Blocks;

defined( 'ABSPATH' ) || exit;

$padlx_playtomic = 'https://playtomic.com/clubs/padlx-burleigh';
$padlx_whatsapp  = 'https://chat.whatsapp.com/H15Yc88y7Dn94N2h68ICot';
$padlx_signup    = \BlueWorx\PadlX\page_url( 'signup' );
$padlx_signup    = '' !== $padlx_signup ? $padlx_signup : home_url( '/founding-membership/' );
$padlx_join      = static function ( $choice ) use ( $padlx_signup ) {
	return add_query_arg( 'membership', $choice, $padlx_signup );
};
$padlx_off_peak  = array(
	'label' => 'OFF-PEAK RATE',
	'value' => '$80/hr ($20/player)',
);
$padlx_peak      = array(
	'label' => 'PEAK RATE',
	'value' => '$100/hour ($25/player)',
	'note'  => "Weekdays: 6am - 9am, 4pm - 10pm\nWeekend & public holidays: 9am - 10pm",
);
$padlx_pass_rows = static function ( $valid, $times_label, $times, $last_label, $last ) {
	return array(
		array( 'label' => 'Valid at', 'value' => $valid ),
		array( 'label' => $times_label, 'value' => $times ),
		array( 'label' => $last_label, 'value' => $last ),
	);
};

return array(
	array(
		'section-intro-split',
		array(
			'heading' => 'The home of padel on the Gold Coast',
			'text'    => 'PADLX is the Gold Coast’s first dedicated padel and lifestyle destination. With premium indoor and outdoor courts, inviting hospitality and wellness facilities, genuine coaching pathways, and a community of people brought together by the love of the game, PADLX offers the complete padel experience, on and off the court.',
			'note'    => 'Made by padel players, for players of all levels.',
		),
	),
	array(
		'section-brand-hero',
		array(
			'heading'        => 'For the love of the game.',
			'tag'            => 'NOW OPEN · BURLEIGH HEADS',
			'buttonLabel'    => 'Book now',
			'buttonUrl'      => $padlx_playtomic,
			'buttonTwoLabel' => 'Become a member',
			'buttonTwoUrl'   => '#premier',
			'imageUrl'       => Blocks::photo( 'home-hero.jpg' ),
			'imageAlt'       => 'Players on a padel court at PADLX',
		),
	),
	array(
		'section-image-band',
		array(
			'imageUrl' => Blocks::photo( 'home-band.jpg' ),
			'imageAlt' => '',
		),
	),
	array(
		'section-benefit-cards',
		array(
			'heading' => 'What you can expect',
			'text'    => 'PADLX brings people together through movement, connection, wellbeing and a real sense of belonging.',
			'cards'   => array(
				array( 'icon' => 'courts', 'title' => 'Premium Courts', 'text' => 'Courts that do the game justice. Indoor and outdoor, built to exceptional standard.' ),
				array( 'icon' => 'lifestyle', 'title' => 'The Full Padel Lifestyle Experience', 'text' => 'Step off the courts and into premium cafes, bars, viewing areas, and pro shops at every centre.' ),
				array( 'icon' => 'recover', 'title' => 'Recover & Rejuvenate', 'text' => 'Unwind in dedicated wellness centres, with infrared saunas, ice baths, and red light therapy at indoor centre.' ),
				array( 'icon' => 'coaching', 'title' => 'Elevate Your Game', 'text' => 'Professional coaching, structured competitions, and measurable progression. Wherever the starting point, there’s a next level waiting.' ),
			),
		),
	),
	array(
		'section-locations',
		array(
			'anchor'      => 'locations',
			'heading'     => 'Locations',
			'text'        => 'Burleigh Heads is now open. Arundel opens Dec 2026/Jan 2027.',
			'buttonLabel' => 'Book now',
			'buttonUrl'   => $padlx_playtomic,
			'venues'      => array(
				array(
					'status'   => 'NOW OPEN',
					'name'     => 'Burleigh Heads',
					'imageId'  => 0,
					'imageUrl' => Blocks::photo( 'home-location-1.jpg' ),
					'imageAlt' => 'The outdoor padel courts at PADLX Burleigh Heads',
					'address'  => '80 Kortum Drive, Burleigh Heads',
					'text'     => 'Few places need less of an introduction than Burleigh Heads. Our centre sits right in the heart of it, with four premium outdoor courts, an excellent cafe and bar experience, viewing areas, and a dedicated pro shop.',
					'rows'     => array(
						array( 'label' => 'OPEN HOURS', 'value' => '5am - 10pm | 7 days', 'note' => '' ),
						$padlx_off_peak + array( 'note' => "Weekdays: 5am – 6am, 9am - 4pm\nWeekend & public holidays: 5am - 9am" ),
						$padlx_peak,
					),
				),
				array(
					'status'   => 'OPENING FROM DECEMBER',
					'name'     => 'Arundel',
					'imageId'  => 0,
					'imageUrl' => Blocks::photo( 'home-location-2.jpg' ),
					'imageAlt' => 'The indoor padel courts at PADLX Arundel',
					'address'  => '20 Technology Drive, Arundel',
					'text'     => 'Arundel is home to eight premium indoor courts, with 10m ceilings for those that love a good lob. Designed for players of all levels, Arundel features a dedicated wellness centre for pre and post-game recovery, premium cafe & bar service, pro shop, and multiple viewing areas and platforms.',
					'rows'     => array(
						array( 'label' => 'OPEN HOURS', 'value' => '5am - 12am | 7 days', 'note' => '' ),
						$padlx_off_peak + array( 'note' => "Weekdays: 5am – 6am, 9am - 4pm\nWeekend & public holidays: 5am - 9am, 10pm - 12am" ),
						$padlx_peak,
					),
				),
				array(
					'status'   => 'FUTURE LOCATIONS',
					'name'     => 'To be announced',
					'imageId'  => 0,
					'imageUrl' => Blocks::photo( 'home-location-3.jpg' ),
					'imageAlt' => '',
					'address'  => '',
					'text'     => '',
					'rows'     => array(),
				),
			),
		),
	),
	array(
		'section-link-cards',
		array(
			'heading' => 'Ways to play',
			'text'    => 'We offer club memberships, passes and casual pay-as-you-go access.',
			'cards'   => array(
				array( 'tone' => 'terracotta', 'imageId' => 0, 'imageUrl' => Blocks::photo( 'home-wtp-1.jpg' ), 'imageAlt' => 'A coach running a padel lesson', 'title' => 'Coaching', 'text' => 'Group classes, private lessons and holiday camps with Ryan and the coaching team.', 'linkLabel' => 'View coaching', 'linkUrl' => home_url( '/coaching/' ) ),
				array( 'tone' => 'olive', 'imageId' => 0, 'imageUrl' => Blocks::photo( 'home-wtp-2.jpg' ), 'imageAlt' => 'Players at a PADLX social', 'title' => 'Socials & Leagues', 'text' => 'Weekly socials with beginner-friendly options, plus leagues from February.', 'linkLabel' => 'View ways to play', 'linkUrl' => home_url( '/ways-to-play/' ) ),
			),
		),
	),
	array(
		'section-membership-feature',
		array(
			'anchor'         => 'premier',
			'priceTitle'     => 'Coming soon',
			'priceNote'      => 'Prices to be announced',
			'photoNote'      => "Choose monthly or annual when you join. All prices include GST.\nArundel Premier membership offer will be released when Arundel opens.",
			'heading'        => 'Premier Membership',
			'text'           => 'Burleigh Heads',
			'listHeading'    => 'What’s included',
			// Inclusions to be confirmed with PadlX before the page goes live.
			'features'       => array(
				array( 'text' => '[Off-peak play]' ),
				array( 'text' => '[Peak court hire rate]' ),
				array( 'text' => '[Advance booking window]' ),
				array( 'text' => '[Annual offer]' ),
				array( 'text' => '[Wellness Centre access]' ),
				array( 'text' => '[Food, beverage & pro shop discount]' ),
			),
			'moreLabel'      => 'View more benefits',
			'moreFeatures'   => array(),
			'buttonLabel'    => 'Become a member',
			'buttonUrl'      => $padlx_signup,
			'buttonTwoLabel' => 'Compare memberships',
			'buttonTwoUrl'   => '#passes',
			'imageId'        => 0,
			'imageUrl'       => Blocks::photo( 'home-premier.jpg' ),
			'imageAlt'       => 'A player at PADLX Burleigh Heads',
		),
	),
	array(
		'section-pass-cards',
		array(
			'anchor'  => 'passes',
			'tone'    => 'surface',
			'eyebrow' => 'NOT READY FOR A MEMBERSHIP?',
			'heading' => 'XPass: buy 10, get 12',
			'text'    => 'A simple way to play at PADLX without a membership. Buy a pack of 10 one-hour court slots and we’ll add 2 more on us. Use them at Burleigh Heads, and at Arundel once it opens.',
			'note'    => 'No refunds. Transferable. Book up to 7 days in advance.',
			'cards'   => array(
				array( 'tag' => 'PEAK', 'title' => 'XPass · Peak', 'price' => '$1,000', 'priceNote' => 'for 12 peak hours (normally $1,200)', 'rows' => $padlx_pass_rows( 'Burleigh Heads & Arundel (once open)', 'Times', 'Peak hours', 'Expires', '12 months after purchase' ), 'buttonLabel' => 'Buy XPass', 'buttonUrl' => $padlx_join( 'xpass-peak' ) ),
				array( 'tag' => 'OFF-PEAK', 'title' => 'XPass · Off-peak', 'price' => '$800', 'priceNote' => 'for 12 off-peak hours (normally $960)', 'rows' => $padlx_pass_rows( 'Burleigh Heads & Arundel (once open)', 'Times', 'Off-peak hours', 'Expires', '12 months after purchase' ), 'buttonLabel' => 'Buy XPass', 'buttonUrl' => $padlx_join( 'xpass-off-peak' ) ),
			),
		),
	),
	array(
		'section-pass-cards',
		array(
			'anchor'  => 'family',
			'tone'    => 'surface',
			'eyebrow' => 'FOR THE WHOLE FAMILY',
			'heading' => 'Family court time: buy 5, get 6',
			'text'    => 'Court time for the whole family at Burleigh Heads. Buy 5 hours and we’ll add a 6th on us.',
			'note'    => '[Family terms placeholder: who’s included, booking period, term, cancellations.]',
			'cards'   => array(
				array( 'tag' => 'PEAK', 'title' => 'Family · Peak', 'price' => '$500', 'priceNote' => 'for 6 peak hours (pay for 5)', 'rows' => $padlx_pass_rows( 'Burleigh Heads', 'Court time', 'Peak hours', 'Term', '[Fixed period TBC]' ), 'buttonLabel' => 'Join as a family', 'buttonUrl' => $padlx_join( 'family-peak' ) ),
				array( 'tag' => 'OFF-PEAK', 'title' => 'Family · Off-peak', 'price' => '$400', 'priceNote' => 'for 6 off-peak hours (pay for 5)', 'rows' => $padlx_pass_rows( 'Burleigh Heads', 'Court time', 'Off-peak hours', 'Term', '[Fixed period TBC]' ), 'buttonLabel' => 'Join as a family', 'buttonUrl' => $padlx_join( 'family-off-peak' ) ),
			),
		),
	),
	array(
		'section-faq',
		array(
			'heading' => 'FAQs',
			'lede'    => 'We’ve answered a few highly requested questions.',
			'items'   => array(
				array( 'question' => 'Is PADLX open?', 'answer' => 'Yes! Burleigh Heads is now open, and Arundel opens in December 2026. Book a court on Playtomic, or follow us on Instagram for updates.' ),
				// Answers to come from PadlX: a question with no answer stays hidden on the page.
				array( 'question' => 'What is padel? How is it different from pickleball?', 'answer' => '' ),
				array( 'question' => 'Is PADLX for beginners? Or performance players only?', 'answer' => '' ),
				array( 'question' => 'Are the courts indoor?', 'answer' => '' ),
				array( 'question' => 'Do I need to be a member to play?', 'answer' => '' ),
			),
		),
	),
	array(
		'section-photo-strip',
		array(
			'photos' => array(
				array( 'imageId' => 0, 'imageUrl' => Blocks::photo( 'home-strip-1.jpg' ), 'imageAlt' => '' ),
				array( 'imageId' => 0, 'imageUrl' => Blocks::photo( 'home-strip-2.jpg' ), 'imageAlt' => '' ),
				array( 'imageId' => 0, 'imageUrl' => Blocks::photo( 'home-strip-3.jpg' ), 'imageAlt' => '' ),
				array( 'imageId' => 0, 'imageUrl' => Blocks::photo( 'home-strip-4.jpg' ), 'imageAlt' => '' ),
				array( 'imageId' => 0, 'imageUrl' => Blocks::photo( 'home-strip-5.jpg' ), 'imageAlt' => '' ),
			),
		),
	),
	array(
		'section-newsletter',
		array(
			'heading'     => 'Stay up to date',
			'text'        => 'Be the first to know about opening dates, membership offers, court bookings and more.',
			'listId'      => '',
			'submitLabel' => 'Submit',
			'thanks'      => 'Thanks, you’re on the list. We’ll be in touch with the latest from PADLX.',
			'links'       => array(
				array( 'label' => 'Book now', 'url' => $padlx_playtomic ),
				array( 'label' => 'Follow us on Instagram', 'url' => 'https://www.instagram.com/padlx_aus/' ),
				array( 'label' => 'Join our WhatsApp community', 'url' => $padlx_whatsapp ),
			),
		),
	),
);
