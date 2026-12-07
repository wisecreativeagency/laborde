<?php
/**
 * Team: post type "persona" (one per person) with the taxonomy "laborde_area"
 * (Dirección, Retail High Street, Capital Markets…). Shown on the «Laborde Marcet» page,
 * one list per area; ready for one page per consultant in phase 2 (not public yet).
 *
 * - Name = title, photo = featured image, short bio = excerpt.
 * - Order inside an area = the "Order" field (page attributes), then name.
 * - Order of the areas = the area's "Orden" field (term meta laborde_orden), then name.
 *
 * @package laborde-core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Meta fields of a persona, as shown in its "Datos de la persona" panel.
 */
function laborde_core_persona_fields() {
	return array(
		'laborde_cargo'       => array(
			'type'  => 'string',
			'label' => __( 'Cargo (p. ej. Senior Consultant)', 'laborde-core' ),
		),
		'laborde_responsable' => array(
			'type'  => 'string',
			'label' => __( 'Distintivo (p. ej. Responsable Retail; vacío = ninguno)', 'laborde-core' ),
		),
		'laborde_idiomas'     => array(
			'type'  => 'string',
			'label' => __( 'Idiomas (p. ej. ES · CA · EN · FR)', 'laborde-core' ),
		),
		'laborde_email'       => array(
			'type'  => 'string',
			'label' => __( 'Email', 'laborde-core' ),
		),
		'laborde_linkedin'    => array(
			'type'  => 'string',
			'label' => __( 'LinkedIn (URL)', 'laborde-core' ),
		),
	);
}

function laborde_core_register_equipo() {
	register_post_type(
		'persona',
		array(
			'labels'              => array(
				'name'               => __( 'Equipo', 'laborde-core' ),
				'singular_name'      => __( 'Persona', 'laborde-core' ),
				'menu_name'          => __( 'Equipo', 'laborde-core' ),
				'add_new'            => __( 'Añadir persona', 'laborde-core' ),
				'add_new_item'       => __( 'Añadir persona', 'laborde-core' ),
				'edit_item'          => __( 'Editar persona', 'laborde-core' ),
				'new_item'           => __( 'Nueva persona', 'laborde-core' ),
				'search_items'       => __( 'Buscar personas', 'laborde-core' ),
				'not_found'          => __( 'No hay personas', 'laborde-core' ),
				'not_found_in_trash' => __( 'No hay personas en la papelera', 'laborde-core' ),
				'all_items'          => __( 'Todo el equipo', 'laborde-core' ),
				'featured_image'     => __( 'Foto', 'laborde-core' ),
				'set_featured_image' => __( 'Elegir foto', 'laborde-core' ),
			),
			// Public so Query Loops can list it (core only queries viewable types). Single pages
			// (one per consultant) come in phase 2: until then they redirect to the team section.
			'public'              => true,
			'has_archive'         => false,
			'rewrite'             => array(
				'slug'       => 'equipo',
				'with_front' => false,
			),
			'show_in_rest'        => true,
			'exclude_from_search' => true,
			'menu_icon'           => 'dashicons-groups',
			'menu_position'       => 22,
			'supports'            => array( 'title', 'thumbnail', 'excerpt', 'page-attributes', 'custom-fields' ),
		)
	);

	register_taxonomy(
		'laborde_area',
		array( 'persona' ),
		array(
			'labels'            => array(
				'name'          => __( 'Áreas', 'laborde-core' ),
				'singular_name' => __( 'Área', 'laborde-core' ),
				'menu_name'     => __( 'Áreas', 'laborde-core' ),
			),
			'hierarchical'      => true,
			// Viewable so Query Loops can filter by it; no archive pages (no query var, no rewrite).
			'public'            => true,
			'query_var'         => false,
			'rewrite'           => false,
			'show_in_nav_menus' => false,
			'show_tagcloud'     => false,
			'show_in_rest'      => true,
			'show_admin_column' => true,
		)
	);

	register_term_meta(
		'laborde_area',
		'laborde_orden',
		array(
			'type'              => 'integer',
			'single'            => true,
			'default'           => 0,
			'show_in_rest'      => true,
			'sanitize_callback' => 'absint',
		)
	);

	foreach ( laborde_core_persona_fields() as $key => $field ) {
		register_post_meta(
			'persona',
			$key,
			array(
				'type'              => 'string',
				'single'            => true,
				'default'           => '',
				'show_in_rest'      => true,
				'sanitize_callback' => 'laborde_linkedin' === $key ? 'esc_url_raw' : ( 'laborde_email' === $key ? 'sanitize_email' : 'sanitize_text_field' ),
				'auth_callback'     => static function ( $allowed, $meta_key, $post_id ) {
					return current_user_can( 'edit_post', $post_id );
				},
			)
		);
	}
}
add_action( 'init', 'laborde_core_register_equipo' );

