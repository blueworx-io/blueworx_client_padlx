<?php
/**
 * The programme grid section, drawn on the server.
 *
 * @package BlueWorx_Client_PadlX
 *
 * @var array $attributes The block's attributes.
 */

use BlueWorx\PadlX\Blocks;

defined( 'ABSPATH' ) || exit;

$padlx_heading = Blocks::inline( $attributes['heading'] ?? '' );
$padlx_text    = Blocks::inline( $attributes['text'] ?? '' );
$padlx_cards   = Blocks::items( $attributes['cards'] ?? array(), array( 'title', 'text', 'detail' ), array( 'links' => array( 'label', 'url' ) ) );
?>
<section <?php echo Blocks::wrapper( 'padlx-programme-grid', $attributes['anchor'] ?? '', $attributes['accent'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
	<div class="padlx-section__inner">
		<?php if ( '' !== $padlx_heading . $padlx_text ) : ?>
			<div class="padlx-programme-grid__intro">
				<?php if ( '' !== $padlx_heading ) : ?>
					<h2 class="padlx-h2"><?php echo $padlx_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></h2>
				<?php endif; ?>
				<?php if ( '' !== $padlx_text ) : ?>
					<p class="padlx-body padlx-muted"><?php echo $padlx_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<?php if ( $padlx_cards ) : ?>
			<ul class="padlx-programme-grid__cards" role="list">
				<?php foreach ( $padlx_cards as $padlx_card ) : ?>
					<li class="padlx-programme-card">
						<?php if ( '' !== $padlx_card['title'] ) : ?>
							<h3 class="padlx-h3"><?php echo esc_html( $padlx_card['title'] ); ?></h3>
						<?php endif; ?>
						<?php if ( '' !== $padlx_card['text'] ) : ?>
							<p class="padlx-small"><?php echo esc_html( $padlx_card['text'] ); ?></p>
						<?php endif; ?>
						<?php if ( '' !== $padlx_card['detail'] ) : ?>
							<p class="padlx-programme-card__detail"><?php echo nl2br( esc_html( $padlx_card['detail'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped first. ?></p>
						<?php endif; ?>
						<?php
						$padlx_links = '';
						foreach ( $padlx_card['links'] as $padlx_link ) {
							$padlx_links .= Blocks::link( $padlx_link['label'], $padlx_link['url'], 'padlx-arrow-link' );
						}
						?>
						<?php if ( '' !== $padlx_links ) : ?>
							<div class="padlx-programme-card__links"><?php echo $padlx_links; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in Blocks::link(). ?></div>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
