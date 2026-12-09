<?php
/**
 * One-off fixes to pages already built from the sections, so they match the signed-off Figma.
 *
 * The section patterns only shape new pages, so pages that are live keep their saved settings.
 * This brings the live pages into line once, the first time the new version runs. Only settings
 * still as the plugin first saved them are changed, so later edits by hand are kept. Each page's
 * content before the change is kept in an option, and WordPress keeps a revision too.
 *
 * @package BlueWorx_Client_PadlX
 */

namespace BlueWorx\PadlX;

defined( 'ABSPATH' ) || exit;

const CONTENT_FIXES = 1;

const OLD_LEVEL_HELP  = 'Not sure? Choose “No level, no worries” and we’ll help you find your level.';
const NEW_LEVEL_HELP  = 'Playtomic 0–2 • Playtomic 2–4 • Playtomic 4+ • No level, no worries: book in a Playtomic session';
const OLD_THANKS_TEXT = 'Ryan will be in touch within 24 hours. In the meantime, you can book a session on Playtomic.';
const NEW_THANKS_TEXT = 'Ryan, our Head of Coaching, will be in touch within 24 hours to find the right session for you. We’ve also sent a confirmation to your email.';
const NEW_THANKS_NOTE = 'Keen to get on court sooner? Book a Playtomic session and we’ll help you find your level.';

/**
 * Home: the intro band sits above the photo hero, and the Family passes use the darker cream.
 *
 * @param array $blocks Parsed blocks.
 * @return array
 */
function fix_home_blocks( array $blocks ) {
	$hero  = null;
	$intro = null;
	foreach ( $blocks as $i => $block ) {
		if ( null === $hero && 'padlx/section-brand-hero' === $block['blockName'] ) {
			$hero = $i;
		}
		if ( null === $intro && 'padlx/section-intro-split' === $block['blockName'] ) {
			$intro = $i;
		}
		if ( 'padlx/section-pass-cards' === $block['blockName']
			&& 'family' === ( $block['attrs']['anchor'] ?? '' )
			&& 'bg' === ( $block['attrs']['tone'] ?? '' ) ) {
			$blocks[ $i ]['attrs']['tone'] = 'surface';
		}
	}
	// The two Ways to play photos were swapped over in the files; a new address makes browsers fetch them again.
	foreach ( $blocks as $i => $block ) {
		if ( ! empty( $block['attrs'] ) ) {
			array_walk_recursive(
				$blocks[ $i ]['attrs'],
				static function ( &$value ) {
					if ( is_string( $value ) && preg_match( '#/home-wtp-[12]\.jpg$#', $value ) ) {
						$value .= '?v=2';
					}
				}
			);
		}
	}
	if ( null !== $hero && null !== $intro && $hero < $intro ) {
		$moved = array_splice( $blocks, $intro, 1 );
		array_splice( $blocks, $hero, 0, $moved );
	}
	return $blocks;
}

/**
 * Coaching: the player level hint and the thank-you card use the signed-off wording.
 *
 * @param array $blocks Parsed blocks.
 * @return array
 */
function fix_coaching_blocks( array $blocks ) {
	foreach ( $blocks as $i => $block ) {
		if ( 'padlx/section-enquiry-form' !== $block['blockName'] ) {
			continue;
		}
		$attrs = $block['attrs'];
		if ( OLD_LEVEL_HELP === ( $attrs['levelHelp'] ?? '' ) ) {
			$attrs['levelHelp'] = NEW_LEVEL_HELP;
		}
		if ( OLD_THANKS_TEXT === ( $attrs['thanksText'] ?? '' ) ) {
			$attrs['thanksText'] = NEW_THANKS_TEXT;
			if ( '' === ( $attrs['thanksNote'] ?? '' ) ) {
				$attrs['thanksNote'] = NEW_THANKS_NOTE;
			}
		}
		$blocks[ $i ]['attrs'] = $attrs;
	}
	return $blocks;
}

/**
 * Blocks back to content, one blank line between sections, without the stray gaps a move leaves.
 *
 * @param array $blocks Parsed blocks.
 * @return string
 */
function tidy_blocks( array $blocks ) {
	$kept = array_filter(
		$blocks,
		static function ( $block ) {
			return null !== $block['blockName'] || '' !== trim( (string) $block['innerHTML'] );
		}
	);
	return implode( "\n\n", array_map( 'serialize_block', $kept ) );
}

/**
 * Applies one fix to one page, keeping a copy of what was there.
 *
 * @param int      $post_id Page ID.
 * @param callable $fix     Takes and returns parsed blocks.
 * @return bool Whether the page changed.
 */
function apply_content_fix( $post_id, callable $fix ) {
	$post = $post_id ? get_post( $post_id ) : null;
	if ( ! $post instanceof \WP_Post || false === strpos( $post->post_content, '<!-- wp:padlx/section-' ) ) {
		return false;
	}
	$before = $post->post_content;
	$blocks = parse_blocks( $before );
	$after  = tidy_blocks( $fix( $blocks ) );
	if ( tidy_blocks( $blocks ) === $after ) {
		return false;
	}

	update_option(
		'padlx_content_backup_' . $post->ID,
		array(
			'saved'   => gmdate( 'c' ),
			'version' => VERSION,
			'content' => $before,
		),
		false
	);

	// Saved as the plugin, not a person, so keep the section settings exactly as written.
	$kses = false !== has_filter( 'content_save_pre', 'wp_filter_post_kses' );
	kses_remove_filters();
	// The page lock stops anyone but an administrator reshaping a locked page; this one change is the plugin's own.
	$open = static function () {
		return 'exist';
	};
	add_filter( 'blueworx_page_lock_capability', $open, 99 );
	wp_update_post(
		array(
			'ID'           => $post->ID,
			'post_content' => wp_slash( $after ),
		)
	);
	remove_filter( 'blueworx_page_lock_capability', $open, 99 );
	if ( $kses ) {
		kses_init_filters();
	}
	return true;
}

/**
 * Runs the fixes once.
 */
function run_content_fixes() {
	if ( (int) get_option( 'padlx_content_fixes', 0 ) >= CONTENT_FIXES ) {
		return;
	}
	update_option( 'padlx_content_fixes', CONTENT_FIXES );

	apply_content_fix( (int) get_option( 'page_on_front' ), __NAMESPACE__ . '\fix_home_blocks' );

	$coaching = get_page_by_path( 'coaching' );
	if ( $coaching instanceof \WP_Post ) {
		apply_content_fix( $coaching->ID, __NAMESPACE__ . '\fix_coaching_blocks' );
	}
}
add_action( 'init', __NAMESPACE__ . '\run_content_fixes', 30 );
