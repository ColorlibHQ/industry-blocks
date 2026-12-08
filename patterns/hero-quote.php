<?php
/**
 * Title: Hero: with quote form
 * Slug: industry/hero-quote
 * Categories: industry-sections, banner
 * Keywords: hero, quote, form, enquiry, landing
 * Description: A full-screen photograph with the headline, a line of copy and three promises beside the quote request form. For the top of a page on the Page without banner template. One quote form per page: remove About with the quote form from the page first.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/hero.webp' ) ); ?>","dimRatio":50,"overlayColor":"dark","isUserOverlayColor":true,"minHeight":88,"minHeightUnit":"vh","align":"full","className":"industry-hero industry-hero\u002d\u002dfill industry-hero\u002d\u002dform","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull industry-hero industry-hero--fill industry-hero--form" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60);min-height:88vh"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hero.webp' ) ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-dark-background-color has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|70","left":"var:preset|spacing|70"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"55%","className":"industry-hero__body"} -->
<div class="wp-block-column is-vertically-aligned-center industry-hero__body" style="flex-basis:55%"><!-- wp:paragraph {"className":"is-style-industry-eyebrow","textColor":"overlay"} -->
<p class="is-style-industry-eyebrow has-overlay-color has-text-color"><?php esc_html_e( 'Engineers on the Hull docks', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"industry-hero__title","textColor":"overlay","fontSize":"display"} -->
<h1 class="wp-block-heading industry-hero__title has-overlay-color has-text-color has-display-font-size"><?php esc_html_e( 'Your next plant job, priced this week', 'industry' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"industry-hero__text","textColor":"overlay"} -->
<p class="industry-hero__text has-overlay-color has-text-color"><?php esc_html_e( 'Send a few lines about the site, the scope and the timing. A project engineer reads every request and replies within one working day.', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"industry-hero__points","textColor":"overlay"} -->
<ul class="wp-block-list industry-hero__points has-overlay-color has-text-color"><!-- wp:list-item {"className":"industry-icon\u002d\u002dcircle-check"} -->
<li class="industry-icon--circle-check"><?php esc_html_e( 'A free site survey by one of our engineers', 'industry' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"industry-icon\u002d\u002dcircle-check"} -->
<li class="industry-icon--circle-check"><?php esc_html_e( 'One fixed price for design, fabrication and installation', 'industry' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"industry-icon\u002d\u002dcircle-check"} -->
<li class="industry-icon--circle-check"><?php esc_html_e( 'Breakdown cover day and night, most sites reached within four hours', 'industry' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"45%","className":"industry-hero__aside"} -->
<div class="wp-block-column is-vertically-aligned-center industry-hero__aside" style="flex-basis:45%"><!-- wp:group {"className":"industry-hero__panel","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|30"}},"backgroundColor":"dark","layout":{"type":"constrained"},"anchor":"quote"} -->
<div id="quote" class="wp-block-group industry-hero__panel has-dark-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)"><!-- wp:heading {"textColor":"overlay","fontSize":"x-large"} -->
<h2 class="wp-block-heading has-overlay-color has-text-color has-x-large-font-size"><?php esc_html_e( 'Request a quote', 'industry' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:shortcode -->
[industry_form type="quote" layout="compact" button="<?php echo esc_attr__( 'Request free quote', 'industry' ); ?>"]
<!-- /wp:shortcode --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div></div>
<!-- /wp:cover -->
