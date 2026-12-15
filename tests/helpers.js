// Helpers for the specs. They talk to the disposable test site through PHP
// (wp-load.php), so nothing here depends on how the database is stored.

const path = require('path');
const { execFileSync } = require('child_process');

const WP_LOAD = path.join(__dirname, '..', '.wp-test', 'wp', 'wp-load.php');

// Runs a bit of PHP inside WordPress and returns what it printed.
function wpPhp(code) {
  return execFileSync('php', ['-r', `require ${JSON.stringify(WP_LOAD)}; ${code}`], { encoding: 'utf8' }).trim();
}

// Publishes the Join and thank-you pages the plugin made, so they take over from the old ones.
// Returns their addresses.
function publishJoinPages() {
  const [join, thanks] = wpPhp(`
    $pages = get_option('bwpx_pages', array());
    foreach ( array('join', 'thanks') as $key ) {
      wp_update_post(array('ID' => $pages[$key], 'post_status' => 'publish'));
      echo get_permalink($pages[$key]) . ' ';
    }
  `).split(' ');
  return { join, thanks };
}

// Emails WordPress tried to send. The test site's mu-plugin catches them instead of sending.
function readMail() {
  return JSON.parse(wpPhp("echo wp_json_encode( array_values( get_option('bwpx_test_mail', array()) ) );"));
}

module.exports = { wpPhp, publishJoinPages, readMail };
