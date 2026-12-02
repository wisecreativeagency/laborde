<?php
/**
 * Title: Home · Key figures
 * Slug: laborde/home-figures
 * Categories: laborde
 * Description: Four key figures with dividers, under the hero (Figma "Xifres Destacades").
 * Viewport Width: 1440
 *
 * @package laborde
 */

$laborde_figures = array(
	array( '+100', __( 'operaciones cerradas en 2025', 'laborde' ) ),
	array( '+500', __( 'activos bajo gestión', 'laborde' ) ),
	array( '40.000 m²', __( 'de superficie gestionada en 2025', 'laborde' ) ),
	array( '17', __( 'años en barcelona', 'laborde' ) ),
);
?>
<!-- wp:group {"templateLock":"contentOnly","metadata":{"name":"Home · Key figures","patternName":"laborde/home-figures"},"align":"full","className":"lm-figures","backgroundColor":"blanc","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull lm-figures has-blanc-background-color has-background">

	<!-- wp:group {"className":"lm-figures__row","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
	<div class="wp-block-group lm-figures__row">
	<?php foreach ( $laborde_figures as $laborde_figure ) : ?>

		<!-- wp:group {"className":"lm-figure","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
		<div class="wp-block-group lm-figure">
			<!-- wp:paragraph {"className":"lm-figure__number"} -->
			<p class="lm-figure__number"><?php echo esc_html( $laborde_figure[0] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"lm-figure__label"} -->
			<p class="lm-figure__label"><?php echo esc_html( $laborde_figure[1] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	<?php endforeach; ?>

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
