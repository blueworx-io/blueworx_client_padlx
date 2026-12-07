<?php
/**
 * Enquiry forms on the PadlX pages (the Enquiry form section): checks what was sent, keeps a copy,
 * emails whoever the section names, and thanks the person by email when they gave one.
 *
 * Where an enquiry goes is read from the section on the page it was sent from, never from the form,
 * so nobody can point it somewhere else.
 */

namespace BlueWorx\PadlX;

defined( 'ABSPATH' ) || exit;

const ENQUIRY_ACTION = 'bwpx_enquiry';
const ENQUIRY_OPTION = 'bwpx_enquiries';
const ENQUIRY_KEEP   = 500;

/**
 * Every enquiry kept, newest first.
 *
 * @return array[]
 */
function enquiries() {
	$list = get_option( ENQUIRY_OPTION, array() );
	return is_array( $list ) ? $list : array();
}

/**
 * The first enquiry form section on a page, with its attributes, or null.
 *
 * @param int $post_id Page.
 * @return array|null
 */
function enquiry_section( $post_id ) {
	$post = get_post( $post_id );
	if ( ! $post ) {
		return null;
	}
	foreach ( parse_blocks( $post->post_content ) as $block ) {
		if ( 'padlx/section-enquiry-form' === $block['blockName'] ) {
			return enquiry_settings( $block['attrs'] );
		}
	}
	return null;
}

/**
 * A form section's attributes, cleaned, with its choices as plain lists.
 *
 * @param array $attributes Block attributes.
 * @return array
 */
function enquiry_settings( array $attributes ) {
	$choices = Blocks::items( $attributes['choices'] ?? array(), array( 'title', 'hint' ) );
	$send_to = sanitize_email( Blocks::text( $attributes['sendTo'] ?? '' ) );
	return array(
		'form_name' => Blocks::text( $attributes['formName'] ?? '' ),
		'send_to'   => is_email( $send_to ) ? $send_to : setting( 'notify_email' ),
		'reply_to'  => Blocks::text( $attributes['replyName'] ?? '' ),
		'locations' => Blocks::words( $attributes['locations'] ?? array() ),
		'levels'    => Blocks::words( $attributes['levels'] ?? array() ),
		'choices'   => array_values( array_filter( wp_list_pluck( $choices, 'title' ) ) ),
		'groups'    => Blocks::words( $attributes['groupSizes'] ?? array() ),
		// The event questions are asked only once they have a name.
		'email_required' => ! empty( $attributes['emailRequired'] ),
		'ask'       => array(
			'company' => '' !== Blocks::text( $attributes['companyLabel'] ?? '' ),
			'date'    => '' !== Blocks::text( $attributes['dateLabel'] ?? '' ),
			'message' => '' !== Blocks::text( $attributes['messageLabel'] ?? '' ),
		),
		'labels'    => array(
			'location' => Blocks::text( $attributes['locationLabel'] ?? '' ),
			'level'    => Blocks::text( $attributes['levelLabel'] ?? '' ),
			'choice'   => Blocks::text( $attributes['choiceLabel'] ?? '' ),
			'company'  => Blocks::text( $attributes['companyLabel'] ?? '' ),
			'group'    => Blocks::text( $attributes['groupLabel'] ?? '' ),
			'date'     => Blocks::text( $attributes['dateLabel'] ?? '' ),
			'message'  => Blocks::text( $attributes['messageLabel'] ?? '' ),
		),
	);
}

/**
 * Cleans what was sent against the section's own options. Returns array( values, errors ).
 *
 * @param array $raw      What was posted.
 * @param array $settings The section's settings.
 * @return array
 */
