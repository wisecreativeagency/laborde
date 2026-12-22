<?php
/**
 * Title: Retail · Cabecera
 * Slug: laborde/sector-retail-hero
 * Categories: laborde
 * Description: Sector page header (Bea, Retail v.3): breadcrumb, H1, intro, two buttons and the investors link, all to the form on the page. Photo tagged laborde_photo = sector-retail.
 * Viewport Width: 1440
 *
 * @package laborde
 */

echo laborde_servicio_hero( // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped inside.
	array(
		'pattern'  => 'laborde/sector-retail-hero',
		'name'     => __( 'Retail · Cabecera', 'laborde' ),
		'photo'    => 'sector-retail',
		'focal_y'  => 0.62,
		'parent'   => __( 'Sectores', 'laborde' ),
		'page'     => __( 'Retail & High Street', 'laborde' ),
		'title'    => __( 'Retail High Street & Urban: locales comerciales prime en Barcelona y las principales ciudades de España', 'laborde' ),
		'text'     => __( 'Asesoramos a propietarios, marcas y operadores en alquileres, traspasos y ventas de locales comerciales. Nuestro conocimiento del mercado nos permite entender qué demanda existe en cada zona, qué busca cada operador y qué factores determinan el valor y el potencial de una ubicación. Desde Barcelona, acompañamos también planes de expansión de marcas a nivel nacional.', 'laborde' ),
		'buttons'  => array(
			array( __( 'Alquilar o vender mi local', 'laborde' ), '?motivo=vender&sector=retail#contacto' ),
			array( __( 'Busco local para mi marca', 'laborde' ), '?motivo=buscar&sector=retail#contacto' ),
		),
		'link'     => array( __( '¿Inviertes en locales? Capital Markets →', 'laborde' ), '?motivo=invertir&sector=retail#contacto' ),
	)
);
