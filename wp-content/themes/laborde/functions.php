<?php
/**
 * Laborde Marcet theme functions.
 *
 * @package laborde
 */

defined( 'ABSPATH' ) || exit;

/**
 * Front-end and editor stylesheet for theme-level styles that theme.json can't express.
 */
function laborde_setup() {
	add_editor_style( array( 'assets/css/theme.css', 'assets/css/responsive.css', 'assets/css/editor.css' ) );
}
add_action( 'after_setup_theme', 'laborde_setup' );

function laborde_enqueue_assets() {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'laborde-theme', get_theme_file_uri( 'assets/css/theme.css' ), array(), $version );
	// Tablet and mobile (below 1200px); desktop is theme.css alone.
	wp_enqueue_style( 'laborde-responsive', get_theme_file_uri( 'assets/css/responsive.css' ), array( 'laborde-theme' ), $version );

	// Registered here, enqueued only when a section that needs them is rendered (see below).
	$args = array(
		'in_footer' => true,
		'strategy'  => 'defer',
	);
	wp_register_script( 'laborde-figures', get_theme_file_uri( 'assets/js/figures.js' ), array(), $version, $args );
	wp_register_script( 'laborde-track', get_theme_file_uri( 'assets/js/track.js' ), array(), $version, $args );

	// The header (with the megamenu) is on every page.
	wp_enqueue_script( 'laborde-megamenu', get_theme_file_uri( 'assets/js/megamenu.js' ), array(), $version, $args );
	wp_enqueue_script( 'laborde-mobile-menu', get_theme_file_uri( 'assets/js/mobile-menu.js' ), array(), $version, $args );
}
add_action( 'wp_enqueue_scripts', 'laborde_enqueue_assets' );

/**
 * Load a section's script only where that section is on the page (any page, not just the
 * home page): key figures count-up, casos carousel and the brand marquee.
 */
function laborde_enqueue_section_scripts( $block_content, $block ) {
	$class = ' ' . ( $block['attrs']['className'] ?? '' ) . ' ';
	if ( false !== strpos( $class, ' lm-figures ' ) ) {
		wp_enqueue_script( 'laborde-figures' );
	}
	if ( false !== strpos( $class, ' lm-casos ' ) || false !== strpos( $class, ' lm-marcas ' ) ) {
		wp_enqueue_script( 'laborde-track' );
	}
	return $block_content;
}
add_filter( 'render_block', 'laborde_enqueue_section_scripts', 10, 2 );

/**
 * Pattern category for the theme's own section patterns.
 */
function laborde_register_pattern_category() {
	register_block_pattern_category( 'laborde', array( 'label' => __( 'Laborde Marcet', 'laborde' ) ) );
}
add_action( 'init', 'laborde_register_pattern_category' );

/**
 * Block styles used by the design.
 */
function laborde_register_block_styles() {
	register_block_style(
		'core/button',
		array(
			'name'  => 'lm-pill-dark',
			'label' => __( 'Small dark', 'laborde' ),
		)
	);
	register_block_style(
		'core/button',
		array(
			'name'  => 'lm-outline-light',
			'label' => __( 'Outline on dark', 'laborde' ),
		)
	);
	register_block_style(
		'core/button',
		array(
			'name'  => 'lm-outline',
			'label' => __( 'Outline', 'laborde' ),
		)
	);
}
add_action( 'init', 'laborde_register_block_styles' );

/**
 * Case address: keep the plain hyphen from the Figma ("Passeig de Gràcia 73 - Barcelona").
 * The template HTML goes through wptexturize, which turns " - " into an en dash; writing the
 * hyphen as an entity keeps it a hyphen. Only touches the caso address paragraph.
 */
function laborde_caso_address_hyphen( $block_content, $block ) {
	if ( 'core/paragraph' !== ( $block['blockName'] ?? '' ) || false === strpos( $block['attrs']['className'] ?? '', 'lm-caso__direccion' ) ) {
		return $block_content;
	}
	return str_replace( ' - ', ' &#45; ', $block_content );
}
add_filter( 'render_block', 'laborde_caso_address_hyphen', 10, 2 );

/**
 * Shared section heading (orange bar + label + H2 + optional right-aligned link), as block markup.
 * Every homepage section uses this, so the heading is built and styled in one place.
 *
 * @param string $label     Small uppercase label, e.g. "Casos de éxito".
 * @param string $title     H2 text.
 * @param string $more_text Optional link text, e.g. "Ver todas las operaciones →".
 * @param string $more_url  Optional link URL.
 * @return string Block markup.
 */
