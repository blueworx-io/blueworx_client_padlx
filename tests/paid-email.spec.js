// The team email after a payment: passes get their own, founding memberships keep theirs,
// and anything else sold in SureCart sends nothing.

const { test, expect } = require('@playwright/test');
const { wpPhp, readMail } = require('./helpers');

const XPASS_PEAK = '11111111-1111-4111-8111-111111111111';
const FAMILY_OFF_PEAK = '22222222-2222-4222-8222-222222222222';
const EMAIL = 'paid.pass@example.com';

let settingsBefore;

const link = (price) => `https://example.com/checkout/?line_items%5B0%5D%5Bprice_id%5D=${price}&line_items%5B0%5D%5Bquantity%5D=1`;

// Stands in for SureCart saying a purchase went through. SureCart itself isn't on the test site.
function pay({ id, price, product = 'a-product', email = EMAIL, live = true, times = 1, priceAsObject = true }) {
  wpPhp(`
    eval('namespace SureCart\\\\Models; class Customer { public static function find( $id ) { return (object) array( "email" => $id, "first_name" => "Paying", "last_name" => "Person" ); } }');
    $purchase = (object) array(
      'id' => ${JSON.stringify(id)},
      'live_mode' => ${live},
      'product' => ${JSON.stringify(product)},
      'price' => ${priceAsObject ? `(object) array( 'id' => ${JSON.stringify(price)} )` : JSON.stringify(price)},
      'customer' => ${JSON.stringify(email)},
    );
    for ( $i = 0; $i < ${times}; $i++ ) { do_action( 'surecart/purchase_created', $purchase ); }
  `);
}

function cleanUp() {
  wpPhp(`
    global $wpdb;
    require_once ABSPATH . 'wp-admin/includes/user.php';
    $u = get_user_by( 'email', ${JSON.stringify(EMAIL)} );
    if ( $u ) { wp_delete_user( $u->ID ); }
    foreach ( $wpdb->get_col( "SELECT option_name FROM $wpdb->options WHERE option_name LIKE 'bwpx\\_paid\\_emailed\\_test-%'" ) as $name ) { delete_option( $name ); }
    delete_option( 'bwpx_test_mail' );
  `);
}

// Fills in the sign-up form's answers for this person, as if they had chosen Family peak.
function signUp() {
  wpPhp(`
    BlueWorx\\PadlX\\save_join( array( 'membership' => 'family', 'times' => 'peak', 'first_name' => 'Robin', 'last_name' => 'Rally', 'email' => ${JSON.stringify(EMAIL)}, 'mobile' => '0400 333 444', 'drink' => 'Coffee' ) );
  `);
}

test.beforeAll(() => {
  settingsBefore = wpPhp("echo base64_encode( serialize( get_option( 'bwpx_settings', null ) ) );");
  wpPhp(`
    $s = get_option( 'bwpx_settings', array() );
    $s['notify_email'] = 'team@example.com';
    $s['checkout_xpass_peak'] = ${JSON.stringify(link(XPASS_PEAK))};
    $s['checkout_family_off-peak'] = ${JSON.stringify(link(FAMILY_OFF_PEAK))};
    update_option( 'bwpx_settings', $s );
  `);
});

test.beforeEach(cleanUp);

test.afterAll(() => {
  cleanUp();
  wpPhp(`
    $s = unserialize( base64_decode( ${JSON.stringify(settingsBefore)} ) );
    null === $s ? delete_option( 'bwpx_settings' ) : update_option( 'bwpx_settings', $s );
  `);
});

test('a paid pass emails the team once, with the pass bought and the sign-up answers', () => {
  signUp();
  // They signed up for peak, then paid for off-peak: the email says what was paid for.
  pay({ id: 'test-family', price: FAMILY_OFF_PEAK, times: 2 });

  const mail = readMail();
  expect(mail).toHaveLength(1);
  expect(mail[0].to).toBe('team@example.com');
  expect(mail[0].subject).toBe('Pass sold: Family · Off-peak (Robin Rally)');
  expect(mail[0].message).toContain('Off-peak');
  expect(mail[0].message).toContain('0400 333 444');
  expect(mail[0].message).toContain('Coffee');
  expect(mail[0].message).toContain('user-edit.php?user_id=');
  expect(mail[0].message).not.toMatch(/founding|member number|payment plan/i);
});

test('someone who paid without the form still reaches the team, with their checkout details', () => {
  pay({ id: 'test-xpass', price: XPASS_PEAK, priceAsObject: false });

  const mail = readMail();
  expect(mail).toHaveLength(1);
  expect(mail[0].subject).toBe('Pass sold: XPass · Peak (Paying Person)');
  expect(mail[0].message).toContain('Name: Paying Person');
  expect(mail[0].message).toContain(`Email: ${EMAIL}`);
  expect(mail[0].message).not.toMatch(/founding|member number/i);
});

test('test payments and other products send nothing', () => {
  pay({ id: 'test-mode', price: XPASS_PEAK, live: false });
  pay({ id: 'test-voucher', price: '33333333-3333-4333-8333-333333333333' });
  pay({ id: 'test-no-price', price: '' });
  expect(readMail()).toHaveLength(0);
});

test('the founding membership email is unchanged', () => {
  const product = wpPhp('echo BlueWorx\\PadlX\\Documents\\FOUNDING_PRODUCT;');
  const price = wpPhp("echo BlueWorx\\PadlX\\setting( 'monthly_price_id' );");
  pay({ id: 'test-founding', price, product });

  const toTeam = readMail().filter((m) => m.to === 'team@example.com');
  expect(toTeam).toHaveLength(1);
  expect(toTeam[0].subject).toBe('Founding member sign-up: Paying Person (monthly)');
  expect(toTeam[0].message).toContain('They have paid for their Founding Membership.');
});
