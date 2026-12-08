<?php
/**
 * Title: Case study: request a quote
 * Slug: industry/case-study-cta
 * Categories: industry-sections
 * Keywords: case study, call to action, quote, contact
 * Description: A heading, a line and a request-a-quote button over a darkened photograph of a foundry, with the phone number beneath.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/feedback.webp' ) ); ?>","dimRatio":70,"overlayColor":"dark","isUserOverlayColor":true,"align":"full","className":"industry-case-study-cta","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull industry-case-study-cta" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/feedback.webp' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-dark-background-color has-background-dim-70 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"730px"}} -->
<div class="wp-block-group"><!-- wp:heading {"style":{"typography":{"textAlign":"center"}},"textColor":"overlay"} -->
<h2 class="wp-block-heading has-text-align-center has-overlay-color has-text-color"><?php esc_html_e( 'Planning a boiler house, a plant room or a new line?', 'industry' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"overlay"} -->
<p class="has-text-align-center has-overlay-color has-text-color"><?php esc_html_e( 'Tell us what the job is, where it is and when it needs to be done. An engineer will call you back within one working day to talk it through.', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"industry-caps"} -->
<div class="wp-block-button industry-caps"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/#quote' ) ); ?>"><?php esc_html_e( 'Request a quote', 'industry' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"industry-case-study-cta__call","style":{"typography":{"textAlign":"center"}},"textColor":"overlay"} -->
<p class="has-text-align-center industry-case-study-cta__call has-overlay-color has-text-color"><?php echo wp_kses_post( sprintf( /* translators: %s: the office phone number, as a link. */ __( 'Or call us on %s.', 'industry' ), industry_site_detail( 'phone_link' ) ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
