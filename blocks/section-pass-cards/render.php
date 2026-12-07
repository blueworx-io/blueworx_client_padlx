<?php
/**
 * The pass cards, drawn on the server: an intro on the left and a price card per pack on the right,
 * each with its details and a button to buy.
 *
 * @package BlueWorx_Client_PadlX
 *
 * @var array $attributes The block's attributes.
 */

use BlueWorx\PadlX\Blocks;

defined( 'ABSPATH' ) || exit;

$padlx_tone    = 'bg' === ( $attributes['tone'] ?? '' ) ? 'bg' : 'surface';
$padlx_eyebrow = Blocks::text( $attributes['eyebrow'] ?? '' );
$padlx_heading = Blocks::inline( $attributes['heading'] ?? '' );
$padlx_text    = Blocks::inline( $attributes['text'] ?? '' );
$padlx_note    = Blocks::inline( $attributes['note'] ?? '' );
$padlx_cards   = Blocks::items(
	$attributes['cards'] ?? array(),
	array( 'tag', 'title', 'price', 'priceNote', 'buttonLabel', 'buttonUrl' ),
	array( 'rows' => array( 'label', 'value' ) )
);
?>
<section <?php echo Blocks::wrapper( 'padlx-pass-cards padlx-pass-cards--' . $padlx_tone, $attributes['anchor'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
	<div class="padlx-section__inner padlx-pass-cards__inner">
		<div class="padlx-pass-cards__intro">
			<?php if ( '' !== $padlx_eyebrow ) : ?>
				<p class="padlx-eyebrow"><?php echo esc_html( $padlx_eyebrow ); ?></p>
			<?php endif; ?>
			<?php if ( '' !== $padlx_heading ) : ?>
				<h2 class="padlx-h2"><?php echo $padlx_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></h2>
			<?php endif; ?>
			<?php if ( '' !== $padlx_text ) : ?>
				<p class="padlx-body"><?php echo $padlx_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></p>
			<?php endif; ?>
			<?php if ( '' !== $padlx_note ) : ?>
				<p class="padlx-small padlx-muted"><?php echo $padlx_note; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></p>
			<?php endif; ?>
		</div>
		<?php if ( $padlx_cards ) : ?>
			<ul class="padlx-pass-cards__cards" role="list">
				<?php foreach ( $padlx_cards as $padlx_card ) : ?>
					<li class="padlx-pass-card">
						<?php if ( '' !== $padlx_card['tag'] ) : ?>
							<p class="padlx-tag"><?php echo esc_html( $padlx_card['tag'] ); ?></p>
						<?php endif; ?>
						<?php if ( '' !== $padlx_card['title'] ) : ?>
							<h3 class="padlx-h3"><?php echo esc_html( $padlx_card['title'] ); ?></h3>
						<?php endif; ?>
						<?php if ( '' !== $padlx_card['price'] ) : ?>
							<p class="padlx-pass-card__price">
								<span class="padlx-h2"><?php echo esc_html( $padlx_card['price'] ); ?></span>
								<?php if ( '' !== $padlx_card['priceNote'] ) : ?>
									<span class="padlx-small padlx-muted"><?php echo esc_html( $padlx_card['priceNote'] ); ?></span>
								<?php endif; ?>
							</p>
						<?php endif; ?>
						<?php if ( $padlx_card['rows'] ) : ?>
							<dl class="padlx-pass-card__rows">
								<?php foreach ( $padlx_card['rows'] as $padlx_row ) : ?>
									<div class="padlx-pass-card__row">
										<dt><?php echo esc_html( $padlx_row['label'] ); ?></dt>
										<dd class="padlx-muted"><?php echo esc_html( $padlx_row['value'] ); ?></dd>
									</div>
								<?php endforeach; ?>
							</dl>
						<?php endif; ?>
						<?php echo Blocks::link( $padlx_card['buttonLabel'], $padlx_card['buttonUrl'], 'padlx-button padlx-pass-card__button' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in Blocks::link(). ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
