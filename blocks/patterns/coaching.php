<?php
/**
 * The Coaching page as it starts: its sections in order, with the signed-off words and photos.
 *
 * @package BlueWorx_Client_PadlX
 */

use BlueWorx\PadlX\Blocks;

defined( 'ABSPATH' ) || exit;

$padlx_playtomic = 'https://playtomic.com/clubs/padlx-burleigh';
$padlx_ryan      = 'mailto:Ryan.bougie@padlx.com.au';
$padlx_links     = array(
	array( 'label' => 'Book on Playtomic', 'url' => $padlx_playtomic ),
	array( 'label' => 'Register interest', 'url' => '#register' ),
);
$padlx_steps     = array(
	array( 'number' => '0–2', 'title' => 'Getting started', 'text' => 'New to padel or still finding your feet. Learn the grip, footwork, the walls and the rules.' ),
	array( 'number' => '2–4', 'title' => 'Building your game', 'text' => 'Play off the glass, own the net and develop the shots and tactics that win points.' ),
	array( 'number' => '4+', 'title' => 'Competing', 'text' => 'Structured match play, competitions and measurable progression for players ready to push.' ),
);
$padlx_venues    = array(
	array( 'tag' => 'NOW OPEN', 'name' => 'Burleigh Heads', 'text' => 'Four premium outdoor courts', 'imageId' => 0, 'imageUrl' => Blocks::photo( 'venue-burleigh.jpg' ), 'imageAlt' => 'The outdoor padel courts at PADLX Burleigh Heads' ),
	array( 'tag' => 'OPENING DECEMBER 2026', 'name' => 'Arundel', 'text' => 'Eight premium indoor courts', 'imageId' => 0, 'imageUrl' => Blocks::photo( 'venue-arundel.jpg' ), 'imageAlt' => 'The indoor padel courts at PADLX Arundel' ),
);

