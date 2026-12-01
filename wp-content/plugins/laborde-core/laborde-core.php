<?php
/**
 * Plugin Name: Laborde Core
 * Description: Content types for Laborde Marcet (Casos de éxito). Kept out of the theme so content survives a theme change.
 * Version: 0.1.0
 * Requires at least: 6.6
 * Requires PHP: 8.1
 * Author: Wise Creative Agency
 * License: Proprietary
 * Text Domain: laborde-core
 *
 * @package laborde-core
 */

defined( 'ABSPATH' ) || exit;

const LABORDE_CORE_VERSION = '0.1.0';

/**
 * Meta fields of a caso: key => label (shown in the editor panel).
 */
function laborde_core_caso_fields() {
	return array(
		'laborde_tipo'      => __( 'Tipo (p. ej. Retail · Alquiler)', 'laborde-core' ),
		'laborde_dato'      => __( 'Dato destacado (p. ej. 210 m² · High Street)', 'laborde-core' ),
		'laborde_direccion' => __( 'Dirección (p. ej. Passeig de Gràcia 73 - Barcelona)', 'laborde-core' ),
	);
}

/**
 * Post type "caso" + its meta.
 */
function laborde_core_register_content() {
	register_post_type(
		'caso',
		array(
			'labels'       => array(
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
			'public'       => true,
			'show_in_rest' => true,
			'has_archive'  => 'casos-de-exito',
			'rewrite'      => array(
				'slug'       => 'casos-de-exito',
				'with_front' => false,
			),
			'menu_icon'    => 'dashicons-awards',
			'menu_position' => 20,
			// custom-fields is required for the meta to be exposed in REST / block bindings.
			'supports'     => array( 'title', 'thumbnail', 'excerpt', 'page-attributes', 'custom-fields' ),
		)
	);

	foreach ( array_keys( laborde_core_caso_fields() ) as $key ) {
		register_post_meta(
			'caso',
			$key,
			array(
				'type'              => 'string',
				'single'            => true,
				'default'           => '',
				'show_in_rest'      => true,
				'sanitize_callback' => 'sanitize_text_field',
				'auth_callback'     => static function ( $allowed, $meta_key, $post_id ) {
					return current_user_can( 'edit_post', $post_id );
				},
			)
		);
	}
}
add_action( 'init', 'laborde_core_register_content' );

/**
 * Editor sidebar panel ("Datos del caso") for the three fields. Plain JS, no build step.
 */
function laborde_core_editor_assets() {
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
 * Pretty URLs for the new type right after activation.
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
