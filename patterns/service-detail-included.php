<?php
/**
 * Title: Service detail: what's included
 * Slug: industry/service-detail-included
 * Categories: industry-sections
 * Keywords: service, included, features, list, icons
 * Description: What the service includes, as a list in three columns, each item beside its own icon, on the dark ground.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"industry-service-detail-included","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"backgroundColor":"dark","textColor":"on-dark","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull industry-service-detail-included has-on-dark-color has-dark-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:group {"className":"industry-section-head","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","contentSize":"730px"}} -->
<div class="wp-block-group industry-section-head"><!-- wp:heading {"style":{"typography":{"textAlign":"center"}},"textColor":"overlay"} -->
<h2 class="wp-block-heading has-text-align-center has-overlay-color has-text-color"><?php echo wp_kses_post( __( 'What\'s included', 'industry' ) ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"on-dark"} -->
<p class="has-text-align-center has-on-dark-color has-text-color"><?php esc_html_e( 'Every plan covers the same six things. What changes is how often, and for how many assets.', 'industry' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:list {"className":"industry-service-detail__list"} -->
<ul class="wp-block-list industry-service-detail__list"><!-- wp:list-item {"className":"industry-icon\u002d\u002dcalendar-check"} -->
<li class="industry-icon--calendar-check"><strong><?php esc_html_e( 'Scheduled inspections', 'industry' ); ?></strong><br><?php esc_html_e( 'Every asset on a calendar set by its maker, its duty and its age, with visits booked around your production plan.', 'industry' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"industry-icon\u002d\u002dtool"} -->
<li class="industry-icon--tool"><strong><?php esc_html_e( 'Servicing and repairs', 'industry' ); ?></strong><br><?php esc_html_e( 'Filters, belts, bearings and seals changed on time, and small faults fixed on the same visit when the part is on the van.', 'industry' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"industry-icon\u002d\u002dclipboard-check"} -->
<li class="industry-icon--clipboard-check"><strong><?php esc_html_e( 'Statutory examinations', 'industry' ); ?></strong><br><?php esc_html_e( 'Thorough examinations of cranes, hoists and pressure systems arranged and recorded, so the insurer and the inspector find a complete file.', 'industry' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"industry-icon\u002d\u002dpackage"} -->
<li class="industry-icon--package"><strong><?php esc_html_e( 'Critical spares', 'industry' ); ?></strong><br><?php esc_html_e( 'A spares list for every critical asset, with the parts that take weeks to arrive held in our stores on the docks.', 'industry' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"industry-icon\u002d\u002dgauge"} -->
<li class="industry-icon--gauge"><strong><?php esc_html_e( 'Condition monitoring', 'industry' ); ?></strong><br><?php esc_html_e( 'Vibration readings, thermal images and oil samples that show a bearing or a motor failing weeks before it stops the line.', 'industry' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"industry-icon\u002d\u002dfile-text"} -->
<li class="industry-icon--file-text"><strong><?php esc_html_e( 'A report after every visit', 'industry' ); ?></strong><br><?php esc_html_e( 'One page: what we did, what we found and what it will cost to put right, with photographs.', 'industry' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->
