<?php
/**
 * Title: Service detail: book a survey
 * Slug: industry/service-detail-cta
 * Categories: industry-sections
 * Keywords: service, call to action, survey, contact
 * Description: A heading, a line and a button to book a survey over a darkened warehouse, with the breakdown line's number beneath.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/counters.webp' ) ); ?>","dimRatio":70,"overlayColor":"dark","isUserOverlayColor":true,"align":"full","className":"industry-service-detail-cta","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull industry-service-detail-cta" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/counters.webp' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-dark-background-color has-background-dim-70 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"730px"}} -->
<div class="wp-block-group"><!-- wp:heading {"style":{"typography":{"textAlign":"center"}},"textColor":"overlay"} -->
<h2 class="wp-block-heading has-text-align-center has-overlay-color has-text-color"><?php esc_html_e( 'Book a free maintenance survey', 'industry' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"overlay"} -->
<p class="has-text-align-center has-overlay-color has-text-color"><?php esc_html_e( 'An engineer walks your site, lists every asset and its condition, and sends you a fixed monthly price within ten working days.', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"industry-caps"} -->
<div class="wp-block-button industry-caps"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Book a survey', 'industry' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"industry-service-detail-cta__call","style":{"typography":{"textAlign":"center"}},"textColor":"overlay"} -->
<p class="has-text-align-center industry-service-detail-cta__call has-overlay-color has-text-color"><?php echo wp_kses_post( sprintf( /* translators: %s: the breakdown line's phone number, as a link. */ __( 'Something broken down? Call %s, day or night.', 'industry' ), industry_site_detail( 'phone_link' ) ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
