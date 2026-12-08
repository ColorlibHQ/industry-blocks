<?php
/**
 * Title: Page banner: slim
 * Slug: industry/page-banner-slim
 * Categories: industry-sections, banner
 * Keywords: banner, page title, breadcrumb, header
 * Description: A shorter banner for an inner page: the title of the page it is placed on (it appears once inserted), one line of copy and the breadcrumb, on the darkened port. For a page on the Page without banner template.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/hero.webp' ) ); ?>","dimRatio":60,"overlayColor":"dark","isUserOverlayColor":true,"focalPoint":{"x":0.5,"y":0.62},"minHeight":260,"align":"full","className":"industry-banner industry-banner\u002d\u002dslim","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull industry-banner industry-banner--slim" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);min-height:260px"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hero.webp' ) ); ?>" style="object-position:50% 62%" data-object-fit="cover" data-object-position="50% 62%"/><span aria-hidden="true" class="wp-block-cover__background has-dark-background-color has-background-dim-60 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:post-title {"level":1,"textColor":"overlay"} /-->

<!-- wp:paragraph {"className":"industry-banner__line","textColor":"overlay"} -->
<p class="industry-banner__line has-overlay-color has-text-color"><?php esc_html_e( 'Engineering, fabrication and maintenance for industrial plant, from one team on the Hull docks.', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"industry-breadcrumb","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"left","verticalAlignment":"center"}} -->
<div class="wp-block-group industry-breadcrumb"><!-- wp:paragraph {"className":"industry-breadcrumb__home","textColor":"overlay"} -->
<p class="industry-breadcrumb__home has-overlay-color has-text-color"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html_x( 'Home', 'Breadcrumb label', 'industry' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:post-title {"level":0,"textColor":"overlay"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
