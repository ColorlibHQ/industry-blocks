<?php
/**
 * Business details: the phone number, email address, postal address and
 * opening hours that the header's top bar, the contact section and the home
 * page's structured data show, set in one place.
 *
 * They live on Settings → General, under "Business details", beside the site
 * title and tagline they belong with. They describe the business rather than
 * the theme's look, which is why they are not under Appearance, and that
 * screen's Settings API brings the capability check (`manage_options`), the
 * nonce (`general-options`) and the save round trip with it, where a screen of
 * the theme's own would have to rebuild all three. The same option is in the
 * REST API (/wp/v2/settings, `industry_site_details`) with a schema, for anyone
 * who sets sites up by script; it asks for the same capability.
 *
 * Nothing visible changes until the owner types something in. Until then the
 * site shows the demo's sample details, which the form shows as placeholders.
 * The samples go as one set: once any field is filled in, none of them is used,
 * and a field left empty shows nothing. A business with no public phone number
 * or no street address then shows none, rather than the demo's, and a real
 * street can never sit above the sample town. The samples are never given to
 * search engines (inc/schema.php only uses what was typed in).
 *
 * Blocks read the details through the `industry/site-details` block bindings
 * source (inc/site-details-bindings.php). Patterns print the same values as a
 * bound block's saved text with industry_site_detail().
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;

const INDUSTRY_SITE_DETAILS = 'industry_site_details';

// The longest value a field keeps, in characters (the form, the sanitising and
// the REST schema all hold to it).
const INDUSTRY_SITE_DETAILS_MAX = 200;

/**
 * What is stored, and its shape before anything is: every field empty, and the
 * structured data on.
 *
 * @return array<string, string|bool>
 */
function industry_site_details_blank() {
	return array(
		'phone'    => '',
		'email'    => '',
		'street'   => '',
		'locality' => '',
		'region'   => '',
		'postcode' => '',
		'country'  => '',
		'hours'    => '',
		'schema'   => true,
	);
}

/**
 * The demo's details, shown until the owner gives any of their own.
 *
 * The phone number is from Ofcom's range for drama (01632 960xxx), so it can
 * never ring anyone, and the email address is on a placeholder domain.
 *
 * @return array<string, string>
 */
function industry_site_details_samples() {
	return array(
		'phone'    => '+44 1632 960 214',
		'email'    => 'hello@yourdomain.com',
		'street'   => __( 'Riverside Works, Dock Road', 'industry' ),
		/* translators: The town in the theme's sample address. */
		'locality' => __( 'Hull', 'industry' ),
		'region'   => '',
		'postcode' => '',
		/* translators: The country in the theme's sample address. */
		'country'  => __( 'United Kingdom', 'industry' ),
		'hours'    => __( 'Monday to Friday, 7am to 6pm', 'industry' ),
	);
}

/**
 * What the owner has saved, in the stored shape whatever is in the database.
 *
 * @return array<string, string|bool>
 */
function industry_site_details_stored() {
	$blank  = industry_site_details_blank();
	$stored = get_option( INDUSTRY_SITE_DETAILS, $blank );

	if ( ! is_array( $stored ) ) {
		return $blank;
	}

	$details = array_merge( $blank, array_intersect_key( $stored, $blank ) );
	foreach ( $details as $key => $value ) {
		if ( 'schema' === $key ) {
			$details[ $key ] = (bool) $value;
		} elseif ( ! is_string( $value ) ) {
			$details[ $key ] = '';
		}
	}

	return $details;
}

/**
 * Whether the owner has typed in any business detail yet.
 *
 * @param array<string, string|bool>|null $stored What was saved; read when not given.
 * @return bool
 */
function industry_site_details_given( $stored = null ) {
	$stored = is_array( $stored ) ? $stored : industry_site_details_stored();

	foreach ( industry_site_details_blank() as $key => $default ) {
		if ( is_string( $default ) && isset( $stored[ $key ] ) && '' !== $stored[ $key ] ) {
			return true;
		}
	}

	return false;
}

/**
 * The details as visitors see them, plus the links and address lines composed
 * from them: the demo's samples until the owner types in any detail, and from
 * then on only what they typed, so a field left empty shows nothing.
 *
 * Plain values, not escaped. Escape them for where they are printed, or use
 * industry_site_detail(), which does.
 *
 * @return array<string, string>
 */
