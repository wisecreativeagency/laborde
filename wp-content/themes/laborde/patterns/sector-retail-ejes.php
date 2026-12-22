<?php
/**
 * Title: Retail · Ejes
 * Slug: laborde/sector-retail-ejes
 * Categories: laborde
 * Description: The retail streets Laborde Marcet works, as plain text (Bea, Retail v.3): prime, urban and national.
 * Viewport Width: 1440
 *
 * @package laborde
 */

echo laborde_sector_ejes( // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped inside.
	array(
		'pattern'  => 'laborde/sector-retail-ejes',
		'name'     => __( 'Retail · Ejes', 'laborde' ),
		'label'    => __( 'Ejes', 'laborde' ),
		'title'    => __( 'Los ejes comerciales que trabajamos', 'laborde' ),
		'text'     => __( 'En cada eje analizamos el perfil del público, el mix comercial, la visibilidad, las características del local y los requisitos de implantación. Ese conocimiento nos permite identificar qué operadores pueden tener mayor encaje con cada activo y qué ubicaciones responden mejor a la estrategia de cada marca.', 'laborde' ),
		'prime'    => array(
			__( 'High Street prime', 'laborde' ),
			// Street names: not translated.
			array( 'Passeig de Gràcia', "Portal de l'Àngel", 'Rambla de Catalunya', 'Avinguda Diagonal', 'Pelai', 'Portaferrissa', 'Plaça de Catalunya' ),
		),
		'areas'    => array(
			array( __( 'Urban', 'laborde' ), __( 'Ejes comerciales consolidados de Barcelona y su área metropolitana, con una demanda local activa y capacidad para sostener planes de expansión de marcas y operadores. Incluye zonas y ejes de Eixample, Gràcia, Sants, Sant Martí, Les Corts, Sarrià-Sant Gervasi y otros entornos comerciales de Barcelona y su área metropolitana.', 'laborde' ) ),
			// Bea names six cities here; the client still has to say which.
			array( __( 'Nacional', 'laborde' ), __( 'Los principales ejes comerciales de las grandes ciudades españolas, para marcas con planes de expansión en todo el país.', 'laborde' ) ),
		),
	)
);
