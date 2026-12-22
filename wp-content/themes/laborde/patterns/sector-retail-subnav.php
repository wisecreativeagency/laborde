<?php
/**
 * Title: Retail · Menú de secciones
 * Slug: laborde/sector-retail-subnav
 * Categories: laborde
 * Description: Sticky bar with the links to the sections of the Retail page.
 * Viewport Width: 1440
 *
 * @package laborde
 */

echo laborde_servicio_subnav( // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped inside.
	'laborde/sector-retail-subnav',
	__( 'Retail · Menú de secciones', 'laborde' ),
	array(
		'cifras'      => __( 'Cifras', 'laborde' ),
		'operaciones' => __( 'Operaciones', 'laborde' ),
		'ayudamos'    => __( 'Cómo te ayudamos', 'laborde' ),
		'ejes'        => __( 'Ejes', 'laborde' ),
		'fuera'       => __( 'Fuera de mercado', 'laborde' ),
		'preguntas'   => __( 'Preguntas', 'laborde' ),
		'contacto'    => __( 'Contacto', 'laborde' ),
	)
);
