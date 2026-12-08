<?php
/**
 * Title: Contact: map, details and form
 * Slug: industry/contact
 * Categories: industry-sections
 * Keywords: contact, form, map
 * Description: A map across the width, then the address, phone and email beside the message form.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"industry-contact","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"backgroundColor":"surface","layout":{"type":"constrained"},"anchor":"contact"} -->
<div class="wp-block-group alignfull industry-contact has-surface-background-color has-background" id="contact" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:html -->
<iframe class="industry-map" title="<?php echo esc_attr__( 'Map of the docks around our works', 'industry' ); ?>" loading="lazy" src="https://www.openstreetmap.org/export/embed.html?bbox=-0.3150%2C53.7330%2C-0.2350%2C53.7560&amp;layer=mapnik" style="width:100%;height:445px;border:0"></iframe>
<!-- /wp:html -->

<!-- wp:spacer {"height":"var(\u002d\u002dwp\u002d\u002dpreset\u002d\u002dspacing\u002d\u002d70)"} -->
<div style="height:var(--wp--preset--spacing--70)" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Address', 'Block name', 'industry' ); ?>"},"className":"industry-contact-item industry-icon\u002d\u002dhome","layout":{"type":"default"}} -->
<div class="wp-block-group industry-contact-item industry-icon--home"><!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"industry/site-details","args":{"key":"address_line1"}}},"name":"<?php echo esc_attr_x( 'Address, first line', 'Block name', 'industry' ); ?>"},"className":"industry-details-value"} -->
<p class="industry-details-value"><?php echo wp_kses_post( industry_site_detail( 'address_line1' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"industry/site-details","args":{"key":"address_line2"}}},"name":"<?php echo esc_attr_x( 'Address, second line', 'Block name', 'industry' ); ?>"}} -->
<p><?php echo wp_kses_post( industry_site_detail( 'address_line2' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Phone', 'Block name', 'industry' ); ?>"},"className":"industry-contact-item industry-icon\u002d\u002dphone","layout":{"type":"default"}} -->
<div class="wp-block-group industry-contact-item industry-icon--phone"><!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"industry/site-details","args":{"key":"phone_link"}}},"name":"<?php echo esc_attr_x( 'Phone number', 'Block name', 'industry' ); ?>"},"className":"industry-details-value"} -->
<p class="industry-details-value"><?php echo wp_kses_post( industry_site_detail( 'phone_link' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"industry/site-details","args":{"key":"hours"}}},"name":"<?php echo esc_attr_x( 'Opening hours', 'Block name', 'industry' ); ?>"}} -->
<p><?php echo wp_kses_post( industry_site_detail( 'hours' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"<?php echo esc_attr_x( 'Email', 'Block name', 'industry' ); ?>"},"className":"industry-contact-item industry-icon\u002d\u002dmail","layout":{"type":"default"}} -->
<div class="wp-block-group industry-contact-item industry-icon--mail"><!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"industry/site-details","args":{"key":"email_link"}}},"name":"<?php echo esc_attr_x( 'Email address', 'Block name', 'industry' ); ?>"},"className":"industry-details-value"} -->
<p class="industry-details-value"><?php echo wp_kses_post( industry_site_detail( 'email_link' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"metadata":{"name":"<?php echo esc_attr_x( 'Breakdown note', 'Block name', 'industry' ); ?>"}} -->
<p><?php esc_html_e( 'Breakdowns: call any time, day or night', 'industry' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:shortcode -->
[industry_form type="contact" layout="split" button="<?php echo esc_attr__( 'Send message', 'industry' ); ?>"]
<!-- /wp:shortcode --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
