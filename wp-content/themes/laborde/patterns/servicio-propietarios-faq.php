<?php
/**
 * Title: Propietarios · Preguntas frecuentes
 * Slug: laborde/servicio-propietarios-faq
 * Categories: laborde
 * Description: Four questions as an accordion (Bea, 17/12); laborde-core turns them into FAQPage structured data.
 * Viewport Width: 1440
 *
 * @package laborde
 */

echo laborde_servicio_faq( // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped inside.
	array(
		'pattern' => 'laborde/servicio-propietarios-faq',
		'name'    => __( 'Propietarios · Preguntas frecuentes', 'laborde' ),
		'label'   => __( 'Preguntas frecuentes', 'laborde' ),
		'title'   => __( 'Preguntas frecuentes para propietarios', 'laborde' ),
		'aside'   => __( '¿Tienes otra pregunta sobre tu activo? Cuéntanos qué necesitas y te responde la persona que llevaría la operación.', 'laborde' ),
		'button'  => array( __( 'Escríbenos', 'laborde' ), '#contacto' ),
		'items'   => array(
			array( __( '¿Podéis vender o alquilar mi activo sin publicarlo?', 'laborde' ), __( 'Sí. Definimos contigo el nivel de confidencialidad y la estrategia más adecuada. Cuando el activo y las circunstancias lo aconsejan, nos dirigimos solo a compradores, inversores o marcas seleccionados, sin hacer pública la operación.', 'laborde' ) ),
			array( __( '¿Cómo decido entre vender y alquilar?', 'laborde' ), __( 'Comparamos el importe que podrías obtener hoy por la venta con la renta prevista y los gastos que seguirías asumiendo como propietario. También tenemos en cuenta cuánto puede tardar en llegar un inquilino y qué obras habría que hacer antes de alquilar.', 'laborde' ) ),
			array( __( '¿Puedo vender el inmueble con el contrato de alquiler en vigor?', 'laborde' ), __( 'Sí. Para valorar la operación revisamos la renta, los vencimientos, las garantías y la solvencia del inquilino. Con esos datos, el comprador puede estimar los ingresos que obtendrá del activo.', 'laborde' ) ),
			array( __( '¿Tengo que dar la dirección en el primer contacto?', 'laborde' ), __( 'No. Basta con la zona, la superficie aproximada y si el inmueble está alquilado. Acordaremos contigo cuándo compartir la dirección y qué documentación necesitamos para valorarlo.', 'laborde' ) ),
		),
	)
);
