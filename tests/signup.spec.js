// The Join page: XPass, Family or Corporate, peak or off-peak, then on to that pass's checkout.
// Premier shows as coming soon and cannot be chosen, and the questions wait until a pass is. A pass
// with no checkout link yet asks people to email instead of losing them. After paying they land on
// the thank-you page. The old welcome address leads to the new one, and the old sign-up address is
// the Founding Membership page, shared by invitation.

const { test, expect } = require('@playwright/test');
const { wpPhp, publishJoinPages } = require('./helpers');

let signupUrl;
let thanksUrl;
let checkoutUrl;

function setCheckout(url) {
  wpPhp(`
    $s = get_option('bwpx_settings', array());
    $s['checkout_xpass_off-peak'] = ${JSON.stringify(url)};
    update_option('bwpx_settings', $s);
  `);
}

function forgetPerson(email) {
  wpPhp(`
    require_once ABSPATH . 'wp-admin/includes/user.php';
    $u = get_user_by('email', ${JSON.stringify(email)});
    if ( $u ) { wp_delete_user( $u->ID ); }
  `);
}

function joinOf(email) {
  return wpPhp(`
    $u = get_user_by('email', ${JSON.stringify(email)});
    echo $u ? get_user_meta( $u->ID, 'bwpx_join_choice', true ) . '|' . ( get_user_meta( $u->ID, 'bwpx_founding_date', true ) ? 'founding' : 'not-founding' ) : 'none';
  `);
}

async function fillForm(page, email) {
  await page.fill('#bwpx-first_name', 'Robin');
  await page.fill('#bwpx-last_name', 'Rally');
  await page.fill('#bwpx-email', email);
  await page.fill('#bwpx-mobile', '0400 333 444');
  await page.fill('#bwpx-dob', '14031990');
  await page.fill('#bwpx-street', '1 Court Lane');
  await page.fill('#bwpx-suburb', 'Burleigh Heads');
  await page.selectOption('#bwpx-state', 'QLD');
  await page.fill('#bwpx-postcode', '4220');
  await page.fill('#bwpx-ec_name', 'Sam Rally');
  await page.fill('#bwpx-ec_relationship', 'Partner');
  await page.fill('#bwpx-ec_mobile', '0400 555 666');
  for (const [key, value] of [['venue', 'Burleigh Heads (outdoor)'], ['level', 'Social regular'], ['shot', 'The Lob'], ['tshirt', 'M'], ['drink', 'Coffee']]) {
    await page.locator(`label.bwpx-choice:has(input[name="bwpx[${key}]"][value="${value}"])`).click();
  }
}

test.beforeAll(() => {
  ({ join: signupUrl, thanks: thanksUrl } = publishJoinPages());
  // A page on the test site stands in for SureCart's checkout.
  checkoutUrl = wpPhp("echo home_url('/?fake-checkout=xpass-off-peak');");
});

test.afterAll(() => {
  setCheckout('');
  forgetPerson('robin@example.com');
});

