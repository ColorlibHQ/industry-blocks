<?php
/**
 * The template's page banner steps aside for a hero that carries the page's h1.
 *
 * The split hero, the hero with a quote form, the slim page banner and the
 * case study banner each hold the page's h1, so their page belongs on the
 * "Page without banner" template. On a template that adds the banner anyway
 * (the default Pages template every new page gets, Page with sidebar, a
 * post), style.css hides that banner, but hiding leaves its h1 in the page,
 * its photograph still downloads, and it is the first section, so
 * inc/images.php would give it the page's fetchpriority and lazy-load the
 * hero that is actually seen. This skips rendering it instead. The CSS rule
 * stays for the editor.
 *
 * Only the template's own banner is skipped: a top-level cover with the
 * industry-banner class that shows the post title. A banner placed in the
 * content, or a slim one, is left alone.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether the page being shown opens with its own hero or slim banner.
 *
 * @return bool
 */
function industry_page_has_own_banner() {
	static $has = null;

	if ( null === $has ) {
		$post = is_singular() ? get_queried_object() : null;
		$has  = $post instanceof WP_Post
			&& (bool) preg_match( '/\bindustry-(?:hero--split|hero--form|banner--slim|case-study-banner)\b/', $post->post_content );
	}

	return $has;
}

/**
 * Whether a block, or any block inside it, is a Post Title.
 *
 * @param array $block Parsed block.
 * @return bool
 */
function industry_block_shows_post_title( $block ) {
	if ( isset( $block['blockName'] ) && 'core/post-title' === $block['blockName'] ) {
		return true;
	}

	if ( ! empty( $block['innerBlocks'] ) ) {
		foreach ( $block['innerBlocks'] as $inner ) {
			if ( industry_block_shows_post_title( $inner ) ) {
				return true;
			}
		}
	}

	return false;
}

/**
 * Skips the template's page banner on a page that has its own.
 *
 * @param string|null   $pre          The pre-rendered content, null to render normally.
 * @param array         $parsed_block The block being rendered.
 * @param WP_Block|null $parent_block Its parent, null at the top level.
 * @return string|null
 */
function industry_skip_template_banner( $pre, $parsed_block, $parent_block = null ) {
	if ( null !== $pre || null !== $parent_block || ! isset( $parsed_block['blockName'] ) || 'core/cover' !== $parsed_block['blockName'] ) {
		return $pre;
	}

	$class   = isset( $parsed_block['attrs']['className'] ) && is_string( $parsed_block['attrs']['className'] ) ? $parsed_block['attrs']['className'] : '';
	$classes = preg_split( '/\s+/', $class );
	if ( ! in_array( 'industry-banner', $classes, true ) || in_array( 'industry-banner--slim', $classes, true ) ) {
		return $pre;
	}

	if ( ! industry_block_shows_post_title( $parsed_block ) || ! industry_page_has_own_banner() ) {
		return $pre;
	}

	return '';
}
add_filter( 'pre_render_block', 'industry_skip_template_banner', 10, 3 );