function industry_site_details() {
	$stored  = industry_site_details_stored();
	$source  = industry_site_details_given( $stored ) ? $stored : industry_site_details_samples();
	$details = array();

	foreach ( array( 'phone', 'email', 'street', 'locality', 'region', 'postcode', 'country', 'hours' ) as $key ) {
		$details[ $key ] = (string) $source[ $key ];
	}

	// Two lines: the street, then the rest. Without a street, the first part
	// given (the town, say) leads, so the first line is never the empty one.
	$parts = array_values(
		array_filter( array( $details['street'], $details['locality'], $details['region'], $details['postcode'], $details['country'] ), 'strlen' )
	);
	$comma = wp_get_list_item_separator();

	$details['phone_href']    = industry_site_details_tel( $details['phone'] );
	$details['email_href']    = is_email( $details['email'] ) ? 'mailto:' . $details['email'] : '';
	$details['address_line1'] = $parts ? $parts[0] : '';
	$details['address_line2'] = implode( $comma, array_slice( $parts, 1 ) );
	$details['address']       = implode( $comma, $parts );

	/**
	 * Filters the business details as visitors see them.
	 *
	 * Every key is plain text (or a URL, for phone_href and email_href), and
	 * the composed ones (address, address_line1, address_line2) are already
	 * built, so a filter that changes the address format changes those.
	 *
	 * The home page's structured data (inc/schema.php) is built from what was
	 * saved, not from this: use the `industry_schema` filter to change it.
	 *
	 * @param array<string, string>      $details The details: the samples until the owner gives any.
	 * @param array<string, string|bool> $stored  What the owner saved.
	 */
	$filtered = apply_filters( 'industry_site_details', $details, $stored );

	return is_array( $filtered ) ? array_merge( $details, $filtered ) : $details;
}

/**
 * A tel: link for a phone number as people write it: the first number in it,
 * as dialled.
 *
 * The number runs from the first digit or "+" up to anything that cannot be
 * part of one: a letter (an extension, "ext. 210" or "x210", or "or" before a
 * second number), a comma, another "+". After that:
 *
 * - Of two numbers with " / " or " - " between them ("01482 220400 / 07700
 *   900123"), or a note in brackets after one ("(24/7)"), only the first is
 *   kept, and only once it is whole: a break after fewer than eight digits is
 *   inside the number, as in "0161 - 496 0000" or "+49 30 / 1234567".
 * - "(0)" after a country code ("+44 (0)1482") is left out, as it is not
 *   dialled from abroad. Without a country code it is the number's own 0.
 * - No-break spaces, thin spaces and dashes of any kind, which a number copied
 *   from a document can bring, count as plain spaces and hyphens.
 * - More than 15 digits, the most a phone number has, is not a number: no link,
 *   rather than one that reaches nobody.
 * - Availability notes ("24/7", "24h", "24 hours") are not part of the number,
 *   and a run of fewer than seven digits ("Unit 4", "Mon-Fri 8-6", the "0800"
 *   of "0800 FIX PUMP") is not a business line: the first run that has seven
 *   digits or more is the number, and with none there is no link.
 *
 * @param string $phone Phone number.
 * @return string The tel: link, or an empty string.
 */
function industry_site_details_tel( $phone ) {
	$text = preg_replace( array( '/\p{Zs}/u', '/\p{Pd}/u' ), array( ' ', '-' ), (string) $phone );
	if ( null === $text ) {
		// Not UTF-8 (a site in another character set): read it as it is.
		$text = (string) $phone;
	}

	$text = preg_replace( '~((?:\+|\b00)\d{1,3})\s*\(0\)~', '$1 ', $text );
	$text = preg_replace( '~\b24\s*/\s*7\b|\b24\s*h(?:ours?|rs?)?\b~i', ' ', $text );
	if ( ! preg_match_all( '~[+\d][\s\d().\-/]*~', $text, $matches ) ) {
		return '';
	}

	foreach ( $matches[0] as $number ) {
		if ( preg_match_all( '~\s(?:[/-]\s|\()~', $number, $breaks, PREG_OFFSET_CAPTURE ) ) {
			foreach ( $breaks[0] as $break ) {
				$before = substr( $number, 0, $break[1] );
				if ( strlen( preg_replace( '/\D+/', '', $before ) ) >= 8 ) {
					$number = $before;
					break;
				}
			}
		}

		$digits = preg_replace( '/\D+/', '', $number );
		if ( strlen( $digits ) < 7 ) {
			continue;
		}
		if ( strlen( $digits ) > 15 ) {
			return '';
		}

		return 'tel:' . ( '+' === $number[0] ? '+' : '' ) . $digits;
	}

	return '';
}

