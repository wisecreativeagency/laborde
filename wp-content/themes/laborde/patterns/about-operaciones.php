<?php
/**
 * Title: Laborde Marcet · Operaciones seleccionadas
 * Slug: laborde/about-operaciones
 * Categories: laborde
 * Description: Three casos ticked "Destacar en la página «Laborde Marcet»", as the home caso cards in a row of three.
 * Viewport Width: 1440
 *
 * Needs laborde-core (post type "caso", field laborde_destacado; the query flag
 * "labordeDestacados" limits the loop to the ticked casos).
 *
 * @package laborde
 */

$laborde_casos_url = get_post_type_archive_link( 'caso' );
$laborde_casos_url = $laborde_casos_url ? $laborde_casos_url : home_url( '/casos-de-exito/' );
?>
<!-- wp:group {"templateLock":"contentOnly","metadata":{"name":"Laborde Marcet · Operaciones seleccionadas","patternName":"laborde/about-operaciones"},"anchor":"operaciones","align":"full","className":"lm-seleccion","backgroundColor":"blanc-trencat","layout":{"type":"default"}} -->
<div id="operaciones" class="wp-block-group alignfull lm-seleccion has-blanc-trencat-background-color has-background">

	<?php echo laborde_section_head( __( 'Casos de éxito', 'laborde' ), __( 'Operaciones seleccionadas', 'laborde' ), __( 'Ver todas las operaciones →', 'laborde' ), $laborde_casos_url ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

	<!-- wp:query {"queryId":61,"query":{"perPage":3,"pages":0,"offset":0,"postType":"caso","order":"asc","orderBy":"menu_order","author":"","search":"","exclude":[],"sticky":"","inherit":false,"labordeDestacados":true},"className":"lm-seleccion__query"} -->
	<div class="wp-block-query lm-seleccion__query">
		<!-- wp:post-template {"className":"lm-seleccion__grid","layout":{"type":"grid","columnCount":3}} -->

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

</div>
<!-- /wp:group -->
