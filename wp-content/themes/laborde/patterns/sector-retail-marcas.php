<?php
/**
 * Title: Retail · Marcas
 * Slug: laborde/sector-retail-marcas
 * Categories: laborde
 * Description: Brand logos under the operations, from the best-known company down (Bea, Retail v.3).
 * Viewport Width: 1440
 *
 * @package laborde
 */

echo laborde_marcas( // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped inside.
	'laborde/sector-retail-marcas',
	__( 'Retail · Marcas', 'laborde' ),
	__( 'Marcas presentes en nuestras operaciones', 'laborde' ),
	array( 'inditex', 'hm', 'mercadona', 'lidl', 'mcdonalds', 'nespresso', 'calzedonia', 'primor', 'bibaylola', 'natura', 'latagliatella', 'honestgreens', 'goiko', 'elfornet', 'nudes', 'kasajapo', 'sandwichez' )
);