/**
 * Areas in display order (term meta laborde_orden, then name). Empty areas are left out.
 *
 * @return WP_Term[]
 */
function laborde_core_areas() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'laborde_area',
			'hide_empty' => true,
			'meta_key'   => 'laborde_orden', // phpcs:ignore WordPress.DB.SlowDBQuery
			'orderby'    => 'meta_value_num',
			'order'      => 'ASC',
		)
	);
	return is_wp_error( $terms ) ? array() : $terms;
}

/**
 * "Orden" field on the area add / edit screens.
 */
function laborde_core_area_order_field_add() {
	echo '<div class="form-field"><label for="laborde_orden">' . esc_html__( 'Orden', 'laborde-core' ) . '</label><input type="number" min="0" name="laborde_orden" id="laborde_orden" value="0"><p>' . esc_html__( 'Posición del área en la página (0 = primero).', 'laborde-core' ) . '</p></div>';
}
add_action( 'laborde_area_add_form_fields', 'laborde_core_area_order_field_add' );

function laborde_core_area_order_field_edit( $term ) {
	$value = (int) get_term_meta( $term->term_id, 'laborde_orden', true );
	echo '<tr class="form-field"><th scope="row"><label for="laborde_orden">' . esc_html__( 'Orden', 'laborde-core' ) . '</label></th><td><input type="number" min="0" name="laborde_orden" id="laborde_orden" value="' . esc_attr( $value ) . '"><p class="description">' . esc_html__( 'Posición del área en la página (0 = primero).', 'laborde-core' ) . '</p></td></tr>';
}
add_action( 'laborde_area_edit_form_fields', 'laborde_core_area_order_field_edit' );

function laborde_core_area_order_save( $term_id ) {
	// Core already checked the nonce and the capability for the term screen.
	if ( isset( $_POST['laborde_orden'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		update_term_meta( $term_id, 'laborde_orden', absint( $_POST['laborde_orden'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	}
}
add_action( 'created_laborde_area', 'laborde_core_area_order_save' );
add_action( 'edited_laborde_area', 'laborde_core_area_order_save' );

/**
 * Team lists follow the "Order" field, then the name.
 */
function laborde_core_equipo_query_order( $query, $block ) {
	if ( 'persona' === ( $query['post_type'] ?? '' ) ) {
		$query['orderby'] = array(
			'menu_order' => 'ASC',
			'title'      => 'ASC',
		);
	}
	return $query;
}
add_filter( 'query_loop_block_query_vars', 'laborde_core_equipo_query_order', 10, 2 );

/**
 * Until the consultant pages exist (phase 2), a persona's own URL goes to the team section,
 * and personas stay out of the sitemap.
 */
function laborde_core_persona_redirect() {
	if ( is_singular( 'persona' ) ) {
		wp_safe_redirect( home_url( '/laborde-marcet/#equipo' ), 302 );
		exit;
	}
}
add_action( 'template_redirect', 'laborde_core_persona_redirect' );

add_filter(
	'wp_sitemaps_taxonomies',
	static function ( $taxonomies ) {
		unset( $taxonomies['laborde_area'] );
		return $taxonomies;
	}
);

add_filter(
	'wp_sitemaps_post_types',
	static function ( $types ) {
		unset( $types['persona'] );
		return $types;
	}
);
