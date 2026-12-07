<?php
/**
 * The gift voucher section, drawn on the server: a voucher preview on the left, the request form on
 * the right. Sending it is handled in includes/vouchers.php; once sent, a thank-you card takes the
 * form's place. view.js keeps the preview, total and button in step with the amount chosen.
 *
 * @package BlueWorx_Client_PadlX
 *
 * @var array $attributes The block's attributes.
 */

use BlueWorx\PadlX\Blocks;

defined( 'ABSPATH' ) || exit;

$padlx_settings = \BlueWorx\PadlX\voucher_settings( $attributes );
$padlx_state    = \BlueWorx\PadlX\voucher_state();
$padlx_values   = $padlx_state['values'];
$padlx_errors   = $padlx_state['errors'];
$padlx_amount   = isset( $padlx_values['amount'] ) ? (int) $padlx_values['amount'] : $padlx_settings['default'];
$padlx_total    = ! empty( $padlx_values['total'] ) ? (int) $padlx_values['total'] : $padlx_amount;
$padlx_submit   = Blocks::text( $attributes['submitLabel'] ?? '' );
$padlx_submit   = '' !== $padlx_submit ? $padlx_submit : __( 'Request gift voucher', 'blueworx-client-padlx' );
$padlx_note     = Blocks::inline( $attributes['note'] ?? '' );
$padlx_fine     = Blocks::inline( $attributes['finePrint'] ?? '' );
$padlx_heading  = Blocks::inline( $attributes['heading'] ?? '' );
$padlx_when     = ( $padlx_values['when'] ?? 'now' ) === 'date' ? 'date' : 'now';

