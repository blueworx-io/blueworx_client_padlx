// The Coaching and Ways to play pages, built from the plugin's locked sections.
// A page made from each layout must show its sections, and the coaching form must
// reach the coach, thank the person and keep a copy.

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

let coachingUrl;
let waysUrl;

test.beforeAll(() => {
  coachingUrl = layoutPage('coaching', 'coaching');
  waysUrl = layoutPage('ways-to-play', 'ways-to-play');
});

test.beforeEach(() => {
  clearEnquiries();
});

test.afterAll(() => {
  clearEnquiries();
});

test('the Coaching page shows every section, with one main heading', async ({ page }) => {
  await page.goto(coachingUrl);

  await expect(page.locator('h1')).toHaveCount(1);
  await expect(page.getByRole('heading', { level: 1, name: 'Coaching at PADLX' })).toBeVisible();
  for (const name of ['Coaching for every level', 'Coaching that grows with your game', 'Kids Padel Camps', 'Tell us about your game', 'Meet the coach', 'Coaching at both centres', 'Coaching FAQs', 'Ready to level up?', 'More ways to play']) {
    await expect(page.getByRole('heading', { name, exact: true })).toBeVisible();
  }
  await expect(page.locator('form.padlx-form')).toBeVisible();
  // A question PadlX has not answered yet stays off the page.
  await expect(page.getByText('I’ve never played padel. Where do I start?')).toBeVisible();
  await expect(page.getByText('Do I need my own racquet?')).toHaveCount(0);
});

test('the Ways to play page shows every section, with one main heading', async ({ page }) => {
  await page.goto(waysUrl);

  await expect(page.locator('h1')).toHaveCount(1);
  await expect(page.getByRole('heading', { level: 1, name: 'Ways to play at PADLX' })).toBeVisible();
  for (const name of ['Find your game', 'Socials for every level', 'Weekly socials', 'Play at both centres', 'Ways to play FAQs', 'See you on court', 'Want to improve your game?']) {
    await expect(page.getByRole('heading', { name, exact: true })).toBeVisible();
  }
  await expect(page.locator('form.padlx-form')).toHaveCount(0);
});

test('a coaching enquiry reaches the coach, thanks the person and is kept', async ({ page }) => {
  await page.goto(coachingUrl);
  // The form refuses anything sent faster than a person could fill it in.
  await page.waitForTimeout(3500);
  await page.fill('#bwpx-enquiry-name', 'Casey Court');
  await page.fill('#bwpx-enquiry-mobile', '0400 111 222');
  await page.fill('#bwpx-enquiry-email', 'casey@example.com');
  await page.locator('.padlx-form__chip', { hasText: 'Arundel' }).click();
  await page.selectOption('#bwpx-enquiry-level', 'Playtomic 2–4');
  await page.locator('.padlx-form__choice', { hasText: 'Private' }).click();
  await page.getByRole('button', { name: 'Register interest' }).click();

  await expect(page.getByRole('heading', { name: 'Thanks, we’ve got your details' })).toBeVisible();
  await expect(page.locator('form.padlx-form')).toHaveCount(0);

  const kept = readEnquiries();
  expect(kept).toHaveLength(1);
  expect(kept[0]).toMatchObject({ name: 'Casey Court', mobile: '0400 111 222', email: 'casey@example.com', location: 'Arundel', level: 'Playtomic 2–4', choice: 'Private' });

  const mail = readMail();
  expect(mail).toHaveLength(2);
  expect(mail[0].to).toBe('Ryan.bougie@padlx.com.au');
  expect(mail[0].subject).toBe('Coaching enquiry: Casey Court');
  expect(mail[0].message).toContain('0400 111 222');
  expect(mail[1].to).toBe('casey@example.com');
});

test('a form with missing answers comes back with messages and sends nothing', async ({ page }) => {
  await page.goto(coachingUrl);
  await page.waitForTimeout(3500);
  await page.fill('#bwpx-enquiry-mobile', '12');
  await page.fill('#bwpx-enquiry-email', 'not-an-email');
  await page.getByRole('button', { name: 'Register interest' }).click();

  await expect(page.locator('#bwpx-enquiry-name-error')).toHaveText('Please tell us your name.');
  await expect(page.locator('#bwpx-enquiry-mobile-error')).toBeVisible();
  await expect(page.locator('#bwpx-enquiry-email-error')).toBeVisible();
  await expect(page.locator('#bwpx-enquiry-email')).toHaveValue('not-an-email');
  expect(readEnquiries()).toHaveLength(0);
  expect(readMail()).toHaveLength(0);
});

test('an editor gets the page locked: sections stay put, words stay editable', async ({ page }) => {
  wpPhp(`
    if ( ! username_exists('padlx-editor') ) { wp_insert_user( array( 'user_login' => 'padlx-editor', 'user_pass' => 'padlx-editor', 'user_email' => 'editor@example.com', 'role' => 'editor' ) ); }
  `);
  const id = wpPhp(`echo get_page_by_path('coaching')->ID;`);

  await page.goto('/wp-login.php');
  await page.fill('#user_login', 'padlx-editor');
  await page.fill('#user_pass', 'padlx-editor');
  await page.click('#wp-submit');
  await page.goto(`/wp-admin/post.php?action=edit&post=${id}`);
  await page.waitForFunction(() => window.wp && wp.data && wp.data.select('core/block-editor').getBlocks().length > 0, null, { timeout: 60_000 });

  const state = await page.evaluate(() => {
    const s = wp.data.select('core/block-editor');
    const blocks = s.getBlocks();
    return {
      count: blocks.length,
      invalid: blocks.filter((b) => !b.isValid).length,
      lock: s.getTemplateLock(),
      canRemove: s.canRemoveBlock(blocks[0].clientId),
      canInsert: s.canInsertBlockType('core/paragraph'),
    };
  });
  expect(state).toEqual({ count: 10, invalid: 0, lock: 'all', canRemove: false, canInsert: false });
});
