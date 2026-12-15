// Runs once before the suite. Writes a small test-only mu-plugin into the
// disposable test site, which lives in .wp-test/ and so is never part of the plugin.
//
// It lets a test choose how many founding spots are left, keeps founding sales
// open (they close by date in real life), and catches emails instead of sending them.

const fs = require('fs');
const path = require('path');

const WP_CONTENT = path.join(__dirname, '..', '.wp-test', 'wp', 'wp-content');

const MU_PLUGIN = `<?php
/**
 * Plugin Name: PadlX test harness helpers
 * Description: Written by tests/global-setup.js into the disposable test site only. Never shipped.
 */

// Keep every email the plugin sends, and send none.
add_filter( 'pre_wp_mail', function ( $pre, $atts ) {
	$mail   = get_option( 'bwpx_test_mail', array() );
	$mail[] = array( 'to' => $atts['to'], 'subject' => $atts['subject'], 'message' => $atts['message'] );
	update_option( 'bwpx_test_mail', $mail, false );
	return true;
}, 10, 2 );

// A stand-in for the BlueWorx theme's Klaviyo connection, when the test switches it on.
// Keeps each sign-up it is handed instead of sending it.
if ( get_option( 'bwpx_test_klaviyo' ) && ! function_exists( 'blueworx_klaviyo_subscribe' ) ) {
	function blueworx_klaviyo_subscribe( $email, $list_id, $args = array() ) {
		$kept   = get_option( 'bwpx_test_klaviyo_calls', array() );
		$kept[] = array( 'email' => $email, 'list' => $list_id, 'args' => $args );
		update_option( 'bwpx_test_klaviyo_calls', $kept, false );
		return true;
	}
}
`;

module.exports = async () => {
  if (!fs.existsSync(WP_CONTENT)) {
    throw new Error('No test site found in .wp-test. Run `npm run wp:up` first.');
  }
  const dir = path.join(WP_CONTENT, 'mu-plugins');
  fs.mkdirSync(dir, { recursive: true });
  fs.writeFileSync(path.join(dir, 'padlx-test-harness.php'), MU_PLUGIN);
};
