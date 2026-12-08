<?php
/**
 * Title: Footer: compact
 * Slug: industry/footer-compact
 * Categories: footer
 * Keywords: footer, compact, menu, copyright
 * Block Types: core/template-part/footer
 * Description: One row on the dark ground: the logo, a short menu, social links and the copyright line. Select its outer group to make it Pale or Brand in the Styles panel.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"is-style-industry-section-dark industry-footer\u002d\u002dcompact","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-industry-section-dark industry-footer--compact" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"className":"industry-footer__row","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group industry-footer__row"><!-- wp:group {"className":"industry-footer__brand","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group industry-footer__brand"><!-- wp:site-logo {"width":130} /-->

<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->

<!-- wp:list {"className":"industry-footer__nav"} -->
<ul class="wp-block-list industry-footer__nav"><!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About', 'industry' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Services', 'industry' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/projects/' ) ); ?>"><?php esc_html_e( 'Projects', 'industry' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'industry' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:social-links {"size":"has-small-icon-size","className":"is-style-industry-plain","layout":{"type":"flex","justifyContent":"left","flexWrap":"wrap"}} -->
<ul class="wp-block-social-links has-small-icon-size is-style-industry-plain"><!-- wp:social-link {"url":"#","service":"facebook"} /-->

<!-- wp:social-link {"url":"#","service":"x"} /-->

<!-- wp:social-link {"url":"#","service":"linkedin"} /-->

<!-- wp:social-link {"url":"#","service":"youtube"} /--></ul>
<!-- /wp:social-links -->

<!-- wp:paragraph {"className":"industry-footer__copyright","fontSize":"small"} -->
<p class="industry-footer__copyright has-small-font-size"><?php echo wp_kses_post( sprintf( /* translators: %s: link to the theme author, Colorlib. */ __( '© Industry. All rights reserved. Theme by %s.', 'industry' ), '<a href="https://colorlib.com/" rel="nofollow">Colorlib</a>' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
