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
 * Menus (Appearance → Menus): locations, the laborde/menu block that draws the header
 * navigation, the megamenu panels and the footer link columns from them.
 */
require_once __DIR__ . '/inc/menus.php';