function clean_enquiry( array $raw, array $settings ) {
	$values = array();
	$errors = array();

	$values['name']   = sanitize_text_field( wp_unslash( (string) ( $raw['name'] ?? '' ) ) );
	$values['mobile'] = sanitize_text_field( wp_unslash( (string) ( $raw['mobile'] ?? '' ) ) );
	$email_raw        = trim( wp_unslash( (string) ( $raw['email'] ?? '' ) ) );
	$values['email']  = sanitize_email( $email_raw );

	if ( '' === $values['name'] ) {
		$errors['name'] = 'Please tell us your name.';
	}
	if ( strlen( preg_replace( '/\D+/', '', $values['mobile'] ) ) < 8 ) {
		$errors['mobile'] = 'Please enter a mobile number we can call or text.';
	}
	if ( '' === $email_raw && ! empty( $settings['email_required'] ) ) {
		$errors['email'] = 'Please enter your email, so we can send you options.';
	} elseif ( '' !== $email_raw && ! is_email( $values['email'] ) ) {
		$errors['email'] = 'Please enter a valid email address, or leave it empty.';
		// Give back what they typed, so they can correct it rather than start again.
		$values['email'] = sanitize_text_field( $email_raw );
	}

	foreach ( array(
		'location' => 'locations',
		'level'    => 'levels',
		'choice'   => 'choices',
		'group'    => 'groups',
	) as $key => $options ) {
		$value          = sanitize_text_field( wp_unslash( (string) ( $raw[ $key ] ?? '' ) ) );
		$values[ $key ] = in_array( $value, $settings[ $options ], true ) ? $value : '';
		if ( $settings[ $options ] && '' === $values[ $key ] ) {
			$errors[ $key ] = 'Please choose one.';
		}
	}

	$ask               = $settings['ask'] ?? array();
	$values['company'] = ! empty( $ask['company'] ) ? sanitize_text_field( wp_unslash( (string) ( $raw['company'] ?? '' ) ) ) : '';
	$values['message'] = ! empty( $ask['message'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( (string) ( $raw['message'] ?? '' ) ) ), 0, 2000 ) : '';
	$values['date']    = '';
	$date              = ! empty( $ask['date'] ) ? sanitize_text_field( wp_unslash( (string) ( $raw['date'] ?? '' ) ) ) : '';
	if ( '' !== $date ) {
		$values['date'] = $date;
		$day            = \DateTime::createFromFormat( '!Y-m-d', $date, wp_timezone() );
		if ( ! $day || $day->format( 'Y-m-d' ) !== $date ) {
			$errors['date'] = 'Please choose a date, or leave it empty.';
		} elseif ( $date < wp_date( 'Y-m-d' ) ) {
			$errors['date'] = 'That date has passed. Please choose one coming up.';
		}
	}

	return array( $values, $errors );
}

/**
 * The answers beyond name, mobile and email, as label => answer, for emails and the enquiries list.
 *
 * @param array $values   Cleaned answers.
 * @param array $settings The section's settings, for the question names. Defaults are used without it.
 * @return array
 */
function enquiry_answers( array $values, array $settings = array() ) {
	$defaults = array(
		'location' => 'Location',
		'level'    => 'Level',
		'choice'   => 'Choice',
		'company'  => 'Company',
		'group'    => 'Group size',
		'date'     => 'Preferred date',
		'message'  => 'About the event',
		'details'  => 'Details',
	);
	$lines    = array();
	foreach ( $defaults as $key => $default ) {
		$value = (string) ( $values[ $key ] ?? '' );
		if ( '' === $value ) {
			continue;
		}
		if ( 'date' === $key ) {
			$day   = \DateTime::createFromFormat( '!Y-m-d', $value, wp_timezone() );
			$value = $day ? $day->format( 'l j F Y' ) : $value;
		}
		$label           = $settings['labels'][ $key ] ?? '';
		$lines[ preg_replace( '/\s*\(optional\)$/i', '', '' !== $label ? $label : $default ) ] = $value;
	}
	return $lines;
}

/**
 * Keeps an enquiry and emails it on.
 *
 * @param array $values   Cleaned answers.
 * @param array $settings The section's settings.
 * @param int   $post_id  The page it came from.
 */
