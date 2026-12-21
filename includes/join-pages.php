<?php
/**
 * The Join and thank-you pages, built from blocks under the site's own header and footer.
 *
 * Both are made once, as drafts. Publishing one puts it to work: the old page's address then sends
 * people to it. Turning it back into a draft brings the old page back.
 *
 * @package BlueWorx_Client_PadlX
 */

namespace BlueWorx\PadlX;

defined( 'ABSPATH' ) || exit;

// Addresses the old pages used, in emails and adverts as well as on the site.
// The Founding Membership page is shared on its own again, so it is no longer sent to Join PADLX.
const OLD_ADDRESSES = array(
	'welcome' => 'welcome',
);

add_action(
	'init',
	function () {
		register_block_type( DIR . 'blocks/join-form' );
	}
);

/**
 * One page's starting content.
 *
 * @param string $name File name under templates/pages/.
 * @return string
 */
function starting_content( $name ) {
	ob_start();
	include DIR . 'templates/pages/' . $name . '.php';
	return trim( ob_get_clean() );
}

/**
 * Makes both pages as drafts, once.
 */
function create_join_pages() {
	// add_option() only succeeds for the first visitor to get here, so two at once can't make two sets.
	if ( get_option( 'padlx_join_pages' ) || ! add_option( 'padlx_join_pages', 1 ) ) {
		return;
	}

	$pages  = get_option( PAGES_OPTION, array() );
	$pages  = is_array( $pages ) ? $pages : array();
	$wanted = array(
		'join'   => array( 'Join PADLX', 'join-padlx' ),
		'thanks' => array( 'Thank you', 'thank-you' ),
	);

	// Saved as the plugin, not a person, so keep the blocks exactly as written.
	$kses = false !== has_filter( 'content_save_pre', 'wp_filter_post_kses' );
	kses_remove_filters();
	foreach ( $wanted as $key => list( $title, $slug ) ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'draft',
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_content' => wp_slash( starting_content( $slug ) ),
			)
		);
		if ( $id && ! is_wp_error( $id ) ) {
			$pages[ $key ] = $id;
		}
	}
	if ( $kses ) {
		kses_init_filters();
	}

	update_option( PAGES_OPTION, $pages, false );
}
add_action( 'init', __NAMESPACE__ . '\create_join_pages', 30 );

/**
 * Which old page is being asked for, by its address or its ID, so it still works once that page is deleted.
 *
 * @return string 'signup', 'welcome' or ''.
 */
function old_page_asked_for() {
	$address = trim( (string) $GLOBALS['wp']->request, '/' );
	if ( isset( OLD_ADDRESSES[ $address ] ) ) {
		return OLD_ADDRESSES[ $address ];
	}
	$pages = get_option( PAGES_OPTION, array() );
	foreach ( array_keys( NEW_PAGES ) as $key ) {
		if ( 'signup' === $key ) {
			continue;
		}
		if ( ! empty( $pages[ $key ] ) && is_page( (int) $pages[ $key ] ) ) {
			return $key;
		}
	}
	return '';
}

// Runs before the form is handled, and only for page views, so a form already being filled in is never lost.
add_action(
	'template_redirect',
	function () {
		if ( 'GET' !== ( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) ) {
			return;
		}
		$key = old_page_asked_for();
		$id  = $key ? new_page_id( $key ) : 0;
		if ( ! $id || is_page( $id ) ) {
			return;
		}

		// Links carry the pass or the person's email, so keep what came with them.
		$asked = wp_parse_url( esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ?? '' ) ), PHP_URL_QUERY );
		wp_parse_str( (string) $asked, $args );
		unset( $args['page_id'] );
		nocache_headers();
		wp_safe_redirect( add_query_arg( urlencode_deep( $args ), get_permalink( $id ) ) );
		exit;
	},
	0
);
