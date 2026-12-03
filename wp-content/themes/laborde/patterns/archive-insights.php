<?php
/**
 * Title: Archive · Insights
 * Slug: laborde/archive-insights
 * Categories: laborde
 * Inserter: false
 * Description: Interim archive for insights (the insights list and the tipo pages): heading, 3-column grid of insight cards, pagination.
 *
 * @package laborde
 */

?>
<!-- wp:group {"className":"lm-archive lm-archive-insights","layout":{"type":"default"}} -->
<div class="wp-block-group lm-archive lm-archive-insights">

	<!-- wp:group {"className":"lm-section-head","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group lm-section-head">
		<!-- wp:group {"className":"lm-section-head__titles","layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group lm-section-head__titles">
			<!-- wp:paragraph {"className":"lm-eyebrow"} -->
			<p class="lm-eyebrow"><?php esc_html_e( 'Insights', 'laborde' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:query-title {"type":"archive","showPrefix":false,"level":2,"className":"lm-section-head__title"} /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:term-description {"className":"lm-archive__description"} /-->

	<!-- wp:query {"queryId":52,"query":{"inherit":true},"className":"lm-archive__query"} -->
	<div class="wp-block-query lm-archive__query">
		<!-- wp:post-template {"className":"lm-archive__grid","layout":{"type":"grid","columnCount":3}} -->

			<!-- wp:group {"className":"lm-insight-card lm-insight-card--stack","layout":{"type":"flex","orientation":"vertical"}} -->
			<div class="wp-block-group lm-insight-card lm-insight-card--stack">
				<!-- wp:post-featured-image {"aspectRatio":"16/10","scale":"cover","className":"lm-insight-card__image"} /-->

				<!-- wp:group {"className":"lm-insight-card__body","layout":{"type":"flex","orientation":"vertical"}} -->
				<div class="wp-block-group lm-insight-card__body">
					<!-- wp:paragraph {"className":"lm-insight-card__kicker","metadata":{"bindings":{"content":{"source":"laborde/insight-tipo","args":{"prefix":"Insights"}}}}} -->
					<p class="lm-insight-card__kicker"></p>
					<!-- /wp:paragraph -->

					<!-- wp:post-title {"level":3,"isLink":true,"className":"lm-insight-card__title"} /-->

					<!-- wp:post-excerpt {"moreText":"","className":"lm-insight-card__excerpt"} /-->

					<!-- wp:buttons {"className":"lm-insight-card__buttons"} -->
					<div class="wp-block-buttons lm-insight-card__buttons">
						<!-- wp:button {"className":"is-style-lm-outline","metadata":{"bindings":{"text":{"source":"laborde/insight-cta"},"url":{"source":"laborde/insight-cta"}}}} -->
						<div class="wp-block-button is-style-lm-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Leer más', 'laborde' ); ?></a></div>
						<!-- /wp:button -->
					</div>
					<!-- /wp:buttons -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->

		<!-- /wp:post-template -->

		<!-- wp:query-pagination {"className":"lm-archive__pagination","layout":{"type":"flex","justifyContent":"center"}} -->
			<!-- wp:query-pagination-previous {"label":"Anterior"} /-->
			<!-- wp:query-pagination-numbers /-->
			<!-- wp:query-pagination-next {"label":"Siguiente"} /-->
		<!-- /wp:query-pagination -->

		<!-- wp:query-no-results -->
			<!-- wp:paragraph {"className":"lm-archive__empty"} -->
			<p class="lm-archive__empty"><?php esc_html_e( 'Todavía no hay insights publicados.', 'laborde' ); ?></p>
			<!-- /wp:paragraph -->
		<!-- /wp:query-no-results -->
	</div>
	<!-- /wp:query -->

</div>
<!-- /wp:group -->
