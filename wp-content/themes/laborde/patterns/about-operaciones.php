<?php
/**
 * Title: Laborde Marcet · Operaciones seleccionadas
 * Slug: laborde/about-operaciones
 * Categories: laborde
 * Description: Success stories as the same carousel as the home (same six casos, same order), for visual coherence between both pages (client feedback 2.2).
 * Viewport Width: 1440
 *
 * Needs the laborde-core plugin (post type "caso" and its laborde_* meta).
 *
 * @package laborde
 */

$laborde_casos_url = get_post_type_archive_link( 'caso' );
$laborde_casos_url = $laborde_casos_url ? $laborde_casos_url : home_url( '/casos-de-exito/' );
?>
<!-- wp:group {"templateLock":"contentOnly","metadata":{"name":"Laborde Marcet · Operaciones seleccionadas","patternName":"laborde/about-operaciones"},"anchor":"operaciones","align":"full","className":"lm-casos","backgroundColor":"blanc-trencat","layout":{"type":"default"}} -->
<div id="operaciones" class="wp-block-group alignfull lm-casos has-blanc-trencat-background-color has-background">

	<?php echo laborde_section_head( __( 'Casos de éxito', 'laborde' ), __( 'Operaciones seleccionadas', 'laborde' ), __( 'Ver todas las operaciones →', 'laborde' ), $laborde_casos_url ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

	<!-- wp:group {"className":"lm-casos__track","layout":{"type":"flex","flexWrap":"nowrap"}} -->
	<div class="wp-block-group lm-casos__track">

		<!-- wp:query {"queryId":61,"query":{"perPage":6,"pages":0,"offset":0,"postType":"caso","order":"asc","orderBy":"menu_order","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"lm-casos__query"} -->
		<div class="wp-block-query lm-casos__query">
			<!-- wp:post-template {"className":"lm-casos__list","layout":{"type":"default"}} -->

				<!-- wp:cover {"useFeaturedImage":true,"dimRatio":0,"isUserOverlayColor":true,"minHeight":526,"minHeightUnit":"px","contentPosition":"bottom left","className":"lm-caso","layout":{"type":"default"}} -->
				<div class="wp-block-cover has-custom-content-position is-position-bottom-left lm-caso" style="min-height:526px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container">
					<!-- wp:paragraph {"className":"lm-caso__tipo","metadata":{"bindings":{"content":{"source":"laborde/caso-kicker"}}}} -->
					<p class="lm-caso__tipo"></p>
					<!-- /wp:paragraph -->

					<!-- wp:post-title {"level":3,"isLink":true,"className":"lm-caso__title"} /-->

					<!-- wp:paragraph {"className":"lm-caso__dato","metadata":{"bindings":{"content":{"source":"core/post-meta","args":{"key":"laborde_dato"}}}}} -->
					<p class="lm-caso__dato"></p>
					<!-- /wp:paragraph -->

					<!-- wp:paragraph {"className":"lm-caso__direccion","metadata":{"bindings":{"content":{"source":"core/post-meta","args":{"key":"laborde_direccion"}}}}} -->
					<p class="lm-caso__direccion"></p>
					<!-- /wp:paragraph -->
				</div></div>
				<!-- /wp:cover -->

			<!-- /wp:post-template -->
		</div>
		<!-- /wp:query -->

		<!-- wp:group {"className":"lm-casos__all","layout":{"type":"flex","orientation":"vertical","justifyContent":"left","verticalAlignment":"center"}} -->
		<div class="wp-block-group lm-casos__all">
			<!-- wp:paragraph {"className":"lm-casos__all-link"} -->
			<p class="lm-casos__all-link"><a href="<?php echo esc_url( $laborde_casos_url ); ?>"><?php echo wp_kses( __( 'Ver todas<br>las operaciones', 'laborde' ), array( 'br' => array() ) ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"lm-casos__controls","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group lm-casos__controls">
		<!-- wp:group {"className":"lm-track-progress","layout":{"type":"default"}} -->
		<div class="wp-block-group lm-track-progress">
			<!-- wp:group {"className":"lm-track-progress__thumb","layout":{"type":"default"}} -->
			<div class="wp-block-group lm-track-progress__thumb"></div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:buttons {"className":"lm-track-buttons","style":{"spacing":{"blockGap":{"left":"8px"}}}} -->
		<div class="wp-block-buttons lm-track-buttons">
			<!-- wp:button {"tagName":"button","className":"lm-track-btn lm-track-btn--prev"} -->
			<div class="wp-block-button lm-track-btn lm-track-btn--prev"><button type="button" class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Anterior', 'laborde' ); ?></button></div>
			<!-- /wp:button -->

			<!-- wp:button {"tagName":"button","className":"lm-track-btn lm-track-btn--next"} -->
			<div class="wp-block-button lm-track-btn lm-track-btn--next"><button type="button" class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Siguiente', 'laborde' ); ?></button></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
