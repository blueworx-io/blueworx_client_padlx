// The Christmas parties, Corporate events and Gift vouchers pages, built from the plugin's locked
// sections. Each must show its sections; the event form must ask the event questions and pass the
// answers on; and a gift voucher request must reach the team, thank the buyer and be kept.

const { test, expect } = require('@playwright/test');
const { wpPhp, readMail } = require('./helpers');

// Makes (or remakes) a published page from one of the plugin's layouts. Returns its address.
function layoutPage(key, slug) {
  return wpPhp(`
    $old = get_page_by_path(${JSON.stringify(slug)});
    if ( $old ) { wp_delete_post( $old->ID, true ); }
    $id = wp_insert_post( array(
      'post_type'    => 'page',
      'post_status'  => 'publish',
      'post_title'   => BlueWorx\\PadlX\\Blocks::layouts()[${JSON.stringify(key)}]['title'],
      'post_name'    => ${JSON.stringify(slug)},
      'post_content' => wp_slash( BlueWorx\\PadlX\\Blocks::layout_content(${JSON.stringify(key)}) ),
    ) );
    echo get_permalink( $id );
  `);
}

function clearEnquiries() {
  wpPhp("delete_option('bwpx_enquiries'); delete_option('bwpx_test_mail');");
}

function readEnquiries() {
  return JSON.parse(wpPhp("echo wp_json_encode( array_values( get_option('bwpx_enquiries', array()) ) );"));
}

// A day a week from now, as the date box takes it.
function nextWeek() {
  return wpPhp("echo wp_date( 'Y-m-d', time() + WEEK_IN_SECONDS );");
}

let christmasUrl;
let corporateUrl;
let vouchersUrl;

test.beforeAll(() => {
  christmasUrl = layoutPage('christmas-parties', 'christmas-parties');
  corporateUrl = layoutPage('corporate-events', 'corporate-events');
  vouchersUrl = layoutPage('gift-vouchers', 'gift-vouchers');
});

test.beforeEach(() => clearEnquiries());
test.afterAll(() => clearEnquiries());

test('the BlueWorx Enhance theme is told to leave its page title off a page of sections, and only that', () => {
  const titleShown = (slug) => wpPhp(`
    $page = get_page_by_path(${JSON.stringify(slug)});
    $GLOBALS['wp_query'] = new WP_Query( array( 'page_id' => $page->ID ) );
    $GLOBALS['wp_the_query'] = $GLOBALS['wp_query'];
    $GLOBALS['wp_query']->the_post();
    echo apply_filters( 'blueworx_page_title_shown', true ) ? 'shown' : 'hidden';
  `);
  wpPhp(`
    if ( ! get_page_by_path('plain-words') ) {
      wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Plain words', 'post_name' => 'plain-words', 'post_content' => '<!-- wp:paragraph --><p>Just words.</p><!-- /wp:paragraph -->' ) );
    }
  `);

  expect(titleShown('christmas-parties')).toBe('hidden');
  expect(titleShown('plain-words')).toBe('shown');
});

test('the Christmas parties page shows every section in olive, with one main heading', async ({ page }) => {
  await page.goto(christmasUrl);

  await expect(page.locator('h1')).toHaveCount(1);
  await expect(page.getByRole('heading', { level: 1, name: 'Christmas parties at PADLX' })).toBeVisible();
  for (const name of ['Party packages', 'Booking your Christmas party', 'Everything in one place', 'Plan your Christmas party', 'Choose your centre', 'Christmas party FAQs', 'Book your Christmas party', 'More ways to play']) {
    await expect(page.getByRole('heading', { name, exact: true })).toBeVisible();
  }
  await expect(page.locator('.padlx-programme-card')).toHaveCount(4);
  // Buttons and cards take the page's olive.
  await expect(page.locator('.padlx-programme-card').first()).toHaveCSS('background-color', 'rgb(100, 112, 66)');
  await expect(page.locator('.padlx-enquiry-form .padlx-button')).toHaveCSS('background-color', 'rgb(100, 112, 66)');
  // The event questions are on the form.
  for (const id of ['#bwpx-enquiry-company', '#bwpx-enquiry-group', '#bwpx-enquiry-date', '#bwpx-enquiry-message']) {
    await expect(page.locator(id)).toBeVisible();
  }
  await expect(page.locator('#bwpx-enquiry-level')).toHaveCount(0);
  await expect(page.getByText('How many people can we bring?')).toBeVisible();
  await expect(page.getByText('Is there a deposit?')).toHaveCount(0);
  await expect(page.locator('a', { hasText: 'Buy a gift voucher' })).toHaveAttribute('href', '/gift-vouchers/');
});

