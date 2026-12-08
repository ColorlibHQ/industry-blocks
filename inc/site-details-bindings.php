<?php
/**
 * The `industry/site-details` block bindings source.
 *
 * A block bound to it shows one of the business details (inc/site-details.php)
 * in place of the text saved with it:
 *
 *     <!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"industry/site-details","args":{"key":"phone_link"}}}}} -->
 *     <p>…saved text, shown if the source is ever missing…</p>
 *     <!-- /wp:paragraph -->
 *
 * Keys are listed in industry_site_detail_keys(). A paragraph or heading takes
 * any key and shows it as HTML (a link key as a finished link); a button's
 * link takes the phone number or email address (plain, linked or the *_href
 * keys) as its tel: or mailto: address. Where a key cannot go as it is, its
 * plain words stand in: a link address bound to text shows the number or
 * address it links to, and a link key in a button's text (a link already) or
 * in an image's alt shows its words. An unknown key, or one with no value for
 * the attribute, leaves the block's saved value in place.
 *
 * WordPress renders the bound value on the site from 6.5. From 6.7 the editor
 * shows it too, through assets/js/site-details-editor.js; on 6.6 the editor
 * shows the saved text, which the theme's patterns print from the same details
 * when they load.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;

const INDUSTRY_SITE_DETAILS_SOURCE = 'industry/site-details';

/**
 * Register the source.
 */
function industry_register_site_details_source() {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}

	register_block_bindings_source(
		INDUSTRY_SITE_DETAILS_SOURCE,
		array(
			'label'              => __( 'Business details', 'industry' ),
			'get_value_callback' => 'industry_site_details_binding_value',
		)
	);
}
add_action( 'init', 'industry_register_site_details_source' );

/**
 * The value a bound attribute shows.
 *
 * What fits depends on where the value lands. Rich text (a paragraph's
 * content, a button's text) takes HTML. A link (a button's `url`) takes a URL,
 * which WordPress escapes as it writes the attribute. Any other attribute (an
 * image's alt) takes plain text, which WordPress escapes too.
 * assets/js/site-details-editor.js makes the same choices in the editor.
 *
 * @param array    $source_args    The binding's args: {"key": "phone"}.
 * @param WP_Block $block_instance The block being rendered.
 * @param string   $attribute_name The attribute bound.
 * @return string|null Null keeps the block's saved value.
 */
function industry_site_details_binding_value( array $source_args, $block_instance, string $attribute_name ) {
	$keys = industry_site_detail_keys();
	$key  = isset( $source_args['key'] ) && is_string( $source_args['key'] ) ? $source_args['key'] : '';

	if ( ! isset( $keys[ $key ] ) ) {
		return null;
	}

	if ( in_array( $attribute_name, array( 'url', 'href' ), true ) ) {
		$url = industry_site_detail( $key, 'url' );
		return null === $url || '' === $url ? null : esc_url_raw( $url );
	}

	$source = '';
	if ( isset( $block_instance->block_type->attributes[ $attribute_name ]['source'] ) ) {
		$source = $block_instance->block_type->attributes[ $attribute_name ]['source'];
	}
	$rich = in_array( $source, array( 'rich-text', 'html' ), true );

	// A link address bound to text shows the words it links to, and so does a
	// link where a link cannot go: in plain text, or in a button's text, which
	// is a link already (a link inside it would be invalid HTML).
	$type = $keys[ $key ]['type'];
	if ( 'url' === $type || ( 'html' === $type && ( ! $rich || 'core/button' === $block_instance->name ) ) ) {
		if ( empty( $keys[ $key ]['plain'] ) ) {
			return null;
		}
		$key = $keys[ $key ]['plain'];
	}

	return industry_site_detail( $key, $rich ? 'html' : 'text' );
}

/**
 * Leave out a contact item with nothing left to show.
 *
 * A contact item (`industry-contact-item`: an icon beside a detail and a line
 * about it) whose details are all empty, such as the address when the owner
 * gives none, has nothing to show. Hidden by CSS, it would still count in the
 * column's spacing: first in the column, it leaves the next item the gap
 * before it, and the details start lower than the form beside them. Only items
 * made of paragraphs, one of them bound to the business details, are left
 * out, and only when no text is left in them: an item holding anything else is
 * the owner's and stays.
 *
 * @param string $block_content The group as rendered.
 * @param array  $block         The group, parsed.
 * @return string
 */
function industry_site_details_drop_empty_item( $block_content, $block ) {
	$class = isset( $block['attrs']['className'] ) && is_string( $block['attrs']['className'] ) ? $block['attrs']['className'] : '';

	if ( false === strpos( $class, 'industry-contact-item' )
		|| ! in_array( 'industry-contact-item', preg_split( '/\s+/', $class ), true )
		|| '' !== trim( wp_strip_all_tags( $block_content ) ) ) {
		return $block_content;
	}

	$bound = false;
	foreach ( $block['innerBlocks'] as $inner ) {
		if ( 'core/paragraph' !== $inner['blockName'] ) {
			return $block_content;
		}
		if ( isset( $inner['attrs']['metadata']['bindings']['content']['source'] ) && INDUSTRY_SITE_DETAILS_SOURCE === $inner['attrs']['metadata']['bindings']['content']['source'] ) {
			$bound = true;
		}
	}

	return $bound ? '' : $block_content;
}
add_filter( 'render_block_core/group', 'industry_site_details_drop_empty_item', 10, 2 );

/**
 * The editor side: the same values, so a bound block shows the real details
 * while it is being edited, and a note saying where they are changed.
 *
 * The values go in as data rather than being fetched, because only an
 * administrator can read /wp/v2/settings and an editor or author opening a
 * page with the contact section would get nothing.
 */
function industry_site_details_editor_assets() {
	$fields = array();
	foreach ( industry_site_detail_keys() as $key => $field ) {
		$fields[ $key ] = array(
			'label' => $field['label'],
			'type'  => $field['type'],
			'pick'  => $field['pick'],
			'plain' => isset( $field['plain'] ) ? $field['plain'] : '',
			'html'  => industry_site_detail( $key ),
			'url'   => industry_site_detail( $key, 'url' ),
			'text'  => industry_site_detail( $key, 'text' ),
		);
	}

	wp_enqueue_script(
		'industry-site-details-editor',
		get_template_directory_uri() . '/assets/js/site-details-editor.js',
		array( 'wp-blocks', 'wp-block-editor', 'wp-components', 'wp-compose', 'wp-element', 'wp-hooks' ),
		INDUSTRY_VERSION,
		false
	);

	wp_add_inline_script(
		'industry-site-details-editor',
		'window.industrySiteDetails = ' . wp_json_encode(
			array(
				'source'      => INDUSTRY_SITE_DETAILS_SOURCE,
				'label'       => __( 'Business details', 'industry' ),
				'fields'      => $fields,
				'panelTitle'  => __( 'Business details', 'industry' ),
				'note'        => __( 'This block shows the business details from Settings → General, and that is where they are changed.', 'industry' ),
				'noteSaved'   => __( 'On the site, this block shows the business details from Settings → General, and that is where they are changed. In this version of WordPress the editor shows the text saved with the block instead.', 'industry' ),
				'link'        => __( 'Edit the business details', 'industry' ),
				'settingsUrl' => current_user_can( 'manage_options' ) ? admin_url( 'options-general.php#industry-site-details' ) : '',
			),
			JSON_HEX_TAG | JSON_UNESCAPED_SLASHES
		) . ';',
		'before'
	);
}
add_action( 'enqueue_block_editor_assets', 'industry_site_details_editor_assets' );
