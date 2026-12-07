<?php
/**
 * The call-to-action band, drawn on the server.
 *
 * @package BlueWorx_Client_PadlX
 *
 * @var array $attributes The block's attributes.
 */

use BlueWorx\PadlX\Blocks;

defined( 'ABSPATH' ) || exit;

$padlx_tone    = in_array( $attributes['tone'] ?? '', array( 'terracotta', 'olive', 'navy', 'charcoal' ), true ) ? $attributes['tone'] : 'terracotta';
$padlx_heading = Blocks::inline( $attributes['heading'] ?? '' );
$padlx_text    = Blocks::inline( $attributes['text'] ?? '' );
$padlx_buttons = Blocks::link( $attributes['buttonLabel'] ?? '', $attributes['buttonUrl'] ?? '', 'padlx-button padlx-button--light' )
	. Blocks::link( $attributes['buttonTwoLabel'] ?? '', $attributes['buttonTwoUrl'] ?? '', 'padlx-button padlx-button--light' );
?>
<section <?php echo Blocks::wrapper( 'padlx-cta-band padlx-tone--' . $padlx_tone, $attributes['anchor'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
	<img class="padlx-cta-band__wave" src="<?php echo esc_url( Blocks::photo( 'wave.png' ) ); ?>" alt="" loading="lazy" decoding="async">
	<div class="padlx-section__inner padlx-cta-band__inner">
		<?php if ( '' !== $padlx_heading ) : ?>
			<h2 class="padlx-display"><?php echo $padlx_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></h2>
		<?php endif; ?>
		<?php if ( '' !== $padlx_text ) : ?>
			<p class="padlx-body"><?php echo $padlx_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></p>
		<?php endif; ?>
		<?php if ( '' !== $padlx_buttons ) : ?>
			<div class="padlx-buttons"><?php echo $padlx_buttons; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in Blocks::link(). ?></div>
		<?php endif; ?>
	</div>
</section>
