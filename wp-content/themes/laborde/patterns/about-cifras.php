<?php
/**
 * Title: Laborde Marcet · Cifras
 * Slug: laborde/about-cifras
 * Categories: laborde
 * Description: The eight key figures in a 4 × 2 grid, with the home figures' style and count-up (#cifras).
 * Viewport Width: 1440
 *
 * @package laborde
 */

$laborde_cifras = array(
	array( '+1.000 M€', __( 'transaccionados desde 2009', 'laborde' ) ),
	array( '+100', __( 'operaciones cerradas en 2025', 'laborde' ) ),
	array( '192 M€', __( 'de volumen de inversión en 2025', 'laborde' ) ),
	array( '40.000 m²', __( 'de superficie gestionada en 2025', 'laborde' ) ),
	array( '+500', __( 'activos bajo gestión', 'laborde' ) ),
	array( '+25', __( 'profesionales en el equipo', 'laborde' ) ),
	array( '17', __( 'años en Barcelona', 'laborde' ) ),
	array( '5', __( 'idiomas de trabajo', 'laborde' ) ),
);
?>
<!-- wp:group {"templateLock":"contentOnly","metadata":{"name":"Laborde Marcet · Cifras","patternName":"laborde/about-cifras"},"anchor":"cifras","align":"full","className":"lm-figures lm-figures--grid","backgroundColor":"blanc","layout":{"type":"default"}} -->
<div id="cifras" class="wp-block-group alignfull lm-figures lm-figures--grid has-blanc-background-color has-background">

	<?php echo laborde_section_head( __( 'Cifras', 'laborde' ), __( 'Laborde Marcet en cifras', 'laborde' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

	<!-- wp:group {"className":"lm-figures__row","layout":{"type":"grid","columnCount":4}} -->
	<div class="wp-block-group lm-figures__row">
	<?php foreach ( $laborde_cifras as $laborde_cifra ) : ?>

		<!-- wp:group {"className":"lm-figure","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
		<div class="wp-block-group lm-figure">
			<!-- wp:paragraph {"className":"lm-figure__number"} -->
			<p class="lm-figure__number"><?php echo esc_html( $laborde_cifra[0] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"lm-figure__label"} -->
			<p class="lm-figure__label"><?php echo esc_html( $laborde_cifra[1] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	<?php endforeach; ?>

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
