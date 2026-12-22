<?php
/**
 * Title: Retail · Preguntas frecuentes
 * Slug: laborde/sector-retail-faq
 * Categories: laborde
 * Description: Four questions about retail premises (Bea, Retail v.3); laborde-core builds FAQPage from them.
 * Viewport Width: 1440
 *
 * @package laborde
 */

echo laborde_servicio_faq( // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped inside.
	array(
		'pattern'  => 'laborde/sector-retail-faq',
		'name'     => __( 'Retail · Preguntas frecuentes', 'laborde' ),
		'label'    => __( 'Preguntas frecuentes', 'laborde' ),
		'title'    => __( 'Preguntas frecuentes sobre locales comerciales', 'laborde' ),
		'aside'    => __( '¿Tienes otra pregunta sobre tu local o tu búsqueda? Cuéntanos qué necesitas y te responde el equipo de Retail.', 'laborde' ),
		'button'   => array( __( 'Escríbenos', 'laborde' ), '#contacto' ),
		'items'    => array(
			array( __( '¿Podéis comercializar mi local de forma confidencial?', 'laborde' ), __( 'Sí. Acordamos con la propiedad el nivel de exposición de cada operación. Cuando se requiere confidencialidad, presentamos el local únicamente a marcas, operadores o inversores seleccionados, sin publicarlo en canales abiertos.', 'laborde' ) ),
			array( __( '¿Podéis buscar locales que no aparecen en el portal?', 'laborde' ), __( 'Sí. La mayoría de los locales que gestionamos no llegan a publicarse en nuestra web ni en portales inmobiliarios. Si conocemos tu estrategia de expansión y los requisitos de tu búsqueda, podemos realizar una selección personalizada de las oportunidades que mejor se adapten a tus necesidades.', 'laborde' ) ),
			array( __( '¿Qué información necesitáis para empezar?', 'laborde' ), __( 'Si eres propietario, necesitamos conocer la ubicación y superficie del local, así como si estás valorando alquilarlo o venderlo. Si representas a una marca, necesitamos saber si buscas locales comerciales o un partner inmobiliario que gestione tu expansión a nivel nacional. En ambos casos, necesitamos conocer las zonas y ciudades de interés, la superficie requerida, el presupuesto orientativo y los plazos de expansión. A partir de ahí, nuestro equipo analizará contigo el resto de los requisitos para definir la estrategia y seleccionar las oportunidades que mejor encajen con tus objetivos.', 'laborde' ) ),
			array( __( '¿Podéis representar en exclusiva a mi marca en su expansión en España?', 'laborde' ), __( 'Sí. Nuestro equipo de Retail puede actuar como representante inmobiliario de la marca durante su plan de expansión: definimos mercados y zonas objetivo, identificamos oportunidades, analizamos ubicaciones y negociamos las condiciones de cada implantación. El servicio puede desarrollarse a nivel nacional y adaptarse al modelo de expansión de cada compañía.', 'laborde' ) ),
		),
	)
);
