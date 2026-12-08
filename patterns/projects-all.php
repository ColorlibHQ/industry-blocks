<?php
/**
 * Title: Projects: seven photographs
 * Slug: industry/projects-all
 * Categories: industry-sections
 * Keywords: projects, portfolio, gallery
 * Description: Seven captioned project photographs: the mosaic and a row of three beneath it.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"},"anchor":"projects"} -->
<div class="wp-block-group alignfull" id="projects" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:group {"className":"industry-section-head","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","contentSize":"730px"}} -->
<div class="wp-block-group industry-section-head"><!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Recent projects', 'industry' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center"><?php esc_html_e( 'From a one-week toolroom refit to a two-year design and build.', 'industry' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"industry-projects","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group industry-projects"><!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"66.66%"} -->
<div class="wp-block-column" style="flex-basis:66.66%"><!-- wp:image {"lightbox":{"enabled":true},"aspectRatio":"750/380","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"industry-project"} -->
<figure class="wp-block-image size-large industry-project"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/project-1.webp' ) ); ?>" alt="<?php echo esc_attr__( 'A long, sunlit industrial hall with steel roof trusses and a yellow gantry crane', 'industry' ); ?>" style="aspect-ratio:750/380;object-fit:cover"/><figcaption class="wp-element-caption"><strong><?php esc_html_e( 'Riverside rail works', 'industry' ); ?></strong> <?php esc_html_e( 'Conversion to a distribution hall', 'industry' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"33.33%"} -->
<div class="wp-block-column" style="flex-basis:33.33%"><!-- wp:image {"lightbox":{"enabled":true},"aspectRatio":"360/380","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"industry-project industry-project\u002d\u002dfill"} -->
<figure class="wp-block-image size-large industry-project industry-project--fill"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/project-2.webp' ) ); ?>" alt="<?php echo esc_attr__( 'A workshop lamp lighting a bench grinder and glass jars on a dark workbench', 'industry' ); ?>" style="aspect-ratio:360/380;object-fit:cover"/><figcaption class="wp-element-caption"><strong><?php esc_html_e( 'Toolroom refit', 'industry' ); ?></strong> <?php esc_html_e( 'Maintenance', 'industry' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"lightbox":{"enabled":true},"aspectRatio":"555/380","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"industry-project"} -->
<figure class="wp-block-image size-large industry-project"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/project-3.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Rows of cast-iron looms with white cloth beams in a textile mill', 'industry' ); ?>" style="aspect-ratio:555/380;object-fit:cover"/><figcaption class="wp-element-caption"><strong><?php esc_html_e( 'Textile mill machinery', 'industry' ); ?></strong> <?php esc_html_e( 'Restoration', 'industry' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"lightbox":{"enabled":true},"aspectRatio":"555/380","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"industry-project"} -->
<figure class="wp-block-image size-large industry-project"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/project-4.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Copper hydraulic lines fanning out from a brass manifold on a press', 'industry' ); ?>" style="aspect-ratio:555/380;object-fit:cover"/><figcaption class="wp-element-caption"><strong><?php esc_html_e( 'Hydraulic press rebuild', 'industry' ); ?></strong> <?php esc_html_e( 'Breakdown and repair', 'industry' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"lightbox":{"enabled":true},"aspectRatio":"360/380","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"industry-project"} -->
<figure class="wp-block-image size-large industry-project"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/project-5.webp' ) ); ?>" alt="<?php echo esc_attr__( 'A blue steel boiler house under construction beside a green field', 'industry' ); ?>" style="aspect-ratio:360/380;object-fit:cover"/><figcaption class="wp-element-caption"><strong><?php esc_html_e( 'Biomass boiler house', 'industry' ); ?></strong> <?php esc_html_e( 'Design and build', 'industry' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"lightbox":{"enabled":true},"aspectRatio":"360/380","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"industry-project"} -->
<figure class="wp-block-image size-large industry-project"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/project-6.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Two yellow tower cranes against a pale sky', 'industry' ); ?>" style="aspect-ratio:360/380;object-fit:cover"/><figcaption class="wp-element-caption"><strong><?php esc_html_e( 'Harbourside logistics hub', 'industry' ); ?></strong> <?php esc_html_e( 'Steelwork', 'industry' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:image {"lightbox":{"enabled":true},"aspectRatio":"360/380","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"industry-project"} -->
<figure class="wp-block-image size-large industry-project"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/project-7.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Tall stainless fermentation tanks lining both sides of a brewery hall', 'industry' ); ?>" style="aspect-ratio:360/380;object-fit:cover"/><figcaption class="wp-element-caption"><strong><?php esc_html_e( 'Brewery tank hall', 'industry' ); ?></strong> <?php esc_html_e( 'Food and drink', 'industry' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