return array(
	array(
		'section-page-hero',
		array(
			'tag'            => 'PLAY · COACHING',
			'heading'        => 'Coaching at PADLX',
			'text'           => 'Coaching for every level, from your very first rally to tournament-ready.',
			'buttonLabel'    => 'Register interest',
			'buttonUrl'      => '#register',
			'buttonTwoLabel' => 'Book on Playtomic',
			'buttonTwoUrl'   => $padlx_playtomic,
			'imageUrl'       => Blocks::photo( 'coaching-hero.jpg' ),
			'imageAlt'       => 'A coach running a padel lesson at PADLX',
		),
	),
	array(
		'section-programme-grid',
		array(
			'heading' => 'Coaching for every level',
			'text'    => 'Choose the format that suits you, then progress through the levels as your game develops. Every session is run by our PADLX coaching team.',
			'cards'   => array(
				array( 'title' => 'Private', 'text' => 'One-on-one coaching built around your game.', 'detail' => '60 mins · $150 with Ryan', 'links' => $padlx_links ),
				array( 'title' => 'Adult Group', 'text' => 'Men’s, women’s and mixed coaching & socials with Ryan, plus new evening sessions from beginner to Level B.', 'detail' => "Mornings Mon–Fri · \$40\nEvenings from 7 Dec", 'links' => $padlx_links ),
				array( 'title' => 'After School Program', 'text' => 'Weekly junior coaching, ages 7–15.', 'detail' => 'Ages 7–15', 'links' => $padlx_links ),
				array( 'title' => 'Holiday Camps', 'text' => 'Kids padel camps during the school holidays.', 'detail' => '7–9 & 14–16 Dec · $199', 'links' => $padlx_links ),
			),
		),
	),
	array(
		'section-pathway',
		array(
			'eyebrow'     => 'FIND YOUR LEVEL',
			'heading'     => 'Coaching that grows with your game',
			'text'        => 'We use Playtomic levels to match you with the right session and the right players.',
			'steps'       => $padlx_steps,
			'note'        => 'No level? No worries. Book in a Playtomic session and we’ll help you find where you fit.',
			'buttonLabel' => 'Book a Playtomic session',
			'buttonUrl'   => $padlx_playtomic,
		),
	),
	array(
		'section-feature-split',
		array(
			'anchor'      => 'holiday-camps',
			'eyebrow'     => 'SCHOOL HOLIDAYS · AGES 8–12',
			'heading'     => 'Kids Padel Camps',
			'text'        => 'Fun. Fitness. Entertainment. Three mornings of padel with our coaches, a maximum of six players per coach, and a PADLX gift pack for every player. Only 12 spots per camp.',
			'rows'        => array(
				array( 'label' => 'Week 1', 'value' => '7–9 December · 9am–12pm' ),
				array( 'label' => 'Week 2', 'value' => '14–16 December · 9am–12pm' ),
				array( 'label' => 'Group size', 'value' => 'Max 6 players per coach' ),
				array( 'label' => 'Price', 'value' => '$199 per player, gift pack included' ),
			),
			'buttonLabel' => 'Book a spot',
			'buttonUrl'   => 'mailto:info@padlx.com.au?subject=Kids%20Padel%20Camps',
			'imageUrl'    => Blocks::photo( 'coaching-camps.jpg' ),
			'imageAlt'    => 'Kids playing padel at a PADLX holiday camp',
		),
	),
	array(
		'section-enquiry-form',
		array(
			'anchor'            => 'register',
			'eyebrow'           => 'REGISTER INTEREST',
			'heading'           => 'Tell us about your game',
			'text'              => 'Fill in your details and Ryan, our Head of Coaching, will be in touch to find the right session for you.',
			'formName'          => 'Coaching enquiry',
			'sendTo'            => 'Ryan.bougie@padlx.com.au',
			'replyName'         => 'Ryan, our Head of Coaching',
			'locationLabel'     => 'Preferred location',
			'locations'         => array( 'Burleigh Heads', 'Arundel' ),
			'levelLabel'        => 'Player level',
			'levels'            => array( 'Playtomic 0–2', 'Playtomic 2–4', 'Playtomic 4+', 'No level, no worries: book in a Playtomic session' ),
			'levelHelp'         => 'Playtomic 0–2 • Playtomic 2–4 • Playtomic 4+ • No level, no worries: book in a Playtomic session',
			'choiceLabel'       => 'Coaching',
			'choices'           => array(
				array( 'title' => 'Private', 'hint' => 'One-on-one' ),
				array( 'title' => 'Adult Group', 'hint' => 'Small groups' ),
				array( 'title' => 'After School Program', 'hint' => 'Ages 7–15' ),
				array( 'title' => 'Holiday Camps', 'hint' => 'School holidays' ),
			),
			'submitLabel'       => 'Register interest',
			'finePrint'         => 'We’ll only use your details to get in touch about coaching.',
			'thanksHeading'     => 'Thanks, we’ve got your details',
			'thanksText'        => 'Ryan, our Head of Coaching, will be in touch within 24 hours to find the right session for you. We’ve also sent a confirmation to your email.',
			'thanksNote'        => 'Keen to get on court sooner? Book a Playtomic session and we’ll help you find your level.',
			'thanksButtonLabel' => 'Book on Playtomic',
			'thanksButtonUrl'   => $padlx_playtomic,
		),
	),
	array(
		'section-coaches',
		array(
			'heading'     => 'Meet the coach',
			'buttonLabel' => 'Enquire with Ryan',
			'buttonUrl'   => $padlx_ryan,
			'coaches'     => array(
				array(
					'name'     => 'Ryan Bougie',
					'role'     => 'HEAD COACH · BURLEIGH HEADS & ARUNDEL',
					'quote'    => '“Padel the game for life.”',
					'imageId'  => 0,
					'imageUrl' => Blocks::photo( 'coach-ryan.png' ),
					'imageAlt' => 'Ryan Bougie, PADLX Head Coach',
					'facts'    => array(
						array( 'label' => 'On court', 'value' => 'Right side' ),
						array( 'label' => 'Signature shot', 'value' => 'The Bajada' ),
						array( 'label' => 'Find me', 'value' => 'On Court!' ),
					),
				),
			),
		),
	),
	array(
		'section-venue-tiles',
		array(
			'heading' => 'Coaching at both centres',
			'tiles'   => $padlx_venues,
		),
	),
	array(
		'section-faq',
		array(
			'heading' => 'Coaching FAQs',
			'lede'    => 'Can’t see your question? Get in touch and we’ll help you find the right session.',
			'items'   => array(
				array( 'question' => 'I’ve never played padel. Where do I start?', 'answer' => 'Choose “No level, no worries” on the form and book in a Playtomic session. Our coaches will help you find the right starting point.' ),
				// Answers to come from PadlX: a question with no answer stays hidden on the page.
				array( 'question' => 'How do I know which level to book?', 'answer' => '' ),
				array( 'question' => 'Do I need my own racquet?', 'answer' => '' ),
				array( 'question' => 'Do members get discounted coaching?', 'answer' => '' ),
				array( 'question' => 'What’s your cancellation policy?', 'answer' => '' ),
			),
		),
	),
	array(
		'section-cta-band',
		array(
			'tone'           => 'terracotta',
			'heading'        => 'Ready to level up?',
			'text'           => 'Book a lesson, join a group or tell us about your game and we’ll match you with the right coach.',
			'buttonLabel'    => 'Register interest',
			'buttonUrl'      => '#register',
			'buttonTwoLabel' => 'Book on Playtomic',
			'buttonTwoUrl'   => $padlx_playtomic,
		),
	),
	array(
		'section-link-cards',
		array(
			'heading' => 'More ways to play',
			'cards'   => array(
				array( 'tone' => 'olive', 'imageId' => 0, 'imageUrl' => Blocks::photo( 'link-socials.jpg' ), 'imageAlt' => '', 'title' => 'Socials', 'text' => 'Weekly social sessions for every level, including beginner-friendly options.', 'linkLabel' => 'Join a social', 'linkUrl' => '/ways-to-play/' ),
				array( 'tone' => 'navy', 'imageId' => 0, 'imageUrl' => Blocks::photo( 'link-leagues.jpg' ), 'imageAlt' => '', 'title' => 'Leagues', 'text' => 'Competitive leagues for every level, starting February.', 'linkLabel' => 'Register interest', 'linkUrl' => 'mailto:info@padlx.com.au?subject=Leagues' ),
			),
		),
	),
);
