<?php
/**
 * Title: Retail · Operaciones
 * Slug: laborde/sector-retail-operaciones
 * Categories: laborde
 * Description: Three retail casos (ticked «Mostrar en Retail & High Street»): place, brand, year and one sentence.
 * Viewport Width: 1440
 *
 * @package laborde
 */

echo laborde_sector_operaciones( // phpcs:ignore WordPress.Security.EscapeOutput -- block markup, escaped inside.
	array(
		'pattern'  => 'laborde/sector-retail-operaciones',
		'name'     => __( 'Retail · Operaciones', 'laborde' ),
		'flag'     => 'retail',
		'label'    => __( 'Casos de éxito', 'laborde' ),
		'title'    => __( 'Operaciones en los ejes prime', 'laborde' ),
		'more'     => array(
			__( 'Ver todas las operaciones de retail →', 'laborde' ),
			add_query_arg( 'sector', 'retail', home_url( '/casos-de-exito/' ) ),
		),
	)
);
