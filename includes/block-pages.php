<?php
/**
 * The PadlX look for pages built from WordPress's own blocks: the stylesheets, the fonts, and the few
 * things a block cannot say for itself.
 *
 * Every page is ordinary groups, headings, paragraphs, pictures and buttons that the team can edit.
 * The class names on them carry the design (assets/css/pages.css, from the PadlX Figma file).
 *
 * @package BlueWorx_Client_PadlX
 */

namespace BlueWorx\PadlX;

defined( 'ABSPATH' ) || exit;

/**
 * Whether the page being viewed is built from blocks carrying the page designs.
 *
 * @return bool
 */
function page_uses_designs() {
	$post = is_singular() ? get_queried_object() : null;
	return $post instanceof \WP_Post && false !== strpos( $post->post_content, 'padlx-section' );
}

/**
 * Registers and loads the page designs, on every public page (the header and footer use them too) and
 * inside the editor, so what people edit looks like what visitors see.
 */
function enqueue_designs() {
	wp_enqueue_style( 'padlx-fonts', 'https://fonts.googleapis.com/css2?family=Exo+2:ital@1&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Google serves its own cache headers.
	wp_enqueue_style( 'padlx-pages', URL . 'assets/css/pages.css', array(), VERSION );
	wp_enqueue_style( 'padlx-pages-blocks', URL . 'assets/css/pages-blocks.css', array( 'padlx-pages' ), VERSION );
	wp_enqueue_style( 'padlx-frame', URL . 'assets/css/frame.css', array( 'padlx-pages-blocks' ), VERSION );
	wp_enqueue_style( 'padlx-forms', URL . 'assets/css/forms.css', array( 'padlx-pages-blocks' ), VERSION );
	wp_add_inline_style( 'padlx-pages', font_face_css() . rubik_css() );
}
add_action( 'enqueue_block_assets', __NAMESPACE__ . '\enqueue_designs' );


// The hero carries the page's main heading, so the theme's own page title stays off.
add_filter(
	'blueworx_page_title_shown',
	function ( $show ) {
		return is_page() && page_uses_designs() ? false : $show;
	}
);

/**
 * The @font-face rules for Rubik, served from the plugin. Google's copy is held back until a visitor
 * accepts cookies, so the text used to show in a stand-in font.
 *
 * @return string
 */
function rubik_css() {
	$css = '';
	foreach ( rubik_files() as $weight => $url ) {
		$css .= sprintf( "@font-face{font-family:'Rubik';src:url('%s') format('woff2');font-weight:%d;font-style:normal;font-display:swap}", esc_url_raw( $url ), $weight );
	}
	return $css;
}

/**
 * Rubik's files by weight.
 *
 * @return array<int,string>
 */
function rubik_files() {
	return array(
		400 => URL . 'assets/fonts/rubik-400.woff2',
		500 => URL . 'assets/fonts/rubik-500.woff2',
	);
}

/**
 * Offers the PadlX fonts on the theme's Design screen.
 *
 * @param array $fonts Fonts keyed by id.
 * @return array
 */
function offer_fonts( $fonts ) {
	$base  = font_base_url();
	$fonts = (array) $fonts;

	$fonts['aero-matics'] = array(
		'label'  => 'Aero Matics',
		'family' => 'Aero Matics',
		'stack'  => '"Aero Matics", "Rubik", sans-serif',
		'files'  => array( 400 => $base . 'AeroMaticsRegular.woff2' ),
	);
	$fonts['rubik']       = array(
		'label'  => 'Rubik',
		'family' => 'Rubik',
		'stack'  => '"Rubik", system-ui, sans-serif',
		'files'  => rubik_files(),
	);
	return $fonts;
}
add_filter( 'blueworx_design_fonts', __NAMESPACE__ . '\offer_fonts' );

/**
 * A centre's card turns over when pointed at. This lets people using a keyboard reach it too.
 *
 * @param string $html  The group as drawn.
 * @param array  $block The block.
 * @return string
 */
function focusable_cards( $html, $block ) {
	if ( false === strpos( (string) ( $block['attrs']['className'] ?? '' ), 'padlx-location--turns' ) ) {
		return $html;
	}
	$tags = new \WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag() ) {
		$tags->set_attribute( 'tabindex', '0' );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/group', __NAMESPACE__ . '\focusable_cards', 12, 2 );

/**
 * Loads the hero photo first and every other design photo only when it is about to be seen.
 *
 * @param string $html  The picture as drawn.
 * @param array  $block The block.
 * @return string
 */
function photo_loading( $html, $block ) {
	$classes = (string) ( $block['attrs']['className'] ?? '' );
	if ( false === strpos( $classes, 'padlx-' ) ) {
		return $html;
	}
	$tags = new \WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag( 'img' ) ) {
		if ( false !== strpos( $classes, 'hero__' ) || false !== strpos( $classes, 'padlx-header' ) ) {
			$tags->remove_attribute( 'loading' );
			if ( false !== strpos( $classes, 'hero__photo' ) ) {
				$tags->set_attribute( 'fetchpriority', 'high' );
			}
		} else {
			$tags->set_attribute( 'loading', 'lazy' );
		}
		$tags->set_attribute( 'decoding', 'async' );
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block_core/image', __NAMESPACE__ . '\photo_loading', 10, 2 );

/**
 * Keeps WordPress from putting an extra box inside each group. It does that on themes without a
 * theme.json, and the design's rows and grids need a group's blocks directly inside it.
 *
 * WordPress adds the box at priority 10, so the group is noted just before and put back just after.
 *
 * @param string $html  The group as drawn.
 * @param array  $block The block.
 * @return string
 */
function without_inner_box( $html, $block ) {
	static $drawn = '';
	if ( false === strpos( (string) ( $block['attrs']['className'] ?? '' ), 'padlx-' ) ) {
		return $html;
	}
	if ( doing_filter( 'render_block_core/group' ) && 9 === $GLOBALS['wp_filter']['render_block_core/group']->current_priority() ) {
		$drawn = $html;
		return $html;
	}
	return $drawn;
}
add_filter( 'render_block_core/group', __NAMESPACE__ . '\without_inner_box', 9, 2 );
add_filter( 'render_block_core/group', __NAMESPACE__ . '\without_inner_box', 11, 2 );
