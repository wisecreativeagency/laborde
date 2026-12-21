<?php
/**
 * Title: Propietarios · Cómo trabajamos
 * Slug: laborde/servicio-propietarios-trabajamos
 * Categories: laborde
 * Description: The shared six steps of an operation (Bea, 17/12: the Capital Markets block, with "comprador o inquilino" in steps 3 and 4).
 * Viewport Width: 1440
 *
 * @package laborde
 */

echo laborde_servicio_trabajamos( // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped inside.
	array(
		'pattern' => 'laborde/servicio-propietarios-trabajamos',
		'name'    => __( 'Propietarios · Cómo trabajamos', 'laborde' ),
		'label'   => __( 'Cómo trabajamos', 'laborde' ),
		'title'   => __( 'Cómo llevamos tu operación', 'laborde' ),
		'steps'   => array(
			array( __( 'Entendemos el objetivo', 'laborde' ), __( 'No empezamos por comercializar. Primero entendemos qué quieres conseguir: vender, reposicionar el activo, rotar cartera o esperar.', 'laborde' ) ),
			array( __( 'Analizamos el activo', 'laborde' ), __( 'Mercado, ubicación, características del inmueble, contratos, situación arrendaticia, regulación, viabilidad y potencial.', 'laborde' ) ),
			array( __( 'Definimos la estrategia', 'laborde' ), __( 'Posicionamiento, valoración, perfil de comprador o inquilino y nivel de confidencialidad.', 'laborde' ) ),
			array( __( 'Activamos el mercado', 'laborde' ), __( 'Contacto directo con compradores o inquilinos seleccionados de nuestra red y, cuando conviene, proceso competitivo. Si la operación requiere confidencialidad, no la hacemos pública.', 'laborde' ) ),
			array( __( 'Negociamos', 'laborde' ), __( 'Coordinación de ofertas y de las condiciones económicas y contractuales.', 'laborde' ) ),
			array( __( 'Acompañamos hasta el cierre', 'laborde' ), __( 'Due diligence, interlocución entre las partes y seguimiento hasta la formalización.', 'laborde' ) ),
		),
		'closing' => __( 'La persona que te atiende es la que lleva tu operación de principio a fin.', 'laborde' ),
	)
);
