<?php
/**
 * Title: Case study: client quote
 * Slug: industry/case-study-quote
 * Categories: industry-sections
 * Keywords: case study, quote, testimonial, client
 * Description: One client's words about the job, large and centred under a quote mark, with their name and role.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"industry-case-study-quote","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull industry-case-study-quote has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:group {"layout":{"type":"constrained","contentSize":"830px"}} -->
<div class="wp-block-group"><!-- wp:quote {"className":"industry-case-study__quote industry-icon\u002d\u002dquote"} -->
<blockquote class="wp-block-quote industry-case-study__quote industry-icon--quote"><!-- wp:paragraph -->
<p><?php esc_html_e( 'We gave them a field and a planning consent, and less than a year later both factories were running on our heat. I had one engineer to call, a report every Friday and no surprises, and the boiler house was handed over two weeks early.', 'industry' ); ?></p>
<!-- /wp:paragraph --><cite><strong>Marta Kowalczyk</strong><br><?php esc_html_e( 'Project director, energy developer', 'industry' ); ?></cite></blockquote>
<!-- /wp:quote --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
