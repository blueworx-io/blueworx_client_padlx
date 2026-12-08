<?php
/**
 * The PadlX page sections: blocks drawn on the server, the whole-page layouts built from them,
 * and the shared page lock that keeps their layout fixed.
 *
 * A page is an ordinary WordPress page holding only these sections. Its words, pictures and links
 * are saved in the page; how each section looks lives here, so fixing a section once fixes it on
 * every page.
 */

namespace BlueWorx\PadlX;

defined( 'ABSPATH' ) || exit;

/**
 * Registers the sections and offers the layouts. Also the helpers each section's render.php uses.
 */
class Blocks {

	/**
	 * The block namespace every section uses.
	 */
	const NS = 'padlx';

	/**
	 * Each section's folder under blocks/.
	 */
	const SECTIONS = array(
		'section-page-hero',
		'section-programme-grid',
		'section-pathway',
		'section-feature-split',
		'section-enquiry-form',
		'section-coaches',
		'section-venue-tiles',
		'section-faq',
		'section-cta-band',
		'section-link-cards',
		'section-brand-hero',
		'section-intro-split',
		'section-image-band',
		'section-benefit-cards',
		'section-locations',
		'section-membership-feature',
		'section-pass-cards',
		'section-photo-strip',
		'section-newsletter',
		'section-gift-voucher',
	);

	/**
	 * Hooks everything up.
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_filter( 'register_block_type_args', array( __CLASS__, 'add_shared_styles' ), 10, 2 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_fonts' ) );
		add_action( 'enqueue_block_editor_assets', array( __CLASS__, 'enqueue_fonts' ) );
		add_filter( 'blueworx_page_lock_section_namespaces', array( __CLASS__, 'section_namespaces' ) );
		add_filter( 'default_content', array( __CLASS__, 'fill_new_page' ), 10, 2 );
		add_filter( 'default_title', array( __CLASS__, 'title_new_page' ), 10, 2 );
		// The hero already has the page's main heading, so the theme's own page title is switched off.
		add_filter( 'hello_elementor_page_title', array( __CLASS__, 'hide_theme_title' ) );
		add_filter( 'blueworx_page_title_shown', array( __CLASS__, 'hide_theme_title' ) );
		add_filter( 'render_block_core/post-title', array( __CLASS__, 'hide_block_theme_title' ), 10, 2 );
	}

	/**
	 * Switches the theme's page title off on a page built from the sections.
	 *
	 * @param mixed $show Whether the theme would show it.
	 * @return mixed
	 */
	public static function hide_theme_title( $show ) {
		return is_page() && self::page_has_sections() ? false : $show;
	}

	/**
	 * The same for a block theme: drops the page's own title block, leaving titles in lists alone.
	 *
	 * @param string $html  The title as drawn.
	 * @param array  $block The title block.
	 * @return string
	 */
	public static function hide_block_theme_title( $html, $block ) {
		if ( ! empty( $block['attrs']['isLink'] ) || ! is_page() || ! self::page_has_sections() ) {
			return $html;
		}
		return '';
	}

	/**
	 * Registers the shared styles and editor helpers, then each section, then the layouts.
	 */
	public static function register() {
		$blocks = URL . 'blocks/';

		// The theme's names for colours, fonts and sizes: the one file that defines them, so moving to the theme means deleting it.
		wp_register_style( 'padlx-theme-names', URL . 'assets/theme-names.css', array(), VERSION );
		wp_register_style( 'padlx-block-section', $blocks . 'shared/section.css', array( 'padlx-theme-names' ), VERSION );
		wp_register_script(
			'padlx-blocks-editor',
			$blocks . 'shared/editor.js',
			array( 'wp-blocks', 'wp-block-editor', 'wp-components', 'wp-element', 'wp-i18n' ),
			VERSION,
			true
		);
		wp_localize_script( 'padlx-blocks-editor', 'padlxBlocksData', array( 'assets' => URL . 'assets/img/pages/' ) );

		foreach ( self::SECTIONS as $name ) {
			register_block_type( DIR . 'blocks/' . $name );
		}

		self::register_patterns();
	}

	/**
	 * Puts the shared styles ahead of each section's own, on the page and in the editor.
	 *
	 * @param array  $args       Block arguments.
	 * @param string $block_type Block name.
	 * @return array
	 */
	public static function add_shared_styles( $args, $block_type ) {
		if ( 0 === strpos( (string) $block_type, self::NS . '/section-' ) ) {
			$existing              = isset( $args['style_handles'] ) ? (array) $args['style_handles'] : array();
			$args['style_handles'] = array_values( array_unique( array_merge( array( 'padlx-block-section' ), $existing ) ) );
		}
		return $args;
	}

