<?php
/**
 * Title: Home · Insights
 * Slug: laborde/home-insights
 * Categories: laborde
 * Description: The latest insight as a featured card plus the next three as a list; always the newest insights (Figma "Insights").
 * Viewport Width: 1440
 *
 * Needs the laborde-core plugin (post type "insight", taxonomy laborde_insight_tipo and the
 * laborde/insight-tipo and laborde/insight-cta binding sources).
 *
 * @package laborde
 */

$laborde_insights_url = get_post_type_archive_link( 'insight' );
$laborde_insights_url = $laborde_insights_url ? $laborde_insights_url : home_url( '/' );
?>
<!-- wp:group {"templateLock":"contentOnly","metadata":{"name":"Home · Insights","patternName":"laborde/home-insights"},"align":"full","className":"lm-insights","backgroundColor":"gris-clar","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull lm-insights has-gris-clar-background-color has-background">

	<?php echo laborde_section_head( __( 'Insights', 'laborde' ), __( 'Análisis y mercado', 'laborde' ), __( 'Ver todos los insights →', 'laborde' ), $laborde_insights_url ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

	<!-- wp:group {"className":"lm-insights__grid","layout":{"type":"default"}} -->
	<div class="wp-block-group lm-insights__grid">

		<!-- wp:query {"queryId":41,"query":{"perPage":1,"pages":0,"offset":0,"postType":"insight","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"lm-insights__featured"} -->
		<div class="wp-block-query lm-insights__featured">
			<!-- wp:post-template {"className":"lm-insights__featured-list","layout":{"type":"default"}} -->

				<!-- wp:group {"className":"lm-insight-card","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"stretch"}} -->
				<div class="wp-block-group lm-insight-card">
					<!-- wp:post-featured-image {"width":"473px","height":"296px","scale":"cover","className":"lm-insight-card__image"} /-->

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
		</div>
		<!-- /wp:query -->

		<!-- wp:query {"queryId":42,"query":{"perPage":3,"pages":0,"offset":1,"postType":"insight","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"lm-insights__more"} -->
		<div class="wp-block-query lm-insights__more">
			<!-- wp:post-template {"className":"lm-insights__list","layout":{"type":"default"}} -->

				<!-- wp:group {"className":"lm-insight-item__meta","layout":{"type":"flex","flexWrap":"nowrap"}} -->
				<div class="wp-block-group lm-insight-item__meta">
					<!-- wp:paragraph {"className":"lm-insight-item__tipo","metadata":{"bindings":{"content":{"source":"laborde/insight-tipo"}}}} -->
					<p class="lm-insight-item__tipo"></p>
					<!-- /wp:paragraph -->

					<!-- wp:post-date {"format":"j F Y","className":"lm-insight-item__date"} /-->
				</div>
				<!-- /wp:group -->

				<!-- wp:post-title {"level":3,"isLink":true,"className":"lm-insight-item__title"} /-->

			<!-- /wp:post-template -->
		</div>
		<!-- /wp:query -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
