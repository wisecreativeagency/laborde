<?php
/**
 * Plugin Name: Laborde Core
 * Description: Content model for Laborde Marcet: Casos de éxito (sector, operación, zona, fields, ficha), Insights (blog, tipo, CTA), Equipo (persona, área), structured data (Organization, FAQPage) and the menu item fields (photo, icon) used by the megamenu. Kept out of the theme so content survives a theme change.
 * Version: 0.8.0
 * Requires at least: 6.6
 * Requires PHP: 8.1
 * Author: Wise Creative Agency
 * License: Proprietary
 * Text Domain: laborde-core
 *
 * @package laborde-core
 */

defined( 'ABSPATH' ) || exit;

const LABORDE_CORE_VERSION = '0.8.0';
const LABORDE_CORE_FILE    = __FILE__;

require_once __DIR__ . '/includes/menu-fields.php';
require_once __DIR__ . '/includes/equipo.php';
require_once __DIR__ . '/includes/schema.php';
require_once __DIR__ . '/includes/caso-ficha.php';
require_once __DIR__ . '/includes/sectores.php';

/**
 * Meta fields of a caso, as shown in the "Datos del caso" panel.
 * type: string (text input) | integer | number (number inputs, usable for range filters).
 */
function laborde_core_caso_fields() {
	$group_card   = __( 'Tarjeta', 'laborde-core' );
	$group_filter = __( 'Filtros', 'laborde-core' );
	$group_ficha  = __( 'Ficha del caso', 'laborde-core' );
	$group_cifras = __( 'Cifras (vacía = la casilla no sale)', 'laborde-core' );
	$group_prensa = __( 'En prensa (sin titular = no sale)', 'laborde-core' );
	return array(
		'laborde_dato'           => array(
			'type'  => 'string',
			'group' => $group_card,
			'label' => __( 'Dato destacado (p. ej. 210 m² · High Street)', 'laborde-core' ),
		),
		'laborde_direccion'      => array(
			'type'  => 'string',
			'group' => $group_card,
			'label' => __( 'Dirección (p. ej. Passeig de Gràcia 73 - Barcelona)', 'laborde-core' ),
		),
		'laborde_superficie'     => array(
			'type'  => 'integer',
			'group' => $group_filter,
			'label' => __( 'Superficie (m²)', 'laborde-core' ),
		),
		'laborde_importe'        => array(
			'type'  => 'number',
			'group' => $group_filter,
			'label' => __( 'Importe (€, opcional)', 'laborde-core' ),
		),
		'laborde_titular'        => array(
			'type'  => 'string',
			'group' => $group_ficha,
			'label' => __( 'Titular de la ficha (H1). Vacío = el título', 'laborde-core' ),
		),
		'laborde_ubicacion'      => array(
			'type'  => 'string',
			'group' => $group_cifras,
			'label' => __( 'Ubicación (p. ej. Via Augusta, Sant Cugat)', 'laborde-core' ),
		),
		'laborde_superficie_txt' => array(
			'type'  => 'string',
			'group' => $group_cifras,
			'label' => __( 'Superficie (p. ej. +10.000 m²). Vacío = la de Filtros', 'laborde-core' ),
		),
		'laborde_importe_txt'    => array(
			'type'  => 'string',
			'group' => $group_cifras,
			'label' => __( 'Importe (p. ej. 20 M€). Vacío = el de Filtros', 'laborde-core' ),
		),
		'laborde_unidades'       => array(
			'type'  => 'string',
			'group' => $group_cifras,
			'label' => __( 'Unidades (p. ej. 24 viviendas · 5 locales)', 'laborde-core' ),
		),
		'laborde_ano'            => array(
			'type'  => 'string',
			'group' => $group_cifras,
			'label' => __( 'Año', 'laborde-core' ),
		),
		'laborde_asesoramos'     => array(
			'type'    => 'string',
			'group'   => $group_cifras,
			'label'   => __( 'Asesoramos a', 'laborde-core' ),
			'options' => array( '', 'Comprador', 'Propietario', 'Arrendatario', 'Todas las partes' ),
		),
		'laborde_prensa_medio'   => array(
			'type'  => 'string',
			'group' => $group_prensa,
			'label' => __( 'Medio (p. ej. Expansión)', 'laborde-core' ),
		),
		'laborde_prensa_fecha'   => array(
			'type'  => 'string',
			'group' => $group_prensa,
			'label' => __( 'Fecha (p. ej. 25/09/2026)', 'laborde-core' ),
		),
		'laborde_prensa_titular' => array(
			'type'  => 'string',
			'group' => $group_prensa,
			'label' => __( 'Titular de la noticia', 'laborde-core' ),
		),
		'laborde_prensa_url'     => array(
			'type'   => 'string',
			'format' => 'url',
			'group'  => $group_prensa,
			'label'  => __( 'Enlace a la noticia', 'laborde-core' ),
		),
		'laborde_destacado'      => array(
			'type'  => 'boolean',
			'group' => __( 'Página «Laborde Marcet»', 'laborde-core' ),
			'label' => __( 'Destacar en la página «Laborde Marcet» (operaciones seleccionadas)', 'laborde-core' ),
		),
		'laborde_srv_propietarios' => array(
			'type'  => 'boolean',
			'group' => __( 'Páginas de servicio y de sector', 'laborde-core' ),
			'label' => __( 'Mostrar en «Propietarios»', 'laborde-core' ),
		),
		'laborde_srv_marcas'       => array(
			'type'  => 'boolean',
			'group' => __( 'Páginas de servicio y de sector', 'laborde-core' ),
			'label' => __( 'Mostrar en «Marcas y operadores»', 'laborde-core' ),
		),
		'laborde_srv_inversores'   => array(
			'type'  => 'boolean',
			'group' => __( 'Páginas de servicio y de sector', 'laborde-core' ),
			'label' => __( 'Mostrar en «Inversores · Capital Markets»', 'laborde-core' ),
		),
		'laborde_srv_retail'       => array(
			'type'  => 'boolean',
			'group' => __( 'Páginas de servicio y de sector', 'laborde-core' ),
			'label' => __( 'Mostrar en «Retail & High Street»', 'laborde-core' ),
		),
	);
}

