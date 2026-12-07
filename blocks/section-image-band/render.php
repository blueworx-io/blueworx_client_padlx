<?php
/**
 * The photo band, drawn on the server: one wide photo across the page.
 *
 * @package BlueWorx_Client_PadlX
 *
 * @var array $attributes The block's attributes.
 */

use BlueWorx\PadlX\Blocks;

defined( 'ABSPATH' ) || exit;

$padlx_image = Blocks::text( $attributes['imageUrl'] ?? '' );
if ( '' === $padlx_image ) {
	return;
}
?>
<section <?php echo Blocks::wrapper( 'padlx-image-band', $attributes['anchor'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
	<img class="padlx-image-band__photo" src="<?php echo esc_url( $padlx_image ); ?>" alt="<?php echo esc_attr( Blocks::text( $attributes['imageAlt'] ?? '' ) ); ?>" loading="lazy" decoding="async">
</section>