/**
 * The keys a block can show, with a label and what kind of value each is.
 *
 * `type`: `text` is plain text, `url` a link address (for a button's link),
 * and `html` a ready-made link or lines, for a paragraph, heading or button
 * text.
 *
 * `pick`: offered in a block's Attributes panel (WordPress 6.9 and later),
 * which lists the same fields for every attribute it can connect (a
 * paragraph's text, a button's text and its link), so each one offered has to
 * work wherever it lands: the phone number and the email address, plain or
 * linked; the address on one line, on two, or either line; the opening hours.
 * The link addresses are not offered, as "Phone number" and "Email address"
 * give a button's link its tel: or mailto: address (see `href`), and neither is
 * contact_links, which only works in the header's top bar, whose CSS spaces
 * its two links.
 *
 * `plain`: the plain-text key that stands in for this one where it cannot go:
 * a link address bound to text shows the words it links to, and a link in a
 * button's text, which is a link already, shows its words.
 *
 * `href`: the link address a link attribute (a button's `url`) takes for this
 * key.
 *
 * @return array<string, array{type: string, label: string, pick: bool, plain?: string, href?: string}>
 */
function industry_site_detail_keys() {
	return array(
		'phone'         => array(
			'type'  => 'text',
			'label' => __( 'Phone number', 'industry' ),
			'pick'  => true,
			'href'  => 'phone_href',
		),
		'phone_link'    => array(
			'type'  => 'html',
			'label' => __( 'Phone number, linked', 'industry' ),
			'pick'  => true,
			'plain' => 'phone',
			'href'  => 'phone_href',
		),
		'phone_href'    => array(
			'type'  => 'url',
			'label' => __( 'Phone number, as a link address', 'industry' ),
			'pick'  => false,
			'plain' => 'phone',
		),
		'email'         => array(
			'type'  => 'text',
			'label' => __( 'Email address', 'industry' ),
			'pick'  => true,
			'href'  => 'email_href',
		),
		'email_link'    => array(
			'type'  => 'html',
			'label' => __( 'Email address, linked', 'industry' ),
			'pick'  => true,
			'plain' => 'email',
			'href'  => 'email_href',
		),
		'email_href'    => array(
			'type'  => 'url',
			'label' => __( 'Email address, as a link address', 'industry' ),
			'pick'  => false,
			'plain' => 'email',
		),
		'contact_links' => array(
			'type'  => 'html',
			'label' => __( 'Phone number and email address, linked', 'industry' ),
			'pick'  => false,
		),
		'address'       => array(
			'type'  => 'text',
			'label' => __( 'Address on one line', 'industry' ),
			'pick'  => true,
		),
		'address_lines' => array(
			'type'  => 'html',
			'label' => __( 'Address on two lines', 'industry' ),
			'pick'  => true,
			'plain' => 'address',
		),
		'address_line1' => array(
			'type'  => 'text',
			'label' => __( 'Address, first line', 'industry' ),
			'pick'  => true,
		),
		'address_line2' => array(
			'type'  => 'text',
			'label' => __( 'Address, second line', 'industry' ),
			'pick'  => true,
		),
		'hours'         => array(
			'type'  => 'text',
			'label' => __( 'Opening hours', 'industry' ),
			'pick'  => true,
		),
	);
}

/**
 * One business detail, ready for where it goes.
 *
 * - `html` (the default): safe to print as HTML. Text keys come escaped, link
 *   keys as finished links, address_lines as two lines. This is what a bound
 *   paragraph, heading or button text shows.
 * - `url`: a link address, unescaped: a *_href key's own, or the one a key
 *   names as its `href` (the phone number and email address, plain or linked,
 *   give their tel: and mailto: addresses). Escape it with esc_url() where it
 *   is printed.
 * - `text`: plain, unescaped text, for an HTML attribute such as alt; only the
 *   text keys have one.
 *
 * @param string $key     One of industry_site_detail_keys().
 * @param string $context `html`, `url` or `text`.
 * @return string|null Null for an unknown key, or one with no value in that context.
 */
