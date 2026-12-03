<?php
/**
 * Title: Archive · Casos
 * Slug: laborde/archive-casos
 * Categories: laborde
 * Inserter: false
 * Description: Interim archive for casos (the casos list and the sector / operación / zona pages): heading, 3-column grid of caso cards, pagination.
 *
 * @package laborde
 */

$laborde_ac_url = get_post_type_archive_link( 'caso' );
$laborde_ac_url = $laborde_ac_url ? $laborde_ac_url : home_url( '/casos-de-exito/' );

if ( is_tax( 'laborde_sector' ) ) {
	$laborde_ac_label = __( 'Sector', 'laborde' );
} elseif ( is_tax( 'laborde_operacion' ) ) {
	$laborde_ac_label = __( 'Tipo de operación', 'laborde' );
} elseif ( is_tax( 'laborde_zona' ) ) {
	$laborde_ac_label = __( 'Zona', 'laborde' );
} else {
	$laborde_ac_label = __( 'Casos de éxito', 'laborde' );
}
?>
<!-- wp:group {"className":"lm-archive lm-archive-casos","layout":{"type":"default"}} -->
<div class="wp-block-group lm-archive lm-archive-casos">

	<!-- wp:group {"className":"lm-section-head","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group lm-section-head">
		<!-- wp:group {"className":"lm-section-head__titles","layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group lm-section-head__titles">
			<!-- wp:paragraph {"className":"lm-eyebrow"} -->
			<p class="lm-eyebrow"><?php echo esc_html( $laborde_ac_label ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:query-title {"type":"archive","showPrefix":false,"level":2,"className":"lm-section-head__title"} /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:term-description {"className":"lm-archive__description"} /-->

	<!-- wp:query {"queryId":51,"query":{"inherit":true},"className":"lm-archive__query"} -->
	<div class="wp-block-query lm-archive__query">
		<!-- wp:post-template {"className":"lm-archive__grid","layout":{"type":"grid","columnCount":3}} -->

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

		<!-- wp:query-pagination {"className":"lm-archive__pagination","layout":{"type":"flex","justifyContent":"center"}} -->
			<!-- wp:query-pagination-previous {"label":"Anterior"} /-->
			<!-- wp:query-pagination-numbers /-->
			<!-- wp:query-pagination-next {"label":"Siguiente"} /-->
		<!-- /wp:query-pagination -->

		<!-- wp:query-no-results -->
			<!-- wp:paragraph {"className":"lm-archive__empty"} -->
			<p class="lm-archive__empty"><?php esc_html_e( 'Todavía no hay casos publicados en esta categoría.', 'laborde' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons {"className":"lm-archive__empty-buttons"} -->
			<div class="wp-block-buttons lm-archive__empty-buttons">
				<!-- wp:button {"className":"is-style-lm-outline"} -->
				<div class="wp-block-button is-style-lm-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $laborde_ac_url ); ?>"><?php esc_html_e( 'Ver todos los casos', 'laborde' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		<!-- /wp:query-no-results -->
	</div>
	<!-- /wp:query -->

</div>
<!-- /wp:group -->