	/**
	 * The PadlX fonts, on pages built from the sections and in the editor. Aero Matics is already in the
	 * site's media library; Rubik and Exo 2 come from Google Fonts.
	 */
	public static function enqueue_fonts() {
		if ( ! is_admin() && ! self::page_has_sections() ) {
			return;
		}
		wp_enqueue_style( 'padlx-fonts', 'https://fonts.googleapis.com/css2?family=Exo+2:ital@1&family=Rubik:wght@400;500&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Google serves its own cache headers.
		$fonts = trailingslashit( wp_get_upload_dir()['baseurl'] ) . '2026/08/';
		wp_add_inline_style(
			'padlx-fonts',
			sprintf(
				"@font-face{font-family:'Aero Matics';src:url('%1\$sAeroMaticsRegular.woff2') format('woff2'),url('%1\$sAeroMaticsRegular.woff') format('woff');font-weight:400;font-style:normal;font-display:swap}",
				esc_url_raw( $fonts )
			)
		);
	}

	/**
	 * Whether the page being viewed holds any of the sections.
	 *
	 * @return bool
	 */
	public static function page_has_sections() {
		$post = get_queried_object();
		return $post instanceof \WP_Post && false !== strpos( $post->post_content, '<!-- wp:' . self::NS . '/section-' );
	}

	/**
	 * Tells the shared page lock which blocks are this site's sections, so a locked page offers only these.
	 *
	 * @param mixed $namespaces Namespaces already named.
	 * @return string[]
	 */
	public static function section_namespaces( $namespaces ) {
		$namespaces   = is_array( $namespaces ) ? $namespaces : array();
		$namespaces[] = self::NS;
		return array_values( array_unique( $namespaces ) );
	}

	/**
	 * The whole pages on offer, in the editor's pattern list and as the start of a new page
	 * (wp-admin/post-new.php?post_type=page&padlx_layout=<key>). Each key names its file under blocks/patterns/.
	 *
	 * @return array<string, array{label: string, title: string}>
	 */
	public static function layouts() {
		return array(
			'home'         => array(
				'label' => __( 'Home page', 'blueworx-client-padlx' ),
				'title' => __( 'Home', 'blueworx-client-padlx' ),
			),
			'coaching'     => array(
				'label' => __( 'Coaching page', 'blueworx-client-padlx' ),
				'title' => __( 'Coaching', 'blueworx-client-padlx' ),
			),
			'ways-to-play' => array(
				'label' => __( 'Ways to play page', 'blueworx-client-padlx' ),
				'title' => __( 'Ways to play', 'blueworx-client-padlx' ),
			),
			'christmas-parties' => array(
				'label' => __( 'Christmas parties page', 'blueworx-client-padlx' ),
				'title' => __( 'Christmas Parties', 'blueworx-client-padlx' ),
			),
			'corporate-events'  => array(
				'label' => __( 'Corporate events page', 'blueworx-client-padlx' ),
				'title' => __( 'Corporate Events', 'blueworx-client-padlx' ),
			),
			'gift-vouchers'     => array(
				'label' => __( 'Gift vouchers page', 'blueworx-client-padlx' ),
				'title' => __( 'Gift Vouchers', 'blueworx-client-padlx' ),
			),
		);
	}

	/**
	 * A layout's sections as saved in a page, or '' for a layout this plugin does not have.
	 *
	 * @param string $key Layout key.
	 * @return string
	 */
	public static function layout_content( $key ) {
		if ( ! isset( self::layouts()[ $key ] ) ) {
			return '';
		}
		$sections = include DIR . 'blocks/patterns/' . $key . '.php';
		if ( ! is_array( $sections ) ) {
			return '';
		}
		$markup = array();
		foreach ( $sections as $section ) {
			$markup[] = self::block_markup( self::NS . '/' . $section[0], $section[1] );
		}
		return implode( "\n\n", $markup );
	}

	/**
	 * Offers the whole pages in the editor's pattern list.
	 */
	private static function register_patterns() {
		if ( ! function_exists( 'register_block_pattern' ) ) {
			return;
		}
		register_block_pattern_category( 'padlx-pages', array( 'label' => __( 'PadlX pages', 'blueworx-client-padlx' ) ) );
		foreach ( self::layouts() as $key => $layout ) {
			register_block_pattern(
				self::NS . '/page-' . $key,
				array(
					'title'      => $layout['label'],
					'categories' => array( 'padlx-pages' ),
					'blockTypes' => array(),
					'content'    => self::layout_content( $key ),
				)
			);
		}
	}

	/**
	 * The layout a new page was asked to start from, or '' when none was or the person cannot make pages.
	 *
	 * @param mixed $post The new post.
	 * @return string
	 */
	private static function requested_layout( $post ) {
		$key = isset( $_GET['padlx_layout'] ) ? sanitize_key( wp_unslash( $_GET['padlx_layout'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only picks what a new, unsaved page starts with.
		if ( '' === $key || ! isset( self::layouts()[ $key ] ) ) {
			return '';
		}
		if ( ! ( $post instanceof \WP_Post ) || 'page' !== $post->post_type || ! current_user_can( 'edit_pages' ) ) {
			return '';
		}
		return $key;
	}

	/**
	 * Fills a new page with the layout it was started from.
	 *
	 * @param string $content Default content.
	 * @param mixed  $post    The new post.
	 * @return string
	 */
	public static function fill_new_page( $content, $post = null ) {
		$key = self::requested_layout( $post );
		return '' === $key ? $content : self::layout_content( $key );
	}

	/**
	 * Titles a new page after the layout it was started from.
	 *
	 * @param string $title Default title.
	 * @param mixed  $post  The new post.
	 * @return string
	 */
	public static function title_new_page( $title, $post = null ) {
		$key = self::requested_layout( $post );
		return '' === $key ? $title : self::layouts()[ $key ]['title'];
	}

	/**
	 * A block as saved in a page: its name and attributes, escaped the way WordPress saves them.
	 *
	 * @param string $name       Block name.
	 * @param array  $attributes Attribute values.
	 * @return string
	 */
	public static function block_markup( $name, array $attributes ) {
		return '<!-- wp:' . $name . ' ' . serialize_block_attributes( $attributes ) . ' /-->';
	}

	/**
	 * The address of a picture that ships with the plugin, for a layout's starting photos.
	 *
	 * @param string $file File name under assets/img/pages/.
	 * @return string
	 */
	public static function photo( $file ) {
		return URL . 'assets/img/pages/' . $file;
	}

	/**
	 * A text attribute as trimmed text: anything that is not a string or number is empty.
	 *
	 * @param mixed $value Attribute value.
	 * @return string
	 */
	public static function text( $value ) {
		return is_string( $value ) || is_numeric( $value ) ? trim( (string) $value ) : '';
	}

	/**
	 * Rich text limited to inline markup, so a heading or paragraph never holds blocks.
	 *
	 * @param mixed $value Attribute value.
	 * @return string
	 */
	public static function inline( $value ) {
		return wp_kses(
			self::text( $value ),
			array(
				'em'     => array(),
				'strong' => array(),
				'br'     => array(),
				'a'      => array(
					'href'   => true,
					'target' => true,
					'rel'    => true,
				),
			)
		);
	}

	/**
	 * A list attribute, cleaned: arrays holding exactly the given keys, each trimmed text. A key named
	 * in $lists holds a list of its own (of the keys given for it). Items with nothing filled in are dropped.
	 *
	 * @param mixed                $value List attribute value.
	 * @param string[]             $keys  Text fields each item holds.
	 * @param array<string, array> $lists Fields holding a nested list, and that list's keys.
	 * @return array[]
	 */
	public static function items( $value, array $keys, array $lists = array() ) {
		$items = array();
		foreach ( is_array( $value ) ? $value : array() as $raw ) {
			if ( ! is_array( $raw ) ) {
				continue;
			}
			$item  = array();
			$empty = true;
			foreach ( $keys as $key ) {
				$item[ $key ] = self::text( $raw[ $key ] ?? '' );
				$empty        = $empty && '' === $item[ $key ];
			}
			foreach ( $lists as $key => $nested ) {
				$item[ $key ] = self::items( $raw[ $key ] ?? array(), $nested );
				$empty        = $empty && ! $item[ $key ];
			}
			if ( ! $empty ) {
				$items[] = $item;
			}
		}
		return $items;
	}

	/**
	 * A list of words, cleaned: trimmed, blanks dropped.
	 *
	 * @param mixed $value List attribute value.
	 * @return string[]
	 */
	public static function words( $value ) {
		$words = array_map( array( __CLASS__, 'text' ), is_array( $value ) ? $value : array() );
		return array_values(
			array_filter(
				$words,
				static function ( $word ) {
					return '' !== $word;
				}
			)
		);
	}

	/**
	 * A link's markup when it has both words and an address, else ''. Addresses off the site open in a new tab.
	 *
	 * @param string $label   The words.
	 * @param string $url     The address.
	 * @param string $classes Classes for the link.
	 * @return string
	 */
	public static function link( $label, $url, $classes ) {
		$label = self::text( $label );
		$url   = self::text( $url );
		if ( '' === $label || '' === $url ) {
			return '';
		}
		$host     = wp_parse_url( $url, PHP_URL_HOST );
		$external = $host && wp_parse_url( home_url(), PHP_URL_HOST ) !== $host;
		return sprintf(
			'<a class="%s" href="%s"%s>%s</a>',
			esc_attr( $classes ),
			esc_url( $url ),
			$external ? ' target="_blank" rel="noopener"' : '',
			esc_html( $label )
		);
	}

	/**
	 * The wrapper attributes for a section: its classes, and its anchor as the id when it has one.
	 *
	 * @param string $classes The section's classes.
	 * @param mixed  $anchor  The anchor attribute.
	 * @param mixed  $accent  The accent attribute, for sections whose buttons and cards can change colour.
	 * @return string
	 */
	public static function wrapper( $classes, $anchor = '', $accent = '' ) {
		if ( in_array( $accent, array( 'olive', 'navy', 'charcoal' ), true ) ) {
			$classes .= ' padlx-accent--' . $accent;
		}
		$extra = array( 'class' => 'padlx-section ' . $classes );
		$id    = sanitize_title( self::text( $anchor ) );
		if ( '' !== $id ) {
			$extra['id'] = $id;
		}
		return get_block_wrapper_attributes( $extra );
	}
}

Blocks::init();

// The shared page lock, the foundation's copy. The theme carries one too; the newer copy runs.
require_once DIR . 'blueworx-page-lock/blueworx-page-lock.php';
