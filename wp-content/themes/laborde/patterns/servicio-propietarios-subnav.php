<?php
/**
 * Title: Propietarios · Menú de secciones
 * Slug: laborde/servicio-propietarios-subnav
 * Categories: laborde
 * Description: Bar of in-page links that sticks under the header (Bea, 17/12); the current section is highlighted while scrolling.
 * Viewport Width: 1440
 *
 * @package laborde
 */

echo laborde_servicio_subnav( // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped inside.
	'laborde/servicio-propietarios-subnav',
	__( 'Propietarios · Menú de secciones', 'laborde' ),
	array(
		'cifras'      => __( 'Cifras', 'laborde' ),
		'operaciones' => __( 'Operaciones', 'laborde' ),
		'fuera'       => __( 'Fuera de mercado', 'laborde' ),
		'ayudamos'    => __( 'Cómo te ayudamos', 'laborde' ),
		'activos'     => __( 'Tipos de activo', 'laborde' ),
		'preguntas'   => __( 'Preguntas', 'laborde' ),
		'contacto'    => __( 'Contacto', 'laborde' ),
	)
);
