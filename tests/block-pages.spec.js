// Pages built from WordPress's own blocks that carry the PadlX design classes. They must get the
// design, keep the groups free of WordPress's extra inner box, and never ask Google for a font.

const { test, expect } = require('@playwright/test');
const { wpPhp } = require('./helpers');

const CONTENT = `
<!-- wp:group {"className":"padlx-section padlx-benefit-cards","align":"full"} -->
<div class="wp-block-group alignfull padlx-section padlx-benefit-cards"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Built from blocks</h1>
<!-- /wp:heading --><!-- wp:paragraph -->
<p>Hello</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->`;

function blockPage() {
  return wpPhp(`
    $old = get_page_by_path('block-page-test');
    if ( $old ) { wp_delete_post( $old->ID, true ); }
    $id = wp_insert_post( array(
      'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Block page', 'post_name' => 'block-page-test',
      'post_content' => wp_slash( ${JSON.stringify(CONTENT).replace(/\$/g, '\\$')} ),
    ) );
    echo get_permalink( $id );
  `);
}

test('a page built from blocks gets the design and its own fonts', async ({ page }) => {
  const google = [];
  page.on('request', (r) => {
    if (/fonts\.(googleapis|gstatic)\.com/.test(r.url())) google.push(r.url());
  });
  await page.goto(blockPage());

  const section = page.locator('.padlx-section');
  await expect(section).toBeVisible();
  await expect(page.locator('#padlx-pages-css')).toHaveCount(1);
  await expect(section.locator('.wp-block-group__inner-container')).toHaveCount(0);
  await expect(section.locator('p')).toHaveCSS('margin-bottom', '0px');
  expect(await page.evaluate(() => document.fonts.load('16px Rubik').then((f) => f.length))).toBeGreaterThan(0);
  expect(await page.evaluate(() => document.fonts.load('italic 16px "Exo 2"').then((f) => f.length))).toBeGreaterThan(0);
  expect(google).toEqual([]);
});

test('a blocked email is refused by SureForms forms', () => {
  const answer = (email) => wpPhp(`
    $key   = BlueWorx\\PadlX\\OPTION;
    $saved = get_option( $key, array() );
    update_option( $key, array_merge( (array) $saved, array( 'blocked_emails' => '@junk.example' ) ) );
    $refused = apply_filters( 'srfm_additional_restriction_check', false, 1, array( 'srfm-email-abc-lbl-x-email' => '${email}' ) );
    update_option( $key, $saved );
    echo $refused ? 'refused' : 'let in';
  `);
  expect(answer('bot@junk.example')).toBe('refused');
  expect(answer('person@example.com')).toBe('let in');
});

test('a thank-you email is skipped when no email was given', () => {
  const sends = (email) => wpPhp(`
    $id = wp_insert_post( array( 'post_type' => 'post', 'post_status' => 'draft', 'post_title' => 'Form stand-in' ) );
    update_post_meta( $id, '_srfm_email_notification', array( array( 'id' => 1, 'email_to' => 'team@example.com' ), array( 'id' => 2, 'email_to' => '{form:email}' ) ) );
    $data = array( 'srfm-email-abc-lbl-x-email' => '${email}' );
    echo ( apply_filters( 'srfm_should_send_email', true, 1, $id, $data ) ? 'team ' : '' ) . ( apply_filters( 'srfm_should_send_email', true, 2, $id, $data ) ? 'person' : '' );
    wp_delete_post( $id, true );
  `);
  expect(sends('')).toBe('team');
  expect(sends('person@example.com')).toBe('team person');
});
