<?php
/**
 * The locations section, drawn on the server: a heading, a line and a button, then a photo card per
 * centre. A card with details turns over on wide screens when pointed at or tabbed to; on smaller
 * screens its details sit under the photo.
 *
 * @package BlueWorx_Client_PadlX
 *
 * @var array $attributes The block's attributes.
 */

use BlueWorx\PadlX\Blocks;

defined( 'ABSPATH' ) || exit;

$padlx_heading = Blocks::inline( $attributes['heading'] ?? '' );
$padlx_text    = Blocks::inline( $attributes['text'] ?? '' );
$padlx_button  = Blocks::link( $attributes['buttonLabel'] ?? '', $attributes['buttonUrl'] ?? '', 'padlx-button' );
$padlx_venues  = Blocks::items(
	$attributes['venues'] ?? array(),
	array( 'status', 'name', 'imageUrl', 'imageAlt', 'address', 'text' ),
	array( 'rows' => array( 'label', 'value', 'note' ) )
);
?>
<section <?php echo Blocks::wrapper( 'padlx-locations', $attributes['anchor'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
	<div class="padlx-section__inner padlx-locations__inner">
		<div class="padlx-locations__intro">
			<?php if ( '' !== $padlx_heading ) : ?>
				<h2 class="padlx-h1"><?php echo $padlx_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></h2>
			<?php endif; ?>
			<?php if ( '' !== $padlx_text ) : ?>
				<p class="padlx-lede"><?php echo $padlx_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></p>
			<?php endif; ?>
			<?php if ( '' !== $padlx_button ) : ?>
				<div class="padlx-buttons"><?php echo $padlx_button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in Blocks::link(). ?></div>
			<?php endif; ?>
		</div>
		<?php if ( $padlx_venues ) : ?>
			<ul class="padlx-locations__cards" role="list">
				<?php foreach ( $padlx_venues as $padlx_venue ) : ?>
					<?php $padlx_has_back = '' !== $padlx_venue['address'] || '' !== $padlx_venue['text'] || $padlx_venue['rows']; ?>
					<li class="padlx-location<?php echo $padlx_has_back ? ' padlx-location--turns' : ''; ?>"<?php echo $padlx_has_back ? ' tabindex="0"' : ''; ?>>
						<div class="padlx-location__card">
							<div class="padlx-location__front">
								<?php if ( '' !== $padlx_venue['imageUrl'] ) : ?>
									<img class="padlx-location__photo" src="<?php echo esc_url( $padlx_venue['imageUrl'] ); ?>" alt="<?php echo esc_attr( $padlx_venue['imageAlt'] ); ?>" loading="lazy" decoding="async">
								<?php endif; ?>
								<div class="padlx-location__words">
									<?php if ( '' !== $padlx_venue['status'] ) : ?>
										<p class="padlx-eyebrow padlx-location__status"><?php echo esc_html( $padlx_venue['status'] ); ?></p>
									<?php endif; ?>
									<?php if ( '' !== $padlx_venue['name'] ) : ?>
										<h3 class="padlx-h2"><?php echo esc_html( $padlx_venue['name'] ); ?></h3>
									<?php endif; ?>
								</div>
							</div>
							<?php if ( $padlx_has_back ) : ?>
								<div class="padlx-location__back">
									<?php if ( '' !== $padlx_venue['address'] ) : ?>
										<p class="padlx-eyebrow padlx-location__address"><?php echo esc_html( $padlx_venue['address'] ); ?></p>
									<?php endif; ?>
									<?php if ( '' !== $padlx_venue['text'] ) : ?>
										<p class="padlx-small"><?php echo esc_html( $padlx_venue['text'] ); ?></p>
									<?php endif; ?>
									<?php if ( $padlx_venue['rows'] ) : ?>
										<dl class="padlx-location__rows">
											<?php foreach ( $padlx_venue['rows'] as $padlx_row ) : ?>
												<div class="padlx-location__row">
													<dt class="padlx-eyebrow"><?php echo esc_html( $padlx_row['label'] ); ?></dt>
													<?php if ( '' !== $padlx_row['value'] ) : ?>
														<dd class="padlx-body"><?php echo esc_html( $padlx_row['value'] ); ?></dd>
													<?php endif; ?>
													<?php if ( '' !== $padlx_row['note'] ) : ?>
														<dd class="padlx-small"><?php echo nl2br( esc_html( $padlx_row['note'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped first. ?></dd>
													<?php endif; ?>
												</div>
											<?php endforeach; ?>
										</dl>
									<?php endif; ?>
								</div>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
