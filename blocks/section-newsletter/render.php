<?php
/**
 * The newsletter section, drawn on the server: a heading and line, a first name and email sign-up
 * that adds people to a Klaviyo list (includes/newsletter.php), then a row of buttons.
 *
 * @package BlueWorx_Client_PadlX
 *
 * @var array $attributes The block's attributes.
 */

use BlueWorx\PadlX\Blocks;

defined( 'ABSPATH' ) || exit;

$padlx_state   = \BlueWorx\PadlX\newsletter_state();
$padlx_values  = $padlx_state['values'];
$padlx_errors  = $padlx_state['errors'];
$padlx_heading = Blocks::inline( $attributes['heading'] ?? '' );
$padlx_text    = Blocks::inline( $attributes['text'] ?? '' );
$padlx_submit  = Blocks::text( $attributes['submitLabel'] ?? '' );
$padlx_thanks  = Blocks::inline( $attributes['thanks'] ?? '' );
$padlx_links   = '';
foreach ( Blocks::items( $attributes['links'] ?? array(), array( 'label', 'url' ) ) as $padlx_link ) {
	$padlx_links .= Blocks::link( $padlx_link['label'], $padlx_link['url'], 'padlx-button padlx-button--outline' );
}
$padlx_value = static function ( $key ) use ( $padlx_values ) {
	return isset( $padlx_values[ $key ] ) ? (string) $padlx_values[ $key ] : '';
};
?>
<section <?php echo Blocks::wrapper( 'padlx-newsletter', $attributes['anchor'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
	<div class="padlx-section__inner padlx-newsletter__inner">
		<?php if ( '' !== $padlx_heading ) : ?>
			<h2 class="padlx-h1"><?php echo $padlx_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></h2>
		<?php endif; ?>
		<?php if ( '' !== $padlx_text ) : ?>
			<p class="padlx-lede"><?php echo $padlx_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></p>
		<?php endif; ?>

		<div id="bwpx-newsletter" class="padlx-newsletter__signup">
			<?php if ( $padlx_state['sent'] ) : ?>
				<p class="padlx-body padlx-newsletter__thanks" role="status"><?php echo '' !== $padlx_thanks ? $padlx_thanks : esc_html__( "Thanks, you're on the list.", 'blueworx-client-padlx' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></p>
			<?php else : ?>
				<form class="padlx-newsletter__form" method="post" action="<?php echo esc_url( get_permalink() ); ?>#bwpx-newsletter" novalidate>
					<input type="hidden" name="bwpx_action" value="<?php echo esc_attr( \BlueWorx\PadlX\NEWSLETTER_ACTION ); ?>">
					<?php wp_nonce_field( \BlueWorx\PadlX\NEWSLETTER_ACTION, '_bwpx_nonce' ); ?>
					<div class="padlx-visually-hidden" aria-hidden="true">
						<label>Leave this empty <input type="text" name="bwpx_website" tabindex="-1" autocomplete="off"></label>
					</div>
					<?php if ( '' !== $padlx_state['message'] ) : ?>
						<p class="padlx-small padlx-newsletter__notice" role="alert"><?php echo esc_html( $padlx_state['message'] ); ?></p>
					<?php endif; ?>
					<div class="padlx-newsletter__fields">
						<label class="padlx-newsletter__field padlx-newsletter__field--name">
							<span class="padlx-visually-hidden"><?php esc_html_e( 'First name', 'blueworx-client-padlx' ); ?></span>
							<input class="padlx-newsletter__input" type="text" name="bwpx[first_name]" autocomplete="given-name" placeholder="<?php esc_attr_e( 'First Name', 'blueworx-client-padlx' ); ?>" value="<?php echo esc_attr( $padlx_value( 'first_name' ) ); ?>">
						</label>
						<label class="padlx-newsletter__field padlx-newsletter__field--email">
							<span class="padlx-visually-hidden"><?php esc_html_e( 'Email address', 'blueworx-client-padlx' ); ?></span>
							<input class="padlx-newsletter__input" type="email" name="bwpx[email]" autocomplete="email" required placeholder="<?php esc_attr_e( 'Enter email address', 'blueworx-client-padlx' ); ?>" value="<?php echo esc_attr( $padlx_value( 'email' ) ); ?>"<?php echo isset( $padlx_errors['email'] ) ? ' aria-invalid="true" aria-describedby="bwpx-newsletter-email-error"' : ''; ?>>
						</label>
						<button class="padlx-button" type="submit"><?php echo esc_html( '' !== $padlx_submit ? $padlx_submit : __( 'Submit', 'blueworx-client-padlx' ) ); ?></button>
					</div>
					<?php if ( isset( $padlx_errors['email'] ) ) : ?>
						<p class="padlx-small padlx-newsletter__notice" id="bwpx-newsletter-email-error"><?php echo esc_html( $padlx_errors['email'] ); ?></p>
					<?php endif; ?>
					<?php \BlueWorx\PadlX\human_check_fields(); ?>
				</form>
			<?php endif; ?>
		</div>

		<?php if ( '' !== $padlx_links ) : ?>
			<div class="padlx-buttons padlx-newsletter__links"><?php echo $padlx_links; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in Blocks::link(). ?></div>
		<?php endif; ?>
	</div>
</section>
