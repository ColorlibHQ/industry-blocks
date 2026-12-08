<?php
/**
 * Title: Clients: logo strip
 * Slug: industry/clients-logos
 * Categories: industry-sections
 * Keywords: clients, logos, customers, trust
 * Description: Six client logos under a one-line title, on the pale ground. Keep as many as you like: a short last row stays centred. Replace the samples with your clients' logos as PNGs on a transparent or pure white background; every logo is drawn in one quiet tone that follows the palette and dark mode.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"backgroundColor":"surface","layout":{"type":"constrained"},"anchor":"clients"} -->
<div class="wp-block-group alignfull has-surface-background-color has-background" id="clients" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:group {"className":"industry-clients","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group industry-clients"><!-- wp:heading {"className":"industry-clients__title","style":{"typography":{"textAlign":"center"}},"textColor":"muted","fontSize":"small"} -->
<h2 class="wp-block-heading has-text-align-center industry-clients__title has-muted-color has-text-color has-small-font-size"><?php esc_html_e( 'Some of the 320 clients who keep coming back', 'industry' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"industry-clients__logos","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"center"}} -->
<div class="wp-block-group industry-clients__logos"><!-- wp:image {"linkDestination":"none"} -->
<figure class="wp-block-image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logos/quayholm.svg' ) ); ?>" alt="Quayholm"/></figure>
<!-- /wp:image -->

<!-- wp:image {"linkDestination":"none"} -->
<figure class="wp-block-image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logos/fernmill.svg' ) ); ?>" alt="Fernmill"/></figure>
<!-- /wp:image -->

<!-- wp:image {"linkDestination":"none"} -->
<figure class="wp-block-image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logos/voltmere.svg' ) ); ?>" alt="Voltmere"/></figure>
<!-- /wp:image -->

<!-- wp:image {"linkDestination":"none"} -->
<figure class="wp-block-image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logos/draymoor.svg' ) ); ?>" alt="Draymoor"/></figure>
<!-- /wp:image -->

<!-- wp:image {"linkDestination":"none"} -->
<figure class="wp-block-image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logos/stelhurst.svg' ) ); ?>" alt="Stelhurst"/></figure>
<!-- /wp:image -->

<!-- wp:image {"linkDestination":"none"} -->
<figure class="wp-block-image"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logos/kestrail.svg' ) ); ?>" alt="Kestrail"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
