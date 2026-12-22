<?php
/**
 * Ficha de caso de éxito (single caso): the data behind its blocks.
 *
 * The page itself is the theme's single-caso template (pattern laborde/single-caso), built from
 * core blocks. This file gives those blocks their content:
 * - Block Bindings source "laborde/caso" (args.key): H1, entradilla, the six cifras in their fixed
 *   order, the press mention, the contact buttons that depend on the sector and the heading of
 *   the related casos.
 * - Query Loops whose query carries "labordeRelacionados": true list other casos of the same
 *   sector (its top-level sector, sub-sectors included), never the current one.
 * - Sector fields (Casos de éxito → Sectores): the text of the ficha's main button and the name of
 *   the sector's service, with defaults for the current sectors.
 * - The browser title uses the ficha's H1.
 *
 * Optional blocks hide themselves when they have nothing to show (theme: inc/caso.php).
 *
 * @package laborde-core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Starting content of a new caso: one paragraph for the case text. Editors add the
 * "Texto largo" or "Galería" patterns from the inserter, or leave it empty (no text block).
 */
function laborde_core_caso_template() {
	return array(
		array(
			'core/paragraph',
			array(
				'placeholder' => __( 'Texto del caso (opcional): uno o dos párrafos. Para El reto · Cómo lo planteamos · El resultado, inserta el patrón «Caso · Texto largo». Vacío = no sale.', 'laborde-core' ),
			),
		),
	);
}

/**
 * Formats a numeric surface (m²) the Spanish way: 2500 -> "2.500 m²".
 */
function laborde_core_format_superficie( $m2 ) {
	$m2 = (int) $m2;
	return $m2 > 0 ? number_format( $m2, 0, ',', '.' ) . ' m²' : '';
}

/**
 * Formats a numeric amount: 12500000 -> "12,5 M€", 850000 -> "850.000 €".
 */
function laborde_core_format_importe( $eur ) {
	$eur = (float) $eur;
	if ( $eur <= 0 ) {
		return '';
	}
	if ( $eur >= 1000000 ) {
		$m = round( $eur / 1000000, 1 );
		return number_format( $m, floor( $m ) === $m ? 0 : 1, ',', '.' ) . ' M€';
	}
	return number_format( $eur, 0, ',', '.' ) . ' €';
}

/**
 * The ficha's figures, in the fixed order Ubicación · Superficie · Importe · Unidades · Año ·
 * Asesoramos a. Empty values stay empty (their cell is not shown).
 * Ubicación falls back to the card address ("Calle París - Barcelona" -> "Calle París, Barcelona"),
 * Superficie and Importe to the numeric filter fields.
 *
 * @param int $post_id Caso ID.
 * @return array<string,string> key => value.
 */
function laborde_core_caso_cifras( $post_id ) {
	$meta = static function ( $key ) use ( $post_id ) {
		return trim( (string) get_post_meta( $post_id, $key, true ) );
	};

	$ubicacion = $meta( 'laborde_ubicacion' );
	if ( '' === $ubicacion ) {
		$ubicacion = str_replace( ' - ', ', ', $meta( 'laborde_direccion' ) );
	}
	$superficie = $meta( 'laborde_superficie_txt' );
	if ( '' === $superficie ) {
		$superficie = laborde_core_format_superficie( get_post_meta( $post_id, 'laborde_superficie', true ) );
	}
	$importe = $meta( 'laborde_importe_txt' );
	if ( '' === $importe ) {
		$importe = laborde_core_format_importe( get_post_meta( $post_id, 'laborde_importe', true ) );
	}

	return array(
		'ubicacion'  => $ubicacion,
		'superficie' => $superficie,
		'importe'    => $importe,
		'unidades'   => $meta( 'laborde_unidades' ),
		'ano'        => $meta( 'laborde_ano' ),
		'asesoramos' => $meta( 'laborde_asesoramos' ),
	);
}

/**
 * The caso's sector (its first one) and that sector's top-level ancestor.
 *
 * @param int $post_id Caso ID.
 * @return array{0:?WP_Term,1:?WP_Term} [sector, top-level sector].
 */
function laborde_core_caso_sector( $post_id ) {
	$terms = get_the_terms( $post_id, 'laborde_sector' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return array( null, null );
	}
	$sector = $terms[0];
	$top    = $sector;
	while ( $top->parent ) {
		$parent = get_term( $top->parent, 'laborde_sector' );
		if ( ! $parent || is_wp_error( $parent ) ) {
			break;
		}
		$top = $parent;
	}
	return array( $sector, $top );
}

/**
 * Sector fields: the ficha's main button and the service name, with defaults by slug.
 */
function laborde_core_sector_fields() {
	return array(
		'laborde_cta_label' => __( 'Botón principal en la ficha de caso (p. ej. «Vender un edificio de oficinas»)', 'laborde-core' ),
		'laborde_servicio'  => __( 'Nombre del servicio (en «Ver nuestro servicio de …»)', 'laborde-core' ),
	);
}

