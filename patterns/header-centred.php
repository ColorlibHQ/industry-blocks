<?php
/**
 * Title: Header: centred
 * Slug: industry/header-centred
 * Categories: header
 * Keywords: header, navigation, centred, centered, logo
 * Block Types: core/template-part/header
 * Description: The logo centred on white between the social links and a Request a quote button, with the navigation centred on a ruled line beneath it.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"industry-header industry-header\u002d\u002dcentred","backgroundColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull industry-header industry-header--centred has-base-background-color has-background"><!-- wp:group {"className":"industry-header__main","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group industry-header__main"><!-- wp:group {"className":"industry-header__social","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group industry-header__social"><!-- wp:social-links {"size":"has-small-icon-size","className":"is-style-industry-plain","layout":{"type":"flex","justifyContent":"left","flexWrap":"wrap"}} -->
<ul class="wp-block-social-links has-small-icon-size is-style-industry-plain"><!-- wp:social-link {"url":"#","service":"facebook"} /-->

<!-- wp:social-link {"url":"#","service":"x"} /-->

<!-- wp:social-link {"url":"#","service":"linkedin"} /-->

<!-- wp:social-link {"url":"#","service":"youtube"} /--></ul>
<!-- /wp:social-links --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"industry-header__brand","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center","verticalAlignment":"center"}} -->
<div class="wp-block-group industry-header__brand"><!-- wp:site-logo {"width":130} /-->

<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->

<!-- wp:navigation {"overlayBackgroundColor":"base","overlayTextColor":"contrast","className":"industry-header__menu","layout":{"type":"flex","justifyContent":"center","flexWrap":"wrap"},"ariaLabel":"<?php echo esc_attr__( 'Main menu', 'industry' ); ?>"} /-->

<!-- wp:group {"className":"industry-header__tools","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right","verticalAlignment":"center"}} -->
<div class="wp-block-group industry-header__tools"><!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"industry-scheme-toggle"} -->
<div class="wp-block-button industry-scheme-toggle"><a class="wp-block-button__link wp-element-button" href="#"><span class="screen-reader-text"><?php esc_html_e( 'Switch between light and dark mode', 'industry' ); ?></span></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"industry-caps industry-header__quote"} -->
<div class="wp-block-button industry-caps industry-header__quote"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/#quote' ) ); ?>"><?php esc_html_e( 'Request a quote', 'industry' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
