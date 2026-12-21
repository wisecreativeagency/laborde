<?php
/**
 * Title: Propietarios · Operaciones
 * Slug: laborde/servicio-propietarios-operaciones
 * Categories: laborde
 * Description: Three success stories in which Laborde Marcet advised the owner (Bea, 17/12): home caso cards in a row, with who we advised. Casos ticked "Mostrar en «Propietarios»".
 * Viewport Width: 1440
 *
 * Needs laborde-core 0.7.0 (query flag labordeServicio, binding laborde/caso-asesoramos).
 *
 * @package laborde
 */

echo laborde_servicio_operaciones( // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped inside.
	'laborde/servicio-propietarios-operaciones',
	__( 'Propietarios · Operaciones', 'laborde' ),
	'propietarios',
	__( 'Casos de éxito', 'laborde' ),
	__( 'Operaciones en las que asesoramos a la propiedad', 'laborde' )
);
