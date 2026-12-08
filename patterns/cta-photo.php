<?php
/**
 * Title: CTA: photograph
 * Slug: industry/cta-photo
 * Categories: industry-sections, call-to-action
 * Keywords: call to action, cta, quote, contact, photograph
 * Description: A headline, a line of copy and two buttons, centred on the darkened foundry.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/feedback.webp' ) ); ?>","dimRatio":70,"overlayColor":"dark","isUserOverlayColor":true,"focalPoint":{"x":0.5,"y":0.45},"align":"full","className":"industry-cta industry-cta\u002d\u002dphoto","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull industry-cta industry-cta--photo" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/feedback.webp' ) ); ?>" style="object-position:50% 45%" data-object-fit="cover" data-object-position="50% 45%"/><span aria-hidden="true" class="wp-block-cover__background has-dark-background-color has-background-dim-70 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained","contentSize":"730px"}} -->
<div class="wp-block-group"><!-- wp:heading {"style":{"typography":{"textAlign":"center"}},"textColor":"overlay"} -->
<h2 class="wp-block-heading has-text-align-center has-overlay-color has-text-color"><?php esc_html_e( 'Have a project on the drawing board?', 'industry' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"overlay"} -->
<p class="has-text-align-center has-overlay-color has-text-color"><?php esc_html_e( 'Send us the drawings, or a few lines about the site. An engineer will visit, measure up and come back with a fixed price.', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"industry-caps"} -->
<div class="wp-block-button industry-caps"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/#quote' ) ); ?>"><?php esc_html_e( 'Request a quote', 'industry' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-industry-outline industry-caps"} -->
<div class="wp-block-button is-style-industry-outline industry-caps"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Talk to an engineer', 'industry' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
