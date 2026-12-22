<?php
/**
 * Title: Home · Marcas
 * Slug: laborde/home-marcas
 * Categories: laborde
 * Description: Brand logos that trusted Laborde Marcet, as a slow marquee (Figma "Marcas").
 * Viewport Width: 1440
 *
 * Logos are media library images tagged with the meta "laborde_logo" (slug), so the pattern
 * works on any copy of the site. The strip is built by laborde_marcas() (inc/sectores.php).
 *
 * @package laborde
 */

echo laborde_marcas( // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped inside.
	'laborde/home-marcas',
	'Home · Marcas',
	__( 'Marcas que han confiado en nosotros', 'laborde' )
);
