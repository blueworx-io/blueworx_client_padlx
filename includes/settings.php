<?php
/**
 * Plugin settings: checkout links, notification email, WhatsApp link, membership start date.
 */

namespace BlueWorx\PadlX;

defined( 'ABSPATH' ) || exit;

const OPTION = 'bwpx_settings';

function settings() {
	$saved = get_option( OPTION, array() );
	$all   = wp_parse_args(
		is_array( $saved ) ? $saved : array(),
		array(
			'annual_checkout_url'  => '',
			'monthly_checkout_url' => '',
			'checkout_xpass_peak'           => '',
			'checkout_xpass_off-peak'       => '',
			'checkout_family_peak'          => '',
			'checkout_family_off-peak'      => '',
			'checkout_corporate_peak'       => '',
			'checkout_corporate_off-peak'   => '',
			'notify_email'         => 'info@padlx.com.au',
			'whatsapp_url'         => '',
			'playtomic_url'        => '',
			'start_date_on'        => false,
			'start_date'           => '',
			'annual_price_id'      => PRICE_ANNUAL,
			'monthly_price_id'     => PRICE_MONTHLY,
			// Sent test sign-ups on 15 November 2026 and never answered PADLX's email.
			'blocked_emails'       => 'testevent@gmail.com',
			'turnstile_site_key'   => '',
			'turnstile_secret_key' => '',
		)
	);
	// The PADLX WhatsApp community, unless a different link has been saved on the settings screen.
	if ( '' === $all['whatsapp_url'] ) {
		$all['whatsapp_url'] = 'https://chat.whatsapp.com/H15Yc88y7Dn94N2h68ICot';
	}
	return $all;
}

function setting( $key ) {
	$all = settings();
	return isset( $all[ $key ] ) ? $all[ $key ] : '';
}

function checkout_url( $plan ) {
	$saved = setting( 'monthly' === $plan ? 'monthly_checkout_url' : 'annual_checkout_url' );
	if ( $saved ) {
		return $saved;
	}
	return 'monthly' === $plan ? CHECKOUT_MONTHLY : CHECKOUT_ANNUAL;
}

/**
 * The SureCart checkout link for a pass and its times, or '' until one is saved on the settings screen.
 */
function pass_checkout_url( $membership, $times ) {
	return setting( 'checkout_' . $membership . '_' . $times );
}

/**
 * The pass a SureCart price belongs to, going by the checkout links, or none when no link sells it.
 *
 * @param object|string $price The price, or its ID.
 * @return array array( 'membership' => ..., 'times' => ... ), or empty.
 */
function pass_for_price( $price ) {
	$id = is_object( $price ) ? (string) ( $price->id ?? '' ) : (string) $price;
	if ( '' === $id ) {
		return array();
	}
	foreach ( array_keys( passes() ) as $membership ) {
		foreach ( array_keys( pass_times() ) as $times ) {
			if ( false !== strpos( (string) pass_checkout_url( $membership, $times ), $id ) ) {
				return array( 'membership' => $membership, 'times' => $times );
			}
		}
	}
	return array();
}

add_action(
	'admin_init',
	function () {
		register_setting(
			'bwpx_settings',
			OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => __NAMESPACE__ . '\sanitize_settings',
			)
		);
	}
);

