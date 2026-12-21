<?php
/**
 * Title: Propietarios · Tipos de activo
 * Slug: laborde/servicio-propietarios-activos
 * Categories: laborde
 * Description: Six asset types as cards linking to their sector pages (Bea, 17/12).
 * Viewport Width: 1440
 *
 * @package laborde
 */

echo laborde_servicio_activos( // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped inside.
	array(
		'pattern' => 'laborde/servicio-propietarios-activos',
		'name'    => __( 'Propietarios · Tipos de activo', 'laborde' ),
		'label'   => __( 'Tipos de activo', 'laborde' ),
		'title'   => __( 'Con qué activos trabajamos', 'laborde' ),
		'cards'   => array(
			array( __( 'Retail', 'laborde' ), __( 'Locales comerciales en ejes prime y urbanos de Barcelona y de otras ciudades de España', 'laborde' ), laborde_srv_sector_url( 'retail' ) ),
			array( __( 'Oficinas', 'laborde' ), __( 'Plantas y edificios de oficinas, vacíos o con inquilinos', 'laborde' ), laborde_srv_sector_url( 'oficinas' ) ),
			array( __( 'Logístico e industrial', 'laborde' ), __( 'Naves logísticas e industriales en venta o alquiler', 'laborde' ), laborde_srv_sector_url( 'logistica' ) ),
			array( __( 'Hoteles', 'laborde' ), __( 'Hoteles, analizando tanto el inmueble como la explotación', 'laborde' ), laborde_srv_sector_url( 'hoteles' ) ),
			array( __( 'Living', 'laborde' ), __( 'Edificios y carteras residenciales, en bloque o por unidades', 'laborde' ), laborde_srv_sector_url( 'living' ) ),
			array( __( 'Suelo', 'laborde' ), __( 'Suelo urbano, industrial y logístico, con estudio del planeamiento y la viabilidad', 'laborde' ), laborde_srv_sector_url( 'suelo' ) ),
		),
	)
);
