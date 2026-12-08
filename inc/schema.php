<?php
/**
 * Structured data on the home page: the business as a schema.org Organization.
 *
 * Organization rather than a LocalBusiness subtype such as GeneralContractor,
 * for two reasons. The theme is for manufacturers as much as contractors, and
 * GeneralContractor (a HomeAndConstructionBusiness) would describe a
 * manufacturer wrongly. And Google requires a postal address for LocalBusiness
 * markup, which a fresh install does not have: the demo's sample address is
 * never published, so a LocalBusiness would go out incomplete until the owner
 * typed one in. Organization needs only a name, and is true of every business
 * the theme is made for. A contractor serving a local area can switch the type
 * with the `industry_schema` filter:
 *
 *     add_filter( 'industry_schema', function ( $schema ) {
 *         $schema['@type'] = 'GeneralContractor';
 *         return $schema;
 *     } );
 *
 * What goes in: the site title and tagline, the home page's address, the logo
 * (the custom logo, or the site icon), the phone number, email address and
 * postal address typed into Settings → General → Business details (never the
 * demo's samples, and not what the `industry_site_details` filter changes for
 * visitors: use `industry_schema` here), and the social profiles linked from
 * the header and footer template parts, where a link to a real address is the
 * only reliable record of them.
 *
 * Nothing is printed when an SEO plugin that writes its own (Yoast SEO, Rank
 * Math, All in One SEO, SEOPress, The SEO Framework) is active: two
 * descriptions of one business contradict each other. The checkbox under
 * Business details switches it off, and so does
 *
 *     add_filter( 'industry_enable_schema', '__return_false' );
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;

/**
 * The SEO plugin that describes the business itself, if one is active.
 *
 * @return string Its name, or an empty string.
 */
function industry_schema_seo_plugin() {
	$constants = array(
		'WPSEO_VERSION'             => 'Yoast SEO',
		'RANK_MATH_VERSION'         => 'Rank Math',
		'AIOSEO_VERSION'            => 'All in One SEO',
		'AIOSEOP_VERSION'           => 'All in One SEO',
		'SEOPRESS_VERSION'          => 'SEOPress',
		'THE_SEO_FRAMEWORK_VERSION' => 'The SEO Framework',
	);

	foreach ( $constants as $constant => $name ) {
		if ( defined( $constant ) ) {
			return $name;
		}
	}

	if ( function_exists( 'aioseo' ) ) {
		return 'All in One SEO';
	}

	if ( function_exists( 'the_seo_framework' ) ) {
		return 'The SEO Framework';
	}

	return '';
}

/**
 * Whether the home page carries the structured data.
 *
 * @return bool
 */
function industry_schema_enabled() {
	$details = industry_site_details_stored();
	$enabled = $details['schema'] && '' === industry_schema_seo_plugin();

	/**
	 * Filters whether the home page carries the theme's structured data.
	 *
	 * @param bool $enabled True when the Business details checkbox is on and no
	 *                      SEO plugin that writes its own is active.
	 */
	return (bool) apply_filters( 'industry_enable_schema', $enabled );
}

/**
 * The Organization, as an array ready for JSON.
 *
 * @return array<string, mixed> Empty when the site has no title to give it.
 */
function industry_schema() {
	$name = trim( wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) );
	if ( '' === $name ) {
		return array();
	}

	$stored = industry_site_details_stored();
	$schema = array(
		'@context' => 'https://schema.org',
		'@type'    => 'Organization',
		'@id'      => home_url( '/#organization' ),
		'name'     => $name,
		'url'      => home_url( '/' ),
	);

	$description = trim( wp_specialchars_decode( get_bloginfo( 'description' ), ENT_QUOTES ) );
	if ( '' !== $description ) {
		$schema['description'] = $description;
	}

	$logo = industry_schema_logo();
	if ( $logo ) {
		$schema['logo'] = $logo;
	}

	// The number as the phone link dials it: international where it was typed
	// so, without the "(0)" or an extension.
	$telephone = industry_site_details_tel( $stored['phone'] );
	if ( '' !== $telephone ) {
		$schema['telephone'] = substr( $telephone, strlen( 'tel:' ) );
	}

	if ( '' !== $stored['email'] ) {
		$schema['email'] = $stored['email'];
	}

	$address = array();
	$parts   = array(
		'street'   => 'streetAddress',
		'locality' => 'addressLocality',
		'region'   => 'addressRegion',
		'postcode' => 'postalCode',
		'country'  => 'addressCountry',
	);
	foreach ( $parts as $key => $property ) {
		if ( '' !== $stored[ $key ] ) {
			$address[ $property ] = $stored[ $key ];
		}
	}
	if ( $address ) {
		$schema['address'] = array( '@type' => 'PostalAddress' ) + $address;
	}

	$profiles = industry_schema_profiles();
	if ( $profiles ) {
		$schema['sameAs'] = $profiles;
	}

	/**
	 * Filters the home page's structured data before it is printed.
	 *
	 * Return an empty value to print nothing.
	 *
	 * @param array<string, mixed>       $schema The Organization.
	 * @param array<string, string|bool> $stored The business details as saved.
	 */
	return apply_filters( 'industry_schema', $schema, $stored );
}