function laborde_section_head( $label, $title, $more_text = '', $more_url = '' ) {
	$out  = '<!-- wp:group {"className":"lm-section-head","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->' . "\n";
	$out .= '<div class="wp-block-group lm-section-head">' . "\n";
	$out .= '<!-- wp:group {"className":"lm-section-head__titles","layout":{"type":"flex","orientation":"vertical"}} -->' . "\n";
	$out .= '<div class="wp-block-group lm-section-head__titles">' . "\n";
	$out .= '<!-- wp:paragraph {"className":"lm-eyebrow"} -->' . "\n" . '<p class="lm-eyebrow">' . esc_html( $label ) . '</p>' . "\n" . '<!-- /wp:paragraph -->' . "\n";
	$out .= '<!-- wp:heading {"className":"lm-section-head__title"} -->' . "\n" . '<h2 class="wp-block-heading lm-section-head__title">' . esc_html( $title ) . '</h2>' . "\n" . '<!-- /wp:heading -->' . "\n";
	$out .= '</div>' . "\n" . '<!-- /wp:group -->' . "\n";
	if ( '' !== $more_text ) {
		$out .= '<!-- wp:paragraph {"className":"lm-section-head__more"} -->' . "\n" . '<p class="lm-section-head__more"><a href="' . esc_url( $more_url ) . '">' . esc_html( $more_text ) . '</a></p>' . "\n" . '<!-- /wp:paragraph -->' . "\n";
	}
	$out .= '</div>' . "\n" . '<!-- /wp:group -->' . "\n";
	return $out;
}

/**
 * Section headings collapse when emptied in the editor: an empty label, H2 or link renders
 * nothing (so it takes no space), and if the whole heading ends up empty it disappears,
 * orange bar included, and the content moves up to the section's top padding (theme.css).
 */
function laborde_drop_empty_heading_parts( $block_content, $block ) {
	$class = ' ' . ( $block['attrs']['className'] ?? '' ) . ' ';
	$parts = array( ' lm-eyebrow ', ' lm-section-head__title ', ' lm-section-head__more ', ' lm-section-head__titles ', ' lm-section-head ' );
	foreach ( $parts as $part ) {
		if ( false !== strpos( $class, $part ) ) {
			return '' === trim( html_entity_decode( wp_strip_all_tags( $block_content ) ), " \t\n\r\0\x0B\xC2\xA0" ) ? '' : $block_content;
		}
	}
	return $block_content;
}
add_filter( 'render_block', 'laborde_drop_empty_heading_parts', 10, 2 );

/**
 * Megamenu panels (desktop) for the header: Laborde Marcet, Sectores, Servicios.
 * Native blocks, so editors change texts, links and images in the Site Editor (header part).
 * Each row carries its own image block (hidden on the page, shown in the editor); megamenu.js
 * stacks those images in the right column and crossfades them on row hover.
 *
 * @return string Block markup for the three panels.
 */
