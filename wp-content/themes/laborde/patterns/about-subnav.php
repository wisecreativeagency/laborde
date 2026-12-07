<?php
/**
 * Title: Laborde Marcet · Menú de secciones
 * Slug: laborde/about-subnav
 * Categories: laborde
 * Description: Bar of in-page links that sticks under the header; the current section is highlighted while scrolling.
 * Viewport Width: 1440
 *
 * @package laborde
 */

$laborde_sn = array(
	'cifras'    => __( 'Cifras', 'laborde' ),
	'enfoque'   => __( 'Cómo trabajamos', 'laborde' ),
	'equipo'    => __( 'Equipo', 'laborde' ),
	'historia'  => __( 'Historia', 'laborde' ),
	'oficina'   => __( 'La Casa del Alcalde', 'laborde' ),
	'preguntas' => __( 'Preguntas frecuentes', 'laborde' ),
	'contacto'  => __( 'Contacto', 'laborde' ),
);
?>
<!-- wp:group {"templateLock":"contentOnly","metadata":{"name":"Laborde Marcet · Menú de secciones","patternName":"laborde/about-subnav"},"tagName":"nav","align":"full","className":"lm-subnav","backgroundColor":"blanc","layout":{"type":"default"}} -->
<nav class="wp-block-group alignfull lm-subnav has-blanc-background-color has-background" aria-label="<?php esc_attr_e( 'Secciones de la página', 'laborde' ); ?>">
	<!-- wp:list {"className":"lm-subnav__list"} -->
	<ul class="wp-block-list lm-subnav__list">
	<?php foreach ( $laborde_sn as $laborde_sn_id => $laborde_sn_label ) : ?>
		<!-- wp:list-item -->
		<li><a href="#<?php echo esc_attr( $laborde_sn_id ); ?>"><?php echo esc_html( $laborde_sn_label ); ?></a></li>
		<!-- /wp:list-item -->
	<?php endforeach; ?>
	</ul>
	<!-- /wp:list -->
</nav>
<!-- /wp:group -->
