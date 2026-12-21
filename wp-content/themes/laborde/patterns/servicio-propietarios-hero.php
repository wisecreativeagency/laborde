<?php
/**
 * Title: Propietarios · Cabecera
 * Slug: laborde/servicio-propietarios-hero
 * Categories: laborde
 * Description: Service page hero (Bea, 17/12): breadcrumb, H1, intro and the two buttons, which open the page's form with the option already chosen.
 * Viewport Width: 1440
 *
 * Photo: library image tagged laborde_photo = servicio-propietarios (the Joan de Borbó building,
 * a sale where Laborde Marcet advised the owner).
 *
 * @package laborde
 */

echo laborde_servicio_hero( // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped inside.
	array(
		'pattern' => 'laborde/servicio-propietarios-hero',
		'name'    => __( 'Propietarios · Cabecera', 'laborde' ),
		'photo'   => 'servicio-propietarios',
		'focal_y' => 0.45,
		'page'    => __( 'Propietarios', 'laborde' ),
		'title'   => __( 'Propietarios: vender, alquilar o reposicionar tu activo', 'laborde' ),
		'text'    => __( 'Asesoramos a propietarios, patrimonios familiares, family offices y fondos en la venta, el alquiler y el reposicionamiento de sus activos. Antes de salir al mercado, estudiamos qué valor tiene el inmueble en su situación actual y qué podría cambiar si se alquila, se reforma o se vende por unidades.', 'laborde' ),
		'buttons' => array(
			array( __( 'Vender mi activo', 'laborde' ), '?motivo=vender#contacto' ),
			array( __( 'Alquilar mi activo', 'laborde' ), '?motivo=alquilar#contacto' ),
		),
	)
);
