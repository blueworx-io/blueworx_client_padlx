<?php
/**
 * The membership feature, drawn on the server: a photo carrying the price on the left, then the
 * membership's name, what it includes (more behind "View more benefits") and two buttons.
 *
 * @package BlueWorx_Client_PadlX
 *
 * @var array $attributes The block's attributes.
 */

use BlueWorx\PadlX\Blocks;

defined( 'ABSPATH' ) || exit;

$padlx_image        = Blocks::text( $attributes['imageUrl'] ?? '' );
$padlx_price_title  = Blocks::text( $attributes['priceTitle'] ?? '' );
$padlx_price_note   = Blocks::text( $attributes['priceNote'] ?? '' );
$padlx_photo_note   = Blocks::text( $attributes['photoNote'] ?? '' );
$padlx_heading      = Blocks::inline( $attributes['heading'] ?? '' );
$padlx_text         = Blocks::inline( $attributes['text'] ?? '' );
$padlx_list_heading = Blocks::text( $attributes['listHeading'] ?? '' );
$padlx_features     = Blocks::items( $attributes['features'] ?? array(), array( 'text' ) );
$padlx_more         = Blocks::items( $attributes['moreFeatures'] ?? array(), array( 'text' ) );
$padlx_more_label   = Blocks::text( $attributes['moreLabel'] ?? '' );
$padlx_more_label   = '' !== $padlx_more_label ? $padlx_more_label : __( 'View more benefits', 'blueworx-client-padlx' );
$padlx_buttons      = Blocks::link( $attributes['buttonLabel'] ?? '', $attributes['buttonUrl'] ?? '', 'padlx-button' )
	. Blocks::link( $attributes['buttonTwoLabel'] ?? '', $attributes['buttonTwoUrl'] ?? '', 'padlx-button padlx-button--outline' );

$padlx_list = static function ( $items ) {
	echo '<ul class="padlx-membership-feature__list" role="list">';
	foreach ( $items as $item ) {
		echo '<li class="padlx-small">' . esc_html( $item['text'] ) . '</li>';
	}
	echo '</ul>';
};
?>
<section <?php echo Blocks::wrapper( 'padlx-membership-feature', $attributes['anchor'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
	<div class="padlx-section__inner padlx-membership-feature__inner">
		<div class="padlx-membership-feature__media">
			<?php if ( '' !== $padlx_image ) : ?>
				<img class="padlx-membership-feature__photo" src="<?php echo esc_url( $padlx_image ); ?>" alt="<?php echo esc_attr( Blocks::text( $attributes['imageAlt'] ?? '' ) ); ?>" loading="lazy" decoding="async">
			<?php endif; ?>
			<?php if ( '' !== $padlx_price_title || '' !== $padlx_price_note ) : ?>
				<div class="padlx-membership-feature__price">
					<?php if ( '' !== $padlx_price_title ) : ?>
						<p class="padlx-h2"><?php echo esc_html( $padlx_price_title ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $padlx_price_note ) : ?>
						<p class="padlx-eyebrow"><?php echo esc_html( $padlx_price_note ); ?></p>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<?php if ( '' !== $padlx_photo_note ) : ?>
				<p class="padlx-small padlx-membership-feature__note"><?php echo nl2br( esc_html( $padlx_photo_note ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped first. ?></p>
			<?php endif; ?>
		</div>
		<div class="padlx-membership-feature__words">
			<?php if ( '' !== $padlx_heading ) : ?>
				<h2 class="padlx-h1"><?php echo $padlx_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></h2>
			<?php endif; ?>
			<?php if ( '' !== $padlx_text ) : ?>
				<p class="padlx-lede"><?php echo $padlx_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></p>
			<?php endif; ?>
			<?php if ( '' !== $padlx_list_heading ) : ?>
				<h3 class="padlx-h3"><?php echo esc_html( $padlx_list_heading ); ?></h3>
			<?php endif; ?>
			<?php
			if ( $padlx_features ) {
				$padlx_list( $padlx_features );
			}
			?>
			<?php if ( $padlx_more ) : ?>
				<details class="padlx-membership-feature__more">
					<summary class="padlx-eyebrow"><?php echo esc_html( $padlx_more_label ); ?></summary>
					<?php $padlx_list( $padlx_more ); ?>
				</details>
			<?php endif; ?>
			<?php if ( '' !== $padlx_buttons ) : ?>
				<div class="padlx-buttons"><?php echo $padlx_buttons; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in Blocks::link(). ?></div>
			<?php endif; ?>
		</div>
	</div>
</section>