test('the page offers three passes, with Premier coming soon', async ({ page }) => {
  await page.goto(signupUrl);

  await expect(page.locator('.padlx-section h1')).toHaveText('Join PADLX');
  await expect(page.locator('.bwpx-header')).toHaveCount(0);
  await expect(page.locator('.bwpx-plan--soon')).toContainText('Coming soon');
  await expect(page.locator('.bwpx-plan--soon')).not.toContainText('$');
  await expect(page.locator('input[name="bwpx[membership]"]')).toHaveCount(3);
  const words = await page.locator('.bwpx').innerText();
  expect(words).not.toMatch(/founding|arundel opens|once it opens|\[|TBC|placeholder/i);
});

test('the questions wait until a pass is chosen', async ({ page }) => {
  await page.goto(signupUrl);

  const questions = [page.getByRole('heading', { name: 'About you' }), page.getByRole('heading', { name: 'Your game' }), page.getByRole('button', { name: 'Continue to secure checkout' })];
  for (const question of questions) await expect(question).toBeHidden();
  await expect(page.locator('.bwpx-sumnone')).toBeVisible();

  await page.locator('.bwpx-plan', { hasText: 'Corporate' }).click();
  for (const question of questions) await expect(question).toBeVisible();
  await expect(page.locator('.bwpx-sumnone')).toBeHidden();
  await expect(page.locator('.bwpx-sumpass--corporate-peak')).toContainText('$500');

  // The summary follows the choice, and carries the Family terms.
  await page.locator('.bwpx-plan', { hasText: 'Family' }).click();
  await page.locator('.bwpx-choice', { hasText: 'Off-peak' }).click();
  await expect(page.locator('.bwpx-sumpass:visible')).toHaveCount(1);
  await expect(page.locator('.bwpx-sumpass--family-off-peak')).toContainText('Up to 10 people, 4 playing at a time');
  await expect(page.locator('.bwpx-sumpass--family-off-peak')).toContainText('rained out');
});

test('a link from the Home page arrives with that pass chosen', async ({ page }) => {
  await page.goto(`${signupUrl}${signupUrl.includes('?') ? '&' : '?'}membership=family-off-peak`);

  await expect(page.locator('#bwpx-membership-family')).toBeChecked();
  await expect(page.locator('#bwpx-times-off-peak')).toBeChecked();
  await expect(page.locator('.bwpx-sumpass--family-off-peak')).toContainText('$400');
});

test('with no checkout link yet, people are asked to email and nothing is saved', async ({ page }) => {
  setCheckout('');
  forgetPerson('robin@example.com');
  await page.goto(`${signupUrl}${signupUrl.includes('?') ? '&' : '?'}membership=xpass-off-peak`);
  await page.waitForTimeout(3500);
  await fillForm(page, 'robin@example.com');
  await page.getByRole('button', { name: 'Continue to secure checkout' }).click();

  await expect(page.locator('.bwpx-notice')).toContainText("XPass · Off-peak can't be bought online just yet");
  await expect(page.locator('#bwpx-email')).toHaveValue('robin@example.com');
  expect(joinOf('robin@example.com')).toBe('none');
});

test('a sign-up goes on to its checkout, and paying lands on the thank-you page', async ({ page }) => {
  setCheckout(checkoutUrl);
  forgetPerson('robin@example.com');
  await page.goto(`${signupUrl}${signupUrl.includes('?') ? '&' : '?'}membership=xpass-off-peak`);
  await page.waitForTimeout(3500);
  await fillForm(page, 'robin@example.com');
  await page.getByRole('button', { name: 'Continue to secure checkout' }).click();

  await page.waitForURL(/fake-checkout=xpass-off-peak/);
  expect(page.url()).toContain('email=robin%40example.com');
  // Saved as a pass sign-up, not as a founding member.
  expect(joinOf('robin@example.com')).toBe('xpass-off-peak|not-founding');

  // SureCart's own confirmation page passes them on to ours.
  const confirmation = wpPhp(`
    $old = get_page_by_path('order-confirmation-test');
    if ( $old ) { wp_delete_post( $old->ID, true ); }
    echo get_permalink( wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Paid', 'post_name' => 'order-confirmation-test', 'post_content' => '<!-- wp:surecart/order-confirmation /-->' ) ) );
  `);
  await page.goto(confirmation);
  await expect(page.locator('.padlx-section h1')).toHaveText('Thank you');
  await expect(page.locator('meta[name="robots"]')).toHaveAttribute('content', /noindex/);
  expect((await page.locator('.padlx-section').allInnerTexts()).join(' ')).not.toMatch(/mohr|whatsapp|the 150/i);
});

test('the old welcome address leads to the new page, and the Founding Membership page shows on its own', async ({ page }) => {
  // Two stand-ins for the old pages, as on a site that had them before.
  const [oldSignup, oldWelcome] = wpPhp(`
    $pages = get_option('bwpx_pages', array());
    foreach ( array( 'signup' => array( 'founding-membership', 'bwpx-founding-signup' ), 'welcome' => array( 'welcome', 'bwpx-founding-welcome' ) ) as $key => $old ) {
      $pages[$key] = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $old[0], 'post_name' => $old[0] ) );
      update_post_meta( $pages[$key], '_wp_page_template', $old[1] );
      echo get_permalink( $pages[$key] ) . ' ';
    }
    update_option('bwpx_pages', $pages, false);
  `).split(' ');
  const onlyDraft = (status) => wpPhp(`$pages = get_option('bwpx_pages'); wp_update_post( array( 'ID' => $pages['join'], 'post_status' => '${status}' ) );`);

  try {
    // The Founding Membership page is shared again, so it stays where it is even with Join PADLX published.
    await page.goto(oldSignup);
    expect(page.url()).toBe(oldSignup);
    await expect(page.locator('.bwpx-intro__title')).toHaveText('You reserved it. Now make it yours.');
    await expect(page.locator('#bwpx-membership-xpass')).toHaveCount(0);

    // A founding sign-up is saved as a founding member and goes on to the Founding Membership checkout.
    forgetPerson('robin@example.com');
    await page.waitForTimeout(3500);
    await fillForm(page, 'robin@example.com');
    await page.locator('label.bwpx-plan:has(#bwpx-plan-monthly)').click();
    await page.getByRole('button', { name: 'Continue to secure checkout' }).click();
    await page.waitForURL(/34d4564f-0f72-4df8-a816-ced2be4a4fb4/);
    expect(page.url()).toContain('email=robin%40example.com');
    expect(joinOf('robin@example.com')).toBe('|founding');
    forgetPerson('robin@example.com');

    await page.goto(oldWelcome);
    await expect(page.locator('.padlx-section h1')).toHaveText('Thank you');

    // With the new page in draft, the old one is still in use.
    onlyDraft('draft');
    await page.goto(oldSignup);
    await expect(page.locator('.bwpx-header')).toBeVisible();
  } finally {
    onlyDraft('publish');
    wpPhp(`
      $pages = get_option('bwpx_pages');
      foreach ( array( 'signup', 'welcome' ) as $key ) { wp_delete_post( $pages[$key], true ); unset( $pages[$key] ); }
      update_option('bwpx_pages', $pages, false);
    `);
  }
});
