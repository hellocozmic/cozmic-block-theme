<?php
/**
 * Title: Services - list
 * Slug: cozmic/services-list
 * Categories: cozmic-content, cozmic-section
 * Description: Three services in a single column, each card with its photo beside the text.
 *
 * @package CozmicBlockTheme
 *
 * A variant of cozmic/services. The cards are the "Card (filled)" Group style;
 * the `cz-post-list` class on the Query loop puts the photo beside the text,
 * using the same CSS as the archive "List" layout. Below 600px the cards stack
 * like the other variants.
 *
 * Unregistered in functions.php when the Services type is switched off, like
 * cozmic/services.
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)">
	<!-- wp:heading {"textAlign":"center","fontSize":"x-large"} -->
	<h2 class="wp-block-heading has-text-align-center has-x-large-font-size">What we do</h2>
	<!-- /wp:heading -->

	<!-- wp:query {"queryId":0,"query":{"perPage":3,"pages":1,"offset":0,"postType":"cozmic_service","order":"asc","orderBy":"menu_order","inherit":false},"className":"cz-post-list","style":{"spacing":{"margin":{"top":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
	<div class="wp-block-query cz-post-list" style="margin-top:var(--wp--preset--spacing--60)">
		<!-- wp:post-template {"className":"cz-card-grid cz-cols-1","layout":{"type":"grid","columnCount":1},"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|40","left":"var:preset|spacing|40"}}}} -->
			<!-- wp:group {"className":"is-style-cozmic-card-filled","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
			<div class="wp-block-group is-style-cozmic-card-filled">
				<!-- wp:post-featured-image {"aspectRatio":"16/9"} /-->

				<!-- wp:group {"className":"cz-card-body","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|20"}},"layout":{"type":"default"}} -->
				<div class="wp-block-group cz-card-body" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
					<!-- wp:post-title {"isLink":true,"level":3,"fontSize":"large"} /-->

					<!-- wp:post-excerpt {"excerptLength":30} /-->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
		<!-- /wp:post-template -->

		<!-- wp:query-no-results -->
			<!-- wp:paragraph {"align":"center"} -->
			<p class="has-text-align-center">Nothing here yet.</p>
			<!-- /wp:paragraph -->
		<!-- /wp:query-no-results -->
	</div>
	<!-- /wp:query -->

	<!-- wp:buttons {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--50)">
		<!-- wp:button {"className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/services/">See all services</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
