<?php
/**
 * Plugin Name: Laborde Core
 * Description: Content model for Laborde Marcet: Casos de éxito, their taxonomies (sector, operación, zona) and fields. Kept out of the theme so content survives a theme change.
 * Version: 0.2.0
 * Requires at least: 6.6
 * Requires PHP: 8.1
 * Author: Wise Creative Agency
 * License: Proprietary
 * Text Domain: laborde-core
 *
 * @package laborde-core
 */

defined( 'ABSPATH' ) || exit;

const LABORDE_CORE_VERSION = '0.2.0';

/**
 * Meta fields of a caso, as shown in the "Datos del caso" panel.
 * type: string (text input) | integer | number (number inputs, usable for range filters).
 */
function laborde_core_caso_fields() {
	return array(
		'laborde_dato'       => array(
			'type'  => 'string',
			'label' => __( 'Dato destacado (p. ej. 210 m² · High Street)', 'laborde-core' ),
		),
		'laborde_direccion'  => array(
			'type'  => 'string',
			'label' => __( 'Dirección (p. ej. Passeig de Gràcia 73 - Barcelona)', 'laborde-core' ),
		),
		'laborde_superficie' => array(
			'type'  => 'integer',
			'label' => __( 'Superficie (m²)', 'laborde-core' ),
		),
		'laborde_importe'    => array(
			'type'  => 'number',
			'label' => __( 'Importe (€, opcional)', 'laborde-core' ),
		),
	);
}

/**
 * Taxonomies used to filter casos (and later properties).
 * Registered for "caso" now; laborde-mobilia can attach the same taxonomies to its
 * property post type with register_taxonomy_for_object_type().
 */
function laborde_core_taxonomies() {
	return array(
		'laborde_sector'    => array(
			'slug'     => 'sector',
			'singular' => __( 'Sector', 'laborde-core' ),
			'plural'   => __( 'Sectores', 'laborde-core' ),
		),
		'laborde_operacion' => array(
			'slug'     => 'operacion',
			'singular' => __( 'Tipo de operación', 'laborde-core' ),
			'plural'   => __( 'Tipos de operación', 'laborde-core' ),
		),
		'laborde_zona'      => array(
			'slug'     => 'zona',
			'singular' => __( 'Zona', 'laborde-core' ),
			'plural'   => __( 'Zonas', 'laborde-core' ),
		),
	);
}

/**
 * Post type "caso", its taxonomies and meta.
 */
