<?php
/**
 * Title: Ficha de caso de éxito
 * Slug: laborde/single-caso
 * Categories: laborde
 * Inserter: false
 * Description: Single caso (templates/single-caso.html), following Bea's wireframe «Ficha de caso de éxito (bloques modulables)»: breadcrumb, then sector · operación, H1 and entradilla beside the main photo (shown at its own proportions), cifras, case text and gallery (the caso's own content), press mention, contact by sector and other casos of the sector.
 * Viewport Width: 1440
 *
 * Every value comes from the caso (Block Bindings source laborde/caso in laborde-core, its
 * featured image and its content). Optional blocks hide themselves when empty (inc/caso.php):
 * a cifra without value, all cifras, the entradilla, the case text, a gallery with fewer than two
 * photos, the press box without a headline, and the related casos when there are none.
 *
 * @package laborde
 */

$laborde_sc_casos = get_post_type_archive_link( 'caso' );
$laborde_sc_casos = $laborde_sc_casos ? $laborde_sc_casos : home_url( '/casos-de-exito/' );

$laborde_sc_cifras = array(
	'ubicacion'  => __( 'Ubicación', 'laborde' ),
	'superficie' => __( 'Superficie', 'laborde' ),
	'importe'    => __( 'Importe', 'laborde' ),
	'unidades'   => __( 'Unidades', 'laborde' ),
	'ano'        => __( 'Año', 'laborde' ),
	'asesoramos' => __( 'Asesoramos a', 'laborde' ),
);

/**
 * Bindings attribute for a block bound to the ficha source.
 *
 * @param array $map attribute => key.
 */
$laborde_sc_bind = static function ( $map ) {
	$bindings = array();
	foreach ( $map as $attribute => $key ) {
		$bindings[ $attribute ] = array(
			'source' => 'laborde/caso',
			'args'   => array( 'key' => $key ),
		);
	}
	return array( 'bindings' => $bindings );
};

