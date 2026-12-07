<?php
/**
 * The pathway section, drawn on the server.
 *
 * @package BlueWorx_Client_PadlX
 *
 * @var array $attributes The block's attributes.
 */

use BlueWorx\PadlX\Blocks;

defined( 'ABSPATH' ) || exit;

$padlx_eyebrow = Blocks::text( $attributes['eyebrow'] ?? '' );
$padlx_heading = Blocks::inline( $attributes['heading'] ?? '' );
$padlx_text    = Blocks::inline( $attributes['text'] ?? '' );
$padlx_steps   = Blocks::items( $attributes['steps'] ?? array(), array( 'number', 'title', 'text' ) );
$padlx_note    = Blocks::inline( $attributes['note'] ?? '' );
$padlx_button  = Blocks::link( $attributes['buttonLabel'] ?? '', $attributes['buttonUrl'] ?? '', 'padlx-button padlx-button--light' );
?>
<section <?php echo Blocks::wrapper( 'padlx-pathway', $attributes['anchor'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
	<div class="padlx-section__inner">
		<div class="padlx-pathway__intro">
			<?php if ( '' !== $padlx_eyebrow ) : ?>
				<p class="padlx-eyebrow padlx-pathway__eyebrow"><?php echo esc_html( $padlx_eyebrow ); ?></p>
			<?php endif; ?>
			<?php if ( '' !== $padlx_heading ) : ?>
				<h2 class="padlx-h2"><?php echo $padlx_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></h2>
			<?php endif; ?>
			<?php if ( '' !== $padlx_text ) : ?>
				<p class="padlx-body padlx-pathway__text"><?php echo $padlx_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></p>
			<?php endif; ?>
		</div>
		<?php if ( $padlx_steps ) : ?>
			<ol class="padlx-pathway__steps" role="list">
				<?php foreach ( $padlx_steps as $padlx_step ) : ?>
					<li class="padlx-pathway__step">
						<?php if ( '' !== $padlx_step['number'] ) : ?>
							<p class="padlx-display padlx-pathway__number"><?php echo esc_html( $padlx_step['number'] ); ?></p>
						<?php endif; ?>
						<?php if ( '' !== $padlx_step['title'] ) : ?>
							<h3 class="padlx-h3"><?php echo esc_html( $padlx_step['title'] ); ?></h3>
						<?php endif; ?>
						<?php if ( '' !== $padlx_step['text'] ) : ?>
							<p class="padlx-small"><?php echo esc_html( $padlx_step['text'] ); ?></p>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ol>
		<?php endif; ?>
		<?php if ( '' !== $padlx_note . $padlx_button ) : ?>
			<div class="padlx-pathway__note">
				<?php if ( '' !== $padlx_note ) : ?>
					<p class="padlx-body"><?php echo $padlx_note; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></p>
				<?php endif; ?>
				<?php echo $padlx_button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in Blocks::link(). ?>
			</div>
		<?php endif; ?>
	</div>
</section>
