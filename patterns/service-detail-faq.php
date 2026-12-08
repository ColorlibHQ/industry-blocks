<?php
/**
 * Title: Service detail: questions and answers
 * Slug: industry/service-detail-faq
 * Categories: industry-sections
 * Keywords: service, faq, questions, answers
 * Description: Five questions about the service, each opening to its answer, on the pale ground.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"industry-service-detail-faq","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull industry-service-detail-faq has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:group {"className":"industry-section-head","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","contentSize":"730px"}} -->
<div class="wp-block-group industry-section-head"><!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Questions about maintenance plans', 'industry' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center"><?php esc_html_e( 'If yours is not here, ask the engineer who comes to survey your site.', 'industry' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"industry-service-detail__faq","layout":{"type":"constrained","contentSize":"830px"}} -->
<div class="wp-block-group industry-service-detail__faq"><!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'What does a maintenance plan cost?', 'industry' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'It depends on how many assets you have and how often they need attention. After the survey you get a fixed monthly price for the site, with the visits, the reports and the statutory examinations included, and a schedule of rates for any repairs beyond that.', 'industry' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'How long is the contract?', 'industry' ); ?></summary><!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( 'Plans run for twelve months. After the first year either side can end one with three months\' notice, although most of our maintenance clients have stayed with us for more than five years.', 'industry' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Can you maintain plant you did not install?', 'industry' ); ?></summary><!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( 'Yes, and most of what we maintain was built by someone else. The survey records every asset, its condition and its manuals, and where a manual is missing we write the tasks from the maker\'s data.', 'industry' ) ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Will the work stop production?', 'industry' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Routine visits are booked around your shifts. Anything that needs an isolation is planned into a shutdown, a weekend or a quiet night shift, and your shift leader signs off every isolation before the work starts.', 'industry' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'What happens if something breaks down between visits?', 'industry' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Call the breakdown line, day or night. Plan customers go to the front of the queue, and the engineer who comes already knows your site.', 'industry' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