/**
 * Meta fields of an insight, as shown in its "Datos del insight" panel.
 */
function laborde_core_insight_fields() {
	return array(
		'laborde_cta_label' => array(
			'type'  => 'string',
			'label' => __( 'Texto del botón (vacío = "Leer más")', 'laborde-core' ),
		),
		'laborde_file'      => array(
			'type'  => 'string',
			'label' => __( 'PDF descargable (URL, opcional)', 'laborde-core' ),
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
			// editor: the case text and photo gallery of the ficha (see includes/caso-ficha.php).
			'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes', 'custom-fields', 'revisions' ),
			'template'      => laborde_core_caso_template(),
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
		if ( 'url' === ( $field['format'] ?? '' ) ) {
			$sanitize = 'esc_url_raw';
		} elseif ( 'integer' === $field['type'] ) {
			$sanitize = 'absint';
		} elseif ( 'number' === $field['type'] ) {
			$sanitize = static function ( $value ) {
				return is_numeric( $value ) ? max( 0, (float) $value ) : 0;
			};
		} elseif ( 'boolean' === $field['type'] ) {
			$sanitize = 'rest_sanitize_boolean';
		}
		register_post_meta(
			'caso',
			$key,
			array(
				'type'              => $field['type'],
				'single'            => true,
				'default'           => 'string' === $field['type'] ? '' : ( 'boolean' === $field['type'] ? false : 0 ), // 0 = not set.
				'show_in_rest'      => true,
				'sanitize_callback' => $sanitize,
				'auth_callback'     => static function ( $allowed, $meta_key, $post_id ) {
					return current_user_can( 'edit_post', $post_id );
				},
			)
		);
	}

	// Insights: the blog.
	register_post_type(
		'insight',
		array(
			'labels'        => array(
				'name'               => __( 'Insights', 'laborde-core' ),
				'singular_name'      => __( 'Insight', 'laborde-core' ),
				'menu_name'          => __( 'Insights', 'laborde-core' ),
				'add_new'            => __( 'Añadir insight', 'laborde-core' ),
				'add_new_item'       => __( 'Añadir insight', 'laborde-core' ),
				'edit_item'          => __( 'Editar insight', 'laborde-core' ),
				'new_item'           => __( 'Nuevo insight', 'laborde-core' ),
				'view_item'          => __( 'Ver insight', 'laborde-core' ),
				'search_items'       => __( 'Buscar insights', 'laborde-core' ),
				'not_found'          => __( 'No hay insights', 'laborde-core' ),
				'not_found_in_trash' => __( 'No hay insights en la papelera', 'laborde-core' ),
				'all_items'          => __( 'Todos los insights', 'laborde-core' ),
			),
			'public'        => true,
			'show_in_rest'  => true,
			'has_archive'   => 'insights',
			'rewrite'       => array(
				'slug'       => 'insights',
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-media-document',
			'menu_position' => 21,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'author', 'revisions', 'custom-fields' ),
		)
	);

	register_taxonomy(
		'laborde_insight_tipo',
		array( 'insight' ),
		array(
			'labels'            => array(
				'name'          => __( 'Tipos de insight', 'laborde-core' ),
				'singular_name' => __( 'Tipo de insight', 'laborde-core' ),
				'menu_name'     => __( 'Tipos', 'laborde-core' ),
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			// Own base, so it can't clash with single insights at /insights/<slug>/.
			'rewrite'           => array(
				'slug'       => 'tipo-insight',
				'with_front' => false,
			),
		)
	);

	foreach ( laborde_core_insight_fields() as $key => $field ) {
		register_post_meta(
			'insight',
			$key,
			array(
				'type'              => 'string',
				'single'            => true,
				'default'           => '',
				'show_in_rest'      => true,
				'sanitize_callback' => 'laborde_file' === $key ? 'esc_url_raw' : 'sanitize_text_field',
				'auth_callback'     => static function ( $allowed, $meta_key, $post_id ) {
					return current_user_can( 'edit_post', $post_id );
				},
			)
		);
	}
}
add_action( 'init', 'laborde_core_register_content' );

/**
 * Names of an insight's types, e.g. "Informe".
 */
function laborde_core_insight_tipo( $post_id ) {
	$terms = get_the_terms( $post_id, 'laborde_insight_tipo' );
	return ( $terms && ! is_wp_error( $terms ) ) ? implode( ' · ', wp_list_pluck( $terms, 'name' ) ) : '';
}

/**
 * Button text of an insight: its CTA field, or "Leer más".
 */
function laborde_core_insight_cta( $post_id ) {
	$label = trim( (string) get_post_meta( $post_id, 'laborde_cta_label', true ) );
	return '' !== $label ? $label : __( 'Leer más', 'laborde-core' );
}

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
	register_block_bindings_source(
		'laborde/caso-asesoramos',
		array(
			'label'              => __( 'A quién asesoramos (tarjeta del caso)', 'laborde-core' ),
			'uses_context'       => array( 'postId', 'postType' ),
			'get_value_callback' => static function ( $source_args, $block_instance ) {
				$post_id = $block_instance->context['postId'] ?? get_the_ID();
				return $post_id ? esc_html( laborde_core_caso_asesoramos( $post_id ) ) : '';
			},
		)
	);
}