function save_enquiry( array $values, array $settings, $post_id ) {
	$form = '' !== $settings['form_name'] ? $settings['form_name'] : get_the_title( $post_id );

	$list = enquiries();
	array_unshift(
		$list,
		array_merge(
			$values,
			array(
				'time' => time(),
				'form' => $form,
				'page' => (int) $post_id,
			)
		)
	);
	update_option( ENQUIRY_OPTION, array_slice( $list, 0, ENQUIRY_KEEP ), false );

	$lines = array(
		'Name: ' . $values['name'],
		'Mobile: ' . $values['mobile'],
		'Email: ' . ( '' !== $values['email'] ? $values['email'] : 'not given' ),
	);
	foreach ( enquiry_answers( $values, $settings ) as $label => $value ) {
		$lines[] = $label . ': ' . $value;
	}

	$headers = array();
	if ( '' !== $values['email'] ) {
		$headers[] = 'Reply-To: ' . str_replace( array( "\r", "\n", '<', '>', ',' ), '', $values['name'] ) . ' <' . $values['email'] . '>';
	}
	wp_mail(
		$settings['send_to'],
		sprintf( '%s: %s', $form, $values['name'] ),
		sprintf(
			"A new enquiry from the %s page.\n\n%s\n\nEvery enquiry is listed under Users > Founding Members:\n%s\n",
			get_the_title( $post_id ),
			implode( "\n", $lines ),
			admin_url( 'users.php?page=bwpx-settings#bwpx-enquiries' )
		),
		$headers
	);

	if ( '' === $values['email'] ) {
		return;
	}
	$first = strtok( $values['name'], ' ' );
	$who   = '' !== $settings['reply_to'] ? $settings['reply_to'] : 'Our team';
	wp_mail(
		$values['email'],
		sprintf( 'Thanks for your %s', strtolower( $form ) ),
		sprintf(
			"Hi %s,\n\nThanks for getting in touch with PADLX. %s will be in touch within 24 hours.\n\n%sSee you on court,\nThe PADLX team\n",
			$first ? $first : $values['name'],
			$who,
			// The Playtomic level tip only suits forms that ask about levels, not event enquiries.
			$settings['levels'] ? "Haven't got a Playtomic level yet? Book a Playtomic session and we'll help you find where you fit: https://playtomic.com/clubs/padlx-burleigh\n\n" : ''
		),
		array( 'Reply-To: PADLX <' . $settings['send_to'] . '>' )
	);
}

add_action(
	'template_redirect',
	function () {
		if ( isset( $_POST['bwpx_action'] ) && ENQUIRY_ACTION === $_POST['bwpx_action'] && is_singular() ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- checked in handle_enquiry().
			handle_enquiry();
		}
	},
	1
);

/**
 * Handles a sent enquiry form, then sends the person back to the page.
 */
