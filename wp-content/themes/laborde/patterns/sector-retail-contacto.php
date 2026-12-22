<?php
/**
 * Title: Retail · Contacto
 * Slug: laborde/sector-retail-contacto
 * Categories: laborde
 * Description: Contact details and the form, which starts with «Local comercial» on this page (contacto.js).
 * Viewport Width: 1440
 *
 * @package laborde
 */

echo laborde_servicio_contacto( // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped inside.
	array(
		'pattern'  => 'laborde/sector-retail-contacto',
		'name'     => __( 'Retail · Contacto', 'laborde' ),
		'label'    => __( 'Contacto', 'laborde' ),
		'title'    => __( 'Hablemos de tu próxima operación', 'laborde' ),
		'intro'    => __( 'Cuéntanos si quieres alquilar o vender tu local, si buscas ubicación para tu marca o si preparas su expansión en España. Te responde el equipo de Retail.', 'laborde' ),
		'more'     => array( __( '¿Buscas invertir en locales? Comparte tus criterios →', 'laborde' ), '?motivo=invertir&sector=retail#contacto' ),
	)
);
