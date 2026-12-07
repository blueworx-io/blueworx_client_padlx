// The membership sign-up page: XPass or Family, peak or off-peak, then on to that pass's checkout.
// Premier shows as coming soon and cannot be chosen. A pass with no checkout link yet asks people
// to email instead of losing them, and the welcome page then greets them for the pass they bought.

const { test, expect } = require('@playwright/test');
const { wpPhp, ensureSignupPage } = require('./helpers');

let signupUrl;
let welcomeUrl;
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
  signupUrl = ensureSignupPage();
  welcomeUrl = wpPhp(`
    $pages = get_option('bwpx_pages', array());
    $id = ! empty($pages['welcome']) ? (int) $pages['welcome'] : 0;
    if ( ! $id || ! get_post($id) ) {
      $id = wp_insert_post(array('post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Welcome', 'post_name' => 'welcome'));
      $pages['welcome'] = $id;
      update_option('bwpx_pages', $pages, false);
    }
    wp_update_post(array('ID' => $id, 'post_status' => 'publish'));
    update_post_meta($id, '_wp_page_template', 'bwpx-founding-welcome');
    echo get_permalink($id);
  `);
  // A page on the test site stands in for SureCart's checkout.
  checkoutUrl = wpPhp("echo home_url('/?fake-checkout=xpass-off-peak');");
});

test.afterAll(() => {
  setCheckout('');
  forgetPerson('robin@example.com');
});

test('the page offers XPass and Family, with Premier coming soon', async ({ page }) => {
  await page.goto(signupUrl);

  await expect(page.getByRole('heading', { level: 1, name: 'Join PADLX' })).toBeVisible();
  await expect(page.getByText('STRICTLY LIMITED')).toHaveCount(0);
  await expect(page.locator('.bwpx-plan--soon')).toContainText('Coming soon');
  await expect(page.locator('input[name="bwpx[membership]"]')).toHaveCount(2);
  await expect(page.locator('#bwpx-membership-xpass')).toBeChecked();
  await expect(page.locator('#bwpx-times-peak')).toBeChecked();
  await expect(page.locator('.bwpx-sumpass--xpass-peak')).toBeVisible();
  await expect(page.locator('.bwpx-sumpass--xpass-peak')).toContainText('$1,000');

  // The summary follows the choice.
  await page.locator('label[for], .bwpx-plan', { hasText: 'Family' }).first().click();
  await page.locator('.bwpx-choice', { hasText: 'Off-peak' }).click();
  await expect(page.locator('.bwpx-sumpass--family-off-peak')).toBeVisible();
  await expect(page.locator('.bwpx-sumpass--xpass-peak')).toBeHidden();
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

test('a sign-up goes on to its checkout, and the welcome page greets them for that pass', async ({ page }) => {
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

  await page.goto(welcomeUrl);
  await expect(page.getByRole('heading', { level: 1, name: 'Welcome to PADLX.' })).toBeVisible();
  await expect(page.getByText('XPASS · OFF-PEAK')).toBeVisible();
  await expect(page.getByText('robin@example.com')).toBeVisible();
  await expect(page.getByText('10% OFF', { exact: true })).toBeVisible();
  await expect(page.getByText('Welcome to the 150')).toHaveCount(0);
  await expect(page.getByText('Three phases')).toHaveCount(0);
  await expect(page.locator('a', { hasText: 'Join on WhatsApp' })).toHaveAttribute('href', 'https://chat.whatsapp.com/HIqvYY8YDAf2bwqwizfzaC');
});
