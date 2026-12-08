<?php
/**
 * Title: Hero: split
 * Slug: industry/hero-split
 * Categories: industry-sections, banner
 * Keywords: hero, banner, split, headline, photograph
 * Description: The page's headline, a line of copy and two buttons beside a photograph that runs to the edge of the screen. For the top of a page on the Page without banner template.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"industry-hero industry-hero\u002d\u002dsplit","backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull industry-hero industry-hero--split has-surface-background-color has-background"><!-- wp:columns {"align":"full","className":"industry-hero__split"} -->
<div class="wp-block-columns alignfull industry-hero__split"><!-- wp:column {"verticalAlignment":"center","width":"50%","className":"industry-hero__body"} -->
<div class="wp-block-column is-vertically-aligned-center industry-hero__body" style="flex-basis:50%"><!-- wp:paragraph {"className":"is-style-industry-eyebrow"} -->
<p class="is-style-industry-eyebrow"><?php esc_html_e( 'Engineering contractor since 1984', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"industry-hero__title","fontSize":"display"} -->
<h1 class="wp-block-heading industry-hero__title has-display-font-size"><?php esc_html_e( 'Industrial plant, designed and built by one team', 'industry' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"industry-hero__text"} -->
<p class="industry-hero__text"><?php echo wp_kses_post( __( 'Our engineers, welders and electricians on the Hull docks take a job from the first site survey to the maintenance plan: process piping, steelwork, plant rooms and production halls, with nobody else\'s schedule in the way.', 'industry' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"industry-caps"} -->
<div class="wp-block-button industry-caps"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/#quote' ) ); ?>"><?php esc_html_e( 'Request a quote', 'industry' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-industry-outline industry-caps"} -->
<div class="wp-block-button is-style-industry-outline industry-caps"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/projects/' ) ); ?>"><?php esc_html_e( 'See our projects', 'industry' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"50%","className":"industry-hero__media"} -->
<div class="wp-block-column industry-hero__media" style="flex-basis:50%"><!-- wp:image {"aspectRatio":"4/3","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"industry-hero__photo"} -->
<figure class="wp-block-image size-large industry-hero__photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/project-1.webp' ) ); ?>" alt="<?php echo esc_attr__( 'A long, sunlit industrial hall with steel roof trusses and a yellow gantry crane', 'industry' ); ?>" style="aspect-ratio:4/3;object-fit:cover"/><figcaption class="wp-element-caption"><strong><?php esc_html_e( 'Riverside rail works', 'industry' ); ?></strong><br><?php esc_html_e( 'Conversion to a distribution hall', 'industry' ); ?></figcaption></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