/**
 * The "Asesoramos a…" line of a caso card, from the "Asesoramos a" field of the ficha
 * ("Todas las partes", "Comprador", "Propiedad y comprador"…). Empty field = no line.
 *
 * @param int $post_id Caso ID.
 * @return string
 */
function laborde_core_caso_asesoramos( $post_id ) {
	$value = trim( (string) get_post_meta( $post_id, 'laborde_asesoramos', true ) );
	if ( '' === $value ) {
		return '';
	}
	$parts = array(
		'todas las partes'      => __( 'todas las partes', 'laborde-core' ),
		'las dos partes'        => __( 'las dos partes', 'laborde-core' ),
		'comprador'             => __( 'la parte compradora', 'laborde-core' ),
		'vendedor'              => __( 'la parte vendedora', 'laborde-core' ),
		'propiedad'             => __( 'la propiedad', 'laborde-core' ),
		'propietario'           => __( 'la propiedad', 'laborde-core' ),
		'inquilino'             => __( 'la marca', 'laborde-core' ),
		'marca'                 => __( 'la marca', 'laborde-core' ),
		'propiedad y comprador' => __( 'la propiedad y al comprador', 'laborde-core' ),
	);
	$key = mb_strtolower( $value );
	/* translators: %s: who Laborde Marcet advised, e.g. "la parte compradora". */
	return sprintf( __( 'Asesoramos a %s', 'laborde-core' ), $parts[ $key ] ?? mb_strtolower( $value ) );
}
add_action( 'init', 'laborde_core_register_bindings' );

