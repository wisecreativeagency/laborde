<?php
/**
 * Title: Retail · Cifras
 * Slug: laborde/sector-retail-cifras
 * Categories: laborde
 * Description: Three retail figures (Bea, Retail v.3), in the home strip.
 * Viewport Width: 1440
 *
 * @package laborde
 */

echo laborde_servicio_cifras( // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped inside.
	'laborde/sector-retail-cifras',
	__( 'Retail · Cifras', 'laborde' ),
	array(
		array( '49', __( 'operaciones de retail cerradas en 2025', 'laborde' ) ),
		array( '17', __( 'años en Barcelona', 'laborde' ) ),
		array( '+250', __( 'activos retail en cartera', 'laborde' ) ),
	)
);