/**
 * The logo: the custom logo, or failing that the site icon.
 *
 * @return array<string, mixed>|null An ImageObject, or null without either.
 */
function industry_schema_logo() {
	$id = (int) get_theme_mod( 'custom_logo' );
	if ( ! $id ) {
		$id = (int) get_option( 'site_icon' );
	}

	$image = $id ? wp_get_attachment_image_src( $id, 'full' ) : false;
	if ( ! $image || empty( $image[0] ) ) {
		return null;
	}

	$logo = array(
		'@type' => 'ImageObject',
		'url'   => $image[0],
	);

	if ( ! empty( $image[1] ) && ! empty( $image[2] ) ) {
		$logo['width']  = (int) $image[1];
		$logo['height'] = (int) $image[2];
	}

	return $logo;
}

/**
 * The social profiles the header and footer link to.
 *
 * Read from the Social Icons blocks in the header and footer template parts as
 * the site uses them (customised in the editor, or the theme's own), following
 * pattern references. Only real addresses count: the demo's "#" links, and
 * links back to this site, are left out.
 *
 * @return string[]
 */
function industry_schema_profiles() {
	if ( ! function_exists( 'get_block_template' ) ) {
		return array();
	}

	$urls = array();
	foreach ( array( 'header', 'footer' ) as $part ) {
		$template = get_block_template( get_stylesheet() . '//' . $part, 'wp_template_part' );
		if ( $template && ! empty( $template->content ) ) {
			$urls = array_merge( $urls, industry_schema_social_urls( parse_blocks( $template->content ) ) );
		}
	}

	$home     = wp_parse_url( home_url(), PHP_URL_HOST );
	$profiles = array();
	foreach ( $urls as $url ) {
		$url    = esc_url_raw( trim( $url ), array( 'http', 'https' ) );
		$scheme = $url ? wp_parse_url( $url, PHP_URL_SCHEME ) : '';
		$host   = $url ? wp_parse_url( $url, PHP_URL_HOST ) : '';

		if ( in_array( $scheme, array( 'http', 'https' ), true ) && $host && strtolower( $host ) !== strtolower( (string) $home ) ) {
			$profiles[] = $url;
		}
	}

	return array_values( array_unique( $profiles ) );
}

/**
 * Every Social Icon link in a list of parsed blocks.
 *
 * @param array $blocks Parsed blocks.
 * @param int   $depth  Pattern references followed so far, to stop a loop.
 * @return string[]
 */
function industry_schema_social_urls( $blocks, $depth = 0 ) {
	$urls = array();

	foreach ( $blocks as $block ) {
		if ( 'core/social-link' === $block['blockName'] && ! empty( $block['attrs']['url'] ) && is_string( $block['attrs']['url'] ) ) {
			$urls[] = $block['attrs']['url'];
		}

		if ( 'core/pattern' === $block['blockName'] && $depth < 3 && ! empty( $block['attrs']['slug'] ) && is_string( $block['attrs']['slug'] ) ) {
			$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( $block['attrs']['slug'] );
			if ( ! empty( $pattern['content'] ) ) {
				$urls = array_merge( $urls, industry_schema_social_urls( parse_blocks( $pattern['content'] ), $depth + 1 ) );
			}
		}

		if ( ! empty( $block['innerBlocks'] ) ) {
			$urls = array_merge( $urls, industry_schema_social_urls( $block['innerBlocks'], $depth ) );
		}
	}

	return $urls;
}

/**
 * Print it in the home page's head.
 */
function industry_print_schema() {
	if ( ! is_front_page() || is_paged() || ! industry_schema_enabled() ) {
		return;
	}

	$schema = industry_schema();
	if ( empty( $schema ) || ! is_array( $schema ) ) {
		return;
	}

	// JSON_HEX_TAG writes < and > as \u003C and \u003E, so a site title
	// containing "</script>" cannot end the tag early.
	$json = wp_json_encode( $schema, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
	if ( ! $json ) {
		return;
	}

	wp_print_inline_script_tag( $json, array( 'type' => 'application/ld+json' ) );
}
add_action( 'wp_head', 'industry_print_schema' );