test('the Corporate events page is the same layout in navy', async ({ page }) => {
  await page.goto(corporateUrl);

  await expect(page.getByRole('heading', { level: 1, name: 'Corporate events at PADLX' })).toBeVisible();
  for (const name of ['Event packages', 'Booking your corporate event', 'Built for teams', 'Plan your corporate event', 'Bring your team to PADLX']) {
    await expect(page.getByRole('heading', { name, exact: true })).toBeVisible();
  }
  await expect(page.locator('.padlx-programme-card').first()).toHaveCSS('background-color', 'rgb(31, 47, 80)');
  await expect(page.locator('.padlx-page-hero a', { hasText: 'View packages' })).toHaveAttribute('href', '#packages');
  // No answers yet, so no questions show.
  await expect(page.locator('.padlx-faq details')).toHaveCount(0);
});

test('an event enquiry needs an email, turns away past dates, then passes every answer on', async ({ page }) => {
  await page.goto(christmasUrl);
  await page.waitForTimeout(3500);
  await page.fill('#bwpx-enquiry-name', 'Jordan Rally');
  await page.fill('#bwpx-enquiry-mobile', '0400 777 888');
  await page.fill('#bwpx-enquiry-company', 'Rally Co');
  await page.locator('.padlx-form__chip', { hasText: 'Either' }).click();
  await page.selectOption('#bwpx-enquiry-group', '13–20');
  await page.fill('#bwpx-enquiry-date', '2020-01-01');
  await page.fill('#bwpx-enquiry-message', 'Friday afternoon, drinks after.');
  await page.getByRole('button', { name: 'Send enquiry' }).click();

  await expect(page.locator('#bwpx-enquiry-email-error')).toHaveText('Please enter your email, so we can send you options.');
  await expect(page.locator('#bwpx-enquiry-date-error')).toContainText('That date has passed');
  await expect(page.locator('#bwpx-enquiry-company')).toHaveValue('Rally Co');
  await expect(page.locator('#bwpx-enquiry-message')).toHaveValue('Friday afternoon, drinks after.');
  expect(readEnquiries()).toHaveLength(0);
  expect(readMail()).toHaveLength(0);

  const date = nextWeek();
  await page.waitForTimeout(3500);
  await page.fill('#bwpx-enquiry-email', 'jordan@example.com');
  await page.fill('#bwpx-enquiry-date', date);
  await page.getByRole('button', { name: 'Send enquiry' }).click();

  await expect(page.getByRole('heading', { name: 'Thanks, we’ve got your enquiry' })).toBeVisible();
  const kept = readEnquiries();
  expect(kept).toHaveLength(1);
  expect(kept[0]).toMatchObject({ form: 'Christmas party enquiry', name: 'Jordan Rally', email: 'jordan@example.com', company: 'Rally Co', location: 'Either', group: '13–20', date, message: 'Friday afternoon, drinks after.' });

  const mail = readMail();
  expect(mail).toHaveLength(2);
  expect(mail[0].to).toBe('info@padlx.com.au');
  expect(mail[0].subject).toBe('Christmas party enquiry: Jordan Rally');
  expect(mail[0].message).toContain('Company: Rally Co');
  expect(mail[0].message).toContain('Group size: 13–20');
  expect(mail[0].message).toContain('Preferred date: ');
  expect(mail[0].message).toContain('Tell us about your event: Friday afternoon, drinks after.');
  expect(mail[1].to).toBe('jordan@example.com');
  expect(mail[1].message).not.toContain('Playtomic');
});

