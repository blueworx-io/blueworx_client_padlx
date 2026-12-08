<?php
/**
 * The enquiry form section, drawn on the server. Sending it is handled in includes/enquiries.php;
 * once sent, a thank-you card takes the form's place.
 *
 * @package BlueWorx_Client_PadlX
 *
 * @var array $attributes The block's attributes.
 */

use BlueWorx\PadlX\Blocks;

defined( 'ABSPATH' ) || exit;

$padlx_state   = \BlueWorx\PadlX\enquiry_state();
$padlx_values  = $padlx_state['values'];
$padlx_errors  = $padlx_state['errors'];
$padlx_eyebrow = Blocks::text( $attributes['eyebrow'] ?? '' );
$padlx_heading = Blocks::inline( $attributes['heading'] ?? '' );
$padlx_text    = Blocks::inline( $attributes['text'] ?? '' );
$padlx_fine    = Blocks::inline( $attributes['finePrint'] ?? '' );
$padlx_submit  = Blocks::text( $attributes['submitLabel'] ?? '' );
$padlx_submit  = '' !== $padlx_submit ? $padlx_submit : __( 'Send', 'blueworx-client-padlx' );
$padlx_groups  = array(
	'location' => array( Blocks::text( $attributes['locationLabel'] ?? '' ), Blocks::words( $attributes['locations'] ?? array() ) ),
	'choice'   => array( Blocks::text( $attributes['choiceLabel'] ?? '' ), Blocks::items( $attributes['choices'] ?? array(), array( 'title', 'hint' ) ) ),
);
$padlx_levels  = Blocks::words( $attributes['levels'] ?? array() );
// The event questions: each shows only once it has a name (or, for group size, its sizes).
$padlx_email_req = ! empty( $attributes['emailRequired'] );
$padlx_company   = Blocks::text( $attributes['companyLabel'] ?? '' );
$padlx_sizes     = Blocks::words( $attributes['groupSizes'] ?? array() );
$padlx_date      = Blocks::text( $attributes['dateLabel'] ?? '' );
$padlx_message   = Blocks::text( $attributes['messageLabel'] ?? '' );

/**
 * The problem with one answer, for under its field.
 */
