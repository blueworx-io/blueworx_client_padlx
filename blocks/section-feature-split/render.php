<?php
/**
 * The feature split section, drawn on the server.
 *
 * @package BlueWorx_Client_PadlX
 *
 * @var array $attributes The block's attributes.
 */

use BlueWorx\PadlX\Blocks;

defined( 'ABSPATH' ) || exit;

$padlx_image   = Blocks::text( $attributes['imageUrl'] ?? '' );
$padlx_eyebrow = Blocks::text( $attributes['eyebrow'] ?? '' );
$padlx_heading = Blocks::inline( $attributes['heading'] ?? '' );
$padlx_text    = Blocks::inline( $attributes['text'] ?? '' );
$padlx_rows    = Blocks::items( $attributes['rows'] ?? array(), array( 'label', 'value' ) );
$padlx_button  = Blocks::link( $attributes['buttonLabel'] ?? '', $attributes['buttonUrl'] ?? '', 'padlx-button' );
?>
<section <?php echo Blocks::wrapper( 'padlx-feature-split', $attributes['anchor'] ?? '', $attributes['accent'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
	<div class="padlx-section__inner padlx-feature-split__inner">
		<?php if ( '' !== $padlx_image ) : ?>
			<img class="padlx-feature-split__photo" src="<?php echo esc_url( $padlx_image ); ?>" alt="<?php echo esc_attr( Blocks::text( $attributes['imageAlt'] ?? '' ) ); ?>" loading="lazy" decoding="async">
		<?php endif; ?>
		<div class="padlx-feature-split__content">
			<?php if ( '' !== $padlx_eyebrow ) : ?>
				<p class="padlx-eyebrow padlx-muted"><?php echo esc_html( $padlx_eyebrow ); ?></p>
			<?php endif; ?>
			<?php if ( '' !== $padlx_heading ) : ?>
				<h2 class="padlx-h2"><?php echo $padlx_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></h2>
			<?php endif; ?>
			<?php if ( '' !== $padlx_text ) : ?>
				<p class="padlx-body padlx-muted"><?php echo $padlx_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></p>
			<?php endif; ?>
			<?php if ( $padlx_rows ) : ?>
				<dl class="padlx-feature-split__rows">
					<?php foreach ( $padlx_rows as $padlx_row ) : ?>
						<div class="padlx-feature-split__row">
							<dt><?php echo esc_html( $padlx_row['label'] ); ?></dt>
							<dd><?php echo esc_html( $padlx_row['value'] ); ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
			<?php endif; ?>
			<?php if ( '' !== $padlx_button ) : ?>
				<div class="padlx-buttons"><?php echo $padlx_button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in Blocks::link(). ?></div>
			<?php endif; ?>
		</div>
	</div>
</section>
