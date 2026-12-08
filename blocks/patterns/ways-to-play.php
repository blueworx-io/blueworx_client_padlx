<?php
/**
 * The Ways to play page as it starts: its sections in order, with the signed-off words and photos.
 *
 * @package BlueWorx_Client_PadlX
 */

use BlueWorx\PadlX\Blocks;

defined( 'ABSPATH' ) || exit;

$padlx_playtomic = 'https://playtomic.com/clubs/padlx-burleigh';
$padlx_whatsapp  = 'https://chat.whatsapp.com/H15Yc88y7Dn94N2h68ICot';
$padlx_ryan      = 'mailto:Ryan.bougie@padlx.com.au';

return array(
	array(
		'section-page-hero',
		array(
			'tag'            => 'PLAY · SOCIALS & LEAGUES',
			'heading'        => 'Ways to play at PADLX',
			'text'           => 'Book a court, join a weekly social or get ready for leagues. Join our WhatsApp group to hear about games and spare spots. Whatever your level, there’s a game for you.',
			'buttonLabel'    => 'Join a social',
			'buttonUrl'      => '#socials',
			'buttonTwoLabel' => 'Book a court',
			'buttonTwoUrl'   => $padlx_playtomic,
			'imageUrl'       => Blocks::photo( 'wtp-hero.jpg' ),
			'imageAlt'       => 'Players on court at PADLX',
		),
	),
	array(
		'section-programme-grid',
		array(
			'heading' => 'Find your game',
			'text'    => 'Play with friends, meet new players or test yourself in a league. Everything books through Playtomic.',
			'cards'   => array(
				array(
					'title'  => 'Court bookings',
					'text'   => 'Book a court at Burleigh Heads. Members and casual players welcome.',
					'detail' => 'Burleigh Heads · Arundel from Dec',
					'links'  => array(
						array( 'label' => 'Book a court', 'url' => $padlx_playtomic ),
						array( 'label' => 'Join our WhatsApp', 'url' => $padlx_whatsapp ),
					),
				),
				array(
					'title'  => 'Join a social',
					'text'   => 'Morning and evening socials with Ryan and the team. Join our WhatsApp for spare spots.',
					'detail' => "Mornings Mon–Fri · \$40\nEvenings Mon–Fri",
					'links'  => array(
						array( 'label' => 'Book on Playtomic', 'url' => $padlx_playtomic ),
						array( 'label' => 'Email Ryan', 'url' => $padlx_ryan ),
					),
				),
				array(
					'title'  => 'Leagues',
					'text'   => 'Competitive leagues for every level, starting February.',
					'detail' => 'From February 2027',
					'links'  => array(
						array( 'label' => 'Register interest', 'url' => 'mailto:info@padlx.com.au?subject=Leagues' ),
					),
				),
				array(
					'title'  => 'Coaching',
					'text'   => 'Want to improve your game? Group classes, private lessons and holiday camps.',
					'detail' => 'All levels · Ages 7+',
					'links'  => array(
						array( 'label' => 'View coaching', 'url' => '/coaching/' ),
					),
				),
			),
		),
	),
	array(
		'section-pathway',
		array(
			'eyebrow'     => 'FIND YOUR LEVEL',
			'heading'     => 'Socials for every level',
			'text'        => 'We use Playtomic levels to match you with the right session and the right players.',
			'steps'       => array(
				array( 'number' => '0–2', 'title' => 'Getting started', 'text' => 'New to padel or still finding your feet. Learn the grip, footwork, the walls and the rules.' ),
				array( 'number' => '2–4', 'title' => 'Building your game', 'text' => 'Play off the glass, own the net and develop the shots and tactics that win points.' ),
				array( 'number' => '4+', 'title' => 'Competing', 'text' => 'Structured match play, competitions and measurable progression for players ready to push.' ),
			),
			'note'        => 'New to padel? Start with Intro to Padel & Levels on Monday or Friday mornings.',
			'buttonLabel' => 'Book a Playtomic session',
			'buttonUrl'   => $padlx_playtomic,
		),
	),
	array(
		'section-feature-split',
		array(
			'anchor'      => 'socials',
			'eyebrow'     => 'EVERY WEEK · BURLEIGH HEADS',
			'heading'     => 'Weekly socials',
			'text'        => 'Meet new players and play with Ryan and the coaching team. Morning sessions are $40, maximum 8 players. Book on Playtomic, or join our WhatsApp group to hear about spare spots.',
			'rows'        => array(
				array( 'label' => 'Mornings', 'value' => 'Mon–Fri 9–10:30am · Intro, Men’s, Women’s & Mixed' ),
				array( 'label' => 'Mon & Wed', 'value' => '6:30–8pm · New to Padel Social (Mon), C Social (Wed)' ),
				array( 'label' => 'Tue & Thu', 'value' => '6–7pm Intro to Padel (Tue) · 6–7:30pm Level B Coaching (Thu)' ),
				array( 'label' => 'Friday', 'value' => '5–6:30pm · Happy Hour Social' ),
			),
			'buttonLabel' => 'Book on Playtomic',
			'buttonUrl'   => $padlx_playtomic,
			'imageUrl'    => Blocks::photo( 'wtp-feature.jpg' ),
			'imageAlt'    => 'Players at a PADLX social',
		),
	),
	array(
		'section-venue-tiles',
		array(
			'heading' => 'Play at both centres',
			'tiles'   => array(
				array( 'tag' => 'NOW OPEN', 'name' => 'Burleigh Heads', 'text' => 'Four premium outdoor courts', 'imageId' => 0, 'imageUrl' => Blocks::photo( 'venue-burleigh.jpg' ), 'imageAlt' => 'The outdoor padel courts at PADLX Burleigh Heads' ),
				array( 'tag' => 'OPENING DECEMBER 2026', 'name' => 'Arundel', 'text' => 'Eight premium indoor courts', 'imageId' => 0, 'imageUrl' => Blocks::photo( 'venue-arundel.jpg' ), 'imageAlt' => 'The indoor padel courts at PADLX Arundel' ),
			),
		),
	),
	array(
		'section-faq',
		array(
			'heading' => 'Ways to play FAQs',
			'lede'    => 'Can’t see your question? Get in touch and we’ll help you find the right session.',
			'items'   => array(
				array( 'question' => 'I’m new to padel. Which social should I join?', 'answer' => 'Start with Intro to Padel & Levels on Monday or Friday mornings. It’s built for beginners, and we’ll help you find your Playtomic level.' ),
				// Answers to come from PadlX: a question with no answer stays hidden on the page.
				array( 'question' => 'How do I book a court or a social?', 'answer' => '' ),
				array( 'question' => 'Do I need my own racquet?', 'answer' => '' ),
				array( 'question' => 'When do leagues start?', 'answer' => '' ),
				array( 'question' => 'What’s your cancellation policy?', 'answer' => '' ),
			),
		),
	),
	array(
		'section-cta-band',
		array(
			'tone'           => 'terracotta',
			'heading'        => 'See you on court',
			'text'           => 'Book a court or join a social on Playtomic. Need a hand? Email Ryan.bougie@padlx.com.au.',
			'buttonLabel'    => 'Email Ryan',
			'buttonUrl'      => $padlx_ryan,
			'buttonTwoLabel' => 'Book on Playtomic',
			'buttonTwoUrl'   => $padlx_playtomic,
		),
	),
	array(
		'section-link-cards',
		array(
			'heading' => 'Want to improve your game?',
			'cards'   => array(
				array( 'tone' => 'olive', 'imageId' => 0, 'imageUrl' => Blocks::photo( 'wtp-link-coaching.jpg' ), 'imageAlt' => '', 'title' => 'Coaching', 'text' => 'Group classes, private lessons and coaching with Ryan and the team.', 'linkLabel' => 'View coaching', 'linkUrl' => '/coaching/' ),
				array( 'tone' => 'navy', 'imageId' => 0, 'imageUrl' => Blocks::photo( 'wtp-link-camps.jpg' ), 'imageAlt' => '', 'title' => 'Holiday Camps', 'text' => 'Kids padel camps during the school holidays.', 'linkLabel' => 'View holiday camps', 'linkUrl' => '/coaching/#holiday-camps' ),
			),
		),
	),
);
