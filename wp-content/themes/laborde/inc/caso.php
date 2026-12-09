<?php
/**
 * Ficha de caso de éxito (templates/single-caso.html, pattern laborde/single-caso): optional
 * blocks that hide themselves, the breadcrumb, and the gallery carousel.
 *
 * Rules from Bea's wireframe:
 * - Cifras: a cell without value is not output; with no values at all, the block isn't either.
 * - Entradilla and case text: nothing written = nothing output (no empty space).
 * - Galería (core/gallery, style «Carrusel»): only with two photos or more.
 * - En prensa: only with a headline; "Leer la noticia" only with a link.
 * - Otras operaciones: only when the sector has other casos.
 *
 * @package laborde
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether a block's className contains a class (whole word).
 */
function laborde_has_class( $block, $class ) {
	return false !== strpos( ' ' . ( $block['attrs']['className'] ?? '' ) . ' ', ' ' . $class . ' ' );
}

/**
 * Whether rendered HTML shows nothing: no text and no image.
 */
function laborde_is_blank_html( $html ) {
	if ( false !== stripos( $html, '<img' ) ) {
		return false;
	}
	return '' === trim( html_entity_decode( wp_strip_all_tags( $html ) ), " \t\n\r\0\x0B\xC2\xA0" );
}

/**
 * Bound ficha paragraphs and headings with no value render nothing (a cifra, the entradilla,
 * the press line).
 */
function laborde_ficha_drop_empty_bound( $block_content, $block ) {
	$source = $block['attrs']['metadata']['bindings']['content']['source'] ?? '';
	if ( 'laborde/caso' !== $source ) {
		return $block_content;
	}
	return laborde_is_blank_html( $block_content ) ? '' : $block_content;
}
add_filter( 'render_block_core/paragraph', 'laborde_ficha_drop_empty_bound', 10, 2 );
add_filter( 'render_block_core/heading', 'laborde_ficha_drop_empty_bound', 10, 2 );

/**
 * Groups that only exist with a given child: a cifra cell (its value), the cifras row (any value),
 * the press box (its headline).
 */