$padlx_error = static function ( $key, $id ) use ( $padlx_errors ) {
	if ( empty( $padlx_errors[ $key ] ) ) {
		return '';
	}
	return sprintf( '<p class="padlx-form__error" id="%s">%s</p>', esc_attr( $id ), esc_html( $padlx_errors[ $key ] ) );
};
$padlx_value = static function ( $key ) use ( $padlx_values ) {
	return isset( $padlx_values[ $key ] ) ? (string) $padlx_values[ $key ] : '';
};
?>
<section <?php echo Blocks::wrapper( 'padlx-enquiry-form', $attributes['anchor'] ?? '', $attributes['accent'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
	<div class="padlx-section__inner padlx-enquiry-form__inner" id="bwpx-enquiry">
		<div class="padlx-enquiry-form__intro">
			<?php if ( '' !== $padlx_eyebrow ) : ?>
				<p class="padlx-eyebrow padlx-muted"><?php echo esc_html( $padlx_eyebrow ); ?></p>
			<?php endif; ?>
			<?php if ( '' !== $padlx_heading ) : ?>
				<h2 class="padlx-h2"><?php echo $padlx_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></h2>
			<?php endif; ?>
			<?php if ( '' !== $padlx_text ) : ?>
				<p class="padlx-body padlx-muted"><?php echo $padlx_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></p>
			<?php endif; ?>
		</div>

		<?php if ( $padlx_state['sent'] ) : ?>
			<div class="padlx-enquiry-form__card padlx-enquiry-form__thanks" role="status" tabindex="-1">
				<svg class="padlx-enquiry-form__tick" width="48" height="48" viewBox="0 0 48 48" fill="none" aria-hidden="true" focusable="false"><rect width="48" height="48" rx="24"/><path d="M14 24L21 31L34 16" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
				<h3 class="padlx-h3"><?php echo esc_html( Blocks::text( $attributes['thanksHeading'] ?? '' ) ?: __( "Thanks, we've got your details", 'blueworx-client-padlx' ) ); ?></h3>
				<?php if ( '' !== Blocks::text( $attributes['thanksText'] ?? '' ) ) : ?>
					<p class="padlx-body padlx-muted"><?php echo Blocks::inline( $attributes['thanksText'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></p>
				<?php endif; ?>
				<?php if ( '' !== Blocks::text( $attributes['thanksNote'] ?? '' ) ) : ?>
					<p class="padlx-body padlx-muted"><?php echo Blocks::inline( $attributes['thanksNote'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></p>
				<?php endif; ?>
				<?php echo Blocks::link( $attributes['thanksButtonLabel'] ?? '', $attributes['thanksButtonUrl'] ?? '', 'padlx-button' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in Blocks::link(). ?>
			</div>
		<?php else : ?>
			<form class="padlx-enquiry-form__card padlx-form" method="post" action="<?php echo esc_url( get_permalink() ); ?>#bwpx-enquiry" novalidate>
				<input type="hidden" name="bwpx_action" value="<?php echo esc_attr( \BlueWorx\PadlX\ENQUIRY_ACTION ); ?>">
				<?php wp_nonce_field( \BlueWorx\PadlX\ENQUIRY_ACTION, '_bwpx_nonce' ); ?>
				<div class="padlx-visually-hidden" aria-hidden="true">
					<label>Leave this empty <input type="text" name="bwpx_website" tabindex="-1" autocomplete="off"></label>
				</div>

				<?php if ( '' !== $padlx_state['message'] ) : ?>
					<p class="padlx-form__notice" role="alert"><?php echo esc_html( $padlx_state['message'] ); ?></p>
				<?php endif; ?>

				<div class="padlx-form__row">
					<div class="padlx-form__field">
						<label class="padlx-form__label" for="bwpx-enquiry-name"><?php esc_html_e( 'Name', 'blueworx-client-padlx' ); ?></label>
						<input class="padlx-form__input" id="bwpx-enquiry-name" type="text" name="bwpx[name]" autocomplete="name" required placeholder="<?php esc_attr_e( 'Your full name', 'blueworx-client-padlx' ); ?>" value="<?php echo esc_attr( $padlx_value( 'name' ) ); ?>"<?php echo isset( $padlx_errors['name'] ) ? ' aria-invalid="true" aria-describedby="bwpx-enquiry-name-error"' : ''; ?>>
						<?php echo $padlx_error( 'name', 'bwpx-enquiry-name-error' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?>
					</div>
					<div class="padlx-form__field">
						<label class="padlx-form__label" for="bwpx-enquiry-mobile"><?php esc_html_e( 'Mobile', 'blueworx-client-padlx' ); ?></label>
						<input class="padlx-form__input" id="bwpx-enquiry-mobile" type="tel" name="bwpx[mobile]" autocomplete="tel" required placeholder="04XX XXX XXX" value="<?php echo esc_attr( $padlx_value( 'mobile' ) ); ?>"<?php echo isset( $padlx_errors['mobile'] ) ? ' aria-invalid="true" aria-describedby="bwpx-enquiry-mobile-error"' : ''; ?>>
						<?php echo $padlx_error( 'mobile', 'bwpx-enquiry-mobile-error' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?>
					</div>
				</div>

				<div class="<?php echo '' !== $padlx_company ? 'padlx-form__row' : 'padlx-form__single'; ?>">
					<div class="padlx-form__field">
						<label class="padlx-form__label" for="bwpx-enquiry-email"><?php echo esc_html( $padlx_email_req ? __( 'Email', 'blueworx-client-padlx' ) : __( 'Email (optional)', 'blueworx-client-padlx' ) ); ?></label>
						<input class="padlx-form__input" id="bwpx-enquiry-email" type="email" name="bwpx[email]" autocomplete="email"<?php echo $padlx_email_req ? ' required' : ''; ?> placeholder="you@email.com" value="<?php echo esc_attr( $padlx_value( 'email' ) ); ?>"<?php echo isset( $padlx_errors['email'] ) ? ' aria-invalid="true" aria-describedby="bwpx-enquiry-email-error"' : ''; ?>>
						<?php echo $padlx_error( 'email', 'bwpx-enquiry-email-error' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?>
					</div>
					<?php if ( '' !== $padlx_company ) : ?>
						<div class="padlx-form__field">
							<label class="padlx-form__label" for="bwpx-enquiry-company"><?php echo esc_html( $padlx_company ); ?></label>
							<input class="padlx-form__input" id="bwpx-enquiry-company" type="text" name="bwpx[company]" autocomplete="organization" placeholder="<?php esc_attr_e( 'Company name', 'blueworx-client-padlx' ); ?>" value="<?php echo esc_attr( $padlx_value( 'company' ) ); ?>">
						</div>
					<?php endif; ?>
				</div>

				<?php if ( $padlx_groups['location'][1] ) : ?>
					<fieldset class="padlx-form__field">
						<legend class="padlx-form__label"><?php echo esc_html( $padlx_groups['location'][0] ?: __( 'Preferred location', 'blueworx-client-padlx' ) ); ?></legend>
						<div class="padlx-form__chips">
							<?php foreach ( $padlx_groups['location'][1] as $padlx_n => $padlx_option ) : ?>
								<label class="padlx-form__chip">
									<input type="radio" name="bwpx[location]" value="<?php echo esc_attr( $padlx_option ); ?>"<?php checked( $padlx_value( 'location' ), $padlx_option ); ?><?php echo 0 === $padlx_n ? ' required' : ''; ?>>
									<span><?php echo esc_html( $padlx_option ); ?></span>
								</label>
							<?php endforeach; ?>
						</div>
						<?php echo $padlx_error( 'location', 'bwpx-enquiry-location-error' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?>
					</fieldset>
				<?php endif; ?>

				<?php if ( $padlx_levels ) : ?>
					<div class="padlx-form__field">
						<label class="padlx-form__label" for="bwpx-enquiry-level"><?php echo esc_html( Blocks::text( $attributes['levelLabel'] ?? '' ) ?: __( 'Player level', 'blueworx-client-padlx' ) ); ?></label>
						<select class="padlx-form__input padlx-form__select" id="bwpx-enquiry-level" name="bwpx[level]" required<?php echo isset( $padlx_errors['level'] ) ? ' aria-invalid="true"' : ''; ?> aria-describedby="bwpx-enquiry-level-help">
							<option value=""><?php esc_html_e( 'Select your Playtomic level', 'blueworx-client-padlx' ); ?></option>
							<?php foreach ( $padlx_levels as $padlx_option ) : ?>
								<option value="<?php echo esc_attr( $padlx_option ); ?>"<?php selected( $padlx_value( 'level' ), $padlx_option ); ?>><?php echo esc_html( $padlx_option ); ?></option>
							<?php endforeach; ?>
						</select>
						<?php if ( '' !== Blocks::text( $attributes['levelHelp'] ?? '' ) ) : ?>
							<p class="padlx-small padlx-muted" id="bwpx-enquiry-level-help"><?php echo esc_html( Blocks::text( $attributes['levelHelp'] ) ); ?></p>
						<?php endif; ?>
						<?php echo $padlx_error( 'level', 'bwpx-enquiry-level-error' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?>
					</div>
				<?php endif; ?>

				<?php if ( $padlx_groups['choice'][1] ) : ?>
					<fieldset class="padlx-form__field">
						<legend class="padlx-form__label"><?php echo esc_html( $padlx_groups['choice'][0] ?: __( 'What are you interested in?', 'blueworx-client-padlx' ) ); ?></legend>
						<div class="padlx-form__cards">
							<?php foreach ( $padlx_groups['choice'][1] as $padlx_n => $padlx_option ) : ?>
								<label class="padlx-form__choice">
									<input type="radio" name="bwpx[choice]" value="<?php echo esc_attr( $padlx_option['title'] ); ?>"<?php checked( $padlx_value( 'choice' ), $padlx_option['title'] ); ?><?php echo 0 === $padlx_n ? ' required' : ''; ?>>
									<span class="padlx-form__choice-title"><?php echo esc_html( $padlx_option['title'] ); ?></span>
									<?php if ( '' !== $padlx_option['hint'] ) : ?>
										<span class="padlx-form__choice-hint"><?php echo esc_html( $padlx_option['hint'] ); ?></span>
									<?php endif; ?>
								</label>
							<?php endforeach; ?>
						</div>
						<?php echo $padlx_error( 'choice', 'bwpx-enquiry-choice-error' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?>
					</fieldset>
				<?php endif; ?>

				<?php if ( $padlx_sizes || '' !== $padlx_date ) : ?>
					<div class="<?php echo $padlx_sizes && '' !== $padlx_date ? 'padlx-form__row' : 'padlx-form__single'; ?>">
						<?php if ( $padlx_sizes ) : ?>
							<div class="padlx-form__field">
								<label class="padlx-form__label" for="bwpx-enquiry-group"><?php echo esc_html( Blocks::text( $attributes['groupLabel'] ?? '' ) ?: __( 'Group size', 'blueworx-client-padlx' ) ); ?></label>
								<select class="padlx-form__input padlx-form__select" id="bwpx-enquiry-group" name="bwpx[group]" required<?php echo isset( $padlx_errors['group'] ) ? ' aria-invalid="true" aria-describedby="bwpx-enquiry-group-error"' : ''; ?>>
									<option value=""><?php esc_html_e( 'Select group size', 'blueworx-client-padlx' ); ?></option>
									<?php foreach ( $padlx_sizes as $padlx_option ) : ?>
										<option value="<?php echo esc_attr( $padlx_option ); ?>"<?php selected( $padlx_value( 'group' ), $padlx_option ); ?>><?php echo esc_html( $padlx_option ); ?></option>
									<?php endforeach; ?>
								</select>
								<?php echo $padlx_error( 'group', 'bwpx-enquiry-group-error' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?>
							</div>
						<?php endif; ?>
						<?php if ( '' !== $padlx_date ) : ?>
							<div class="padlx-form__field">
								<label class="padlx-form__label" for="bwpx-enquiry-date"><?php echo esc_html( $padlx_date ); ?></label>
								<input class="padlx-form__input" id="bwpx-enquiry-date" type="date" name="bwpx[date]" min="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>" value="<?php echo esc_attr( $padlx_value( 'date' ) ); ?>"<?php echo isset( $padlx_errors['date'] ) ? ' aria-invalid="true" aria-describedby="bwpx-enquiry-date-error"' : ''; ?>>
								<?php echo $padlx_error( 'date', 'bwpx-enquiry-date-error' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?>
							</div>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( '' !== $padlx_message ) : ?>
					<div class="padlx-form__field">
						<label class="padlx-form__label" for="bwpx-enquiry-message"><?php echo esc_html( $padlx_message ); ?></label>
						<textarea class="padlx-form__input" id="bwpx-enquiry-message" name="bwpx[message]" rows="4" maxlength="2000" placeholder="<?php echo esc_attr( Blocks::text( $attributes['messagePlaceholder'] ?? '' ) ); ?>"><?php echo esc_textarea( $padlx_value( 'message' ) ); ?></textarea>
					</div>
				<?php endif; ?>

				<?php \BlueWorx\PadlX\human_check_fields(); ?>

				<div class="padlx-form__submit">
					<button class="padlx-button" type="submit"><?php echo esc_html( $padlx_submit ); ?></button>
					<?php if ( '' !== $padlx_fine ) : ?>
						<p class="padlx-small padlx-muted"><?php echo $padlx_fine; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></p>
					<?php endif; ?>
				</div>
			</form>
		<?php endif; ?>
	</div>
</section>
