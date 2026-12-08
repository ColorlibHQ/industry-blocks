<?php
/**
 * Title: Careers: apprenticeships
 * Slug: industry/careers-apprenticeships
 * Categories: industry-sections
 * Keywords: careers, apprenticeships, training, jobs
 * Description: A photograph of an apprentice beside what the apprenticeship pays and teaches, a checklist and an Apply button to the contact page.
 *
 * @package Industry
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"industry-careers industry-careers\u002d\u002dapprenticeships","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80"}}},"layout":{"type":"constrained"},"anchor":"apprenticeships"} -->
<div class="wp-block-group alignfull industry-careers industry-careers--apprenticeships" id="apprenticeships" style="padding-top:var(--wp--preset--spacing--80);padding-bottom:var(--wp--preset--spacing--80)"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|60","left":"var:preset|spacing|60"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"41.66%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:41.66%"><!-- wp:image {"aspectRatio":"4/5","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"industry-careers__photo"} -->
<figure class="wp-block-image size-large industry-careers__photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/team-apprentice.webp' ) ); ?>" alt="<?php echo esc_attr__( 'A young woman in an orange high-visibility vest, safety glasses pushed up and a yellow hard hat under her arm', 'industry' ); ?>" style="aspect-ratio:4/5;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"58.33%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:58.33%"><!-- wp:group {"className":"industry-careers__apprentice-text","style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"default"}} -->
<div class="wp-block-group industry-careers__apprentice-text"><!-- wp:paragraph {"className":"industry-kicker"} -->
<p class="industry-kicker"><?php esc_html_e( 'Apprenticeships', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Learn a trade on the docks', 'industry' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"industry-lede"} -->
<p class="industry-lede"><?php esc_html_e( 'Four years to a qualified trade, learned on working plant rather than from a textbook.', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Every September we take on twelve apprentices in mechanical fitting, welding and electrical maintenance. You spend four days a week with our crews and one at college. Most of our supervisors started this way, and so did our managing director.', 'industry' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"industry-careers__checks"} -->
<ul class="wp-block-list industry-careers__checks"><!-- wp:list-item -->
<li><?php esc_html_e( 'Paid from your first day, with a rise every year', 'industry' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'College fees, tools and workwear paid for', 'industry' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'A mentor who served the same apprenticeship here', 'industry' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'A permanent job offer when you qualify', 'industry' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Apply for an apprenticeship', 'industry' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
