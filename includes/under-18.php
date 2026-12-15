<?php
/**
 * Under-18 pop-up on the sign-up form.
 */

namespace BlueWorx\PadlX\Documents;

use function BlueWorx\PadlX\is_signup_page;
use const BlueWorx\PadlX\URL;
use const BlueWorx\PadlX\VERSION;

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! is_signup_page() ) {
			return;
		}
		wp_enqueue_style( 'padlx-sf', URL . 'assets/css/membership-documents.css', array(), VERSION );
		wp_enqueue_script( 'padlx-sf-under-18', URL . 'assets/js/under-18.js', array(), VERSION, true );
		wp_localize_script( 'padlx-sf-under-18', 'padlxUnder18', array( 'text' => settings()['under_18_text'] ) );
	},
	30
);
