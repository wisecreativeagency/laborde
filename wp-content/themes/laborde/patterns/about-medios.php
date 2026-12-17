<?php
/**
 * Title: Laborde Marcet · En los medios
 * Slug: laborde/about-medios
 * Categories: laborde
 * Description: Four recent press headlines, each with its outlet and date, in two columns.
 * Viewport Width: 1440
 *
 * @package laborde
 */

$laborde_medios = array(
	array( __( 'ABC · 2026', 'laborde' ), __( 'Laborde Marcet logra su récord de facturación con 5,3 millones en 2025', 'laborde' ) ),
	array( __( 'Crónica Global · 2026', 'laborde' ), __( 'La consultora Laborde Marcet dispara sus ingresos un 61 % en 2025', 'laborde' ) ),
	array( __( 'Prensa · 2026', 'laborde' ), __( 'La consultora barcelonesa Laborde Marcet alcanza 190 millones de euros en activos gestionados, un 30 % más que en 2024', 'laborde' ) ),
	array( __( 'Prensa · 2025', 'laborde' ), __( 'Una consultora inmobiliaria abre un «mostrador» para rusos y ucranianos ante su boom inversor en Barcelona', 'laborde' ) ),
);
?>
<!-- wp:group {"templateLock":"contentOnly","metadata":{"name":"Laborde Marcet · En los medios","patternName":"laborde/about-medios"},"anchor":"prensa","align":"full","className":"lm-medios","backgroundColor":"blanc-trencat","layout":{"type":"default"}} -->
<div id="prensa" class="wp-block-group alignfull lm-medios has-blanc-trencat-background-color has-background">

	<?php echo laborde_section_head( __( 'Sala de prensa', 'laborde' ), __( 'Laborde Marcet en los medios', 'laborde' ), __( 'Ver todas las noticias →', 'laborde' ), home_url( '/sala-de-prensa/' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

	<!-- wp:group {"className":"lm-medios__list","layout":{"type":"grid","columnCount":2}} -->
	<div class="wp-block-group lm-medios__list">
	<?php foreach ( $laborde_medios as $laborde_m ) : ?>

		<!-- wp:group {"className":"lm-medio","layout":{"type":"default"}} -->
		<div class="wp-block-group lm-medio">
			<!-- wp:paragraph {"className":"lm-medio__meta"} -->
			<p class="lm-medio__meta"><?php echo esc_html( $laborde_m[0] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"lm-medio__title"} -->
			<p class="lm-medio__title"><?php echo esc_html( $laborde_m[1] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	<?php endforeach; ?>

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
