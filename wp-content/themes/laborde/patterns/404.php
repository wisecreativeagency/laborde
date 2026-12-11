<?php
/**
 * Title: 404
 * Slug: laborde/404
 * Categories: laborde
 * Inserter: false
 * Description: Content of the "page not found" template (Bea's «Página 404», option 1 chosen by Laborde on 2026-12-11).
 * Viewport Width: 1440
 *
 * Text, two buttons and a line of links on the left; on the right the illustration card.
 * The illustration is a placeholder (assets/images/404-ilustracion.svg) until Virgili's
 * animated illustration arrives: swap the image block inside .lm-404__art for it (an image
 * or video block); the card keeps its size and colour.
 *
 * @package laborde
 */

$laborde_404_casos = get_post_type_archive_link( 'caso' );
$laborde_404_casos = $laborde_404_casos ? $laborde_404_casos : home_url( '/casos-de-exito/' );

$laborde_404_url = static function ( $taxonomy, $slug, $fallback ) {
	$link = taxonomy_exists( $taxonomy ) ? get_term_link( $slug, $taxonomy ) : '';
	return ( $link && ! is_wp_error( $link ) ) ? $link : home_url( $fallback );
};

$laborde_404_links = array(
	array( __( 'Retail & High Street', 'laborde' ), $laborde_404_url( 'laborde_sector', 'retail', '/sector/retail/' ) ),
	array( __( 'Oficinas', 'laborde' ), $laborde_404_url( 'laborde_sector', 'oficinas', '/sector/oficinas/' ) ),
	array( __( 'Logístico e industrial', 'laborde' ), $laborde_404_url( 'laborde_sector', 'logistica', '/sector/logistica/' ) ),
	array( __( 'Hoteles', 'laborde' ), $laborde_404_url( 'laborde_sector', 'hoteles', '/sector/hoteles/' ) ),
	array( __( 'Living', 'laborde' ), $laborde_404_url( 'laborde_sector', 'living', '/sector/living/' ) ),
	array( __( 'Capital Markets', 'laborde' ), home_url( '/inversores/' ) ),
	array( __( 'Propiedades', 'laborde' ), home_url( '/propiedades/' ) ),
);
// Each link keeps its dot with it, so a line never starts with a separator.
$laborde_404_nav  = '';
$laborde_404_last = count( $laborde_404_links ) - 1;
foreach ( $laborde_404_links as $laborde_404_i => $laborde_404_link ) {
	$laborde_404_nav .= '<span class="lm-404__item"><a href="' . esc_url( $laborde_404_link[1] ) . '">' . esc_html( $laborde_404_link[0] ) . '</a>'
		. ( $laborde_404_i < $laborde_404_last ? '<span class="lm-404__sep" aria-hidden="true">·</span>' : '' ) . '</span> ';
}
?>
<!-- wp:group {"metadata":{"name":"404","patternName":"laborde/404"},"align":"full","className":"lm-404","backgroundColor":"blanc-trencat","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull lm-404 has-blanc-trencat-background-color has-background">

	<!-- wp:group {"className":"lm-404__info","layout":{"type":"default"}} -->
	<div class="wp-block-group lm-404__info">

		<!-- wp:group {"className":"lm-section-head lm-404__heading","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
		<div class="wp-block-group lm-section-head lm-404__heading">
			<!-- wp:group {"className":"lm-section-head__titles","layout":{"type":"flex","orientation":"vertical"}} -->
			<div class="wp-block-group lm-section-head__titles">
				<!-- wp:paragraph {"className":"lm-eyebrow"} -->
				<p class="lm-eyebrow"><?php esc_html_e( 'Error 404', 'laborde' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:heading {"level":1,"className":"lm-section-head__title lm-404__title"} -->
				<h1 class="wp-block-heading lm-section-head__title lm-404__title"><?php esc_html_e( 'Lo que buscas no está aquí.', 'laborde' ); ?> <span class="lm-404__guino"><?php esc_html_e( 'Quizá esté fuera de mercado.', 'laborde' ); ?></span></h1>
				<!-- /wp:heading -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph {"className":"lm-404__text"} -->
		<p class="lm-404__text">
		<?php
		printf(
			/* translators: %s: link "ver nuestras operaciones" to the success cases. */
			esc_html__( 'Esta página no existe o ha cambiado de dirección. Puedes volver al inicio, %s o contarnos qué buscas: una parte de los activos que gestionamos no se publica.', 'laborde' ),
			'<a href="' . esc_url( $laborde_404_casos ) . '">' . esc_html__( 'ver nuestras operaciones', 'laborde' ) . '</a>'
		);
		?>
		</p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"className":"lm-404__buttons","style":{"spacing":{"blockGap":{"left":"23px"}}}} -->
		<div class="wp-block-buttons lm-404__buttons">
			<!-- wp:button {"className":"lm-btn lm-btn--orange"} -->
			<div class="wp-block-button lm-btn lm-btn--orange"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>"><?php esc_html_e( 'Cuéntanos qué buscas', 'laborde' ); ?></a></div>
			<!-- /wp:button -->

			<!-- wp:button {"className":"is-style-lm-outline"} -->
			<div class="wp-block-button is-style-lm-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Volver al inicio', 'laborde' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->

		<!-- wp:paragraph {"className":"lm-404__links"} -->
		<p class="lm-404__links"><span class="lm-404__links-label"><?php esc_html_e( 'También puedes ir a:', 'laborde' ); ?></span> <?php echo trim( $laborde_404_nav ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"lm-404__art","backgroundColor":"gris-clar","layout":{"type":"default"}} -->
	<div class="wp-block-group lm-404__art has-gris-clar-background-color has-background">
		<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"lm-404__ilustracion"} -->
		<figure class="wp-block-image size-full lm-404__ilustracion"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/404-ilustracion.svg' ) ); ?>" alt="" width="700" height="525"/></figure>
		<!-- /wp:image -->
	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