function laborde_mega_panels() {
	$ids = array();
	foreach ( get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 50,
			'meta_key'       => 'laborde_menu_photo', // phpcs:ignore WordPress.DB.SlowDBQuery
			'fields'         => 'ids',
		)
	) as $id ) {
		$ids[ get_post_meta( $id, 'laborde_menu_photo', true ) ] = (int) $id;
	}

	$image = static function ( $slug, $class ) use ( $ids ) {
		$id  = $ids[ $slug ] ?? 0;
		$src = $id ? wp_get_attachment_image_url( $id, 'full' ) : '';
		return '<!-- wp:image {"id":' . $id . ',"sizeSlug":"full","linkDestination":"none","className":"' . $class . '"} -->' . "\n"
			. '<figure class="wp-block-image size-full ' . $class . '"><img src="' . esc_url( $src ) . '" alt="" class="wp-image-' . $id . '"/></figure>' . "\n"
			. '<!-- /wp:image -->' . "\n";
	};

	$icon = static function ( $file, $w ) {
		$w = $w . 'px';
		return '<!-- wp:image {"width":"' . $w . '","height":"26px","sizeSlug":"full","linkDestination":"none","className":"lm-mega__row-icon"} -->' . "\n"
			. '<figure class="wp-block-image size-full is-resized lm-mega__row-icon"><img src="' . esc_url( get_theme_file_uri( 'assets/images/sectores/' . $file ) ) . '" alt="" style="width:' . $w . ';height:26px"/></figure>' . "\n"
			. '<!-- /wp:image -->' . "\n";
	};

	$sector = static function ( $slug ) {
		$link = get_term_link( $slug, 'laborde_sector' );
		return is_wp_error( $link ) ? home_url( '/sector/' . $slug . '/' ) : $link;
	};

	$panels = array(
		'laborde'   => array(
			'title'    => __( 'Laborde Marcet', 'laborde' ),
			'subtitle' => __( 'Consultoría inmobiliaria independiente en Barcelona desde 2009.', 'laborde' ),
			'default'  => 'lab-default',
			'rows'     => array(
				array( __( 'Historia', 'laborde' ), __( 'Trayectoria desde 2009', 'laborde' ), home_url( '/historia/' ), 'lab-historia', null ),
				array( __( 'Equipo', 'laborde' ), __( 'Responsables por sector e idiomas', 'laborde' ), home_url( '/equipo/' ), 'lab-equipo', null ),
				array( __( 'La Casa del Alcalde', 'laborde' ), __( 'Nuestra oficina en Pl. Catalunya 8', 'laborde' ), home_url( '/la-casa-del-alcalde/' ), 'lab-casa', null ),
				array( __( 'Sala de prensa', 'laborde' ), __( 'Noticias y apariciones en medios', 'laborde' ), home_url( '/sala-de-prensa/' ), 'lab-prensa', null ),
			),
		),
		'sectores'  => array(
			'title'    => __( 'Sectores', 'laborde' ),
			'subtitle' => __( 'Explora nuestra experiencia por tipo de activo', 'laborde' ),
			'default'  => 'sec-default',
			'rows'     => array(
				array( __( 'Retail', 'laborde' ), __( 'High Street y Urban Retail', 'laborde' ), $sector( 'retail' ), 'sec-retail', array( 'ic-retail-orange.svg', 28.4 ) ),
				array( __( 'Oficinas', 'laborde' ), __( 'En rentabilidad y para usuario que compra', 'laborde' ), $sector( 'oficinas' ), 'sec-oficinas', array( 'ic-oficinas-orange.svg', 29.1 ) ),
				array( __( 'Hoteles', 'laborde' ), __( 'Operaciones hoteleras', 'laborde' ), $sector( 'hoteles' ), 'sec-hoteles', array( 'ic-hoteles-orange.svg', 25.2 ) ),
				array( __( 'Logístico e industrial', 'laborde' ), __( 'Naves, naves vacías y suelo', 'laborde' ), $sector( 'logistica' ), 'sec-logistico', array( 'ic-logistico-orange.svg', 24.8 ) ),
				array( __( 'Living', 'laborde' ), __( 'Residencial, residencias de estudiantes y sénior', 'laborde' ), $sector( 'living' ), 'sec-living', array( 'ic-living-orange.svg', 32.2 ) ),
			),
		),
		'servicios' => array(
			'title'    => __( 'Servicios', 'laborde' ),
			'subtitle' => __( 'Encuentra el servicio que encaja con tu próxima operación', 'laborde' ),
			'default'  => null,
			'rows'     => array(
				array( __( 'Propietarios', 'laborde' ), __( 'Vender, alquilar o reposicionar un activo', 'laborde' ), home_url( '/propietarios/' ), null, null ),
				array( __( 'Inversores · Capital Markets', 'laborde' ), __( 'Compra y venta de activos en rentabilidad', 'laborde' ), home_url( '/inversores/' ), null, null ),
				array( __( 'Marcas y operadores', 'laborde' ), __( 'Búsqueda de locales y expansión', 'laborde' ), home_url( '/marcas-y-operadores/' ), null, null ),
			),
		),
	);

	$out = '';
	foreach ( $panels as $key => $p ) {
		$out .= '<!-- wp:group {"anchor":"lm-mega-' . $key . '","className":"lm-mega lm-mega--' . $key . '","layout":{"type":"default"}} -->' . "\n";
		$out .= '<div id="lm-mega-' . $key . '" class="wp-block-group lm-mega lm-mega--' . $key . '">' . "\n";
		$out .= '<!-- wp:group {"className":"lm-mega__inner","layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group lm-mega__inner">' . "\n";

		// Left: title + subtitle.
		$out .= '<!-- wp:group {"className":"lm-mega__intro","layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group lm-mega__intro">' . "\n";
		$out .= '<!-- wp:paragraph {"className":"lm-mega__title"} -->' . "\n" . '<p class="lm-mega__title">' . esc_html( $p['title'] ) . '</p>' . "\n" . '<!-- /wp:paragraph -->' . "\n";
		$out .= '<!-- wp:paragraph {"className":"lm-mega__subtitle"} -->' . "\n" . '<p class="lm-mega__subtitle">' . esc_html( $p['subtitle'] ) . '</p>' . "\n" . '<!-- /wp:paragraph -->' . "\n";
		$out .= '</div>' . "\n" . '<!-- /wp:group -->' . "\n";

		// Middle: rows.
		$out .= '<!-- wp:group {"className":"lm-mega__list","layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group lm-mega__list">' . "\n";
		foreach ( $p['rows'] as $row ) {
			$out .= '<!-- wp:group {"className":"lm-mega__row","layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group lm-mega__row">' . "\n";
			$out .= '<!-- wp:paragraph {"className":"lm-mega__row-title"} -->' . "\n" . '<p class="lm-mega__row-title"><a href="' . esc_url( $row[2] ) . '">' . esc_html( $row[0] ) . '</a></p>' . "\n" . '<!-- /wp:paragraph -->' . "\n";
			$out .= '<!-- wp:paragraph {"className":"lm-mega__row-text"} -->' . "\n" . '<p class="lm-mega__row-text">' . esc_html( $row[1] ) . '</p>' . "\n" . '<!-- /wp:paragraph -->' . "\n";
			if ( $row[4] ) {
				$out .= $icon( $row[4][0], $row[4][1] );
			}
			if ( $row[3] ) {
				$out .= $image( $row[3], 'lm-mega__row-img' );
			}
			$out .= '</div>' . "\n" . '<!-- /wp:group -->' . "\n";
		}
		$out .= '</div>' . "\n" . '<!-- /wp:group -->' . "\n";

		// Right: default image, or the Servicios card.
		if ( $p['default'] ) {
			$out .= $image( $p['default'], 'lm-mega__media' );
		} else {
			$out .= '<!-- wp:group {"className":"lm-mega__card","layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group lm-mega__card">' . "\n";
			$out .= $image( 'serv-photo', 'lm-mega__card-img' );
			$out .= '<!-- wp:group {"className":"lm-mega__card-body","layout":{"type":"default"}} -->' . "\n" . '<div class="wp-block-group lm-mega__card-body">' . "\n";
			$out .= '<!-- wp:paragraph {"className":"lm-mega__card-title"} -->' . "\n" . '<p class="lm-mega__card-title">' . esc_html__( 'Hablemos de tus activos', 'laborde' ) . '</p>' . "\n" . '<!-- /wp:paragraph -->' . "\n";
			$out .= '<!-- wp:paragraph {"className":"lm-mega__card-text"} -->' . "\n" . '<p class="lm-mega__card-text">' . esc_html__( 'Comparte tu objetivo con el equipo de forma confidencial', 'laborde' ) . '</p>' . "\n" . '<!-- /wp:paragraph -->' . "\n";
			$out .= '<!-- wp:buttons {"className":"lm-mega__card-buttons"} -->' . "\n" . '<div class="wp-block-buttons lm-mega__card-buttons">' . "\n";
			$out .= '<!-- wp:button {"className":"lm-btn lm-btn--orange"} -->' . "\n" . '<div class="wp-block-button lm-btn lm-btn--orange"><a class="wp-block-button__link wp-element-button" href="' . esc_url( home_url( '/#hablemos' ) ) . '">' . esc_html__( 'Contactar como propietario', 'laborde' ) . '</a></div>' . "\n" . '<!-- /wp:button -->' . "\n";
			$out .= '</div>' . "\n" . '<!-- /wp:buttons -->' . "\n";
			$out .= '</div>' . "\n" . '<!-- /wp:group -->' . "\n";
			$out .= '</div>' . "\n" . '<!-- /wp:group -->' . "\n";
		}

		$out .= '</div>' . "\n" . '<!-- /wp:group -->' . "\n"; // inner
		$out .= '</div>' . "\n" . '<!-- /wp:group -->' . "\n"; // panel
	}
	return $out;
}