function laborde_core_sector_defaults() {
	return array(
		'retail'    => array( 'Alquilar o vender mi local', 'Retail' ),
		'oficinas'  => array( 'Vender un edificio de oficinas', 'Oficinas' ),
		'living'    => array( 'Vender mi edificio', 'Living' ),
		'hoteles'   => array( 'Vender mi hotel', 'Hoteles' ),
		'logistica' => array( 'Vender o alquilar mi nave', 'Logístico e industrial' ),
		'suelo'     => array( 'Hablar sobre mi parcela', '' ),
	);
}

/**
 * A sector field: the term's own value, else the default for its slug, else (for the service
 * name) its parent's, else the term name.
 *
 * @param WP_Term|null $term Sector.
 * @param string       $key  laborde_cta_label | laborde_servicio.
 * @return string
 */
function laborde_core_sector_value( $term, $key ) {
	if ( ! $term ) {
		return 'laborde_cta_label' === $key ? __( 'Vender o alquilar mi activo', 'laborde-core' ) : '';
	}
	$value = trim( (string) get_term_meta( $term->term_id, $key, true ) );
	if ( '' !== $value ) {
		return $value;
	}
	$defaults = laborde_core_sector_defaults();
	$value    = $defaults[ $term->slug ][ 'laborde_cta_label' === $key ? 0 : 1 ] ?? '';
	if ( '' !== $value ) {
		return $value;
	}
	if ( $term->parent ) {
		return laborde_core_sector_value( get_term( $term->parent, 'laborde_sector' ), $key );
	}
	return 'laborde_cta_label' === $key ? __( 'Vender o alquilar mi activo', 'laborde-core' ) : $term->name;
}

/**
 * Contact page URL for a ficha button (the contact page reads motivo / sector / origen).
 *
 * @param string       $motivo vender | invertir.
 * @param WP_Term|null $sector Top-level sector.
 * @param int          $post_id Caso the visitor came from.
 */
function laborde_core_contact_url( $motivo, $sector, $post_id ) {
	$args = array( 'motivo' => $motivo );
	if ( $sector ) {
		$args['sector'] = $sector->slug;
	}
	$args['origen'] = get_post_field( 'post_name', $post_id );
	return add_query_arg( $args, home_url( '/contacto/' ) );
}

/**
 * Value of one ficha binding.
 *
 * @param int    $post_id   Caso ID.
 * @param string $key       args.key.
 * @param string $attribute Bound attribute (content, text, url).
 * @return string|null Raw (unescaped) value; null = leave the block as it is.
 */
function laborde_core_caso_value( $post_id, $key, $attribute ) {
	$cifras = laborde_core_caso_cifras( $post_id );
	if ( isset( $cifras[ $key ] ) ) {
		return $cifras[ $key ];
	}

	list( $sector, $top ) = laborde_core_caso_sector( $post_id );

	switch ( $key ) {
		case 'titular':
			$h1 = trim( (string) get_post_meta( $post_id, 'laborde_titular', true ) );
			return '' !== $h1 ? $h1 : get_the_title( $post_id );

		case 'entradilla':
			return trim( (string) get_post_field( 'post_excerpt', $post_id ) );

		case 'apertura':
			// Retail cards: the opening year ("Apertura en 2025"), from the Año field.
			/* translators: %s: year. */
			return '' !== $cifras['ano'] ? sprintf( __( 'Apertura en %s', 'laborde-core' ), $cifras['ano'] ) : '';

		case 'prensa-meta':
			$parts = array_filter(
				array(
					__( 'En prensa', 'laborde-core' ),
					trim( (string) get_post_meta( $post_id, 'laborde_prensa_medio', true ) ),
					trim( (string) get_post_meta( $post_id, 'laborde_prensa_fecha', true ) ),
				)
			);
			return implode( ' · ', $parts );

		case 'prensa-titular':
			return trim( (string) get_post_meta( $post_id, 'laborde_prensa_titular', true ) );

		case 'prensa-url':
			return trim( (string) get_post_meta( $post_id, 'laborde_prensa_url', true ) );

		case 'cta-vender':
			return 'url' === $attribute ? laborde_core_contact_url( 'vender', $top, $post_id ) : laborde_core_sector_value( $sector, 'laborde_cta_label' );

		case 'cta-invertir':
			return 'url' === $attribute ? laborde_core_contact_url( 'invertir', $top, $post_id ) : __( 'Comparte tus criterios de inversión', 'laborde-core' );

		case 'cta-sector':
			if ( ! $top ) {
				return '';
			}
			if ( 'url' === $attribute ) {
				$link = get_term_link( $top );
				return is_wp_error( $link ) ? '' : $link;
			}
			/* translators: %s: service name, e.g. "Oficinas". */
			return sprintf( __( 'Ver nuestro servicio de %s →', 'laborde-core' ), laborde_core_sector_value( $top, 'laborde_servicio' ) );

		case 'relacionados':
			/* translators: %s: sector name in lower case, e.g. "oficinas". */
			return $top ? sprintf( __( 'Otras operaciones de %s', 'laborde-core' ), mb_strtolower( $top->name ) ) : __( 'Otras operaciones', 'laborde-core' );
	}
	return null;
}

