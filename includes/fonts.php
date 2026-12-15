<?php
/**
 * Where the Aero Matics heading font is served from.
 *
 * Rubik and Exo 2 are part of the plugin (assets/fonts). Aero Matics is licensed, so its files are not. The site's copy went missing, so headings fell back
 * to Rubik. This finds the files wherever they are: in the plugin's assets/fonts folder if they
 * have been added there, otherwise in the media library (uploaded under any month), otherwise at
 * the old August 2026 address. It also lets administrators upload .woff and .woff2 files.
 *
 * @package BlueWorx_Client_PadlX
 */

namespace BlueWorx\PadlX;

defined( 'ABSPATH' ) || exit;

const FONT_CACHE = 'padlx_font_base';

/**
 * The folder URL holding AeroMaticsRegular.woff2 and friends, with a trailing slash.
 *
 * @return string
 */
function font_base_url() {
	if ( file_exists( DIR . 'assets/fonts/AeroMaticsRegular.woff2' ) ) {
		return URL . 'assets/fonts/';
	}

	$cached = get_transient( FONT_CACHE );
	if ( is_string( $cached ) && '' !== $cached ) {
		return $cached;
	}

	$base  = trailingslashit( wp_get_upload_dir()['baseurl'] ) . '2026/08/';
	$found = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Runs once a day at most, the answer is cached.
			'meta_query'     => array(
				array(
					'key'     => '_wp_attached_file',
					'value'   => 'AeroMaticsRegular.woff',
					'compare' => 'LIKE',
				),
			),
		)
	);
	if ( $found ) {
		$url = wp_get_attachment_url( (int) $found[0] );
		if ( $url ) {
			$base = trailingslashit( dirname( $url ) );
		}
	}

	set_transient( FONT_CACHE, $base, DAY_IN_SECONDS );
	return $base;
}

/**
 * The @font-face rules for Aero Matics.
 *
 * @param bool $italic Whether to include the italic face too.
 * @return string
 */
function font_face_css( $italic = false ) {
	$base = esc_url_raw( font_base_url() );
	$css  = sprintf(
		"@font-face{font-family:'Aero Matics';src:url('%1\$sAeroMaticsRegular.woff2') format('woff2'),url('%1\$sAeroMaticsRegular.woff') format('woff');font-weight:400;font-style:normal;font-display:swap}",
		$base
	);
	if ( $italic ) {
		$css .= sprintf(
			"@font-face{font-family:'Aero Matics';src:url('%1\$sAeroMaticsItalic.woff2') format('woff2'),url('%1\$sAeroMaticsItalic.woff') format('woff');font-weight:400;font-style:italic;font-display:swap}",
			$base
		);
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
 * Loads every PadlX font from this site. Rubik and Exo 2 used to come from Google, which the cookie
 * banner holds back until a visitor accepts, so people saw a stand-in font first.
 */
function enqueue_fonts() {
	if ( wp_style_is( 'padlx-fonts', 'registered' ) ) {
		wp_enqueue_style( 'padlx-fonts' );
		return;
	}

	$css = font_face_css( true );
	foreach ( rubik_files() as $weight => $url ) {
		$css .= sprintf( "@font-face{font-family:'Rubik';src:url('%s') format('woff2');font-weight:%d;font-style:normal;font-display:swap}", esc_url_raw( $url ), $weight );
	}
	$css .= sprintf( "@font-face{font-family:'Exo 2';src:url('%s') format('woff2');font-weight:400;font-style:italic;font-display:swap}", esc_url_raw( URL . 'assets/fonts/exo-2-italic.woff2' ) );

	wp_register_style( 'padlx-fonts', false, array(), VERSION );
	wp_enqueue_style( 'padlx-fonts' );
	wp_add_inline_style( 'padlx-fonts', $css );
}

// Let administrators upload the font files to the media library.
add_filter(
	'upload_mimes',
	function ( $mimes ) {
		if ( current_user_can( 'manage_options' ) ) {
			$mimes['woff']  = 'font/woff';
			$mimes['woff2'] = 'font/woff2';
		}
		return $mimes;
	}
);

// WordPress's own type check doesn't recognise font files; trust the extension for administrators.
add_filter(
	'wp_check_filetype_and_ext',
	function ( $data, $file, $filename ) {
		if ( ! current_user_can( 'manage_options' ) || ! empty( $data['ext'] ) ) {
			return $data;
		}
		$ext = strtolower( pathinfo( (string) $filename, PATHINFO_EXTENSION ) );
		if ( 'woff' === $ext || 'woff2' === $ext ) {
			$data['ext']  = $ext;
			$data['type'] = 'font/' . $ext;
		}
		return $data;
	},
	10,
	3
);

// Look again as soon as a font file is uploaded or removed.
$padlx_font_reset = static function ( $post_id ) {
	$file = (string) get_post_meta( $post_id, '_wp_attached_file', true ) . ' ' . (string) get_post_field( 'guid', $post_id );
	if ( false !== stripos( $file, 'AeroMatics' ) ) {
		delete_transient( FONT_CACHE );
	}
};
add_action( 'add_attachment', $padlx_font_reset );
add_action( 'delete_attachment', $padlx_font_reset );
