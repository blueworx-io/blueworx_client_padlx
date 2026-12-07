<?php
/**
 * The FAQ section, drawn on the server. Each question opens to show its answer with no script:
 * the browser's own details element does it. A question with no answer yet is left out.
 *
 * @package BlueWorx_Client_PadlX
 *
 * @var array $attributes The block's attributes.
 */

use BlueWorx\PadlX\Blocks;

defined( 'ABSPATH' ) || exit;

$padlx_heading = Blocks::inline( $attributes['heading'] ?? '' );
$padlx_lede    = Blocks::inline( $attributes['lede'] ?? '' );
$padlx_items   = array_values(
	array_filter(
		Blocks::items( $attributes['items'] ?? array(), array( 'question', 'answer' ) ),
		static function ( $item ) {
			return '' !== $item['question'] && '' !== $item['answer'];
		}
	)
);
?>
<section <?php echo Blocks::wrapper( 'padlx-faq', $attributes['anchor'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>>
	<div class="padlx-section__inner padlx-faq__inner">
		<div class="padlx-faq__side">
			<?php if ( '' !== $padlx_heading ) : ?>
				<h2 class="padlx-h1"><?php echo $padlx_heading; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></h2>
			<?php endif; ?>
			<?php if ( '' !== $padlx_lede ) : ?>
				<p class="padlx-lede"><?php echo $padlx_lede; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Filtered by wp_kses. ?></p>
			<?php endif; ?>
		</div>
		<?php if ( $padlx_items ) : ?>
			<div class="padlx-faq__items">
				<?php foreach ( $padlx_items as $padlx_n => $padlx_item ) : ?>
					<details class="padlx-faq__item"<?php echo 0 === $padlx_n ? ' open' : ''; ?>>
						<summary class="padlx-h3"><span><?php echo esc_html( $padlx_item['question'] ); ?></span></summary>
						<p class="padlx-small"><?php echo nl2br( esc_html( $padlx_item['answer'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped first. ?></p>
					</details>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
