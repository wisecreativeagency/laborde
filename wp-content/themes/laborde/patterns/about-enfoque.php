<?php
/**
 * Title: Laborde Marcet · Cómo trabajamos
 * Slug: laborde/about-enfoque
 * Categories: laborde
 * Description: The two business areas, international investors and confidentiality, in four columns on a dark background, like the home "Cómo te ayudamos" (#enfoque).
 * Viewport Width: 1440
 *
 * @package laborde
 */

$laborde_enfoque = array(
	array(
		'label' => __( 'Retail High Street', 'laborde' ),
		'title' => __( 'Locales comerciales en los ejes prime', 'laborde' ),
		'text'  => __( 'Alquiler y venta de locales comerciales. Partimos de los ejes prime y trabajamos también en otros ejes comerciales de Barcelona. Asesoramos a propietarios, inversores, family offices y fondos, y acompañamos a marcas y operadores en la búsqueda de emplazamientos. Cartera activa de más de 250 activos retail.', 'laborde' ),
		'cta'   => __( 'Ver Retail', 'laborde' ),
		'url'   => home_url( '/sector/retail/' ),
	),
	array(
		'label' => __( 'Capital Markets', 'laborde' ),
		'title' => __( 'Inversión y desinversión', 'laborde' ),
		'text'  => __( 'Para family offices, capital privado y empresas, en living, retail, oficinas, hoteles, logístico y suelo.', 'laborde' ),
		'cta'   => __( 'Ver Capital Markets', 'laborde' ),
		'url'   => home_url( '/inversores/' ),
	),
	array(
		'label' => __( 'Inversores internacionales', 'laborde' ),
		'title' => __( 'Tu punto de contacto único en Barcelona', 'laborde' ),
		'text'  => __( 'Buscamos y analizamos oportunidades, coordinamos la parte legal, fiscal y notarial con socios especializados, estructuramos y cerramos la operación y te acompañamos después de la compra. En castellano, catalán, inglés, francés y ruso.', 'laborde' ),
		'cta'   => __( 'Hablar con el equipo', 'laborde' ),
		'url'   => home_url( '/contacto/' ),
	),
	array(
		'label' => __( 'Confidencialidad', 'laborde' ),
		'title' => __( 'Operaciones fuera de mercado', 'laborde' ),
		'text'  => __( 'Cuando la propiedad requiere confidencialidad, definimos qué inversores pueden tener encaje y controlamos qué información se comparte en cada fase. La persona que te atiende es la que lleva tu operación de principio a fin.', 'laborde' ),
		'cta'   => __( 'Hablar de un activo', 'laborde' ),
		'url'   => home_url( '/contacto/?motivo=vender' ),
	),
);
?>
<!-- wp:group {"templateLock":"contentOnly","metadata":{"name":"Laborde Marcet · Cómo trabajamos","patternName":"laborde/about-enfoque"},"anchor":"enfoque","align":"full","className":"lm-ayudamos lm-ayudamos--4","backgroundColor":"marro-fosc","layout":{"type":"default"}} -->
<div id="enfoque" class="wp-block-group alignfull lm-ayudamos lm-ayudamos--4 has-marro-fosc-background-color has-background">

	<?php echo laborde_section_head( __( 'Enfoque', 'laborde' ), __( 'Cómo trabajamos', 'laborde' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

	<!-- wp:separator {"className":"lm-ayudamos__rule"} -->
	<hr class="wp-block-separator has-alpha-channel-opacity lm-ayudamos__rule"/>
	<!-- /wp:separator -->

	<!-- wp:columns {"className":"lm-ayudamos__columns","style":{"spacing":{"blockGap":{"left":"40px"}}}} -->
	<div class="wp-block-columns lm-ayudamos__columns">
	<?php foreach ( $laborde_enfoque as $laborde_e ) : ?>

		<!-- wp:column {"className":"lm-ayuda"} -->
		<div class="wp-block-column lm-ayuda">
			<!-- wp:paragraph {"className":"lm-ayuda__label"} -->
			<p class="lm-ayuda__label"><?php echo esc_html( $laborde_e['label'] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3,"className":"lm-ayuda__title"} -->
			<h3 class="wp-block-heading lm-ayuda__title"><?php echo esc_html( $laborde_e['title'] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"lm-ayuda__text"} -->
			<p class="lm-ayuda__text"><?php echo esc_html( $laborde_e['text'] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons {"className":"lm-ayuda__buttons"} -->
			<div class="wp-block-buttons lm-ayuda__buttons">
				<!-- wp:button {"className":"is-style-lm-outline-light"} -->
				<div class="wp-block-button is-style-lm-outline-light"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $laborde_e['url'] ); ?>"><?php echo esc_html( $laborde_e['cta'] ); ?></a></div>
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
