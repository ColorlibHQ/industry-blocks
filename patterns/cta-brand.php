<?php
/**
 * Title: CTA: brand band
 * Slug: industry/cta-brand
 * Categories: industry-sections, call-to-action
 * Keywords: call to action, cta, quote, phone, band
 * Description: A band in the brand colour with a headline, a quote button and the breakdown phone line, edged with a strip of hazard stripes.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"industry-cta industry-cta\u002d\u002dbrand","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"accent","textColor":"on-accent","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull industry-cta industry-cta--brand has-on-accent-color has-accent-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"62%","className":"industry-cta__pitch"} -->
<div class="wp-block-column is-vertically-aligned-center industry-cta__pitch" style="flex-basis:62%"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:heading {"textColor":"on-accent"} -->
<h2 class="wp-block-heading has-on-accent-color has-text-color"><?php esc_html_e( 'Planning a shutdown, a new line or a repair?', 'industry' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Tell us about the job and an engineer will call you back within one working day.', 'industry' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"38%","className":"industry-cta__actions"} -->
<div class="wp-block-column is-vertically-aligned-center industry-cta__actions" style="flex-basis:38%"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"industry-caps"} -->
<div class="wp-block-button industry-caps"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/#quote' ) ); ?>"><?php esc_html_e( 'Request a quote', 'industry' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"industry-cta__phone industry-icon\u002d\u002dphone"} -->
<p class="industry-cta__phone industry-icon--phone"><?php echo wp_kses_post( sprintf( /* translators: %s: the phone number, as a link. */ __( 'Breakdown? Call %s, day or night.', 'industry' ), industry_site_detail( 'phone_link' ) ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
