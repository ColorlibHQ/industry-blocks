<?php
/**
 * Title: Careers: open roles
 * Slug: industry/careers-roles
 * Categories: industry-sections
 * Keywords: careers, jobs, vacancies, recruitment
 * Description: Five open roles, each a bordered card with the title, where it is based, the hours and contract, the pay, one line, and an Apply button to the contact page.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"industry-careers industry-careers\u002d\u002droles","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"},"anchor":"open-roles"} -->
<div class="wp-block-group alignfull industry-careers industry-careers--roles" id="open-roles" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:group {"className":"industry-section-head","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","contentSize":"730px"}} -->
<div class="wp-block-group industry-section-head"><!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Open roles', 'industry' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center"><?php esc_html_e( 'Every application is read by the manager you would work for.', 'industry' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"industry-careers__roles","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group industry-careers__roles"><!-- wp:group {"className":"industry-careers__role","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group industry-careers__role"><!-- wp:group {"className":"industry-careers__text","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group industry-careers__text"><!-- wp:heading {"level":3,"className":"industry-careers__title","fontSize":"large"} -->
<h3 class="wp-block-heading industry-careers__title has-large-font-size"><?php esc_html_e( 'Mechanical fitter', 'industry' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:group {"className":"industry-careers__facts","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group industry-careers__facts"><!-- wp:paragraph {"className":"industry-careers__fact industry-icon\u002d\u002dmap-pin","fontSize":"small"} -->
<p class="industry-careers__fact industry-icon--map-pin has-small-font-size"><?php /* translators: Where an open role is based. */ esc_html_e( 'Hull and client sites', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-careers__fact industry-icon\u002d\u002dclock","fontSize":"small"} -->
<p class="industry-careers__fact industry-icon--clock has-small-font-size"><?php /* translators: An open role's hours and contract. */ esc_html_e( 'Full time, permanent', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-careers__fact industry-icon\u002d\u002dcoin-pound","fontSize":"small"} -->
<p class="industry-careers__fact industry-icon--coin-pound has-small-font-size"><?php /* translators: An open role's pay. */ esc_html_e( '£36,000 to £40,000 a year', 'industry' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"industry-careers__summary"} -->
<p class="industry-careers__summary"><?php echo wp_kses_post( __( 'Installing and servicing pumps, compressors and conveyors, in our workshop and on clients\' sites.', 'industry' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"industry-careers__apply"} -->
<div class="wp-block-button industry-careers__apply"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php echo esc_html_x( 'Apply', 'Button on an open role', 'industry' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"industry-careers__role","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group industry-careers__role"><!-- wp:group {"className":"industry-careers__text","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group industry-careers__text"><!-- wp:heading {"level":3,"className":"industry-careers__title","fontSize":"large"} -->
<h3 class="wp-block-heading industry-careers__title has-large-font-size"><?php esc_html_e( 'Coded pipe welder', 'industry' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:group {"className":"industry-careers__facts","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group industry-careers__facts"><!-- wp:paragraph {"className":"industry-careers__fact industry-icon\u002d\u002dmap-pin","fontSize":"small"} -->
<p class="industry-careers__fact industry-icon--map-pin has-small-font-size"><?php /* translators: Where an open role is based. */ esc_html_e( 'Fabrication shop, Hull', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-careers__fact industry-icon\u002d\u002dclock","fontSize":"small"} -->
<p class="industry-careers__fact industry-icon--clock has-small-font-size"><?php /* translators: An open role's hours and contract. */ esc_html_e( 'Full time, days', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-careers__fact industry-icon\u002d\u002dcoin-pound","fontSize":"small"} -->
<p class="industry-careers__fact industry-icon--coin-pound has-small-font-size"><?php /* translators: An open role's pay. */ esc_html_e( '£20 to £22 an hour', 'industry' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"industry-careers__summary"} -->
<p class="industry-careers__summary"><?php esc_html_e( 'TIG and stick welding of carbon and stainless pipework to coded procedures, mostly in the shop.', 'industry' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"industry-careers__apply"} -->
<div class="wp-block-button industry-careers__apply"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php echo esc_html_x( 'Apply', 'Button on an open role', 'industry' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"industry-careers__role","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group industry-careers__role"><!-- wp:group {"className":"industry-careers__text","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group industry-careers__text"><!-- wp:heading {"level":3,"className":"industry-careers__title","fontSize":"large"} -->
<h3 class="wp-block-heading industry-careers__title has-large-font-size"><?php esc_html_e( 'Electrical and instrument technician', 'industry' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:group {"className":"industry-careers__facts","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group industry-careers__facts"><!-- wp:paragraph {"className":"industry-careers__fact industry-icon\u002d\u002dmap-pin","fontSize":"small"} -->
<p class="industry-careers__fact industry-icon--map-pin has-small-font-size"><?php /* translators: Where an open role is based. */ esc_html_e( 'Sites across Yorkshire', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-careers__fact industry-icon\u002d\u002dclock","fontSize":"small"} -->
<p class="industry-careers__fact industry-icon--clock has-small-font-size"><?php /* translators: An open role's hours and contract. */ esc_html_e( 'Full time, permanent', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-careers__fact industry-icon\u002d\u002dcoin-pound","fontSize":"small"} -->
<p class="industry-careers__fact industry-icon--coin-pound has-small-font-size"><?php /* translators: An open role's pay. */ esc_html_e( '£40,000 to £46,000 a year', 'industry' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"industry-careers__summary"} -->
<p class="industry-careers__summary"><?php esc_html_e( 'Wiring, testing and fault-finding on motors, panels and process instruments, from install to handover.', 'industry' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"industry-careers__apply"} -->
<div class="wp-block-button industry-careers__apply"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php echo esc_html_x( 'Apply', 'Button on an open role', 'industry' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"industry-careers__role","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group industry-careers__role"><!-- wp:group {"className":"industry-careers__text","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group industry-careers__text"><!-- wp:heading {"level":3,"className":"industry-careers__title","fontSize":"large"} -->
<h3 class="wp-block-heading industry-careers__title has-large-font-size"><?php esc_html_e( 'Shift maintenance engineer', 'industry' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:group {"className":"industry-careers__facts","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group industry-careers__facts"><!-- wp:paragraph {"className":"industry-careers__fact industry-icon\u002d\u002dmap-pin","fontSize":"small"} -->
<p class="industry-careers__fact industry-icon--map-pin has-small-font-size"><?php /* translators: Where an open role is based. */ esc_html_e( 'Client site, East Yorkshire', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-careers__fact industry-icon\u002d\u002dclock","fontSize":"small"} -->
<p class="industry-careers__fact industry-icon--clock has-small-font-size"><?php /* translators: An open role's hours and contract. */ esc_html_e( 'Four on, four off, 12-hour shifts', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-careers__fact industry-icon\u002d\u002dcoin-pound","fontSize":"small"} -->
<p class="industry-careers__fact industry-icon--coin-pound has-small-font-size"><?php /* translators: An open role's pay. */ esc_html_e( '£48,000 a year with shift allowance', 'industry' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"industry-careers__summary"} -->
<p class="industry-careers__summary"><?php echo wp_kses_post( __( 'Planned and breakdown maintenance on a food factory\'s production lines, in a resident team of six.', 'industry' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"industry-careers__apply"} -->
<div class="wp-block-button industry-careers__apply"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php echo esc_html_x( 'Apply', 'Button on an open role', 'industry' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"industry-careers__role","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
<div class="wp-block-group industry-careers__role"><!-- wp:group {"className":"industry-careers__text","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group industry-careers__text"><!-- wp:heading {"level":3,"className":"industry-careers__title","fontSize":"large"} -->
<h3 class="wp-block-heading industry-careers__title has-large-font-size"><?php esc_html_e( 'Project engineer', 'industry' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:group {"className":"industry-careers__facts","style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
<div class="wp-block-group industry-careers__facts"><!-- wp:paragraph {"className":"industry-careers__fact industry-icon\u002d\u002dmap-pin","fontSize":"small"} -->
<p class="industry-careers__fact industry-icon--map-pin has-small-font-size"><?php /* translators: Where an open role is based. */ esc_html_e( 'Hull office and sites', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-careers__fact industry-icon\u002d\u002dclock","fontSize":"small"} -->
<p class="industry-careers__fact industry-icon--clock has-small-font-size"><?php /* translators: An open role's hours and contract. */ esc_html_e( 'Full time, hybrid', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-careers__fact industry-icon\u002d\u002dcoin-pound","fontSize":"small"} -->
<p class="industry-careers__fact industry-icon--coin-pound has-small-font-size"><?php /* translators: An open role's pay. */ esc_html_e( '£50,000 to £58,000 a year', 'industry' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"industry-careers__summary"} -->
<p class="industry-careers__summary"><?php esc_html_e( 'Running plant-room and piping jobs from survey to handover, with one site manager beside you.', 'industry' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"industry-careers__apply"} -->
<div class="wp-block-button industry-careers__apply"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php echo esc_html_x( 'Apply', 'Button on an open role', 'industry' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"industry-careers__cv","style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center industry-careers__cv"><?php echo wp_kses_post( sprintf( /* translators: %s: the email address CVs go to, as a link. */ __( 'No role that fits? Send your CV to %s and tell us what you do best.', 'industry' ), industry_site_detail( 'email_link' ) ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
