// The Home page, built from the plugin's locked sections. It must show every section with one main
// heading, and the newsletter sign-up must reach Klaviyo, or the team by email when Klaviyo cannot take it.

const { test, expect } = require('@playwright/test');
const { wpPhp, readMail } = require('./helpers');

// Makes (or remakes) a published Home page, optionally naming a Klaviyo list. Returns its address.
function homePage(listId) {
  return wpPhp(`
    $old = get_page_by_path('home-test');
    if ( $old ) { wp_delete_post( $old->ID, true ); }
    $content = BlueWorx\\PadlX\\Blocks::layout_content('home');
    $content = str_replace( '"listId":""', '"listId":${JSON.stringify(listId)}', $content );
    $id = wp_insert_post( array(
      'post_type'    => 'page',
      'post_status'  => 'publish',
      'post_title'   => 'Home',
      'post_name'    => 'home-test',
      'post_content' => wp_slash( $content ),
    ) );
    echo get_permalink( $id );
  `);
}

function reset() {
  wpPhp("delete_option('bwpx_test_mail'); delete_option('bwpx_test_klaviyo'); delete_option('bwpx_test_klaviyo_calls');");
}

function klaviyoCalls() {
  return JSON.parse(wpPhp("echo wp_json_encode( array_values( get_option('bwpx_test_klaviyo_calls', array()) ) );"));
}

async function signUp(page, url, name, email) {
  await page.goto(url);
  // The form refuses anything sent faster than a person could fill it in.
  await page.waitForTimeout(3500);
  await page.getByPlaceholder('First Name').fill(name);
  await page.getByPlaceholder('Enter email address').fill(email);
  await page.getByRole('button', { name: 'Submit' }).click();
}

test.beforeEach(() => reset());
test.afterAll(() => reset());

test('the Home page shows every section, with one main heading', async ({ page }) => {
  await page.goto(homePage(''));

  await expect(page.locator('h1')).toHaveCount(1);
  await expect(page.getByRole('heading', { level: 1, name: 'For the love of the game.' })).toBeVisible();
  for (const name of ['The home of padel on the Gold Coast', 'What you can expect', 'Locations', 'Ways to play', 'Premier Membership', 'XPass: buy 10, get 12', 'Family court time: buy 5, get 6', 'FAQs', 'Stay up to date']) {
    await expect(page.getByRole('heading', { name, exact: true })).toBeVisible();
  }
  await expect(page.locator('.padlx-benefit-card')).toHaveCount(4);
  await expect(page.locator('.padlx-location')).toHaveCount(3);
  // Only centres with details turn over; "To be announced" has none.
  await expect(page.locator('.padlx-location--turns')).toHaveCount(2);
  await expect(page.locator('.padlx-pass-card')).toHaveCount(4);
  await expect(page.locator('.padlx-photo-strip__photo')).toHaveCount(5);
  await expect(page.getByText('Coming soon')).toBeVisible();
  // A question PadlX has not answered yet stays off the page.
  await expect(page.getByText('Are the courts indoor?')).toHaveCount(0);
  // Every photo the layout ships with is really there. Scroll first, as most load only when near.
  for (let y = 0; y < 12000; y += 600) {
    await page.evaluate((v) => window.scrollTo(0, v), y);
    await page.waitForTimeout(100);
  }
  await page.waitForLoadState('networkidle');
  const broken = await page.$$eval('section img', (imgs) => imgs.filter((i) => !i.complete || i.naturalWidth === 0).map((i) => i.src));
  expect(broken).toEqual([]);
});

test('a sign-up goes to the Klaviyo list named on the page', async ({ page }) => {
  wpPhp("update_option('bwpx_test_klaviyo', 1);");
  await signUp(page, homePage('AbC123'), 'Jordan', 'jordan@example.com');

  await expect(page.getByText('Thanks, you’re on the list.')).toBeVisible();
  const calls = klaviyoCalls();
  expect(calls).toHaveLength(1);
  expect(calls[0]).toMatchObject({ email: 'jordan@example.com', list: 'AbC123', args: { profile: { first_name: 'Jordan' }, source: 'padlx-newsletter' } });
  expect(readMail()).toHaveLength(0);
});

test('with no Klaviyo list, a sign-up is emailed to the team instead', async ({ page }) => {
  await signUp(page, homePage(''), 'Sam', 'sam@example.com');

  await expect(page.getByText('Thanks, you’re on the list.')).toBeVisible();
  const mail = readMail();
  expect(mail).toHaveLength(1);
  expect(mail[0].subject).toBe('Newsletter sign-up: sam@example.com');
  expect(mail[0].message).toContain('Sam');
});

test('a bad email comes back with a message and sends nothing', async ({ page }) => {
  wpPhp("update_option('bwpx_test_klaviyo', 1);");
  await signUp(page, homePage('AbC123'), 'Lee', 'not-an-email');

  await expect(page.locator('#bwpx-newsletter-email-error')).toHaveText('Please enter a valid email address.');
  await expect(page.getByPlaceholder('Enter email address')).toHaveValue('not-an-email');
  expect(klaviyoCalls()).toHaveLength(0);
  expect(readMail()).toHaveLength(0);
});