function industry_site_detail( $key, $context = 'html' ) {
	$keys = industry_site_detail_keys();
	if ( ! is_string( $key ) || ! isset( $keys[ $key ] ) ) {
		return null;
	}

	$type    = $keys[ $key ]['type'];
	$details = industry_site_details();

	if ( 'url' === $context ) {
		if ( isset( $keys[ $key ]['href'] ) ) {
			$key  = $keys[ $key ]['href'];
			$type = $keys[ $key ]['type'];
		}
		return 'url' === $type ? (string) $details[ $key ] : null;
	}

	if ( 'text' === $context ) {
		return 'html' === $type ? null : (string) $details[ $key ];
	}

	switch ( $key ) {
		case 'phone_link':
			return industry_site_details_link( $details['phone_href'], $details['phone'] );
		case 'email_link':
			return industry_site_details_link( $details['email_href'], $details['email'] );
		case 'contact_links':
			$phone = industry_site_details_link( $details['phone_href'], $details['phone'] );
			if ( '' !== $phone && '' === $details['phone_href'] ) {
				// A phone with no tel: link is bare text: give it an element so the top bar's spacing reaches it.
				$phone = '<span>' . $phone . '</span>';
			}
			return $phone . industry_site_details_link( $details['email_href'], $details['email'] );
		case 'address_lines':
			return implode(
				'<br>',
				array_map( 'esc_html', array_filter( array( $details['address_line1'], $details['address_line2'] ), 'strlen' ) )
			);
	}

	return esc_html( $details[ $key ] );
}

/**
 * A link, or just the escaped words when there is no address to link to.
 *
 * @param string $href Link address.
 * @param string $text Link text.
 * @return string
 */
function industry_site_details_link( $href, $text ) {
	if ( '' === $text ) {
		return '';
	}

	if ( '' === $href ) {
		return esc_html( $text );
	}

	return sprintf( '<a href="%s">%s</a>', esc_url( $href ), esc_html( $text ) );
}

/**
 * The option, with its REST schema and its sanitising.
 *
 * Registered on `init` rather than `admin_init` so the REST API sees it too.
 */
function industry_register_site_details_setting() {
	$properties = array();
	foreach ( industry_site_details_blank() as $key => $default ) {
		$properties[ $key ] = is_bool( $default )
			? array(
				'type'    => 'boolean',
				'default' => $default,
			)
			: array(
				'type'      => 'string',
				'default'   => $default,
				'maxLength' => INDUSTRY_SITE_DETAILS_MAX,
			);
	}

	// An email address, or nothing: a REST client sending a bad one gets an
	// error, as the form's user gets a notice.
	$properties['email']['anyOf'] = array(
		array(
			'type'   => 'string',
			'format' => 'email',
		),
		array(
			'type'      => 'string',
			'maxLength' => 0,
		),
	);

	register_setting(
		'general',
		INDUSTRY_SITE_DETAILS,
		array(
			'type'              => 'object',
			'label'             => __( 'Business details', 'industry' ),
			'description'       => __( 'The phone number, email address, postal address and opening hours the theme shows, and whether the home page describes the business to search engines.', 'industry' ),
			'sanitize_callback' => 'industry_sanitize_site_details',
			'default'           => industry_site_details_blank(),
			'show_in_rest'      => array(
				'schema' => array(
					'type'                 => 'object',
					'properties'           => $properties,
					'additionalProperties' => false,
				),
			),
		)
	);
}
add_action( 'init', 'industry_register_site_details_setting' );

/**
 * Clean what the form or the REST API sends before it is stored.
 *
 * A key that is not sent keeps its saved value, so a REST request that sets
 * only the phone number leaves the rest alone. The form always sends every
 * key, the checkbox included (a hidden field carries its "off").
 *
 * @param mixed $input Submitted value.
 * @return array<string, string|bool>
 */
