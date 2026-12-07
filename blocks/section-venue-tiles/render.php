<?php
/**
 * The venue tiles section, drawn on the server.
 *
 * @package BlueWorx_Client_PadlX
 *
 * @var array $attributes The block's attributes.
 */

use BlueWorx\PadlX\Blocks;

defined( 'ABSPATH' ) || exit;

$padlx_heading = Blocks::inline( $attributes['heading'] ?? '' );
$padlx_tiles   = Blocks::items( $attributes['tiles'] ?? array(), array( 'imageUrl', 'imageAlt', 'tag', 'name', 'text' ) );
?>
<section <?php echo Blocks::wrapper( 'padlx-venue-tiles', $attributes['anchor'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
	<div class="padlx-section__inner">
		<?php if ( '' !== $padlx_heading ) : ?>
			<h2 class="padlx-h2"><?php echo $padlx_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></h2>
		<?php endif; ?>
		<?php if ( $padlx_tiles ) : ?>
			<ul class="padlx-venue-tiles__tiles" role="list">
				<?php foreach ( $padlx_tiles as $padlx_tile ) : ?>
					<li class="padlx-venue-tile">
						<?php if ( '' !== $padlx_tile['imageUrl'] ) : ?>
							<img class="padlx-venue-tile__photo" src="<?php echo esc_url( $padlx_tile['imageUrl'] ); ?>" alt="<?php echo esc_attr( $padlx_tile['imageAlt'] ); ?>" loading="lazy" decoding="async">
						<?php endif; ?>
						<div class="padlx-venue-tile__words">
							<?php if ( '' !== $padlx_tile['tag'] ) : ?>
								<p class="padlx-tag"><?php echo esc_html( $padlx_tile['tag'] ); ?></p>
							<?php endif; ?>
							<?php if ( '' !== $padlx_tile['name'] ) : ?>
								<h3 class="padlx-h3"><?php echo esc_html( $padlx_tile['name'] ); ?></h3>
							<?php endif; ?>
							<?php if ( '' !== $padlx_tile['text'] ) : ?>
								<p class="padlx-small"><?php echo esc_html( $padlx_tile['text'] ); ?></p>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