function handle_enquiry() {
	$post_id = get_queried_object_id();
	$back    = get_permalink( $post_id );
	$anchor  = '#bwpx-enquiry';

	if ( ! isset( $_POST['_bwpx_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['_bwpx_nonce'] ), ENQUIRY_ACTION ) ) {
		wp_safe_redirect( add_query_arg( 'bwpx_enquiry', 'expired', $back ) . $anchor );
		exit;
	}

	// Bots fill in the hidden field; people never see it.
	if ( ! empty( $_POST['bwpx_website'] ) ) {
		wp_safe_redirect( $back );
		exit;
	}

	$settings = enquiry_section( $post_id );
	if ( ! $settings ) {
		wp_safe_redirect( $back );
		exit;
	}

	$raw                     = isset( $_POST['bwpx'] ) && is_array( $_POST['bwpx'] ) ? $_POST['bwpx'] : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- cleaned per field in clean_enquiry().
	list( $values, $errors ) = clean_enquiry( $raw, $settings );

	// Blocked emails are quietly sent back to the page, with nothing saved or emailed.
	if ( '' !== $values['email'] && blocked_email( $values['email'] ) ) {
		wp_safe_redirect( $back );
		exit;
	}

	$problem = human_check_problem();
	if ( $problem || $errors ) {
		$token = strtolower( wp_generate_password( 16, false ) );
		set_transient(
			'bwpx_enquiry_' . $token,
			array(
				'values'  => $values,
				'errors'  => $errors,
				'message' => $problem ? $problem : 'Please check the answers marked below.',
			),
			30 * MINUTE_IN_SECONDS
		);
		wp_safe_redirect( add_query_arg( 'bwpx_enquiry', $token, $back ) . $anchor );
		exit;
	}

	save_enquiry( $values, $settings, $post_id );
	wp_safe_redirect( add_query_arg( 'bwpx_enquiry', 'sent', $back ) . $anchor );
	exit;
}

/**
 * What the form shows: 'sent' after a send, or the answers and problems to show again.
 *
 * @return array{sent: bool, values: array, errors: array, message: string}
 */
function enquiry_state() {
	$state = array(
		'sent'    => false,
		'values'  => array(),
		'errors'  => array(),
		'message' => '',
	);
	$key   = isset( $_GET['bwpx_enquiry'] ) ? sanitize_key( wp_unslash( $_GET['bwpx_enquiry'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only reads back this browser's own answers.
	if ( 'sent' === $key ) {
		$state['sent'] = true;
	} elseif ( 'expired' === $key ) {
		$state['message'] = 'The form had been open a long time, so please send it again.';
	} elseif ( '' !== $key ) {
		$saved = get_transient( 'bwpx_enquiry_' . $key );
		if ( is_array( $saved ) ) {
			$state = array_merge( $state, $saved );
		}
	}
	return $state;
}

/**
 * The enquiries list on the Founding Members screen.
 */
function render_enquiries_admin() {
	$list = enquiries();
	?>
	<h2 id="bwpx-enquiries"><?php esc_html_e( 'Enquiries', 'blueworx-client-padlx' ); ?></h2>
	<p><?php esc_html_e( 'Sent from the enquiry and gift voucher forms on the Coaching, events and other pages. Each one is also emailed to the address set on its form.', 'blueworx-client-padlx' ); ?></p>
	<?php if ( ! $list ) : ?>
		<p><?php esc_html_e( 'No enquiries yet.', 'blueworx-client-padlx' ); ?></p>
	<?php else : ?>
		<table class="widefat striped">
			<thead><tr>
				<th><?php esc_html_e( 'Sent', 'blueworx-client-padlx' ); ?></th>
				<th><?php esc_html_e( 'Form', 'blueworx-client-padlx' ); ?></th>
				<th><?php esc_html_e( 'Name', 'blueworx-client-padlx' ); ?></th>
				<th><?php esc_html_e( 'Mobile', 'blueworx-client-padlx' ); ?></th>
				<th><?php esc_html_e( 'Email', 'blueworx-client-padlx' ); ?></th>
				<th><?php esc_html_e( 'Answers', 'blueworx-client-padlx' ); ?></th>
			</tr></thead>
			<tbody>
			<?php foreach ( $list as $row ) : ?>
				<tr>
					<td><?php echo esc_html( wp_date( 'j M Y, g:i a', (int) ( $row['time'] ?? 0 ) ) ); ?></td>
					<td><?php echo esc_html( $row['form'] ?? '' ); ?></td>
					<td><?php echo esc_html( $row['name'] ?? '' ); ?></td>
					<td><?php echo esc_html( $row['mobile'] ?? '' ); ?></td>
					<td>
						<?php if ( ! empty( $row['email'] ) ) : ?>
							<a href="mailto:<?php echo esc_attr( $row['email'] ); ?>"><?php echo esc_html( $row['email'] ); ?></a>
						<?php endif; ?>
					</td>
					<td>
							<?php
							foreach ( enquiry_answers( $row ) as $padlx_label => $padlx_answer ) {
								printf( '<div><strong>%s:</strong> %s</div>', esc_html( $padlx_label ), nl2br( esc_html( $padlx_answer ) ) );
							}
							?>
						</td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>
	<?php
}