/**
 * Insight bindings:
 * - laborde/insight-tipo: the type ("Informe"); args.prefix gives e.g. "Insights · Informe".
 * - laborde/insight-cta: on a core/button, "text" = CTA label (or "Leer más"), "url" = permalink.
 */
function laborde_core_register_insight_bindings() {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}
	register_block_bindings_source(
		'laborde/insight-tipo',
		array(
			'label'              => __( 'Tipo de insight', 'laborde-core' ),
			'uses_context'       => array( 'postId', 'postType' ),
			'get_value_callback' => static function ( $source_args, $block_instance ) {
				$post_id = $block_instance->context['postId'] ?? get_the_ID();
				$tipo    = $post_id ? laborde_core_insight_tipo( $post_id ) : '';
				$prefix  = isset( $source_args['prefix'] ) ? (string) $source_args['prefix'] : '';
				if ( '' !== $prefix && '' !== $tipo ) {
					$value = $prefix . ' · ' . $tipo;
				} else {
					$value = '' !== $tipo ? $tipo : $prefix;
				}
				return esc_html( $value );
			},
		)
	);
	register_block_bindings_source(
		'laborde/insight-cta',
		array(
			'label'              => __( 'Botón del insight', 'laborde-core' ),
			'uses_context'       => array( 'postId', 'postType' ),
			'get_value_callback' => static function ( $source_args, $block_instance, $attribute_name ) {
				$post_id = $block_instance->context['postId'] ?? get_the_ID();
				if ( ! $post_id ) {
					return null;
				}
				if ( 'url' === $attribute_name ) {
					return esc_url( get_permalink( $post_id ) );
				}
				return esc_html( laborde_core_insight_cta( $post_id ) );
			},
		)
	);
}
add_action( 'init', 'laborde_core_register_insight_bindings' );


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
	$panels = array(
		'caso'    => array( __( 'Datos del caso', 'laborde-core' ), laborde_core_caso_fields() ),
		'insight' => array( __( 'Datos del insight', 'laborde-core' ), laborde_core_insight_fields() ),
		'persona' => array( __( 'Datos de la persona', 'laborde-core' ), laborde_core_persona_fields() ),
	);
	if ( ! $screen || ! isset( $panels[ $screen->post_type ] ) ) {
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
			'postType' => $screen->post_type,
			'title'    => $panels[ $screen->post_type ][0],
			'fields'   => $panels[ $screen->post_type ][1],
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

/**
 * Casos lists (archive and sector / operación / zona pages) follow the editors' "Order"
 * field, like the home carousel, instead of the publish date.
 */
function laborde_core_casos_order( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_post_type_archive( 'caso' ) || $query->is_tax( array( 'laborde_sector', 'laborde_operacion', 'laborde_zona' ) ) ) {
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
	}
}
add_action( 'pre_get_posts', 'laborde_core_casos_order' );

/**
 * Query Loops of casos whose query carries "labordeDestacados": true (the «Laborde Marcet»
 * page's "Operaciones seleccionadas") list only the casos ticked "Destacar…", by "Order".
 */
function laborde_core_casos_destacados( $query, $block ) {
	if ( empty( $block->context['query']['labordeDestacados'] ) ) {
		return $query;
	}
	$query['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
		array(
			'key'   => 'laborde_destacado',
			'value' => '1',
		),
	);
	$query['orderby']    = array(
		'menu_order' => 'ASC',
		'date'       => 'DESC',
	);
	return $query;
}
add_filter( 'query_loop_block_query_vars', 'laborde_core_casos_destacados', 10, 2 );

/**
 * Query Loops of casos whose query carries "labordeServicio": "propietarios" | "marcas" |
 * "inversores" | "retail" (the service and sector pages' "Operaciones") list only the casos ticked "Mostrar en …"
 * for that page, by "Order".
 */
function laborde_core_casos_servicio( $query, $block ) {
	$srv = $block->context['query']['labordeServicio'] ?? '';
	if ( ! in_array( $srv, array( 'propietarios', 'marcas', 'inversores', 'retail' ), true ) ) {
		return $query;
	}
	$query['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
		array(
			'key'   => 'laborde_srv_' . $srv,
			'value' => '1',
		),
	);
	$query['orderby']    = array(
		'menu_order' => 'ASC',
		'date'       => 'DESC',
	);
	return $query;
}
add_filter( 'query_loop_block_query_vars', 'laborde_core_casos_servicio', 10, 2 );