function laborde_ficha_drop_empty_groups( $block_content, $block ) {
	$needs = array(
		'lm-cifra'  => 'lm-cifra__valor',
		'lm-cifras' => 'lm-cifra__valor',
		'lm-prensa' => 'lm-prensa__titular',
	);
	foreach ( $needs as $class => $child ) {
		if ( laborde_has_class( $block, $class ) ) {
			return false === strpos( $block_content, $child ) ? '' : $block_content;
		}
	}
	if ( laborde_has_class( $block, 'lm-ficha__resumen' ) && laborde_is_blank_html( $block_content ) ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block_core/group', 'laborde_ficha_drop_empty_groups', 10, 2 );

/**
 * Case text: a caso with no content (or only empty paragraphs) outputs no text block.
 */
function laborde_ficha_drop_empty_content( $block_content, $block ) {
	if ( ! laborde_has_class( $block, 'lm-ficha__texto' ) ) {
		return $block_content;
	}
	return laborde_is_blank_html( $block_content ) ? '' : $block_content;
}
add_filter( 'render_block_core/post-content', 'laborde_ficha_drop_empty_content', 10, 2 );

/**
 * Other casos of the sector: the whole section (heading included) goes when the loop is empty.
 */
function laborde_ficha_drop_empty_related( $block_content, $block ) {
	if ( ! laborde_has_class( $block, 'lm-relacionados' ) ) {
		return $block_content;
	}
	return false === strpos( $block_content, 'wp-block-post ' ) ? '' : $block_content;
}
add_filter( 'render_block_core/query', 'laborde_ficha_drop_empty_related', 10, 2 );

/**
 * Breadcrumb: Inicio / Casos de éxito / <sector>, with BreadcrumbList structured data.
 */
function laborde_ficha_breadcrumb( $block_content, $block ) {
	if ( ! laborde_has_class( $block, 'lm-ficha__breadcrumb' ) || ! is_singular( 'caso' ) ) {
		return $block_content;
	}
	$post_id = get_queried_object_id();
	$casos   = get_post_type_archive_link( 'caso' );
	$items   = array(
		array( __( 'Inicio', 'laborde' ), home_url( '/' ) ),
		array( __( 'Casos de éxito', 'laborde' ), $casos ? $casos : home_url( '/casos-de-exito/' ) ),
	);
	$sector  = function_exists( 'laborde_core_caso_sector' ) ? laborde_core_caso_sector( $post_id )[0] : null;
	if ( $sector ) {
		$link = get_term_link( $sector );
		if ( ! is_wp_error( $link ) ) {
			$items[] = array( $sector->name, $link );
		}
	}

	$links = array();
	$list  = array();
	foreach ( $items as $i => $item ) {
		$links[] = '<a href="' . esc_url( $item[1] ) . '">' . esc_html( $item[0] ) . '</a>';
		$list[]  = array(
			'@type'    => 'ListItem',
			'position' => $i + 1,
			'name'     => $item[0],
			'item'     => $item[1],
		);
	}
	$list[] = array(
		'@type'    => 'ListItem',
		'position' => count( $list ) + 1,
		'name'     => wp_strip_all_tags( get_the_title( $post_id ) ),
	);

	$json = array(
		'@context'        => 'https://schema.org',
		'@type'           => 'BreadcrumbList',
		'itemListElement' => $list,
	);

	return '<nav class="lm-ficha__breadcrumb" aria-label="' . esc_attr__( 'Migas de pan', 'laborde' ) . '"><p>' . implode( ' <span aria-hidden="true">/</span> ', $links ) . '</p></nav>'
		. '<script type="application/ld+json">' . wp_json_encode( $json, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
}
add_filter( 'render_block_core/paragraph', 'laborde_ficha_breadcrumb', 10, 2 );

/**
 * Gallery style «Carrusel»: one photo at a time with a counter and prev / next arrows.
 */
function laborde_register_gallery_style() {
	register_block_style(
		'core/gallery',
		array(
			'name'  => 'lm-carrusel',
			'label' => __( 'Carrusel', 'laborde' ),
		)
	);
}
add_action( 'init', 'laborde_register_gallery_style' );

/**
 * Carrusel galleries: hidden with fewer than two photos; otherwise wrapped with the controls
 * (counter "1 / 5" left, arrows right) and the carousel script.
 */
function laborde_gallery_carousel( $block_content, $block ) {
	if ( ! laborde_has_class( $block, 'is-style-lm-carrusel' ) ) {
		return $block_content;
	}
	$count = substr_count( $block_content, '<img' );
	if ( $count < 2 ) {
		return '';
	}
	wp_enqueue_script( 'laborde-galeria' );

	$controls = '<div class="lm-galeria__controls">'
		. '<p class="lm-galeria__count" aria-live="polite"><span class="lm-galeria__current">1</span> / ' . (int) $count . '</p>'
		. '<div class="wp-block-buttons lm-track-buttons">'
		. '<div class="wp-block-button lm-track-btn lm-track-btn--prev"><button type="button" class="wp-block-button__link" disabled>' . esc_html__( 'Foto anterior', 'laborde' ) . '</button></div>'
		. '<div class="wp-block-button lm-track-btn lm-track-btn--next"><button type="button" class="wp-block-button__link">' . esc_html__( 'Foto siguiente', 'laborde' ) . '</button></div>'
		. '</div></div>';

	return '<div class="lm-galeria" role="region" aria-roledescription="carrusel" aria-label="' . esc_attr__( 'Fotos del caso', 'laborde' ) . '">' . $block_content . $controls . '</div>';
}
add_filter( 'render_block_core/gallery', 'laborde_gallery_carousel', 10, 2 );