$laborde_sc_json = static function ( $attrs ) {
	return wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
};
?>
<!-- wp:group {"className":"lm-ficha__head","layout":{"type":"default"}} -->
<div class="wp-block-group lm-ficha__head">

	<!-- wp:paragraph {"className":"lm-ficha__breadcrumb"} -->
	<p class="lm-ficha__breadcrumb"><?php esc_html_e( 'Inicio / Casos de éxito / Sector', 'laborde' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"className":"lm-ficha__hero","layout":{"type":"default"}} -->
	<div class="wp-block-group lm-ficha__hero">
		<!-- wp:group {"className":"lm-ficha__intro","layout":{"type":"default"}} -->
		<div class="wp-block-group lm-ficha__intro">
			<!-- wp:group {"className":"lm-section-head lm-ficha__heading","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
			<div class="wp-block-group lm-section-head lm-ficha__heading">
				<!-- wp:group {"className":"lm-section-head__titles","layout":{"type":"flex","orientation":"vertical"}} -->
				<div class="wp-block-group lm-section-head__titles">
					<!-- wp:paragraph {"className":"lm-eyebrow lm-ficha__kicker","metadata":{"bindings":{"content":{"source":"laborde/caso-kicker"}}}} -->
					<p class="lm-eyebrow lm-ficha__kicker"></p>
					<!-- /wp:paragraph -->

					<!-- wp:heading <?php echo $laborde_sc_json( array( 'level' => 1, 'className' => 'lm-section-head__title lm-ficha__title', 'metadata' => $laborde_sc_bind( array( 'content' => 'titular' ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> -->
					<h1 class="wp-block-heading lm-section-head__title lm-ficha__title"></h1>
					<!-- /wp:heading -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->

			<!-- wp:paragraph <?php echo $laborde_sc_json( array( 'className' => 'lm-ficha__entradilla', 'metadata' => $laborde_sc_bind( array( 'content' => 'entradilla' ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> -->
			<p class="lm-ficha__entradilla"></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:post-featured-image {"sizeSlug":"full","className":"lm-ficha__foto"} /-->
	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->

<!-- wp:group {"className":"lm-ficha__resumen","layout":{"type":"default"}} -->
<div class="wp-block-group lm-ficha__resumen">

	<!-- wp:group {"className":"lm-cifras","layout":{"type":"default"}} -->
	<div class="wp-block-group lm-cifras">
	<?php foreach ( $laborde_sc_cifras as $laborde_sc_key => $laborde_sc_label ) : ?>
		<!-- wp:group {"className":"lm-cifra lm-cifra--<?php echo esc_attr( $laborde_sc_key ); ?>","layout":{"type":"default"}} -->
		<div class="wp-block-group lm-cifra lm-cifra--<?php echo esc_attr( $laborde_sc_key ); ?>">
			<!-- wp:paragraph {"className":"lm-cifra__label"} -->
			<p class="lm-cifra__label"><?php echo esc_html( $laborde_sc_label ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph <?php echo $laborde_sc_json( array( 'className' => 'lm-cifra__valor', 'metadata' => $laborde_sc_bind( array( 'content' => $laborde_sc_key ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> -->
			<p class="lm-cifra__valor"></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	<?php endforeach; ?>
	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->

<!-- wp:post-content {"className":"lm-ficha__texto","layout":{"type":"default"}} /-->

<!-- wp:group {"className":"lm-prensa","layout":{"type":"default"}} -->
<div class="wp-block-group lm-prensa">
	<!-- wp:group {"className":"lm-prensa__text","layout":{"type":"default"}} -->
	<div class="wp-block-group lm-prensa__text">
		<!-- wp:paragraph <?php echo $laborde_sc_json( array( 'className' => 'lm-prensa__meta', 'metadata' => $laborde_sc_bind( array( 'content' => 'prensa-meta' ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> -->
		<p class="lm-prensa__meta"></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph <?php echo $laborde_sc_json( array( 'className' => 'lm-prensa__titular', 'metadata' => $laborde_sc_bind( array( 'content' => 'prensa-titular' ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> -->
		<p class="lm-prensa__titular"></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:buttons {"className":"lm-prensa__buttons"} -->
	<div class="wp-block-buttons lm-prensa__buttons">
		<!-- wp:button <?php echo $laborde_sc_json( array( 'className' => 'lm-link-btn lm-link-btn--out', 'linkTarget' => '_blank', 'rel' => 'noopener', 'metadata' => $laborde_sc_bind( array( 'url' => 'prensa-url' ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> -->
		<div class="wp-block-button lm-link-btn lm-link-btn--out"><a class="wp-block-button__link wp-element-button" href="#" target="_blank" rel="noopener"><?php esc_html_e( 'Leer la noticia', 'laborde' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"lm-ficha-cta","layout":{"type":"default"}} -->
<div class="wp-block-group lm-ficha-cta">
	<!-- wp:heading {"className":"lm-ficha-cta__title"} -->
	<h2 class="wp-block-heading lm-ficha-cta__title"><?php esc_html_e( '¿Tienes un activo parecido?', 'laborde' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"className":"lm-ficha-cta__text"} -->
	<p class="lm-ficha-cta__text"><?php esc_html_e( 'Cuéntanos qué tienes o qué buscas y te pondremos en contacto con el equipo del sector.', 'laborde' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"className":"lm-ficha-cta__buttons"} -->
	<div class="wp-block-buttons lm-ficha-cta__buttons">
		<!-- wp:button <?php echo $laborde_sc_json( array( 'className' => 'lm-btn lm-btn--orange', 'metadata' => $laborde_sc_bind( array( 'text' => 'cta-vender', 'url' => 'cta-vender' ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> -->
		<div class="wp-block-button lm-btn lm-btn--orange"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Vender o alquilar mi activo', 'laborde' ); ?></a></div>
		<!-- /wp:button -->

		<!-- wp:button <?php echo $laborde_sc_json( array( 'className' => 'is-style-lm-outline', 'metadata' => $laborde_sc_bind( array( 'text' => 'cta-invertir', 'url' => 'cta-invertir' ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> -->
		<div class="wp-block-button is-style-lm-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Comparte tus criterios de inversión', 'laborde' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->

	<!-- wp:buttons {"className":"lm-ficha-cta__more"} -->
	<div class="wp-block-buttons lm-ficha-cta__more">
		<!-- wp:button <?php echo $laborde_sc_json( array( 'className' => 'lm-link-btn', 'metadata' => $laborde_sc_bind( array( 'text' => 'cta-sector', 'url' => 'cta-sector' ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> -->
		<div class="wp-block-button lm-link-btn"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'Ver nuestro servicio del sector →', 'laborde' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->

<!-- wp:query {"queryId":61,"query":{"perPage":3,"pages":0,"offset":0,"postType":"caso","order":"asc","orderBy":"menu_order","inherit":false,"labordeRelacionados":true},"className":"lm-archive__query lm-relacionados"} -->
<div class="wp-block-query lm-archive__query lm-relacionados">

	<!-- wp:group {"className":"lm-section-head","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group lm-section-head">
		<!-- wp:group {"className":"lm-section-head__titles","layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group lm-section-head__titles">
			<!-- wp:paragraph {"className":"lm-eyebrow"} -->
			<p class="lm-eyebrow"><?php esc_html_e( 'Casos de éxito', 'laborde' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading <?php echo $laborde_sc_json( array( 'className' => 'lm-section-head__title', 'metadata' => $laborde_sc_bind( array( 'content' => 'relacionados' ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> -->
			<h2 class="wp-block-heading lm-section-head__title"><?php esc_html_e( 'Otras operaciones del sector', 'laborde' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph {"className":"lm-section-head__more"} -->
		<p class="lm-section-head__more"><a href="<?php echo esc_url( $laborde_sc_casos ); ?>"><?php esc_html_e( 'Ver todas las operaciones →', 'laborde' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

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

</div>
<!-- /wp:query -->
