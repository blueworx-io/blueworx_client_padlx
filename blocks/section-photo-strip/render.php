<?php
/**
 * The photo strip, drawn on the server: a row of photos on a dark band. On phones the row scrolls sideways.
 *
 * @package BlueWorx_Client_PadlX
 *
 * @var array $attributes The block's attributes.
 */

use BlueWorx\PadlX\Blocks;

defined( 'ABSPATH' ) || exit;

$padlx_photos = array_values(
	array_filter(
		Blocks::items( $attributes['photos'] ?? array(), array( 'imageUrl', 'imageAlt' ) ),
		static function ( $photo ) {
			return '' !== $photo['imageUrl'];
		}
	)
);
if ( ! $padlx_photos ) {
	return;
}
?>
<section <?php echo Blocks::wrapper( 'padlx-photo-strip', $attributes['anchor'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
	<div class="padlx-photo-strip__row" role="region" tabindex="0" aria-label="<?php esc_attr_e( 'Photos', 'blueworx-client-padlx' ); ?>">
		<?php foreach ( $padlx_photos as $padlx_photo ) : ?>
			<img class="padlx-photo-strip__photo" src="<?php echo esc_url( $padlx_photo['imageUrl'] ); ?>" alt="<?php echo esc_attr( $padlx_photo['imageAlt'] ); ?>" loading="lazy" decoding="async">
		<?php endforeach; ?>
	</div>
</section>
