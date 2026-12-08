<?php
/**
 * Title: Locations: three sites
 * Slug: industry/locations
 * Categories: industry-sections
 * Keywords: locations, offices, address, opening hours, contact, map
 * Description: Three sites in cards: address, phone, opening hours and a link to the map for each.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"industry-locations","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"},"anchor":"locations"} -->
<div class="wp-block-group alignfull industry-locations" id="locations" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:group {"className":"industry-section-head","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","contentSize":"730px"}} -->
<div class="wp-block-group industry-section-head"><!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Where to find us', 'industry' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center"><?php esc_html_e( 'Head office and works in Hull, a depot on Teesside and a regional office in Leeds.', 'industry' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"industry-locations__site","layout":{"type":"default"}} -->
<div class="wp-block-group industry-locations__site"><!-- wp:paragraph {"className":"industry-kicker"} -->
<p class="industry-kicker"><?php esc_html_e( 'Head office and works', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Hull', 'industry' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"industry-locations__detail industry-icon\u002d\u002dmap-pin"} -->
<p class="industry-locations__detail industry-icon--map-pin"><?php esc_html_e( 'Riverside Works, Dock Road', 'industry' ); ?><br><?php esc_html_e( 'Hull HU9 5ZW', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-locations__detail industry-icon\u002d\u002dphone"} -->
<p class="industry-locations__detail industry-icon--phone"><?php echo wp_kses_post( industry_site_detail( 'phone_link' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-locations__detail industry-icon\u002d\u002dclock"} -->
<p class="industry-locations__detail industry-icon--clock"><?php esc_html_e( 'Monday to Friday, 7am to 6pm', 'industry' ); ?><br><?php esc_html_e( 'Breakdowns: call any time, day or night', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-locations__detail industry-icon\u002d\u002dmap industry-locations__map"} -->
<p class="industry-locations__detail industry-icon--map industry-locations__map"><a href="https://www.openstreetmap.org/?mlat=53.7445&amp;mlon=-0.2750#map=16/53.7445/-0.2750"><?php esc_html_e( 'View on OpenStreetMap', 'industry' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"industry-locations__site","layout":{"type":"default"}} -->
<div class="wp-block-group industry-locations__site"><!-- wp:paragraph {"className":"industry-kicker"} -->
<p class="industry-kicker"><?php esc_html_e( 'Teesside depot', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Middlesbrough', 'industry' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"industry-locations__detail industry-icon\u002d\u002dmap-pin"} -->
<p class="industry-locations__detail industry-icon--map-pin"><?php esc_html_e( 'Unit 7, Bessemer Way', 'industry' ); ?><br><?php esc_html_e( 'Middlesbrough TS2 1YZ', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-locations__detail industry-icon\u002d\u002dphone"} -->
<p class="industry-locations__detail industry-icon--phone"><?php echo wp_kses_post( industry_site_detail( 'phone_link' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-locations__detail industry-icon\u002d\u002dclock"} -->
<p class="industry-locations__detail industry-icon--clock"><?php esc_html_e( 'Monday to Friday, 6am to 4pm', 'industry' ); ?><br><?php esc_html_e( 'Spares counter: Saturday, 7am to noon', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-locations__detail industry-icon\u002d\u002dmap industry-locations__map"} -->
<p class="industry-locations__detail industry-icon--map industry-locations__map"><a href="https://www.openstreetmap.org/?mlat=54.5873&amp;mlon=-1.2452#map=16/54.5873/-1.2452"><?php esc_html_e( 'View on OpenStreetMap', 'industry' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"industry-locations__site","layout":{"type":"default"}} -->
<div class="wp-block-group industry-locations__site"><!-- wp:paragraph {"className":"industry-kicker"} -->
<p class="industry-kicker"><?php esc_html_e( 'Regional office', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"fontSize":"x-large"} -->
<h3 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Leeds', 'industry' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"industry-locations__detail industry-icon\u002d\u002dmap-pin"} -->
<p class="industry-locations__detail industry-icon--map-pin"><?php esc_html_e( 'Third floor, 18 Wellington Street', 'industry' ); ?><br><?php esc_html_e( 'Leeds LS1 4YX', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-locations__detail industry-icon\u002d\u002dphone"} -->
<p class="industry-locations__detail industry-icon--phone"><?php echo wp_kses_post( industry_site_detail( 'phone_link' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-locations__detail industry-icon\u002d\u002dclock"} -->
<p class="industry-locations__detail industry-icon--clock"><?php esc_html_e( 'Monday to Friday, 8.30am to 5.30pm', 'industry' ); ?><br><?php esc_html_e( 'Visits by appointment', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-locations__detail industry-icon\u002d\u002dmap industry-locations__map"} -->
<p class="industry-locations__detail industry-icon--map industry-locations__map"><a href="https://www.openstreetmap.org/?mlat=53.7969&amp;mlon=-1.5564#map=16/53.7969/-1.5564"><?php esc_html_e( 'View on OpenStreetMap', 'industry' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
