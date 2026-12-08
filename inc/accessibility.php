<?php
/**
 * Accessibility details the templates cannot express in block markup.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;

/**
 * The comment form's title is a second-level heading.
 *
 * Core prints "Leave a Reply" as an h3. A post whose copy has no subheadings
 * and that has no comments yet (so no "Responses" title either) then goes
 * straight from its h1 to an h3, and anyone moving through the page by
 * headings finds a level missing. As an h2 it sits beside the comments title
 * and the sidebar's box titles; style.css keeps the size it had as an h3.
 * Arguments passed to comment_form() still win over these defaults.
 *
 * @param array $defaults Comment form defaults.
 * @return array
 */
function industry_comment_form_heading( $defaults ) {
	$defaults['title_reply_before'] = '<h2 id="reply-title" class="comment-reply-title">';
	$defaults['title_reply_after']  = '</h2>';
	return $defaults;
}
add_filter( 'comment_form_defaults', 'industry_comment_form_heading' );
