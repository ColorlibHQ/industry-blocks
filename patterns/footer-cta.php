<?php
/**
 * Title: Footer: with call to action
 * Slug: industry/footer-cta
 * Categories: footer
 * Keywords: footer, call to action, quote, phone
 * Block Types: core/template-part/footer
 * Description: A quote request and the phone number on the brand colour, above the three-column footer.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"industry-footer\u002d\u002dcta","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group alignfull industry-footer--cta"><!-- wp:group {"align":"full","className":"is-style-industry-section-brand industry-footer__cta","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-industry-section-brand industry-footer__cta" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"className":"industry-footer__cta-row","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group industry-footer__cta-row"><!-- wp:group {"className":"industry-footer__cta-text","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group industry-footer__cta-text"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Planning a shutdown, a refit or a new building?', 'industry' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Send us the drawings, or a few lines about the job, and an engineer will call you back within one working day.', 'industry' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"industry-caps"} -->
<div class="wp-block-button industry-caps"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/#quote' ) ); ?>"><?php esc_html_e( 'Request a quote', 'industry' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-industry-outline industry-caps"} -->
<div class="wp-block-button is-style-industry-outline industry-caps"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( (string) industry_site_detail( 'phone_href', 'url' ) ); ?>"><?php echo esc_html( sprintf( /* translators: %s: the firm's phone number. */ __( 'Call %s', 'industry' ), industry_site_detail( 'phone', 'text' ) ) ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:pattern {"slug":"industry/footer"} /--></div>
<!-- /wp:group -->
