<?php
/**
 * Title: Home · Cómo te ayudamos
 * Slug: laborde/home-ayudamos
 * Categories: laborde
 * Description: Who we help (owners, investors, brands) in three columns on a dark background (Figma "Cómo te ayudamos").
 * Viewport Width: 1440
 *
 * @package laborde
 */

$laborde_ayudamos = array(
	array(
		'label' => __( 'Propietarios', 'laborde' ),
		'title' => __( 'Vender, alquilar o reposicionar tu activo', 'laborde' ),
		'text'  => __( 'Te asesoramos en la comercialización, el alquiler, la venta y el reposicionamiento de tus inmuebles.', 'laborde' ),
		'cta'   => __( 'Valorar mi activo', 'laborde' ),
		'url'   => home_url( '/contacto/?motivo=vender' ),
	),
	array(
		'label' => __( 'Inversores · Capital Markets', 'laborde' ),
		'title' => __( 'Invertir y desinvertir con criterio', 'laborde' ),
		'text'  => __( 'Identificamos oportunidades de inversión y te asesoramos en operaciones de compra y venta de activos inmobiliarios.', 'laborde' ),
		'cta'   => __( 'Ver Capital Markets', 'laborde' ),
		'url'   => home_url( '/inversores/' ),
	),
	array(
		'label' => __( 'Marcas y operadores', 'laborde' ),
		'title' => __( 'Encontrar tu local u oficina', 'laborde' ),
		'text'  => __( 'Te acompañamos en la búsqueda de ubicaciones y en tus proyectos de implantación y expansión comercial.', 'laborde' ),
		'cta'   => __( 'Hablar con el equipo de retail', 'laborde' ),
		'url'   => home_url( '/contacto/?motivo=buscar&sector=retail' ),
	),
);
?>
<!-- wp:group {"templateLock":"contentOnly","metadata":{"name":"Home · Cómo te ayudamos","patternName":"laborde/home-ayudamos"},"align":"full","className":"lm-ayudamos","backgroundColor":"marro-fosc","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull lm-ayudamos has-marro-fosc-background-color has-background">

	<?php echo laborde_section_head( __( '¿Quién eres?', 'laborde' ), __( 'Cómo te ayudamos', 'laborde' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

	<!-- wp:separator {"className":"lm-ayudamos__rule"} -->
	<hr class="wp-block-separator has-alpha-channel-opacity lm-ayudamos__rule"/>
	<!-- /wp:separator -->

	<!-- wp:columns {"className":"lm-ayudamos__columns","style":{"spacing":{"blockGap":{"left":"40px"}}}} -->
	<div class="wp-block-columns lm-ayudamos__columns">
	<?php foreach ( $laborde_ayudamos as $laborde_a ) : ?>

		<!-- wp:column {"className":"lm-ayuda"} -->
		<div class="wp-block-column lm-ayuda">
			<!-- wp:paragraph {"className":"lm-ayuda__label"} -->
			<p class="lm-ayuda__label"><?php echo esc_html( $laborde_a['label'] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3,"className":"lm-ayuda__title"} -->
			<h3 class="wp-block-heading lm-ayuda__title"><?php echo esc_html( $laborde_a['title'] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"lm-ayuda__text"} -->
			<p class="lm-ayuda__text"><?php echo esc_html( $laborde_a['text'] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons {"className":"lm-ayuda__buttons"} -->
			<div class="wp-block-buttons lm-ayuda__buttons">
				<!-- wp:button {"className":"is-style-lm-outline-light"} -->
				<div class="wp-block-button is-style-lm-outline-light"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $laborde_a['url'] ); ?>"><?php echo esc_html( $laborde_a['cta'] ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->
	<?php endforeach; ?>

	</div>
	<!-- /wp:columns -->

</div>
<!-- /wp:group -->