function sanitize_settings( $input ) {
	$input = is_array( $input ) ? $input : array();
	$date  = sanitize_text_field( $input['start_date'] ?? '' );
	return array(
		'annual_checkout_url'  => esc_url_raw( trim( $input['annual_checkout_url'] ?? '' ) ),
		'monthly_checkout_url' => esc_url_raw( trim( $input['monthly_checkout_url'] ?? '' ) ),
		'checkout_xpass_peak'           => esc_url_raw( trim( $input['checkout_xpass_peak'] ?? '' ) ),
		'checkout_xpass_off-peak'       => esc_url_raw( trim( $input['checkout_xpass_off-peak'] ?? '' ) ),
		'checkout_family_peak'          => esc_url_raw( trim( $input['checkout_family_peak'] ?? '' ) ),
		'checkout_family_off-peak'      => esc_url_raw( trim( $input['checkout_family_off-peak'] ?? '' ) ),
		'checkout_corporate_peak'       => esc_url_raw( trim( $input['checkout_corporate_peak'] ?? '' ) ),
		'checkout_corporate_off-peak'   => esc_url_raw( trim( $input['checkout_corporate_off-peak'] ?? '' ) ),
		'notify_email'         => sanitize_email( $input['notify_email'] ?? '' ),
		'whatsapp_url'         => esc_url_raw( trim( $input['whatsapp_url'] ?? '' ) ),
		'playtomic_url'        => esc_url_raw( trim( $input['playtomic_url'] ?? '' ) ),
		'start_date_on'        => ! empty( $input['start_date_on'] ),
		'start_date'           => preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ? $date : '',
		'annual_price_id'      => sanitize_text_field( trim( $input['annual_price_id'] ?? '' ) ),
		'monthly_price_id'     => sanitize_text_field( trim( $input['monthly_price_id'] ?? '' ) ),
		'blocked_emails'       => sanitize_blocked_list( $input['blocked_emails'] ?? '' ),
		'turnstile_site_key'   => sanitize_text_field( trim( $input['turnstile_site_key'] ?? '' ) ),
		'turnstile_secret_key' => sanitize_text_field( trim( $input['turnstile_secret_key'] ?? '' ) ),
	);
}

add_action(
	'admin_menu',
	function () {
		add_users_page(
			__( 'Founding Member Settings', 'blueworx-client-padlx' ),
			__( 'Founding Members', 'blueworx-client-padlx' ),
			'manage_options',
			'bwpx-settings',
			__NAMESPACE__ . '\render_settings_page'
		);
	}
);

