<?php
/**
 * Title: Quote: full request form
 * Slug: industry/quote-request
 * Categories: industry-sections
 * Keywords: quote, form, enquiry, estimate, contact
 * Description: The full quote request form, with a link to drawings, beside a dark card: what happens next and the breakdown phone line.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"industry-quote-request","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"},"anchor":"quote-request"} -->
<div class="wp-block-group alignfull industry-quote-request" id="quote-request" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:group {"className":"industry-quote-request__form","layout":{"type":"default"}} -->
<div class="wp-block-group industry-quote-request__form"><!-- wp:paragraph {"className":"industry-kicker"} -->
<p class="industry-kicker"><?php esc_html_e( 'Request a quote', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Tell us about the job', 'industry' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"industry-lede"} -->
<p class="industry-lede"><?php esc_html_e( 'Drawings help, but a few lines about the site, the scope and the timing are enough for us to start.', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:shortcode -->
[industry_form type="quote" layout="full" drawings="yes" button="<?php echo esc_attr__( 'Request free quote', 'industry' ); ?>"]
<!-- /wp:shortcode --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:group {"className":"industry-quote-request__next","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"}}},"backgroundColor":"dark","textColor":"on-dark","layout":{"type":"default"}} -->
<div class="wp-block-group industry-quote-request__next has-on-dark-color has-dark-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:heading {"level":3,"textColor":"overlay","fontSize":"x-large"} -->
<h3 class="wp-block-heading has-overlay-color has-text-color has-x-large-font-size"><?php esc_html_e( 'What happens next', 'industry' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"ordered":true,"className":"industry-quote-request__steps"} -->
<ol class="wp-block-list industry-quote-request__steps"><!-- wp:list-item -->
<li><strong><?php esc_html_e( 'We call within one working day', 'industry' ); ?></strong> <br><?php esc_html_e( 'An engineer rings to talk through the site, the scope and the timing.', 'industry' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php esc_html_e( 'A site survey', 'industry' ); ?></strong> <br><?php esc_html_e( 'The same engineer measures up and sees the plant running, at a time that suits your shifts.', 'industry' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php esc_html_e( 'A fixed price', 'industry' ); ?></strong> <br><?php esc_html_e( 'A written quotation with drawings, a programme and one price that holds.', 'industry' ); ?></li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->

<!-- wp:separator {"className":"is-style-industry-bar"} -->
<hr class="wp-block-separator has-alpha-channel-opacity is-style-industry-bar"/>
<!-- /wp:separator -->

<!-- wp:paragraph {"className":"industry-quote-request__breakdown industry-icon\u002d\u002dphone"} -->
<p class="industry-quote-request__breakdown industry-icon--phone"><strong><?php esc_html_e( 'Breakdown?', 'industry' ); ?></strong> <br><?php echo wp_kses_post( sprintf( /* translators: %s: the breakdown phone number, as a link. */ __( 'Call %s, day or night.', 'industry' ), industry_site_detail( 'phone_link' ) ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
