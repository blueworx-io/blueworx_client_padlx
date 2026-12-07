<?php
/**
 * The Gift vouchers page as it starts, with the signed-off words. Vouchers are requested through the
 * form and paid for once the team gets in touch. Words in [brackets] are still to come from PadlX.
 *
 * @package BlueWorx_Client_PadlX
 */

use BlueWorx\PadlX\Blocks;

defined( 'ABSPATH' ) || exit;

$padlx_buy = '#voucher';

return array(
	array(
		'section-page-hero',
		array(
			'accent'      => 'charcoal',
			'tag'         => 'GIFT VOUCHERS',
			'heading'     => 'Give the gift of padel',
			'text'        => 'PADLX gift vouchers for court time, coaching, food and drinks. Delivered by email, ready to use at either centre. [Placeholder copy]',
			'buttonLabel' => 'Buy a voucher',
			'buttonUrl'   => $padlx_buy,
			'imageUrl'    => Blocks::photo( 'vouchers-hero.jpg' ),
			'imageAlt'    => 'The PADLX pro shop, with racquets on the wall',
		),
	),
	array(
		'section-gift-voucher',
		array(
			'anchor'        => 'voucher',
			'cardLabel'     => 'GIFT VOUCHER',
			'cardText'      => 'For the love of the game.',
			'note'          => 'Delivered by email. Redeemable at both centres on [court hire, coaching, food & drinks and the pro shop].',
			'heading'       => 'Send a gift voucher',
			'amounts'       => array( '50', '100', '150', '200' ),
			'defaultAmount' => '100',
			'submitLabel'   => 'Request gift voucher',
			'finePrint'     => '[Voucher terms placeholder: validity, refunds.]',
			'formName'      => 'Gift voucher request',
			'thanksHeading' => 'Thanks, we’ve got your request',
			'thanksText'    => 'We’ll be in touch shortly to take payment, then we’ll email the voucher. We’ve sent you a copy of your request.',
		),
	),
	array(
		'section-pathway',
		array(
			'eyebrow'     => 'HOW IT WORKS',
			'heading'     => 'Gifting made simple',
			'text'        => 'Three steps and your voucher is on its way.',
			'steps'       => array(
				array( 'number' => '01', 'title' => 'Choose an amount', 'text' => 'Pick a set amount or enter your own.' ),
				array( 'number' => '02', 'title' => 'Personalise it', 'text' => 'Add their name, your name and a message.' ),
				array( 'number' => '03', 'title' => 'We email it', 'text' => 'Send it straight away or on a date you choose.' ),
			),
			'note'        => '[Placeholder: vouchers are valid for X months. Full terms to come.]',
			'buttonLabel' => 'Buy a voucher',
			'buttonUrl'   => $padlx_buy,
		),
	),
	array(
		'section-faq',
		array(
			'heading' => 'Gift voucher FAQs',
			'lede'    => 'Can’t see your question? Get in touch and we’ll help.',
			'items'   => array(
				array( 'question' => 'What can the voucher be used for?', 'answer' => 'Court hire, the pro shop and more.' ),
				// Answers to come from PadlX: a question with no answer stays hidden on the page.
				array( 'question' => 'How long is a voucher valid?', 'answer' => '' ),
				array( 'question' => 'Can it be used at both centres?', 'answer' => '' ),
				array( 'question' => 'Can I use it for a membership?', 'answer' => '' ),
				array( 'question' => 'What if it gets lost?', 'answer' => '' ),
			),
		),
	),
	array(
		'section-cta-band',
		array(
			'tone'        => 'charcoal',
			'heading'     => 'Know someone who loves the game?',
			'text'        => 'Send a PADLX gift voucher in minutes, straight to their inbox. [Placeholder copy]',
			'buttonLabel' => 'Buy a voucher',
			'buttonUrl'   => $padlx_buy,
		),
	),
	array(
		'section-link-cards',
		array(
			'heading' => 'More ways to play',
			'cards'   => array(
				array( 'tone' => 'terracotta', 'imageId' => 0, 'imageUrl' => Blocks::photo( 'link-coaching.jpg' ), 'imageAlt' => '', 'title' => 'Coaching', 'text' => 'Group classes, private lessons and holiday camps with Ryan and the coaching team.', 'linkLabel' => 'View coaching', 'linkUrl' => '/coaching/' ),
				array( 'tone' => 'charcoal', 'imageId' => 0, 'imageUrl' => Blocks::photo( 'link-christmas.jpg' ), 'imageAlt' => '', 'title' => 'Christmas Parties', 'text' => 'Celebrate the season on court, with food and drinks after.', 'linkLabel' => 'View Christmas parties', 'linkUrl' => '/christmas-parties/' ),
			),
		),
	),
);