/**
 * Block Bindings source "laborde/caso".
 */
function laborde_core_register_ficha_bindings() {
	if ( ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}
	register_block_bindings_source(
		'laborde/caso',
		array(
			'label'              => __( 'Ficha del caso', 'laborde-core' ),
			'uses_context'       => array( 'postId', 'postType' ),
			'get_value_callback' => static function ( $source_args, $block_instance, $attribute_name ) {
				$post_id = $block_instance->context['postId'] ?? get_the_ID();
				if ( ! $post_id || 'caso' !== get_post_type( $post_id ) || empty( $source_args['key'] ) ) {
					return null;
				}
				$value = laborde_core_caso_value( $post_id, (string) $source_args['key'], $attribute_name );
				if ( null === $value ) {
					return null;
				}
				return 'url' === $attribute_name ? esc_url( $value ) : esc_html( $value );
			},
		)
	);
}
add_action( 'init', 'laborde_core_register_ficha_bindings' );

/**
 * Related casos: Query Loops with "labordeRelacionados": true show other casos of the current
 * caso's top-level sector (sub-sectors included), by "Order". No sector = no results.
 */
function laborde_core_casos_relacionados( $query, $block ) {
	if ( empty( $block->context['query']['labordeRelacionados'] ) ) {
		return $query;
	}
	$post_id      = get_queried_object_id();
	list( , $top ) = laborde_core_caso_sector( $post_id );

	$query['post_type']    = 'caso';
	$query['post__not_in'] = array( $post_id );
	$query['orderby']      = array(
		'menu_order' => 'ASC',
		'date'       => 'DESC',
	);
	if ( $top ) {
		$query['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'taxonomy'         => 'laborde_sector',
				'terms'            => array( $top->term_id ),
				'include_children' => true,
			),
		);
	} else {
		$query['post__in'] = array( 0 );
	}
	return $query;
}
add_filter( 'query_loop_block_query_vars', 'laborde_core_casos_relacionados', 10, 2 );

/**
 * Browser title of a ficha: its H1 ("Compra de un edificio de oficinas … | Laborde Marcet").
 */
function laborde_core_caso_document_title( $parts ) {
	if ( is_singular( 'caso' ) ) {
		$h1 = trim( (string) get_post_meta( get_queried_object_id(), 'laborde_titular', true ) );
		if ( '' !== $h1 ) {
			$parts['title'] = $h1;
		}
	}
	return $parts;
}
add_filter( 'document_title_parts', 'laborde_core_caso_document_title' );

/**
 * Sector fields: registered term meta plus inputs on the add / edit sector screens.
 */
function laborde_core_register_sector_meta() {
	foreach ( array_keys( laborde_core_sector_fields() ) as $key ) {
		register_term_meta(
			'laborde_sector',
			$key,
			array(
				'type'              => 'string',
				'single'            => true,
				'default'           => '',
				'show_in_rest'      => true,
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
	}
}
add_action( 'init', 'laborde_core_register_sector_meta' );

function laborde_core_sector_add_fields() {
	wp_nonce_field( 'laborde_sector_meta', 'laborde_sector_nonce' );
	foreach ( laborde_core_sector_fields() as $key => $label ) {
		printf(
			'<div class="form-field"><label for="%1$s">%2$s</label><input type="text" name="%1$s" id="%1$s" value=""><p>%3$s</p></div>',
			esc_attr( $key ),
			esc_html( $label ),
			esc_html__( 'Vacío = el texto por defecto del sector.', 'laborde-core' )
		);
	}
}
add_action( 'laborde_sector_add_form_fields', 'laborde_core_sector_add_fields' );

function laborde_core_sector_edit_fields( $term ) {
	wp_nonce_field( 'laborde_sector_meta', 'laborde_sector_nonce' );
	foreach ( laborde_core_sector_fields() as $key => $label ) {
		printf(
			'<tr class="form-field"><th scope="row"><label for="%1$s">%2$s</label></th><td><input type="text" name="%1$s" id="%1$s" value="%3$s" placeholder="%4$s"><p class="description">%5$s</p></td></tr>',
			esc_attr( $key ),
			esc_html( $label ),
			esc_attr( get_term_meta( $term->term_id, $key, true ) ),
			esc_attr( laborde_core_sector_value( $term, $key ) ),
			esc_html__( 'Vacío = el texto que se ve en gris.', 'laborde-core' )
		);
	}
}
add_action( 'laborde_sector_edit_form_fields', 'laborde_core_sector_edit_fields' );

function laborde_core_sector_save_fields( $term_id ) {
	if ( ! isset( $_POST['laborde_sector_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['laborde_sector_nonce'] ), 'laborde_sector_meta' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_term', $term_id ) ) {
		return;
	}
	foreach ( array_keys( laborde_core_sector_fields() ) as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_term_meta( $term_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'created_laborde_sector', 'laborde_core_sector_save_fields' );
add_action( 'edited_laborde_sector', 'laborde_core_sector_save_fields' );
