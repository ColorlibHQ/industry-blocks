<?php
/**
 * Title: Team: key contacts
 * Slug: industry/team-contacts
 * Categories: industry-sections
 * Keywords: team, people, staff, contacts, about
 * Description: Four people, each a portrait on a brand-colour rule with a name, a role, one line and an email link. Four across on a desktop, two by two on a tablet, a row each on a phone.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"industry-team","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"},"anchor":"key-contacts"} -->
<div class="wp-block-group alignfull industry-team" id="key-contacts" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:group {"className":"industry-section-head","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained","contentSize":"730px"}} -->
<div class="wp-block-group industry-section-head"><!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Key contacts', 'industry' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center"><?php esc_html_e( 'The people who answer for the work, from the first price to the final inspection.', 'industry' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:columns {"className":"industry-team__grid","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns industry-team__grid"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"industry-team__card","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group industry-team__card"><!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"industry-team__photo"} -->
<figure class="wp-block-image size-large industry-team__photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/team-1.webp' ) ); ?>" alt="<?php echo esc_attr__( 'A woman in a yellow hard hat and a high-visibility vest, looking straight at the camera', 'industry' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"className":"industry-team__name","fontSize":"large"} -->
<h3 class="wp-block-heading industry-team__name has-large-font-size">Ruth Asante</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"industry-team__role","fontSize":"small"} -->
<p class="industry-team__role has-small-font-size"><?php /* translators: A job title on the team's key contacts. */ esc_html_e( 'Managing director', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-team__line"} -->
<p class="industry-team__line"><?php esc_html_e( 'Started here as an apprentice fitter in 1996 and has run the company since 2017.', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-team__contact industry-icon\u002d\u002dmail"} -->
<p class="industry-team__contact industry-icon--mail"><a href="<?php echo esc_url( (string) industry_site_detail( 'email_href', 'url' ) ); ?>"><?php echo esc_html( sprintf( /* translators: %s: the first name of the person the email link writes to. */ __( 'Email %s', 'industry' ), 'Ruth' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"industry-team__card","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group industry-team__card"><!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"industry-team__photo"} -->
<figure class="wp-block-image size-large industry-team__photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/team-2.webp' ) ); ?>" alt="<?php echo esc_attr__( 'A smiling woman in a white hard hat and an orange high-visibility vest', 'industry' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"className":"industry-team__name","fontSize":"large"} -->
<h3 class="wp-block-heading industry-team__name has-large-font-size">Claire Whitfield</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"industry-team__role","fontSize":"small"} -->
<p class="industry-team__role has-small-font-size"><?php /* translators: A job title on the team's key contacts. */ esc_html_e( 'Head of engineering', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-team__line"} -->
<p class="industry-team__line"><?php esc_html_e( 'Chartered mechanical engineer. Signs off every design before it goes to the fabrication shop.', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-team__contact industry-icon\u002d\u002dmail"} -->
<p class="industry-team__contact industry-icon--mail"><a href="<?php echo esc_url( (string) industry_site_detail( 'email_href', 'url' ) ); ?>"><?php echo esc_html( sprintf( /* translators: %s: the first name of the person the email link writes to. */ __( 'Email %s', 'industry' ), 'Claire' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"industry-team__card","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group industry-team__card"><!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"industry-team__photo"} -->
<figure class="wp-block-image size-large industry-team__photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/team-3.webp' ) ); ?>" alt="<?php echo esc_attr__( 'A woman in a yellow hard hat and a green neck scarf, turned towards the camera', 'industry' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"className":"industry-team__name","fontSize":"large"} -->
<h3 class="wp-block-heading industry-team__name has-large-font-size">Abena Owusu</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"industry-team__role","fontSize":"small"} -->
<p class="industry-team__role has-small-font-size"><?php /* translators: A job title on the team's key contacts. */ esc_html_e( 'Health and safety manager', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-team__line"} -->
<p class="industry-team__line"><?php esc_html_e( 'Writes the safety plan for every site, and can stop any job she is not happy with.', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-team__contact industry-icon\u002d\u002dmail"} -->
<p class="industry-team__contact industry-icon--mail"><a href="<?php echo esc_url( (string) industry_site_detail( 'email_href', 'url' ) ); ?>"><?php echo esc_html( sprintf( /* translators: %s: the first name of the person the email link writes to. */ __( 'Email %s', 'industry' ), 'Abena' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"industry-team__card","style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
<div class="wp-block-group industry-team__card"><!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"industry-team__photo"} -->
<figure class="wp-block-image size-large industry-team__photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/team-4.webp' ) ); ?>" alt="<?php echo esc_attr__( 'A smiling woman with short dark hair in a yellow high-visibility vest', 'industry' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3,"className":"industry-team__name","fontSize":"large"} -->
<h3 class="wp-block-heading industry-team__name has-large-font-size">Joy Adeyemi</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"industry-team__role","fontSize":"small"} -->
<p class="industry-team__role has-small-font-size"><?php /* translators: A job title on the team's key contacts. */ esc_html_e( 'Estimating lead', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-team__line"} -->
<p class="industry-team__line"><?php esc_html_e( 'Prices enquiries from drawings or a site survey, usually within five working days.', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"industry-team__contact industry-icon\u002d\u002dmail"} -->
<p class="industry-team__contact industry-icon--mail"><a href="<?php echo esc_url( (string) industry_site_detail( 'email_href', 'url' ) ); ?>"><?php echo esc_html( sprintf( /* translators: %s: the first name of the person the email link writes to. */ __( 'Email %s', 'industry' ), 'Joy' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
