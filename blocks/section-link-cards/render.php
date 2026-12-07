<?php
/**
 * The link cards section, drawn on the server. The whole card is clickable through its one link.
 *
 * @package BlueWorx_Client_PadlX
 *
 * @var array $attributes The block's attributes.
 */

use BlueWorx\PadlX\Blocks;

defined( 'ABSPATH' ) || exit;

$padlx_heading = Blocks::inline( $attributes['heading'] ?? '' );
$padlx_text    = Blocks::inline( $attributes['text'] ?? '' );
$padlx_cards   = Blocks::items( $attributes['cards'] ?? array(), array( 'tone', 'imageUrl', 'imageAlt', 'title', 'text', 'linkLabel', 'linkUrl' ) );
?>
<section <?php echo Blocks::wrapper( 'padlx-link-cards', $attributes['anchor'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
	<div class="padlx-section__inner">
		<?php if ( '' !== $padlx_heading ) : ?>
			<h2 class="padlx-h2"><?php echo $padlx_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></h2>
		<?php endif; ?>
		<?php if ( '' !== $padlx_text ) : ?>
			<p class="padlx-lede"><?php echo $padlx_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></p>
		<?php endif; ?>
		<?php if ( $padlx_cards ) : ?>
			<ul class="padlx-link-cards__cards" role="list">
				<?php foreach ( $padlx_cards as $padlx_card ) : ?>
					<?php $padlx_tone = in_array( $padlx_card['tone'], array( 'terracotta', 'olive', 'navy', 'charcoal', 'tan' ), true ) ? $padlx_card['tone'] : 'olive'; ?>
					<li class="padlx-link-card padlx-tone--<?php echo esc_attr( $padlx_tone ); ?>">
						<?php if ( '' !== $padlx_card['imageUrl'] ) : ?>
							<img class="padlx-link-card__photo" src="<?php echo esc_url( $padlx_card['imageUrl'] ); ?>" alt="<?php echo esc_attr( $padlx_card['imageAlt'] ); ?>" loading="lazy" decoding="async">
						<?php endif; ?>
						<div class="padlx-link-card__words">
							<?php if ( '' !== $padlx_card['title'] ) : ?>
								<h3 class="padlx-h3"><?php echo esc_html( $padlx_card['title'] ); ?></h3>
							<?php endif; ?>
							<?php if ( '' !== $padlx_card['text'] ) : ?>
								<p class="padlx-small"><?php echo esc_html( $padlx_card['text'] ); ?></p>
							<?php endif; ?>
							<?php echo Blocks::link( $padlx_card['linkLabel'], $padlx_card['linkUrl'], 'padlx-arrow-link padlx-link-card__link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in Blocks::link(). ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
