<?php
/**
 * Title: FAQ: heading beside the questions
 * Slug: industry/faq-split
 * Categories: industry-sections
 * Keywords: faq, questions, answers, accordion, details
 * Description: A heading, a short introduction and a button on the left; seven questions that open in place on the right.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"industry-faq industry-faq\u002d\u002dsplit","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"},"anchor":"faq"} -->
<div class="wp-block-group alignfull industry-faq industry-faq--split" id="faq" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"41.66%"} -->
<div class="wp-block-column" style="flex-basis:41.66%"><!-- wp:group {"className":"industry-faq__intro","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group industry-faq__intro"><!-- wp:paragraph {"className":"industry-kicker"} -->
<p class="industry-kicker"><?php esc_html_e( 'Questions and answers', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'What clients ask us first', 'industry' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Plant managers and buyers ask the same handful of questions before they put a contractor on their tender list. Here are our answers.', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-faq__more"} -->
<p class="industry-faq__more"><?php echo wp_kses_post( sprintf( /* translators: %1$s: link to the contact page. %2$s: the phone number, as a link. */ __( 'Something else? <a href="%1$s">Send us a message</a> or call %2$s and an engineer will answer.', 'industry' ), esc_url( home_url( '/contact/' ) ), industry_site_detail( 'phone_link' ) ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Ask a question', 'industry' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"58.33%"} -->
<div class="wp-block-column" style="flex-basis:58.33%"><!-- wp:group {"className":"industry-faq__list","layout":{"type":"default"}} -->
<div class="wp-block-group industry-faq__list"><!-- wp:details {"showContent":true} -->
<details class="wp-block-details" open><summary><?php esc_html_e( 'How quickly can you get an engineer to site?', 'industry' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Breakdown calls are answered by an engineer, not a call centre, day and night, and most sites in the North of England see one of our vans within four hours. Planned work is booked in within ten working days of an order.', 'industry' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'What insurance and accreditations do you hold?', 'industry' ); ?></summary><!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( 'We carry £10 million employer\'s and public liability cover and £5 million professional indemnity. Our management systems are certified to ISO 9001, ISO 14001 and ISO 45001, our structural steelwork to BS EN 1090 execution class 2, and our welders are qualified to BS EN ISO 9606. We send copies with every tender.', 'industry' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Can you work on a live site or during a shutdown?', 'industry' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Most of our work happens around running plant. We plan to your production calendar, work nights, weekends and bank holidays, and follow your permit-to-work system. For a planned shutdown we book crews, cranes and spares weeks ahead and agree an hour-by-hour plan with your engineers.', 'industry' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'What warranty do you give?', 'industry' ); ?></summary><!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( 'Twelve months on our workmanship from the day of handover, and the manufacturer\'s warranty on any equipment we supply, which we claim on your behalf. Design and build projects carry a twelve-month defects period, with a free inspection visit before it ends.', 'industry' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Who takes responsibility for the design?', 'industry' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'When we design it, we do: a chartered engineer signs off every calculation and drawing, and our professional indemnity insurance stands behind them. When your consultant designs it, we build to their drawings and tell you before fabrication if anything will not work. Under CDM 2015 we can act as principal designer, principal contractor or both.', 'industry' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Which areas do you cover?', 'industry' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Day-to-day work across the North of England and the Midlands, from our works in Hull, our depot in Middlesbrough and our office in Leeds. For projects and planned shutdowns we work anywhere in the UK.', 'industry' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'How do you price a job?', 'industry' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'After a site survey you get a fixed price for defined work, broken down into labour, materials and plant hire so you can see where the money goes. Breakdowns and small works are charged at day rates we publish every April, and larger projects can be priced as a target cost with open-book accounting.', 'industry' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
