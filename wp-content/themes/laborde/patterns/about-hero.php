<?php
/**
 * Title: Laborde Marcet · Cabecera
 * Slug: laborde/about-hero
 * Categories: laborde
 * Description: Interior page hero: the home hero, shorter, with a breadcrumb, label, H1, intro and two calls to action.
 * Viewport Width: 1440
 *
 * The photo is the media library image tagged laborde_photo = casa-fachada.
 *
 * @package laborde
 */

$laborde_ah_img   = laborde_photo( 'casa-fachada' );
$laborde_ah_cover = array(
	'templateLock'       => 'contentOnly',
	'metadata'           => array(
		'name'        => 'Laborde Marcet · Cabecera',
		'patternName' => 'laborde/about-hero',
	),
	'url'                => $laborde_ah_img['url'],
	'id'                 => $laborde_ah_img['id'],
	'alt'                => $laborde_ah_img['alt'],
	'dimRatio'           => 30,
	'customOverlayColor' => '#000000',
	'isUserOverlayColor' => true,
	'focalPoint'         => array(
		'x' => 0.5,
		'y' => 0.35,
	),
	'minHeight'          => 760,
	'minHeightUnit'      => 'px',
	'sizeSlug'           => 'full',
	'align'              => 'full',
	'className'          => 'lm-hero lm-hero--page',
	'layout'             => array( 'type' => 'default' ),
);
$laborde_casos_url = get_post_type_archive_link( 'caso' );
$laborde_casos_url = $laborde_casos_url ? $laborde_casos_url : home_url( '/casos-de-exito/' );
?>
<!-- wp:cover <?php echo wp_json_encode( $laborde_ah_cover, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?> -->
<div class="wp-block-cover alignfull lm-hero lm-hero--page" style="min-height:760px"><img class="wp-block-cover__image-background wp-image-<?php echo (int) $laborde_ah_img['id']; ?> size-full" alt="<?php echo esc_attr( $laborde_ah_img['alt'] ); ?>" src="<?php echo esc_url( $laborde_ah_img['url'] ); ?>" style="object-position:50% 35%" data-object-fit="cover" data-object-position="50% 35%"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-30 has-background-dim" style="background-color:#000000"></span><div class="wp-block-cover__inner-container">

	<!-- wp:paragraph {"className":"lm-breadcrumb"} -->
	<p class="lm-breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Inicio', 'laborde' ); ?></a> / Laborde Marcet</p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"className":"lm-hero__intro","style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
	<div class="wp-block-group lm-hero__intro">
		<!-- wp:paragraph {"className":"lm-hero__eyebrow"} -->
		<p class="lm-hero__eyebrow"><?php esc_html_e( 'Laborde Marcet · Barcelona, desde 2009', 'laborde' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":1,"className":"lm-hero__title"} -->
		<h1 class="wp-block-heading lm-hero__title"><?php esc_html_e( 'Laborde Marcet, consultoría inmobiliaria en Barcelona desde 2009', 'laborde' ); ?></h1>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"lm-hero__lead","style":{"spacing":{"blockGap":"31px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
	<div class="wp-block-group lm-hero__lead">
		<!-- wp:paragraph {"className":"lm-hero__text"} -->
		<p class="lm-hero__text"><?php esc_html_e( 'Asesoramos a propietarios, inversores y marcas en la compraventa y el alquiler de locales comerciales, edificios, oficinas y otros activos inmobiliarios en Barcelona. Somos más de 25 profesionales y trabajamos desde la Casa del Alcalde, en Plaza Cataluña.', 'laborde' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"className":"lm-hero__buttons","style":{"spacing":{"blockGap":{"left":"10px"}}}} -->
		<div class="wp-block-buttons lm-hero__buttons">
			<!-- wp:button {"className":"lm-btn lm-btn--light"} -->
			<div class="wp-block-button lm-btn lm-btn--light"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $laborde_casos_url ); ?>"><?php esc_html_e( 'Ver operaciones', 'laborde' ); ?></a></div>
			<!-- /wp:button -->

			<!-- wp:button {"className":"lm-btn lm-btn--orange"} -->
			<div class="wp-block-button lm-btn lm-btn--orange"><a class="wp-block-button__link wp-element-button" href="#contacto"><?php esc_html_e( 'Hablar de un activo', 'laborde' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->

</div></div>
<!-- /wp:cover -->