function industry_sanitize_site_details( $input ) {
	$clean = industry_site_details_stored();

	if ( ! is_array( $input ) ) {
		return $clean;
	}

	foreach ( array( 'phone', 'street', 'locality', 'region', 'postcode', 'country', 'hours' ) as $key ) {
		if ( isset( $input[ $key ] ) && is_scalar( $input[ $key ] ) ) {
			$clean[ $key ] = industry_site_details_clip( sanitize_text_field( (string) $input[ $key ] ) );
		}
	}

	if ( isset( $input['email'] ) && is_scalar( $input['email'] ) ) {
		$typed = trim( (string) $input['email'] );
		$email = sanitize_email( $typed );

		if ( '' === $typed || ( is_email( $email ) && mb_strlen( $email ) <= INDUSTRY_SITE_DETAILS_MAX ) ) {
			$clean['email'] = $email;
		} else {
			industry_site_details_error(
				'industry-site-details-email',
				__( 'The business email address was not saved, because it does not look right. Everything else was saved. Check the address, type it in again and save.', 'industry' )
			);
		}
	}

	if ( isset( $input['schema'] ) ) {
		$clean['schema'] = rest_sanitize_boolean( $input['schema'] );
	}

	return $clean;
}

/**
 * Cut a value to a length a line in the header can hold.
 *
 * @param string $value Value.
 * @return string
 */
function industry_site_details_clip( $value ) {
	return trim( mb_substr( $value, 0, INDUSTRY_SITE_DETAILS_MAX ) );
}

/**
 * Report a problem on Settings → General, once.
 *
 * The sanitising callback runs twice when the option is first saved (once
 * for add_option(), once for update_option()), and add_settings_error() only
 * exists on admin screens, not during a REST request.
 *
 * @param string $code    Error code.
 * @param string $message Message.
 */
function industry_site_details_error( $code, $message ) {
	static $reported = array();

	if ( isset( $reported[ $code ] ) || ! function_exists( 'add_settings_error' ) ) {
		return;
	}

	$reported[ $code ] = true;
	add_settings_error( INDUSTRY_SITE_DETAILS, $code, $message );
}

/**
 * The "Business details" section on Settings → General.
 */
function industry_site_details_settings_ui() {
	add_settings_section(
		'industry_site_details',
		__( 'Business details', 'industry' ),
		'industry_site_details_section_intro',
		'general',
		array(
			'before_section' => '<div id="industry-site-details" class="%s">',
			'after_section'  => '</div>',
			'section_class'  => 'industry-site-details',
		)
	);

	add_settings_field(
		'industry-site-details-phone',
		__( 'Phone number', 'industry' ),
		'industry_site_details_input',
		'general',
		'industry_site_details',
		array(
			'key'       => 'phone',
			'type'      => 'tel',
			'label_for' => 'industry-site-details-phone',
		)
	);

	add_settings_field(
		'industry-site-details-email',
		__( 'Email address', 'industry' ),
		'industry_site_details_input',
		'general',
		'industry_site_details',
		array(
			'key'       => 'email',
			'type'      => 'email',
			'label_for' => 'industry-site-details-email',
		)
	);

	add_settings_field(
		'industry-site-details-address',
		__( 'Address', 'industry' ),
		'industry_site_details_address_fields',
		'general',
		'industry_site_details'
	);

	add_settings_field(
		'industry-site-details-hours',
		__( 'Opening hours', 'industry' ),
		'industry_site_details_input',
		'general',
		'industry_site_details',
		array(
			'key'       => 'hours',
			'type'      => 'text',
			'label_for' => 'industry-site-details-hours',
		)
	);

	add_settings_field(
		'industry-site-details-schema',
		__( 'Search engines', 'industry' ),
		'industry_site_details_schema_field',
		'general',
		'industry_site_details'
	);
}
add_action( 'admin_init', 'industry_site_details_settings_ui' );

/**
 * The line under the section title.
 */
function industry_site_details_section_intro() {
	echo '<p>' . esc_html__( 'Shown in the header\'s top bar and in the contact section. Until you fill in any of these fields, the site shows the sample details written in them in grey. Once you have filled in one, only what you type is shown, and a field left empty shows nothing.', 'industry' ) . '</p>';
	echo '<p>' . esc_html__( 'Contact pages and customised headers built with Industry 1.0 keep the text they were built with, which you can still change in the editor. To have them show these details instead, fill in the fields below first. Then insert the contact section again and delete the old one, or reset the header in Appearance → Editor. Resetting the header undoes every change you made to it, its social links included, so note them first and add them back afterwards.', 'industry' ) . '</p>';
	echo '<p>' . esc_html__( 'The map in the contact section shows the demo\'s docks until you change it in the editor.', 'industry' ) . '</p>';
}

