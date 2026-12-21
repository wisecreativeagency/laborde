<?php
/**
 * Title: Propietarios · Fuera de mercado
 * Slug: laborde/servicio-propietarios-fuera
 * Categories: laborde
 * Description: The home off-market photo block with the owners' text (Bea, 17/12): tag, heading, two paragraphs and a button to the page's form.
 * Viewport Width: 1440
 *
 * @package laborde
 */

echo laborde_servicio_fuera( // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped inside.
	array(
		'pattern' => 'laborde/servicio-propietarios-fuera',
		'name'    => __( 'Propietarios · Fuera de mercado', 'laborde' ),
		'tag'     => __( 'Fuera de mercado', 'laborde' ),
		'title'   => __( 'Vender o alquilar sin hacerlo público', 'laborde' ),
		'texts'   => array(
			__( 'La mayor parte de las operaciones que gestionamos se trabaja fuera de mercado. Acordamos contigo a qué compradores o inquilinos dirigirnos y qué información compartir en cada fase. Podemos presentar el activo sin revelar su dirección y reservar la documentación para los interesados que tú apruebes.', 'laborde' ),
			__( 'También estructuramos operaciones que no encajan en un proceso estándar: activos con inquilinos, situaciones arrendaticias complejas, divisiones u operaciones que requieren reposicionar el activo antes de venderlo.', 'laborde' ),
		),
		'button'  => array( __( 'Cuéntanos qué necesitas', 'laborde' ), '?motivo=otras#contacto' ),
	)
);
