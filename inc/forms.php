<?php
/**
 * Form styling, for Industry's own forms and for whichever plugin a site uses.
 *
 * A company site often ends up with a form plugin as well, and every one of them
 * ships markup that ignores the theme: its own input borders, its own button
 * colours, its own spacing. Rather than let a Contact Form 7 block sit in the
 * middle of an Industry page looking like a different website, the stylesheet
 * maps each plugin's classes onto the theme's tokens.
 *
 * It loads only on a page that draws a form: one of the theme's own
 * (inc/enquiry.php), a search or comment form, or a form plugin's. The footer's
 * newsletter puts a form on every page of a site built from the starter
 * content, so there it still loads everywhere; a site that takes the
 * newsletter out of its footer stops sending the stylesheet to pages without
 * a form.
 *
 * How a form is noticed matters. A block theme renders the whole template
 * before wp_head(), so every form on the page has been drawn by the time
 * stylesheets are enqueued. Drawing one only makes a note, and the stylesheet
 * is enqueued at its usual place in wp_enqueue_scripts. Enqueued at the moment
 * the form is drawn, it would join the queue ahead of everything enqueued in
 * the head, and its dependency, style.css, would then print before core's
 * block library and global styles: measured on five pages, the header grows by
 * the block gap and 179 elements change their computed style.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether this page draws a form; pass true to say that it does.
 *
 * A form drawn after the head has been printed (a classic template in a child
 * theme, a widget, a plugin's footer) is enqueued at once instead, and
 * WordPress prints the stylesheet in the footer, with the footer's other
 * late styles (wp_footer, priority 20). A form drawn later in wp_footer than
 * that gets the stylesheet printed at once, just before the form. A child
 * theme that has unhooked industry_enqueue_form_styles() keeps it unhooked.
 *
 * @param bool $drawn True when a form has just been drawn.
 * @return bool
 */
function industry_page_has_form( $drawn = false ) {
	static $has = false;

	if ( true === $drawn && ! $has ) {
		$has = true;
		if ( did_action( 'wp_enqueue_scripts' ) && has_action( 'wp_enqueue_scripts', 'industry_enqueue_form_styles' ) ) {
			industry_enqueue_form_styles();

			// The footer's late styles have been printed: nothing else would
			// print this one.
			if ( did_action( 'wp_print_footer_scripts' ) && doing_action( 'wp_footer' ) && wp_style_is( 'industry-forms', 'enqueued' ) ) {
				wp_print_styles( 'industry-forms' );
			}
		}
	}

	return $has;
}

/**
 * Note that a form is on this page. Called by the theme's form shortcode.
 */
function industry_note_form() {
	industry_page_has_form( true );
}

/**
 * Notice a form drawn by a block or a shortcode.
 *
 * Covers the search block, the comment form and every form plugin that draws
 * its form on the server (Contact Form 7, WPForms, Gravity Forms, Fluent Forms,
 * Forminator), whether it arrives as a block or as a shortcode anywhere.
 * Ninja Forms draws its form in the browser and sends only its container, so
 * the container counts too.
 *
 * @param mixed $content Rendered block or shortcode.
 * @return mixed The same content, untouched.
 */
function industry_notice_form( $content ) {
	if ( ! industry_page_has_form() && is_string( $content )
		&& ( false !== stripos( $content, '<form' ) || false !== strpos( $content, 'nf-form-cont' ) ) ) {
		industry_page_has_form( true );
	}
	return $content;
}
add_filter( 'render_block', 'industry_notice_form' );
add_filter( 'do_shortcode_tag', 'industry_notice_form' );

// A comment form printed by a classic template, outside any block.
add_action( 'comment_form_before', 'industry_note_form' );

/**
 * The form stylesheet, on a page that draws a form.
 */
function industry_enqueue_form_styles() {
	/**
	 * Filters whether the form stylesheet loads on this request.
	 *
	 * True when the page draws a form. Return true to load it on every page,
	 * as 1.0 did, for a form this cannot notice, such as one a script builds
	 * in the browser.
	 *
	 * @param bool $load Whether the page draws a form.
	 */
	if ( ! apply_filters( 'industry_load_form_styles', industry_page_has_form() ) ) {
		return;
	}

	wp_enqueue_style(
		'industry-forms',
		get_template_directory_uri() . '/assets/css/forms.css',
		array( 'industry-style' ),
		INDUSTRY_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'industry_enqueue_form_styles' );

/**
 * The same stylesheet in the editor, always: a search block, a comment form or
 * a plugin's form block has to look right there too.
 */
function industry_editor_form_styles() {
	add_editor_style( 'assets/css/forms.css' );
}
add_action( 'after_setup_theme', 'industry_editor_form_styles', 20 );
