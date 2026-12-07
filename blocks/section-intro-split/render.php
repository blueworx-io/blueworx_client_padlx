<?php
/**
 * The intro split section, drawn on the server: a heading on the left, words on the right.
 *
 * @package BlueWorx_Client_PadlX
 *
 * @var array $attributes The block's attributes.
 */

use BlueWorx\PadlX\Blocks;

defined( 'ABSPATH' ) || exit;

$padlx_heading = Blocks::inline( $attributes['heading'] ?? '' );
$padlx_text    = Blocks::inline( $attributes['text'] ?? '' );
$padlx_note    = Blocks::inline( $attributes['note'] ?? '' );
?>
<section <?php echo Blocks::wrapper( 'padlx-intro-split', $attributes['anchor'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
	<div class="padlx-section__inner padlx-intro-split__inner">
		<?php if ( '' !== $padlx_heading ) : ?>
			<h2 class="padlx-h1"><?php echo $padlx_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></h2>
		<?php endif; ?>
		<div class="padlx-intro-split__words">
			<?php if ( '' !== $padlx_text ) : ?>
				<p class="padlx-body"><?php echo $padlx_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></p>
			<?php endif; ?>
			<?php if ( '' !== $padlx_note ) : ?>
				<p class="padlx-body padlx-muted"><?php echo $padlx_note; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>