test('the Gift vouchers page keeps the voucher, total and button in step with the amount', async ({ page }) => {
  await page.goto(vouchersUrl);

  await expect(page.locator('h1')).toHaveCount(1);
  await expect(page.getByRole('heading', { level: 1, name: 'Give the gift of padel' })).toBeVisible();
  for (const name of ['Send a gift voucher', 'Gifting made simple', 'Gift voucher FAQs', 'Know someone who loves the game?', 'More ways to play']) {
    await expect(page.getByRole('heading', { name, exact: true })).toBeVisible();
  }
  const amount = page.locator('.padlx-gift-voucher__amount');
  await expect(amount).toHaveText('$100');
  await expect(page.getByRole('button', { name: 'Request gift voucher · $100' })).toBeVisible();

  await page.locator('.padlx-form__chip', { hasText: '$150' }).click();
  await expect(amount).toHaveText('$150');
  await page.fill('#bwpx-voucher-custom', '75');
  await expect(amount).toHaveText('$75');
  await expect(page.locator('.padlx-gift-voucher__total strong')).toHaveText('$75');
  await expect(page.locator('input[name="bwpx[amount]"]:checked')).toHaveCount(0);

  // The send date only shows once "On a date" is chosen.
  await expect(page.locator('#bwpx-voucher-send_on')).toBeHidden();
  await page.locator('.padlx-form__chip', { hasText: 'On a date' }).click();
  await expect(page.locator('#bwpx-voucher-send_on')).toBeVisible();
});

test('a gift voucher request is checked, then reaches the team, thanks the buyer and is kept', async ({ page }) => {
  await page.goto(vouchersUrl);
  await page.waitForTimeout(3500);
  await page.fill('#bwpx-voucher-custom', '5');
  await page.fill('#bwpx-voucher-recipient_name', 'Sam');
  await page.fill('#bwpx-voucher-from', 'Alex Smash');
  await page.fill('#bwpx-voucher-email', 'alex@example.com');
  await page.getByRole('button', { name: /Request gift voucher/ }).click();

  await expect(page.locator('.padlx-gift-voucher .padlx-form__notice')).toBeVisible();
  await expect(page.locator('#bwpx-voucher-recipient_email-error')).toBeVisible();
  await expect(page.locator('.padlx-gift-voucher .padlx-form__error', { hasText: 'whole-dollar amount' })).toBeVisible();
  await expect(page.locator('#bwpx-voucher-recipient_name')).toHaveValue('Sam');
  expect(readEnquiries()).toHaveLength(0);
  expect(readMail()).toHaveLength(0);

  const date = nextWeek();
  await page.waitForTimeout(3500);
  await page.fill('#bwpx-voucher-custom', '');
  await page.locator('.padlx-form__chip', { hasText: '$50' }).click();
  await page.fill('#bwpx-voucher-recipient_email', 'sam@example.com');
  await page.fill('#bwpx-voucher-message', 'Happy birthday!');
  await page.locator('.padlx-form__chip', { hasText: 'On a date' }).click();
  await page.fill('#bwpx-voucher-send_on', date);
  await page.getByRole('button', { name: 'Request gift voucher · $50' }).click();

  await expect(page.getByRole('heading', { name: 'Thanks, we’ve got your request' })).toBeVisible();
  const kept = readEnquiries();
  expect(kept).toHaveLength(1);
  expect(kept[0]).toMatchObject({ form: 'Gift voucher request', name: 'Alex Smash', email: 'alex@example.com' });
  expect(kept[0].details).toContain('$50 voucher for Sam <sam@example.com>');
  expect(kept[0].details).toContain('Message: Happy birthday!');

  const mail = readMail();
  expect(mail).toHaveLength(2);
  expect(mail[0].to).toBe('info@padlx.com.au');
  expect(mail[0].subject).toBe('Gift voucher request: $50 from Alex Smash');
  expect(mail[0].message).toContain('Send: On ');
  expect(mail[1].to).toBe('alex@example.com');
  expect(mail[1].message).toContain('$50 PADLX gift voucher request for Sam');
});
