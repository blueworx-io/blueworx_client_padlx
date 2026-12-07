<?php
/**
 * The page hero section, drawn on the server. It carries the page's one main heading.
 *
 * @package BlueWorx_Client_PadlX
 *
 * @var array $attributes The block's attributes.
 */

use BlueWorx\PadlX\Blocks;

defined( 'ABSPATH' ) || exit;

$padlx_image   = Blocks::text( $attributes['imageUrl'] ?? '' );
$padlx_tag     = Blocks::text( $attributes['tag'] ?? '' );
$padlx_heading = Blocks::inline( $attributes['heading'] ?? '' );
$padlx_text    = Blocks::inline( $attributes['text'] ?? '' );
$padlx_buttons = Blocks::link( $attributes['buttonLabel'] ?? '', $attributes['buttonUrl'] ?? '', 'padlx-button' )
	. Blocks::link( $attributes['buttonTwoLabel'] ?? '', $attributes['buttonTwoUrl'] ?? '', 'padlx-button padlx-button--light' );
?>
<section <?php echo Blocks::wrapper( 'padlx-page-hero', $attributes['anchor'] ?? '', $attributes['accent'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
	<?php if ( '' !== $padlx_image ) : ?>
		<img class="padlx-page-hero__photo" src="<?php echo esc_url( $padlx_image ); ?>" alt="<?php echo esc_attr( Blocks::text( $attributes['imageAlt'] ?? '' ) ); ?>" fetchpriority="high" decoding="async">
	<?php endif; ?>
	<div class="padlx-section__inner padlx-page-hero__inner">
		<div class="padlx-page-hero__content">
			<?php if ( '' !== $padlx_tag ) : ?>
				<p class="padlx-tag"><?php echo esc_html( $padlx_tag ); ?></p>
			<?php endif; ?>
			<?php if ( '' !== $padlx_heading ) : ?>
				<h1 class="padlx-display"><?php echo $padlx_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></h1>
			<?php endif; ?>
			<?php if ( '' !== $padlx_text ) : ?>
				<p class="padlx-intro"><?php echo $padlx_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></p>
			<?php endif; ?>
			<?php if ( '' !== $padlx_buttons ) : ?>
				<div class="padlx-buttons"><?php echo $padlx_buttons; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in Blocks::link(). ?></div>
			<?php endif; ?>
		</div>
	</div>
</section>
