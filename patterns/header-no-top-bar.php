<?php
/**
 * Title: Header: no top bar
 * Slug: industry/header-no-top-bar
 * Categories: header
 * Keywords: header, navigation, quote, one row
 * Block Types: core/template-part/header
 * Description: One white row: the logo, the navigation, the dark-mode switch and a Request a quote button (left out on phones), with no charcoal bar above it.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"industry-header industry-header\u002d\u002dno-top-bar","backgroundColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull industry-header industry-header--no-top-bar has-base-background-color has-background"><!-- wp:group {"className":"industry-header__main","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group industry-header__main"><!-- wp:group {"className":"industry-header__brand","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group industry-header__brand"><!-- wp:site-logo {"width":130} /-->

<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"industry-header__nav","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"right","verticalAlignment":"center"}} -->
<div class="wp-block-group industry-header__nav"><!-- wp:navigation {"overlayBackgroundColor":"base","overlayTextColor":"contrast","layout":{"type":"flex","justifyContent":"right","flexWrap":"wrap"},"ariaLabel":"<?php echo esc_attr__( 'Main menu', 'industry' ); ?>"} /-->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}}} -->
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
