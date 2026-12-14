<?php
/**
 * Title: Home · Hero
 * Slug: laborde/home-hero
 * Categories: laborde
 * Description: Full-width photo with the claim, intro text and two calls to action (Figma "Presentacion").
 * Viewport Width: 1440
 *
 * @package laborde
 */

$laborde_hero_img = esc_url( get_theme_file_uri( 'assets/images/hero.webp' ) );
$laborde_casos_url = get_post_type_archive_link( 'caso' );
$laborde_casos_url = $laborde_casos_url ? $laborde_casos_url : home_url( '/casos-de-exito/' );
?>
<!-- wp:cover {"templateLock":"contentOnly","metadata":{"name":"Home · Hero","patternName":"laborde/home-hero"},"url":"<?php echo $laborde_hero_img; ?>","dimRatio":35,"customOverlayColor":"#000000","isUserOverlayColor":true,"minHeight":939,"minHeightUnit":"px","align":"full","className":"lm-hero","layout":{"type":"default"}} -->
<div class="wp-block-cover alignfull lm-hero" style="min-height:939px"><img class="wp-block-cover__image-background" alt="" src="<?php echo $laborde_hero_img; ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-40 has-background-dim" style="background-color:#000000"></span><div class="wp-block-cover__inner-container">

	<!-- wp:group {"className":"lm-hero__intro","style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
	<div class="wp-block-group lm-hero__intro">
		<!-- wp:paragraph {"className":"lm-hero__eyebrow"} -->
		<p class="lm-hero__eyebrow"><?php esc_html_e( 'Barcelona desde 2009', 'laborde' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":1,"className":"lm-hero__title"} -->
		<h1 class="wp-block-heading lm-hero__title"><?php echo wp_kses( __( 'Identificamos el valor.<br>Hacemos posible la operación.', 'laborde' ), array( 'br' => array() ) ); ?></h1>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"lm-hero__lead","style":{"spacing":{"blockGap":"31px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
	<div class="wp-block-group lm-hero__lead">
		<!-- wp:paragraph {"className":"lm-hero__text"} -->
		<p class="lm-hero__text"><?php echo wp_kses( __( 'Asesoramos a propietarios, inversores y empresas en operaciones de alquiler, compraventa e inversión inmobiliaria.<br>Especialistas en locales comerciales, oficinas, edificios y otros activos inmobiliarios.', 'laborde' ), array( 'br' => array() ) ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"className":"lm-hero__buttons","style":{"spacing":{"blockGap":{"left":"10px"}}}} -->
		<div class="wp-block-buttons lm-hero__buttons">
			<!-- wp:button {"className":"lm-btn lm-btn--light"} -->
			<div class="wp-block-button lm-btn lm-btn--light"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $laborde_casos_url ); ?>"><?php esc_html_e( 'Ver operaciones', 'laborde' ); ?></a></div>
			<!-- /wp:button -->

			<!-- wp:button {"className":"lm-btn lm-btn--orange"} -->
			<div class="wp-block-button lm-btn lm-btn--orange"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contacto/?motivo=vender' ) ); ?>"><?php esc_html_e( 'Cuéntanos qué necesitas', 'laborde' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->

</div></div>
<!-- /wp:cover -->
