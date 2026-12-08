<?php
/**
 * Title: Case study: summary and key facts
 * Slug: industry/case-study-summary
 * Categories: industry-sections
 * Keywords: case study, project, facts, summary, client
 * Description: The project in a few paragraphs beside a panel of key facts: client, sector, location, duration, contract value and scope.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"industry-case-study-summary","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull industry-case-study-summary" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:group {"className":"industry-case-study__intro","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group industry-case-study__intro"><!-- wp:paragraph {"className":"industry-kicker"} -->
<p class="industry-kicker"><?php esc_html_e( 'Design and build for a renewable heat developer', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Heat for two factories, from a green field in 44 weeks', 'industry' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"industry-lede"} -->
<p class="industry-lede"><?php esc_html_e( 'A 9 MW wood-chip boiler house, its fuel store and a buried heat main, designed and built under one contract and handed over two weeks early.', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The client had planning consent for a boiler house on a field beside two food factories in the East Riding, and a contract to heat both of them from the following October. We took the job from the first soil survey to the last heat meter: the design, the steel frame, the boiler and its fuel handling, the heat main and the controls that let the plant run through the night on its own.', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( 'One engineer ran it from start to finish, so the client\'s project director always had one person to call.', 'industry' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:group {"className":"industry-case-study__panel","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group industry-case-study__panel has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:heading {"level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Key facts', 'industry' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:list {"className":"industry-case-study__facts"} -->
<ul class="wp-block-list industry-case-study__facts"><!-- wp:list-item -->
<li><strong><?php echo esc_html_x( 'Client', 'Case study fact label', 'industry' ); ?></strong><br><?php esc_html_e( 'Renewable heat developer', 'industry' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php echo esc_html_x( 'Sector', 'Case study fact label', 'industry' ); ?></strong><br><?php esc_html_e( 'Energy and renewables', 'industry' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php echo esc_html_x( 'Location', 'Case study fact label', 'industry' ); ?></strong><br><?php esc_html_e( 'East Riding of Yorkshire', 'industry' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php echo esc_html_x( 'Duration', 'Case study fact label', 'industry' ); ?></strong><br><?php esc_html_e( '44 weeks, two ahead of programme', 'industry' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php echo esc_html_x( 'Contract value', 'Case study fact label', 'industry' ); ?></strong><br><?php esc_html_e( '£6.8 million', 'industry' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php echo esc_html_x( 'Scope', 'Case study fact label', 'industry' ); ?></strong><br><?php esc_html_e( 'Design, steelwork, boiler and fuel store, heat main and controls', 'industry' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