$padlx_error = static function ( $key ) use ( $padlx_errors ) {
	if ( empty( $padlx_errors[ $key ] ) ) {
		return '';
	}
	return sprintf( '<p class="padlx-form__error" id="bwpx-voucher-%s-error">%s</p>', esc_attr( $key ), esc_html( $padlx_errors[ $key ] ) );
};
$padlx_invalid = static function ( $key ) use ( $padlx_errors ) {
	return isset( $padlx_errors[ $key ] ) ? sprintf( ' aria-invalid="true" aria-describedby="bwpx-voucher-%s-error"', esc_attr( $key ) ) : '';
};
$padlx_value = static function ( $key ) use ( $padlx_values ) {
	return isset( $padlx_values[ $key ] ) ? (string) $padlx_values[ $key ] : '';
};
$padlx_field = static function ( $key, $label, $type, $placeholder, $autocomplete = '' ) use ( $padlx_value, $padlx_invalid, $padlx_error ) {
	printf(
		'<div class="padlx-form__field"><label class="padlx-form__label" for="bwpx-voucher-%1$s">%2$s</label><input class="padlx-form__input" id="bwpx-voucher-%1$s" type="%3$s" name="bwpx[%1$s]" required placeholder="%4$s" value="%5$s"%6$s%7$s>%8$s</div>',
		esc_attr( $key ),
		esc_html( $label ),
		esc_attr( $type ),
		esc_attr( $placeholder ),
		esc_attr( $padlx_value( $key ) ),
		$autocomplete ? ' autocomplete="' . esc_attr( $autocomplete ) . '"' : '',
		$padlx_invalid( $key ), // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
		$padlx_error( $key ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper.
	);
};
?>
<section <?php echo Blocks::wrapper( 'padlx-gift-voucher', $attributes['anchor'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
	<div class="padlx-section__inner padlx-gift-voucher__inner" id="bwpx-voucher">
		<div class="padlx-gift-voucher__preview">
			<div class="padlx-gift-voucher__card" aria-hidden="true">
				<img class="padlx-gift-voucher__logo" src="<?php echo esc_url( Blocks::photo( 'logo-light.svg' ) ); ?>" alt="" width="160" height="32">
				<p class="padlx-eyebrow"><?php echo esc_html( Blocks::text( $attributes['cardLabel'] ?? '' ) ?: __( 'Gift voucher', 'blueworx-client-padlx' ) ); ?></p>
				<p class="padlx-gift-voucher__amount" data-padlx-voucher-show><?php echo esc_html( \BlueWorx\PadlX\voucher_money( $padlx_total ) ); ?></p>
				<?php if ( '' !== Blocks::text( $attributes['cardText'] ?? '' ) ) : ?>
					<p class="padlx-small"><?php echo esc_html( Blocks::text( $attributes['cardText'] ) ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( '' !== $padlx_note ) : ?>
				<p class="padlx-small padlx-muted"><?php echo $padlx_note; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></p>
			<?php endif; ?>
		</div>

		<?php if ( $padlx_state['sent'] ) : ?>
			<div class="padlx-gift-voucher__form padlx-gift-voucher__thanks" role="status" tabindex="-1">
				<h2 class="padlx-h3"><?php echo esc_html( Blocks::text( $attributes['thanksHeading'] ?? '' ) ?: __( "Thanks, we've got your request", 'blueworx-client-padlx' ) ); ?></h2>
				<?php if ( '' !== Blocks::text( $attributes['thanksText'] ?? '' ) ) : ?>
					<p class="padlx-body padlx-muted"><?php echo Blocks::inline( $attributes['thanksText'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></p>
				<?php endif; ?>
			</div>
		<?php else : ?>
			<form class="padlx-gift-voucher__form padlx-form" method="post" action="<?php echo esc_url( get_permalink() ); ?>#bwpx-voucher" novalidate data-padlx-voucher>
				<input type="hidden" name="bwpx_action" value="<?php echo esc_attr( \BlueWorx\PadlX\VOUCHER_ACTION ); ?>">
				<?php wp_nonce_field( \BlueWorx\PadlX\VOUCHER_ACTION, '_bwpx_nonce' ); ?>
				<div class="padlx-visually-hidden" aria-hidden="true">
					<label>Leave this empty <input type="text" name="bwpx_website" tabindex="-1" autocomplete="off"></label>
				</div>

				<?php if ( '' !== $padlx_heading ) : ?>
					<h2 class="padlx-h3"><?php echo $padlx_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></h2>
				<?php endif; ?>

				<?php if ( '' !== $padlx_state['message'] ) : ?>
					<p class="padlx-form__notice" role="alert"><?php echo esc_html( $padlx_state['message'] ); ?></p>
				<?php endif; ?>

				<?php if ( $padlx_settings['amounts'] ) : ?>
					<fieldset class="padlx-form__field">
						<legend class="padlx-form__label"><?php esc_html_e( 'Choose an amount', 'blueworx-client-padlx' ); ?></legend>
						<div class="padlx-form__chips">
							<?php foreach ( $padlx_settings['amounts'] as $padlx_option ) : ?>
								<label class="padlx-form__chip">
									<input type="radio" name="bwpx[amount]" value="<?php echo esc_attr( $padlx_option ); ?>"<?php checked( $padlx_amount, $padlx_option ); ?>>
									<span><?php echo esc_html( \BlueWorx\PadlX\voucher_money( $padlx_option ) ); ?></span>
								</label>
							<?php endforeach; ?>
						</div>
						<?php echo $padlx_error( 'amount' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?>
					</fieldset>
				<?php endif; ?>

				<div class="padlx-form__field">
					<label class="padlx-form__label" for="bwpx-voucher-custom"><?php esc_html_e( 'Or enter an amount', 'blueworx-client-padlx' ); ?></label>
					<div class="padlx-gift-voucher__dollar">
						<input class="padlx-form__input" id="bwpx-voucher-custom" type="text" name="bwpx[custom]" inputmode="numeric" pattern="[0-9]*" autocomplete="off" value="<?php echo esc_attr( $padlx_value( 'custom' ) ); ?>" aria-describedby="bwpx-voucher-custom-help"<?php echo isset( $padlx_errors['custom'] ) ? ' aria-invalid="true"' : ''; ?>>
					</div>
					<p class="padlx-visually-hidden" id="bwpx-voucher-custom-help">
						<?php
						/* translators: 1: lowest amount, 2: highest amount */
						echo esc_html( sprintf( __( 'Whole dollars, from %1$s to %2$s.', 'blueworx-client-padlx' ), \BlueWorx\PadlX\voucher_money( \BlueWorx\PadlX\VOUCHER_MIN ), \BlueWorx\PadlX\voucher_money( \BlueWorx\PadlX\VOUCHER_MAX ) ) );
						?>
					</p>
					<?php echo $padlx_error( 'custom' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?>
				</div>

				<div class="padlx-form__row">
					<?php
					$padlx_field( 'recipient_name', __( 'Recipient’s name', 'blueworx-client-padlx' ), 'text', __( 'Their name', 'blueworx-client-padlx' ) );
					$padlx_field( 'recipient_email', __( 'Recipient’s email', 'blueworx-client-padlx' ), 'email', 'their@email.com' );
					?>
				</div>

				<div class="padlx-form__row">
					<?php
					$padlx_field( 'from', __( 'From', 'blueworx-client-padlx' ), 'text', __( 'Your name', 'blueworx-client-padlx' ), 'name' );
					$padlx_field( 'email', __( 'Your email', 'blueworx-client-padlx' ), 'email', 'you@email.com', 'email' );
					?>
				</div>

				<div class="padlx-form__field">
					<label class="padlx-form__label" for="bwpx-voucher-message"><?php esc_html_e( 'Message (optional)', 'blueworx-client-padlx' ); ?></label>
					<textarea class="padlx-form__input" id="bwpx-voucher-message" name="bwpx[message]" rows="4" maxlength="500" placeholder="<?php esc_attr_e( 'Add a personal message', 'blueworx-client-padlx' ); ?>"><?php echo esc_textarea( $padlx_value( 'message' ) ); ?></textarea>
				</div>

				<fieldset class="padlx-form__field">
					<legend class="padlx-form__label"><?php esc_html_e( 'When should we send it?', 'blueworx-client-padlx' ); ?></legend>
					<div class="padlx-form__chips">
						<label class="padlx-form__chip">
							<input type="radio" name="bwpx[when]" value="now"<?php checked( $padlx_when, 'now' ); ?>>
							<span><?php esc_html_e( 'Now', 'blueworx-client-padlx' ); ?></span>
						</label>
						<label class="padlx-form__chip">
							<input type="radio" name="bwpx[when]" value="date"<?php checked( $padlx_when, 'date' ); ?>>
							<span><?php esc_html_e( 'On a date', 'blueworx-client-padlx' ); ?></span>
						</label>
					</div>
					<div class="padlx-gift-voucher__date">
						<label class="padlx-form__label" for="bwpx-voucher-send_on"><?php esc_html_e( 'Send it on', 'blueworx-client-padlx' ); ?></label>
						<input class="padlx-form__input" id="bwpx-voucher-send_on" type="date" name="bwpx[send_on]" min="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>" value="<?php echo esc_attr( $padlx_value( 'send_on' ) ); ?>"<?php echo $padlx_invalid( 'send_on' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?>>
						<?php echo $padlx_error( 'send_on' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?>
					</div>
				</fieldset>

				<?php \BlueWorx\PadlX\human_check_fields(); ?>

				<div class="padlx-gift-voucher__submit">
					<p class="padlx-gift-voucher__total">
						<span><?php esc_html_e( 'Total', 'blueworx-client-padlx' ); ?></span>
						<strong data-padlx-voucher-show><?php echo esc_html( \BlueWorx\PadlX\voucher_money( $padlx_total ) ); ?></strong>
					</p>
					<button class="padlx-button" type="submit">
						<?php echo esc_html( $padlx_submit ); ?><span data-padlx-voucher-label>&nbsp;· <?php echo esc_html( \BlueWorx\PadlX\voucher_money( $padlx_total ) ); ?></span>
					</button>
					<?php if ( '' !== $padlx_fine ) : ?>
						<p class="padlx-small padlx-muted"><?php echo $padlx_fine; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></p>
					<?php endif; ?>
				</div>
			</form>
		<?php endif; ?>
	</div>
</section>
