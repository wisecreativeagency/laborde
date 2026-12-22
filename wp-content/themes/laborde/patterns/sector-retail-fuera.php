<?php
/**
 * Title: Retail · Fuera de mercado
 * Slug: laborde/sector-retail-fuera
 * Categories: laborde
 * Description: The off-market photo block with the retail text (Bea, Retail v.3).
 * Viewport Width: 1440
 *
 * @package laborde
 */

echo laborde_servicio_fuera( // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped inside.
	array(
		'pattern'  => 'laborde/sector-retail-fuera',
		'name'     => __( 'Retail · Fuera de mercado', 'laborde' ),
		'tag'      => __( 'Fuera de mercado', 'laborde' ),
		'title'    => __( 'La mayoría de los locales que trabajamos no llegan a publicarse.', 'laborde' ),
		'texts'    => array(
			__( 'Muchas oportunidades se gestionan directamente con propietarios y marcas, sin pasar por canales abiertos. Cuéntanos qué buscas y podremos incluir en la búsqueda oportunidades fuera de mercado.', 'laborde' ),
		),
		'button'   => array( __( 'Cuéntanos qué buscas', 'laborde' ), '?motivo=buscar&sector=retail#contacto' ),
	)
);
