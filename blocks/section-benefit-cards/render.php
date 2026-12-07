<?php
/**
 * The benefit cards, drawn on the server: a centred heading and line, then brown cards each with an
 * icon, a title and a few words.
 *
 * @package BlueWorx_Client_PadlX
 *
 * @var array $attributes The block's attributes.
 */

use BlueWorx\PadlX\Blocks;

defined( 'ABSPATH' ) || exit;

$padlx_icons   = array( 'courts', 'lifestyle', 'recover', 'coaching' );
$padlx_heading = Blocks::inline( $attributes['heading'] ?? '' );
$padlx_text    = Blocks::inline( $attributes['text'] ?? '' );
$padlx_cards   = Blocks::items( $attributes['cards'] ?? array(), array( 'icon', 'title', 'text' ) );
?>
<section <?php echo Blocks::wrapper( 'padlx-benefit-cards', $attributes['anchor'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
	<div class="padlx-section__inner padlx-benefit-cards__inner">
		<?php if ( '' !== $padlx_heading || '' !== $padlx_text ) : ?>
			<div class="padlx-benefit-cards__intro">
				<?php if ( '' !== $padlx_heading ) : ?>
					<h2 class="padlx-h1"><?php echo $padlx_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></h2>
				<?php endif; ?>
				<?php if ( '' !== $padlx_text ) : ?>
					<p class="padlx-lede"><?php echo $padlx_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<?php if ( $padlx_cards ) : ?>
			<ul class="padlx-benefit-cards__cards" role="list">
				<?php foreach ( $padlx_cards as $padlx_card ) : ?>
					<li class="padlx-benefit-card">
						<?php if ( in_array( $padlx_card['icon'], $padlx_icons, true ) ) : ?>
							<img class="padlx-benefit-card__icon" src="<?php echo esc_url( Blocks::photo( 'icon-' . $padlx_card['icon'] . '.svg' ) ); ?>" alt="" width="80" height="64">
						<?php endif; ?>
						<?php if ( '' !== $padlx_card['title'] ) : ?>
							<h3 class="padlx-h3"><?php echo esc_html( $padlx_card['title'] ); ?></h3>
						<?php endif; ?>
						<?php if ( '' !== $padlx_card['text'] ) : ?>
							<p class="padlx-small"><?php echo esc_html( $padlx_card['text'] ); ?></p>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
