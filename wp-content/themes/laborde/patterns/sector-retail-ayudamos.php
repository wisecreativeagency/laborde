<?php
/**
 * Title: Retail · Cómo te ayudamos
 * Slug: laborde/sector-retail-ayudamos
 * Categories: laborde
 * Description: Owners and brands, the exclusive representation service on dark, and other services (Bea, Retail v.3).
 * Viewport Width: 1440
 *
 * @package laborde
 */

echo laborde_sector_ayudamos( // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped inside.
	array(
		'pattern'  => 'laborde/sector-retail-ayudamos',
		'name'     => __( 'Retail · Cómo te ayudamos', 'laborde' ),
		'label'    => __( 'Para quién', 'laborde' ),
		'title'    => __( 'Cómo te ayudamos', 'laborde' ),
		'cards'    => array(
			array(
				__( 'Propietarios', 'laborde' ),
				__( 'Te representamos en la comercialización de tu local, definiendo la estrategia de posicionamiento y salida al mercado. Analizamos ubicación, demanda y contexto comercial para identificar los operadores con mayor encaje, valoramos sus garantías y capacidad de ejecución y negociamos las condiciones económicas y contractuales hasta la firma.', 'laborde' ),
				array( __( 'Alquilar o vender mi local', 'laborde' ), '?motivo=vender&sector=retail#contacto' ),
			),
			array(
				__( 'Marcas y operadores', 'laborde' ),
				__( 'Identificamos la ubicación que mejor encaja con tu estrategia de expansión y posicionamiento. Analizamos eje, tramo, entorno comercial, visibilidad, superficie y características del local antes de seleccionar las oportunidades más adecuadas y negociar las condiciones más favorables hasta la firma.', 'laborde' ),
				array( __( 'Busco local para mi marca', 'laborde' ), '?motivo=buscar&sector=retail#contacto' ),
			),
		),
		'featured' => array(
			'tag'    => __( 'Nuevo servicio', 'laborde' ),
			'title'  => __( 'Representación exclusiva en toda España', 'laborde' ),
			'text'   => __( 'Para marcas que buscan implantarse o crecer en España, ofrecemos también un servicio de representación exclusiva en todo el territorio nacional, actuando como su partner inmobiliario y único interlocutor durante el proceso de expansión. Nuestro conocimiento del mercado y nuestra relación con propietarios nos permiten acceder a las mejores oportunidades y defender los intereses de la marca en cada operación.', 'laborde' ),
			'button' => array( __( 'Quiero expandir mi marca', 'laborde' ), '?motivo=expandir&sector=retail#contacto' ),
		),
		'others'   => array(
			__( 'Otros servicios', 'laborde' ),
			__( 'Elaboramos estudios a medida y asesoramos en valoraciones de locales, renegociaciones de renta, renovaciones contractuales, reubicaciones y otras necesidades vinculadas a la estrategia inmobiliaria de propietarios y marcas.', 'laborde' ),
		),
		// To «Marcas y operadores» once that page exists (Bea, Retail v.3).
		'team'     => array( __( 'El equipo de Retail →', 'laborde' ), home_url( '/laborde-marcet/#equipo' ) ),
	)
);
