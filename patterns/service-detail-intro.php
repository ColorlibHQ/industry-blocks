<?php
/**
 * Title: Service detail: introduction beside a photograph
 * Slug: industry/service-detail-intro
 * Categories: industry-sections
 * Keywords: service, introduction, about, maintenance
 * Description: One service introduced: a kicker, a heading, a few paragraphs and a button beside a photograph.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"industry-service-detail-intro","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull industry-service-detail-intro" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%"><!-- wp:group {"className":"industry-service-detail__text","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group industry-service-detail__text"><!-- wp:paragraph {"className":"industry-kicker"} -->
<p class="industry-kicker"><?php esc_html_e( 'Maintenance plans for industrial plant', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Make breakdowns the exception', 'industry' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"industry-lede"} -->
<p class="industry-lede"><?php esc_html_e( 'Scheduled inspections, servicing and spares for pumps, compressors, cranes and conveyors, from engineers who know your site.', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Helen Carver, a chartered mechanical engineer, runs our planned-maintenance team. Every site we look after has a named engineer who walks the plant, keeps the asset register up to date and writes a one-page report after every visit: what was done, what was found and what it will cost to put right.', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'A plan can cover one compressor house or a whole factory, including plant we did not build.', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"industry-wide"} -->
<div class="wp-block-button industry-wide"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Book a maintenance survey', 'industry' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%"><!-- wp:image {"aspectRatio":"5/4","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"industry-service-detail__photo"} -->
<figure class="wp-block-image size-large industry-service-detail__photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/project-4.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Copper hydraulic lines fanning out from a brass manifold on a press', 'industry' ); ?>" style="aspect-ratio:5/4;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
