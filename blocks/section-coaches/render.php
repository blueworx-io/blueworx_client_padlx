<?php
/**
 * The coaches section, drawn on the server. Each card is recreated from Ryan's "Meet the team" graphic.
 *
 * @package BlueWorx_Client_PadlX
 *
 * @var array $attributes The block's attributes.
 */

use BlueWorx\PadlX\Blocks;

defined( 'ABSPATH' ) || exit;

$padlx_heading = Blocks::inline( $attributes['heading'] ?? '' );
$padlx_button  = Blocks::link( $attributes['buttonLabel'] ?? '', $attributes['buttonUrl'] ?? '', 'padlx-button padlx-button--outline' );
$padlx_coaches = Blocks::items( $attributes['coaches'] ?? array(), array( 'imageUrl', 'imageAlt', 'quote', 'role', 'name' ), array( 'facts' => array( 'label', 'value' ) ) );
?>
<section <?php echo Blocks::wrapper( 'padlx-coaches', $attributes['anchor'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
	<div class="padlx-section__inner">
		<?php if ( '' !== $padlx_heading . $padlx_button ) : ?>
			<div class="padlx-coaches__head">
				<?php if ( '' !== $padlx_heading ) : ?>
					<h2 class="padlx-h2"><?php echo $padlx_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></h2>
				<?php endif; ?>
				<?php echo $padlx_button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in Blocks::link(). ?>
			</div>
		<?php endif; ?>
		<?php foreach ( $padlx_coaches as $padlx_coach ) : ?>
			<article class="padlx-coach">
				<div class="padlx-coach__visual">
					<img class="padlx-coach__wave" src="<?php echo esc_url( Blocks::photo( 'wave.png' ) ); ?>" alt="" loading="lazy" decoding="async">
					<img class="padlx-coach__logo" src="<?php echo esc_url( Blocks::photo( 'logo-light.svg' ) ); ?>" alt="" width="170" height="34">
					<p class="padlx-eyebrow padlx-coach__label" aria-hidden="true"><?php esc_html_e( 'Meet the team', 'blueworx-client-padlx' ); ?></p>
					<?php if ( '' !== $padlx_coach['quote'] ) : ?>
						<p class="padlx-h3 padlx-coach__quote"><?php echo esc_html( $padlx_coach['quote'] ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $padlx_coach['imageUrl'] ) : ?>
						<img class="padlx-coach__photo" src="<?php echo esc_url( $padlx_coach['imageUrl'] ); ?>" alt="<?php echo esc_attr( $padlx_coach['imageAlt'] ); ?>" loading="lazy" decoding="async">
					<?php endif; ?>
				</div>
				<div class="padlx-coach__info">
					<?php if ( '' !== $padlx_coach['role'] ) : ?>
						<p class="padlx-eyebrow padlx-coach__role"><?php echo esc_html( $padlx_coach['role'] ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $padlx_coach['name'] ) : ?>
						<h3 class="padlx-h2 padlx-coach__name"><?php echo esc_html( $padlx_coach['name'] ); ?></h3>
					<?php endif; ?>
					<?php if ( $padlx_coach['facts'] ) : ?>
						<dl class="padlx-coach__facts">
							<?php foreach ( $padlx_coach['facts'] as $padlx_fact ) : ?>
								<div>
									<dt class="padlx-eyebrow"><?php echo esc_html( $padlx_fact['label'] ); ?></dt>
									<dd class="padlx-body"><?php echo esc_html( $padlx_fact['value'] ); ?></dd>
								</div>
							<?php endforeach; ?>
						</dl>
					<?php endif; ?>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</section>
