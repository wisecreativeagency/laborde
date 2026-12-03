<?php
/**
 * Title: 404
 * Slug: laborde/404
 * Categories: laborde
 * Inserter: false
 * Description: Content of the "page not found" template.
 *
 * @package laborde
 */

$laborde_404_casos = get_post_type_archive_link( 'caso' );
$laborde_404_casos = $laborde_404_casos ? $laborde_404_casos : home_url( '/casos-de-exito/' );
?>
<!-- wp:group {"align":"full","className":"lm-404","backgroundColor":"blanc-trencat","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull lm-404 has-blanc-trencat-background-color has-background">

	<?php echo laborde_section_head( __( 'Error 404', 'laborde' ), __( 'Esta página no existe', 'laborde' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

	<!-- wp:paragraph {"className":"lm-404__text"} -->
	<p class="lm-404__text"><?php esc_html_e( 'Puede que el enlace sea antiguo o que la página aún esté en construcción.', 'laborde' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"className":"lm-404__buttons","style":{"spacing":{"blockGap":{"left":"23px"}}}} -->
	<div class="wp-block-buttons lm-404__buttons">
		<!-- wp:button {"className":"lm-btn lm-btn--orange"} -->
		<div class="wp-block-button lm-btn lm-btn--orange"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Volver al inicio', 'laborde' ); ?></a></div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"is-style-lm-outline"} -->
		<div class="wp-block-button is-style-lm-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $laborde_404_casos ); ?>"><?php esc_html_e( 'Ver casos de éxito', 'laborde' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->

</div>
<!-- /wp:group -->
