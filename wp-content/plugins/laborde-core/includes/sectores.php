<?php
/**
 * Sector pages (/sectores/retail/…): how they relate to the sector taxonomy.
 *
 * Each sector starts with the automatic list of its casos at /sector/<slug>/. Once a page
 * /sectores/<slug>/ is published, that page is the sector's address: every link to the sector
 * (menus, home cards, fichas) goes to it and the old list redirects there. The sector's casos
 * stay available as a filter of the casos list: /casos-de-exito/?sector=<slug>.
 *
 * @package laborde-core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Published page of a sector in the current language, if it has one.
 *
 * @param WP_Term $term Sector term.
 * @return int Page ID or 0.
 */
function laborde_core_sector_page_id( $term ) {
	$page = get_page_by_path( 'sectores/' . $term->slug );
	if ( ! $page || 'publish' !== $page->post_status ) {
		return 0;
	}
	// WPML: null when the page isn't translated to the current language (the list stays there).
	return (int) apply_filters( 'wpml_object_id', $page->ID, 'page', false );
}

function laborde_core_sector_term_link( $link, $term, $taxonomy ) {
	if ( 'laborde_sector' !== $taxonomy ) {
		return $link;
	}
	$page_id = laborde_core_sector_page_id( $term );
	return $page_id ? get_permalink( $page_id ) : $link;
}
add_filter( 'term_link', 'laborde_core_sector_term_link', 10, 3 );

/**
 * /sector/<slug>/ → /sectores/<slug>/ once the page exists (before redirect_canonical).
 */
function laborde_core_sector_redirect() {
	if ( ! is_tax( 'laborde_sector' ) || is_feed() ) {
		return;
	}
	$term    = get_queried_object();
	$page_id = $term instanceof WP_Term ? laborde_core_sector_page_id( $term ) : 0;
	if ( $page_id ) {
		wp_safe_redirect( get_permalink( $page_id ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'laborde_core_sector_redirect', 5 );

/**
 * The sector asked for in /casos-de-exito/?sector=<slug>, if it exists.
 *
 * @return WP_Term|null
 */
function laborde_core_casos_filter_sector() {
	$slug = isset( $_GET['sector'] ) && is_string( $_GET['sector'] ) ? sanitize_title( wp_unslash( $_GET['sector'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$term = '' !== $slug ? get_term_by( 'slug', $slug, 'laborde_sector' ) : false;
	return $term instanceof WP_Term ? $term : null;
}

function laborde_core_casos_filter( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( 'caso' ) ) {
		return;
	}
	$term = laborde_core_casos_filter_sector();
	if ( $term ) {
		$query->set(
			'tax_query',
			array(
				array(
					'taxonomy' => 'laborde_sector',
					'terms'    => array( $term->term_id ),
				),
			)
		);
	}
}
add_action( 'pre_get_posts', 'laborde_core_casos_filter' );

/**
 * The filtered list is a view of the same casos: only the full list is indexed.
 */
function laborde_core_casos_filter_robots( $robots ) {
	if ( is_post_type_archive( 'caso' ) && laborde_core_casos_filter_sector() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
}
add_filter( 'wp_robots', 'laborde_core_casos_filter_robots' );