/**
 * A little air between the address lines, which otherwise sit as close to the
 * field above as to their own.
 */
function industry_site_details_admin_style() {
	echo '<style>#industry-site-details fieldset p + p { margin-top: 0.75em; }</style>' . "\n";
}
add_action( 'admin_head-options-general.php', 'industry_site_details_admin_style' );

/**
 * One text, phone or email field.
 *
 * @param array $args Field arguments: key, type, label_for.
 */
function industry_site_details_input( $args ) {
	$stored  = industry_site_details_stored();
	$samples = industry_site_details_samples();
	$key     = $args['key'];

	printf(
		'<input name="%1$s[%2$s]" id="%3$s" type="%4$s" value="%5$s" placeholder="%6$s" maxlength="%7$d" class="regular-text">',
		esc_attr( INDUSTRY_SITE_DETAILS ),
		esc_attr( $key ),
		esc_attr( $args['label_for'] ),
		esc_attr( $args['type'] ),
		esc_attr( $stored[ $key ] ),
		esc_attr( $samples[ $key ] ),
		(int) INDUSTRY_SITE_DETAILS_MAX
	);
}

/**
 * The address, as five labelled lines in one fieldset.
 */
function industry_site_details_address_fields() {
	$stored  = industry_site_details_stored();
	$samples = industry_site_details_samples();
	$parts   = array(
		'street'   => __( 'Street address', 'industry' ),
		'locality' => __( 'Town or city', 'industry' ),
		'region'   => __( 'County, state or region', 'industry' ),
		'postcode' => __( 'Postcode', 'industry' ),
		'country'  => __( 'Country', 'industry' ),
	);

	echo '<fieldset><legend class="screen-reader-text"><span>' . esc_html__( 'Address', 'industry' ) . '</span></legend>';

	foreach ( $parts as $key => $label ) {
		printf(
			'<p><label for="industry-site-details-%2$s">%3$s</label><br><input name="%1$s[%2$s]" id="industry-site-details-%2$s" type="text" value="%4$s" placeholder="%5$s" maxlength="%6$d" class="regular-text"></p>',
			esc_attr( INDUSTRY_SITE_DETAILS ),
			esc_attr( $key ),
			esc_html( $label ),
			esc_attr( $stored[ $key ] ),
			esc_attr( $samples[ $key ] ),
			(int) INDUSTRY_SITE_DETAILS_MAX
		);
	}

	echo '<p class="description">' . esc_html__( 'Fill in only the lines you use. The contact section shows the first of them on one line and the rest on the next.', 'industry' ) . '</p>';
	echo '</fieldset>';
}

/**
 * The structured data switch, and why it may be off anyway.
 */
function industry_site_details_schema_field() {
	$stored = industry_site_details_stored();

	echo '<fieldset><legend class="screen-reader-text"><span>' . esc_html__( 'Search engines', 'industry' ) . '</span></legend>';
	printf( '<input type="hidden" name="%s[schema]" value="0">', esc_attr( INDUSTRY_SITE_DETAILS ) );
	printf(
		'<label for="industry-site-details-schema"><input name="%1$s[schema]" id="industry-site-details-schema" type="checkbox" value="1"%2$s> %3$s</label>',
		esc_attr( INDUSTRY_SITE_DETAILS ),
		checked( $stored['schema'], true, false ),
		esc_html__( 'Describe the business to search engines on the home page', 'industry' )
	);

	$note = __( 'Adds the site title, logo, social profiles and the details above as structured data (schema.org Organization). Only details typed in here are used, never the samples.', 'industry' );

	$plugin = function_exists( 'industry_schema_seo_plugin' ) ? industry_schema_seo_plugin() : '';
	if ( '' !== $plugin ) {
		$note .= ' ' . sprintf(
			/* translators: %s: the name of an SEO plugin, such as Yoast SEO. */
			__( '%s is active and describes the business itself, so the theme leaves this to it.', 'industry' ),
			$plugin
		);
	}

	echo '<p class="description">' . esc_html( $note ) . '</p>';
	echo '</fieldset>';
}
