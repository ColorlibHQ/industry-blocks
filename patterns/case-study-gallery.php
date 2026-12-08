<?php
/**
 * Title: Case study: photograph gallery
 * Slug: industry/case-study-gallery
 * Categories: industry-sections
 * Keywords: case study, gallery, photographs, lightbox
 * Description: Three captioned photographs from the job, the project's own among them, that enlarge on click, as the projects mosaic does.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"industry-case-study-gallery","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull industry-case-study-gallery" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:group {"className":"industry-section-head","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","contentSize":"730px"}} -->
<div class="wp-block-group industry-section-head"><!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'On site', 'industry' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center"><?php esc_html_e( 'From our fabrication shop on the docks to the finished plant room.', 'industry' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"lightbox":{"enabled":true},"aspectRatio":"360/380","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"industry-project"} -->
<figure class="wp-block-image size-large industry-project"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/film.webp' ) ); ?>" alt="<?php echo esc_attr__( 'A welder in an orange mask working on a steel drum, blue smoke rising beside him', 'industry' ); ?>" style="aspect-ratio:360/380;object-fit:cover"/><figcaption class="wp-element-caption"><strong><?php echo esc_html_x( 'Fabrication', 'Case study gallery caption', 'industry' ); ?></strong><br><?php esc_html_e( 'Flue sections, welded in our shop', 'industry' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"lightbox":{"enabled":true},"aspectRatio":"360/380","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"industry-project"} -->
<figure class="wp-block-image size-large industry-project"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/project-5.webp' ) ); ?>" alt="<?php echo esc_attr__( 'A blue steel boiler house under construction beside a green field', 'industry' ); ?>" style="aspect-ratio:360/380;object-fit:cover"/><figcaption class="wp-element-caption"><strong><?php echo esc_html_x( 'Steelwork', 'Case study gallery caption', 'industry' ); ?></strong><br><?php esc_html_e( 'The boiler house frame going up', 'industry' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"lightbox":{"enabled":true},"aspectRatio":"360/380","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"industry-project"} -->
<figure class="wp-block-image size-large industry-project"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/sector-1.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Blue pumps in a row along a pump-house floor, with yellow-lagged pipes overhead', 'industry' ); ?>" style="aspect-ratio:360/380;object-fit:cover"/><figcaption class="wp-element-caption"><strong><?php echo esc_html_x( 'Plant room', 'Case study gallery caption', 'industry' ); ?></strong><br><?php esc_html_e( 'Pumps and lagged heat mains', 'industry' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
