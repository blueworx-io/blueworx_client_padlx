<?php
/**
 * The brand hero, drawn on the server: the homepage's full photo with the PadlX logo. It carries the
 * page's one main heading.
 *
 * @package BlueWorx_Client_PadlX
 *
 * @var array $attributes The block's attributes.
 */

use BlueWorx\PadlX\Blocks;

defined( 'ABSPATH' ) || exit;

$padlx_image   = Blocks::text( $attributes['imageUrl'] ?? '' );
$padlx_heading = Blocks::inline( $attributes['heading'] ?? '' );
$padlx_tag     = Blocks::text( $attributes['tag'] ?? '' );
$padlx_buttons = Blocks::link( $attributes['buttonLabel'] ?? '', $attributes['buttonUrl'] ?? '', 'padlx-button padlx-button--light' )
	. Blocks::link( $attributes['buttonTwoLabel'] ?? '', $attributes['buttonTwoUrl'] ?? '', 'padlx-button' );
?>
<section <?php echo Blocks::wrapper( 'padlx-brand-hero', $attributes['anchor'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
	<?php if ( '' !== $padlx_image ) : ?>
		<img class="padlx-brand-hero__photo" src="<?php echo esc_url( $padlx_image ); ?>" alt="<?php echo esc_attr( Blocks::text( $attributes['imageAlt'] ?? '' ) ); ?>" fetchpriority="high" decoding="async">
	<?php endif; ?>
	<div class="padlx-section__inner padlx-brand-hero__inner">
		<img class="padlx-brand-hero__logo" src="<?php echo esc_url( Blocks::photo( 'logo-light.svg' ) ); ?>" alt="PADLX" width="520" height="104">
		<?php if ( '' !== $padlx_heading ) : ?>
			<h1 class="padlx-display"><?php echo $padlx_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></h1>
		<?php endif; ?>
		<?php if ( '' !== $padlx_tag ) : ?>
			<p class="padlx-h3 padlx-brand-hero__tag"><?php echo esc_html( $padlx_tag ); ?></p>
		<?php endif; ?>
		<?php if ( '' !== $padlx_buttons ) : ?>
			<div class="padlx-buttons"><?php echo $padlx_buttons; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in Blocks::link(). ?></div>
		<?php endif; ?>
	</div>
</section>
