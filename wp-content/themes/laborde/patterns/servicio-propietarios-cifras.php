<?php
/**
 * Title: Propietarios · Cifras
 * Slug: laborde/servicio-propietarios-cifras
 * Categories: laborde
 * Description: Three key figures in the home strip, with count-up (Bea, 17/12, already validated).
 * Viewport Width: 1440
 *
 * @package laborde
 */

echo laborde_servicio_cifras( // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped inside.
	'laborde/servicio-propietarios-cifras',
	__( 'Propietarios · Cifras', 'laborde' ),
	array(
		array( '+1.000 M€', __( 'transaccionados por Laborde Marcet desde 2009', 'laborde' ) ),
		array( '57', __( 'operaciones de inversión cerradas en 2025', 'laborde' ) ),
		array( '49', __( 'operaciones de retail cerradas en 2025', 'laborde' ) ),
	)
);
