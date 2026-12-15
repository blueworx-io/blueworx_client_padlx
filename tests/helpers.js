// Helpers for the specs. They talk to the disposable test site through PHP
// (wp-load.php), so nothing here depends on how the database is stored.

const path = require('path');
const { execFileSync } = require('child_process');

const WP_LOAD = path.join(__dirname, '..', '.wp-test', 'wp', 'wp-load.php');

// Runs a bit of PHP inside WordPress and returns what it printed.
function wpPhp(code) {
  return execFileSync('php', ['-r', `require ${JSON.stringify(WP_LOAD)}; ${code}`], { encoding: 'utf8' }).trim();
}

// Sets how many founding spots are left: a number, or null for "SureCart is not limiting them".
function setSpots(spots) {
  wpPhp(spots === null ? "delete_option('bwpx_test_spots');" : `update_option('bwpx_test_spots', ${Number(spots)});`);
}

// Founding sales are open until 2099 unless a test says they have closed.
function setClosed(closed) {
  wpPhp(`update_option('bwpx_test_closed', ${closed ? 1 : 0});`);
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

function clearWaitlist() {
  wpPhp("delete_option('bwpx_waitlist'); delete_option('bwpx_test_mail');");
}

// The waitlist as saved: an object keyed by email.
function readWaitlist() {
  return JSON.parse(wpPhp("echo wp_json_encode( (object) get_option('bwpx_waitlist', array()) );"));
}

// Emails WordPress tried to send. The test site's mu-plugin catches them instead of sending.
function readMail() {
  return JSON.parse(wpPhp("echo wp_json_encode( array_values( get_option('bwpx_test_mail', array()) ) );"));
}

module.exports = { wpPhp, setSpots, setClosed, publishJoinPages, clearWaitlist, readWaitlist, readMail };
