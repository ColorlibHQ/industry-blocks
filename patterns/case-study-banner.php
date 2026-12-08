<?php
/**
 * Title: Case study: photograph banner
 * Slug: industry/case-study-banner
 * Categories: industry-sections
 * Keywords: case study, banner, project, title
 * Description: The project's name as the page heading on the theme's page banner, under a Case study label, with a breadcrumb back to the projects. It carries the page's h1: use it on a page set to the Page without banner template.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/hero.webp' ) ); ?>","dimRatio":50,"overlayColor":"dark","isUserOverlayColor":true,"minHeight":356,"align":"full","className":"industry-banner industry-case-study-banner","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull industry-banner industry-case-study-banner" style="min-height:356px"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hero.webp' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-dark-background-color has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-industry-eyebrow","style":{"typography":{"textAlign":"center"}},"textColor":"overlay"} -->
<p class="has-text-align-center is-style-industry-eyebrow has-overlay-color has-text-color"><?php esc_html_e( 'Case study', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"style":{"typography":{"textAlign":"center"}},"textColor":"overlay"} -->
<h1 class="wp-block-heading has-text-align-center has-overlay-color has-text-color"><?php esc_html_e( 'Biomass boiler house', 'industry' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:group {"className":"industry-breadcrumb","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group industry-breadcrumb"><!-- wp:paragraph {"className":"industry-breadcrumb__home","textColor":"overlay"} -->
<p class="industry-breadcrumb__home has-overlay-color has-text-color"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html_x( 'Home', 'Breadcrumb label', 'industry' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-case-study__crumb","textColor":"overlay"} -->
<p class="industry-case-study__crumb has-overlay-color has-text-color"><a href="<?php echo esc_url( home_url( '/projects/' ) ); ?>"><?php echo esc_html_x( 'Projects', 'Breadcrumb label', 'industry' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"overlay"} -->
<p class="has-overlay-color has-text-color"><?php esc_html_e( 'Biomass boiler house', 'industry' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