function render_settings_page() {
	$s     = settings();
	$field = function ( $key, $label, $type = 'url', $help = '' ) use ( $s ) {
		printf(
			'<tr><th scope="row"><label for="bwpx-%1$s">%2$s</label></th><td><input type="%3$s" id="bwpx-%1$s" name="%4$s[%1$s]" value="%5$s" class="regular-text">%6$s</td></tr>',
			esc_attr( $key ),
			esc_html( $label ),
			esc_attr( $type ),
			esc_attr( OPTION ),
			esc_attr( $s[ $key ] ),
			$help ? '<p class="description">' . esc_html( $help ) . '</p>' : ''
		);
	};
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Founding Member Settings', 'blueworx-client-padlx' ); ?></h1>

		<p><a href="<?php echo esc_url( add_query_arg( 'bwpx_founding', 1, admin_url( 'users.php' ) ) ); ?>"><?php esc_html_e( 'See all founding members', 'blueworx-client-padlx' ); ?></a></p>

		<p>
			<a href="<?php echo esc_url( (string) get_edit_post_link( page_id( 'signup' ) ) ); ?>"><?php esc_html_e( 'Sign-up page', 'blueworx-client-padlx' ); ?></a>
			&nbsp;·&nbsp;<a href="<?php echo esc_url( (string) get_edit_post_link( page_id( 'welcome' ) ) ); ?>"><?php esc_html_e( 'Thank-you page', 'blueworx-client-padlx' ); ?></a>
		</p>

		<form method="post" action="options.php">
			<?php settings_fields( 'bwpx_settings' ); ?>
			<table class="form-table" role="presentation">
				<?php
				$field( 'annual_checkout_url', __( 'Annual checkout link', 'blueworx-client-padlx' ), 'url', __( 'Leave blank to use the $2,519 annual Founding price.', 'blueworx-client-padlx' ) );
				$field( 'monthly_checkout_url', __( 'Monthly checkout link', 'blueworx-client-padlx' ), 'url', __( 'Leave blank to use the $229 monthly Founding price.', 'blueworx-client-padlx' ) );
				foreach ( passes() as $pass_key => $pass ) {
					foreach ( pass_times() as $times_key => $times ) {
						$field(
							'checkout_' . $pass_key . '_' . $times_key,
							/* translators: %s: a pass and its times, e.g. XPass · Peak */
							sprintf( __( '%s checkout link', 'blueworx-client-padlx' ), pass_label( $pass_key, $times_key ) ),
							'url',
							__( 'The SureCart checkout for this pass. Until it is set, the sign-up page asks people to email instead of taking them to pay.', 'blueworx-client-padlx' )
						);
					}
				}
				$field( 'notify_email', __( 'Send new sign-ups to', 'blueworx-client-padlx' ), 'email' );
				$field( 'playtomic_url', __( 'Playtomic app link', 'blueworx-client-padlx' ), 'url', __( 'The "Download the Playtomic app" button on the welcome page is hidden until this is set.', 'blueworx-client-padlx' ) );
				$field( 'whatsapp_url', __( 'WhatsApp group link', 'blueworx-client-padlx' ), 'url', __( 'The "Join on WhatsApp" button on the welcome page is hidden until this is set.', 'blueworx-client-padlx' ) );
				?>
			</table>

			<h2><?php esc_html_e( 'Membership start date', 'blueworx-client-padlx' ); ?></h2>
			<p><?php esc_html_e( 'Founding members who pay before this date have their first renewal moved to one month or one year after it, instead of after the day they paid. Nobody is charged extra. Anyone who pays on or after the start date renews as normal.', 'blueworx-client-padlx' ); ?></p>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Move renewal dates', 'blueworx-client-padlx' ); ?></th>
					<td><label><input type="checkbox" name="<?php echo esc_attr( OPTION ); ?>[start_date_on]" value="1" <?php checked( $s['start_date_on'] ); ?>> <?php esc_html_e( 'On for new founding sign-ups', 'blueworx-client-padlx' ); ?></label></td>
				</tr>
				<?php
				$field( 'start_date', __( 'Membership starts on', 'blueworx-client-padlx' ), 'date' );
				$field( 'annual_price_id', __( 'Annual Founding price ID', 'blueworx-client-padlx' ), 'text', __( 'From SureCart. Leave as is unless the Founding prices are replaced.', 'blueworx-client-padlx' ) );
				$field( 'monthly_price_id', __( 'Monthly Founding price ID', 'blueworx-client-padlx' ), 'text' );
				?>
			</table>

			<h2><?php esc_html_e( 'Spam protection', 'blueworx-client-padlx' ); ?></h2>
			<p><?php esc_html_e( 'Applies to the sign-up and waitlist forms. Forms sent back faster than a person could fill them in are always turned away.', 'blueworx-client-padlx' ); ?></p>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="bwpx-blocked_emails"><?php esc_html_e( 'Blocked emails', 'blueworx-client-padlx' ); ?></label></th>
					<td>
						<textarea id="bwpx-blocked_emails" name="<?php echo esc_attr( OPTION ); ?>[blocked_emails]" rows="5" class="large-text code"><?php echo esc_textarea( $s['blocked_emails'] ); ?></textarea>
						<p class="description"><?php esc_html_e( 'One per line. Use a full email, or @domain.com to block a whole domain. Blocked people are sent back to the form, and nothing is saved or emailed.', 'blueworx-client-padlx' ); ?></p>
					</td>
				</tr>
				<?php
				$field( 'turnstile_site_key', __( 'Cloudflare Turnstile site key', 'blueworx-client-padlx' ), 'text', __( 'Optional. With both keys filled in, the forms show a "not a robot" box. Get them free from Cloudflare under Turnstile.', 'blueworx-client-padlx' ) );
				$field( 'turnstile_secret_key', __( 'Cloudflare Turnstile secret key', 'blueworx-client-padlx' ), 'password' );
				?>
			</table>
			<?php submit_button(); ?>
		</form>

		<?php render_number_list_form(); ?>

		<?php render_waitlist_admin(); ?>
		<?php render_enquiries_admin(); ?>

		<?php render_start_date_tools(); ?>
	</div>
	<?php
}
