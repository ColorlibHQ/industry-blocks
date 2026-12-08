<?php
/**
 * Title: Case study: three result figures
 * Slug: industry/case-study-results
 * Categories: industry-sections
 * Keywords: case study, results, figures, numbers
 * Description: Three large figures from the job, each under a brand-colour rule with a line that explains it, on the dark ground.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"industry-case-study-results","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"dark","textColor":"on-dark","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull industry-case-study-results has-on-dark-color has-dark-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"industry-case-study__result","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group industry-case-study__result"><!-- wp:paragraph {"className":"industry-case-study__figure","textColor":"overlay"} -->
<p class="industry-case-study__figure has-overlay-color has-text-color">9 MW</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php /* translators: Label under a result figure, such as 9 MW or 2 weeks. */ esc_html_e( 'Of heat from one boiler, for both factories', 'industry' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"industry-case-study__result","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group industry-case-study__result"><!-- wp:paragraph {"className":"industry-case-study__figure","textColor":"overlay"} -->
<p class="industry-case-study__figure has-overlay-color has-text-color"><?php /* translators: A result figure: a length of time. */ esc_html_e( '2 weeks', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php /* translators: Label under a result figure, such as 9 MW or 2 weeks. */ esc_html_e( 'Ahead of a 46-week programme', 'industry' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"industry-case-study__result","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group industry-case-study__result"><!-- wp:paragraph {"className":"industry-case-study__figure","textColor":"overlay"} -->
<p class="industry-case-study__figure has-overlay-color has-text-color">0</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php /* translators: Label under a result figure, such as 9 MW or 2 weeks. */ esc_html_e( 'Lost-time incidents in 61,000 hours on site', 'industry' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