function laborde_core_register_content() {
	register_post_type(
		'caso',
		array(
			'labels'        => array(
				'name'               => __( 'Casos de éxito', 'laborde-core' ),
				'singular_name'      => __( 'Caso de éxito', 'laborde-core' ),
				'menu_name'          => __( 'Casos de éxito', 'laborde-core' ),
				'add_new'            => __( 'Añadir caso', 'laborde-core' ),
				'add_new_item'       => __( 'Añadir caso de éxito', 'laborde-core' ),
				'edit_item'          => __( 'Editar caso de éxito', 'laborde-core' ),
				'new_item'           => __( 'Nuevo caso de éxito', 'laborde-core' ),
				'view_item'          => __( 'Ver caso de éxito', 'laborde-core' ),
				'search_items'       => __( 'Buscar casos', 'laborde-core' ),
				'not_found'          => __( 'No hay casos', 'laborde-core' ),
				'not_found_in_trash' => __( 'No hay casos en la papelera', 'laborde-core' ),
				'all_items'          => __( 'Todos los casos', 'laborde-core' ),
			),
			'public'        => true,
			'show_in_rest'  => true,
			'has_archive'   => 'casos-de-exito',
			'rewrite'       => array(
				'slug'       => 'casos-de-exito',
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-awards',
			'menu_position' => 20,
			// custom-fields is required for the meta to be exposed in REST / block bindings.
			'supports'      => array( 'title', 'thumbnail', 'excerpt', 'page-attributes', 'custom-fields' ),
		)
	);

	foreach ( laborde_core_taxonomies() as $taxonomy => $t ) {
		register_taxonomy(
			$taxonomy,
			array( 'caso' ),
			array(
				'labels'            => array(
					'name'          => $t['plural'],
					'singular_name' => $t['singular'],
					'menu_name'     => $t['plural'],
				),
				'hierarchical'      => true, // checkbox panel in the editor.
				'public'            => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array(
					'slug'       => $t['slug'],
					'with_front' => false,
				),
			)
		);
	}

	foreach ( laborde_core_caso_fields() as $key => $field ) {
		$sanitize = 'sanitize_text_field';
		if ( 'integer' === $field['type'] ) {
			$sanitize = 'absint';
		} elseif ( 'number' === $field['type'] ) {
			$sanitize = static function ( $value ) {
				return is_numeric( $value ) ? max( 0, (float) $value ) : 0;
			};
		}
		register_post_meta(
			'caso',
			$key,
			array(
				'type'              => $field['type'],
				'single'            => true,
				'default'           => 'string' === $field['type'] ? '' : 0, // 0 = not set.
				'show_in_rest'      => true,
				'sanitize_callback' => $sanitize,
				'auth_callback'     => static function ( $allowed, $meta_key, $post_id ) {
					return current_user_can( 'edit_post', $post_id );
				},
			)
		);
	}
}
add_action( 'init', 'laborde_core_register_content' );

/**
 * Kicker of a caso card: its sector and operation terms, e.g. "Retail · Alquiler".
 */
function laborde_core_caso_kicker( $post_id ) {
	$names = array();
	foreach ( array( 'laborde_sector', 'laborde_operacion' ) as $taxonomy ) {
		$terms = get_the_terms( $post_id, $taxonomy );
		if ( $terms && ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				$names[] = $term->name;
			}
		}
	}
	return implode( ' · ', $names );
}

/**
 * Block Bindings source "laborde/caso-kicker": lets a core/paragraph show the kicker
 * (works inside a Query Loop, where postId comes from the block context).
 */
function laborde_core_register_bindings() {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}
	register_block_bindings_source(
		'laborde/caso-kicker',
		array(
			'label'              => __( 'Sector · Operación del caso', 'laborde-core' ),
			'uses_context'       => array( 'postId', 'postType' ),
			'get_value_callback' => static function ( $source_args, $block_instance ) {
				$post_id = $block_instance->context['postId'] ?? get_the_ID();
				return $post_id ? esc_html( laborde_core_caso_kicker( $post_id ) ) : '';
			},
		)
	);
}
add_action( 'init', 'laborde_core_register_bindings' );

/**
 * Editor scripts:
 * - caso-panel.js: "Datos del caso" sidebar panel, on caso edit screens.
 * - bindings.js: editor preview of the kicker binding, everywhere (it's used in the Site Editor).
 * Plain JS, no build step.
 */
function laborde_core_editor_assets() {
	wp_enqueue_script(
		'laborde-core-bindings',
		plugins_url( 'assets/bindings.js', __FILE__ ),
		array( 'wp-blocks', 'wp-data', 'wp-core-data' ),
		LABORDE_CORE_VERSION,
		true
	);

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'caso' !== $screen->post_type ) {
		return;
	}
	wp_enqueue_script(
		'laborde-core-caso-panel',
		plugins_url( 'assets/caso-panel.js', __FILE__ ),
		array( 'wp-plugins', 'wp-editor', 'wp-components', 'wp-data', 'wp-element', 'wp-i18n' ),
		LABORDE_CORE_VERSION,
		true
	);
	wp_localize_script(
		'laborde-core-caso-panel',
		'labordeCaso',
		array(
			'title'  => __( 'Datos del caso', 'laborde-core' ),
			'fields' => laborde_core_caso_fields(),
		)
	);
}
add_action( 'enqueue_block_editor_assets', 'laborde_core_editor_assets' );

/**
 * Pretty URLs for the new types right after activation.
 */
function laborde_core_activate() {
	laborde_core_register_content();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'laborde_core_activate' );

function laborde_core_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'laborde_core_deactivate' );
