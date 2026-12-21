<?php
/**
 * Title: Propietarios · Cómo te ayudamos
 * Slug: laborde/servicio-propietarios-ayudamos
 * Categories: laborde
 * Description: Sale, letting and repositioning in the home's dark three-column block, with the validated closing line (Bea, 17/12).
 * Viewport Width: 1440
 *
 * @package laborde
 */

echo laborde_servicio_ayudamos( // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped inside.
	array(
		'pattern' => 'laborde/servicio-propietarios-ayudamos',
		'name'    => __( 'Propietarios · Cómo te ayudamos', 'laborde' ),
		'label'   => __( 'Cómo te ayudamos', 'laborde' ),
		'title'   => __( 'Vender, alquilar o reposicionar', 'laborde' ),
		'columns' => array(
			array( __( 'Venta', 'laborde' ), __( 'Valoramos el activo y contrastamos el precio de salida con operaciones comparables. Seleccionamos a los posibles compradores y acordamos contigo si conviene negociar directamente o abrir un proceso competitivo.', 'laborde' ) ),
			array( __( 'Alquiler', 'laborde' ), __( 'Definimos la renta de salida y buscamos operadores solventes. Al comparar ofertas, valoramos también las garantías, los periodos de carencia y las obras que asumiría la propiedad.', 'laborde' ) ),
			array( __( 'Reposicionamiento', 'laborde' ), __( 'Estudiamos si conviene reformar el inmueble, dividirlo o plantear un cambio de uso. Revisamos los contratos y la normativa aplicable y comparamos la inversión necesaria con el precio de venta o la renta que podría alcanzarse.', 'laborde' ) ),
		),
		'closing' => __( 'El mismo equipo lleva la operación desde el análisis inicial hasta la negociación y el cierre, con trato directo y confidencialidad durante todo el proceso.', 'laborde' ),
	)
);
