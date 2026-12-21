<?php
/**
 * Title: Propietarios · Contacto
 * Slug: laborde/servicio-propietarios-contacto
 * Categories: laborde
 * Description: The contact page's layout with the owners' three ways in (sell, let, other options), which choose the form's option, and the link to Capital Markets (Bea, 17/12).
 * Viewport Width: 1440
 *
 * @package laborde
 */

echo laborde_servicio_contacto( // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped inside.
	array(
		'pattern' => 'laborde/servicio-propietarios-contacto',
		'name'    => __( 'Propietarios · Contacto', 'laborde' ),
		'label'   => __( 'Contacto', 'laborde' ),
		'title'   => __( 'Hablemos de tu próxima operación', 'laborde' ),
		'intro'   => __( 'Cuéntanos qué quieres hacer con tu activo. Lo estudiamos contigo de forma confidencial; la dirección puede esperar.', 'laborde' ),
		'accesos' => array(
			array( __( 'Quiero vender', 'laborde' ), 'vender' ),
			array( __( 'Quiero alquilar', 'laborde' ), 'alquilar' ),
			array( __( 'Quiero estudiar otras opciones', 'laborde' ), 'otras' ),
		),
		'more'    => array( __( '¿Buscas invertir? Inversores · Capital Markets →', 'laborde' ), home_url( '/contacto/?motivo=invertir' ) ),
	)
);
