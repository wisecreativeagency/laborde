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

/**
 * Editor only: team area accordions get their "lm-area--<slug>" class in the editor as well
 * (the site adds it in PHP, see laborde_area_class()), so the editor shows the same widths.
 */
function laborde_editor_assets() {
	$slugs = array();
	$terms = get_terms(
		array(
			'taxonomy'   => 'laborde_area',
			'hide_empty' => false,
		)
	);
	if ( is_wp_error( $terms ) ) {
		return;
	}
	foreach ( $terms as $term ) {
		$slugs[ $term->term_id ] = sanitize_html_class( $term->slug );
	}
	wp_enqueue_script(
		'laborde-editor-areas',
		get_theme_file_uri( 'assets/js/editor-areas.js' ),
		array( 'wp-hooks', 'wp-compose', 'wp-element', 'wp-data', 'wp-block-editor' ),
		wp_get_theme()->get( 'Version' ),
		true
	);
	wp_add_inline_script( 'laborde-editor-areas', 'window.labordeAreaSlugs = ' . wp_json_encode( (object) $slugs ) . ';', 'before' );
}
add_action( 'enqueue_block_editor_assets', 'laborde_editor_assets' );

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
	wp_register_script( 'laborde-subnav', get_theme_file_uri( 'assets/js/subnav.js' ), array(), $version, $args );
	wp_register_script( 'laborde-galeria', get_theme_file_uri( 'assets/js/galeria.js' ), array(), $version, $args );

	// Scroll animations: tiny, on every page; the animated block types are listed in reveal.js.
	wp_enqueue_style( 'laborde-animations', get_theme_file_uri( 'assets/css/animations.css' ), array( 'laborde-theme' ), $version );
	wp_enqueue_script( 'laborde-reveal', get_theme_file_uri( 'assets/js/reveal.js' ), array(), $version, $args );

	// The header (with the megamenu) is on every page.
	wp_enqueue_script( 'laborde-megamenu', get_theme_file_uri( 'assets/js/megamenu.js' ), array(), $version, $args );
	wp_enqueue_script( 'laborde-mobile-menu', get_theme_file_uri( 'assets/js/mobile-menu.js' ), array(), $version, $args );
}
add_action( 'wp_enqueue_scripts', 'laborde_enqueue_assets' );

/**
 * Scroll animations: mark <html> before first paint so animated items start hidden
 * (no flash). Skipped for prefers-reduced-motion. If reveal.js never runs (blocked,
 * error), the class is removed after load so nothing stays hidden.
 */
function laborde_reveal_head() {
	?>
<script>(function(d){if(!window.matchMedia||matchMedia('(prefers-reduced-motion: reduce)').matches){return;}var r=d.documentElement;r.classList.add('lm-anim');addEventListener('load',function(){setTimeout(function(){if(!r.classList.contains('lm-anim-ready')){r.classList.remove('lm-anim');}},1500);});})(document);</script>
	<?php
}
add_action( 'wp_head', 'laborde_reveal_head', 1 );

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
	if ( false !== strpos( $class, ' lm-subnav ' ) ) {
		wp_enqueue_script( 'laborde-subnav' );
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

/**
 * Language switcher (WPML) in the header top bar.
 */
require_once __DIR__ . '/inc/idiomas.php';

/**
 * Ficha de caso de éxito: optional blocks, breadcrumb and the gallery carousel.
 */
require_once __DIR__ . '/inc/caso.php';
require_once __DIR__ . '/inc/contacto.php';
require_once __DIR__ . '/inc/servicios.php';
require_once __DIR__ . '/inc/sectores.php';

/**
 * A content photo from the media library, found by its meta laborde_photo (e.g. "equipo",
 * "casa-fachada"), so patterns can use real library images that editors can swap.
 *
 * @param string $key Value of the attachment's laborde_photo meta.
 * @return array{id:int,url:string,alt:string} Empty url when the photo isn't in the library yet.
 */
function laborde_photo( $key ) {
	$ids = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'meta_key'       => 'laborde_photo', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => $key, // phpcs:ignore WordPress.DB.SlowDBQuery
			'fields'         => 'ids',
		)
	);
	$id = $ids ? (int) $ids[0] : 0;
	return array(
		'id'  => $id,
		'url' => $id ? (string) wp_get_attachment_image_url( $id, 'full' ) : '',
		'alt' => $id ? (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) : '',
	);
}

/**
 * core/image block markup for a library photo (rounded 16px image card).
 *
 * @param string $key       laborde_photo key.
 * @param string $class     Extra class.
 * @return string Block markup.
 */
function laborde_image_block( $key, $class ) {
	$p     = laborde_photo( $key );
	$attrs = array(
		'id'              => $p['id'],
		'sizeSlug'        => 'full',
		'linkDestination' => 'none',
		'className'       => $class,
	);
	return '<!-- wp:image ' . wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . ' -->' . "\n"
		. '<figure class="wp-block-image size-full ' . esc_attr( $class ) . '"><img src="' . esc_url( $p['url'] ) . '" alt="' . esc_attr( $p['alt'] ) . '" class="wp-image-' . $p['id'] . '"/></figure>' . "\n"
		. '<!-- /wp:image -->' . "\n";
}

/**
 * Team cards: a person without a photo shows their initials on a stone background
 * (until the team shoot), instead of an empty space.
 */
function laborde_persona_photo_fallback( $block_content, $block, $instance ) {
	if ( '' !== trim( $block_content ) || false === strpos( $block['attrs']['className'] ?? '', 'lm-persona__foto' ) ) {
		return $block_content;
	}
	$post_id = $instance->context['postId'] ?? 0;
	if ( ! $post_id ) {
		return $block_content;
	}
	$words    = preg_split( '/\s+/', trim( get_the_title( $post_id ) ) );
	$initials = '';
	foreach ( array_slice( $words, 0, 2 ) as $word ) {
		$initials .= mb_strtoupper( mb_substr( $word, 0, 1 ) );
	}
	return '<div class="lm-persona__foto lm-persona__foto--empty" aria-hidden="true"><span>' . esc_html( $initials ) . '</span></div>';
}
add_filter( 'render_block_core/post-featured-image', 'laborde_persona_photo_fallback', 10, 3 );

/**
 * Team cards: the "Ver bio" toggle only when the person has a bio (excerpt).
 */
function laborde_persona_bio_drop_empty( $block_content, $block, $instance ) {
	if ( false === strpos( $block['attrs']['className'] ?? '', 'lm-persona__bio' ) ) {
		return $block_content;
	}
	$post_id = $instance->context['postId'] ?? 0;
	return ( $post_id && has_excerpt( $post_id ) ) ? $block_content : '';
}
add_filter( 'render_block_core/details', 'laborde_persona_bio_drop_empty', 10, 3 );

/**
 * Team areas: the area shown in an accordion gets "lm-area--<slug>" (read from its Query Loop's
 * área filter), so Dirección keeps its large cards wherever editors move it.
 */
function laborde_area_class( $block_content, $block ) {
	if ( false === strpos( $block['attrs']['className'] ?? '', 'lm-area' ) || '' === $block_content ) {
		return $block_content;
	}
	foreach ( $block['innerBlocks'] ?? array() as $inner ) {
		$term_ids = $inner['attrs']['query']['taxQuery']['laborde_area'] ?? array();
		if ( 'core/query' !== $inner['blockName'] || empty( $term_ids ) ) {
			continue;
		}
		$term = get_term( (int) reset( $term_ids ), 'laborde_area' );
		if ( ! $term || is_wp_error( $term ) ) {
			break;
		}
		$tags = new WP_HTML_Tag_Processor( $block_content );
		if ( $tags->next_tag( 'details' ) ) {
			$tags->add_class( 'lm-area--' . sanitize_html_class( $term->slug ) );
			$block_content = $tags->get_updated_html();
		}
		break;
	}
	return $block_content;
}
add_filter( 'render_block_core/details', 'laborde_area_class', 10, 2 );

/**
 * Empty bound paragraphs (a person without a badge or languages) render nothing.
 */
function laborde_drop_empty_bound_paragraph( $block_content, $block ) {
	if ( empty( $block['attrs']['metadata']['bindings'] ) || false === strpos( $block['attrs']['className'] ?? '', 'lm-persona__' ) ) {
		return $block_content;
	}
	return '' === trim( wp_strip_all_tags( $block_content ) ) ? '' : $block_content;
}
add_filter( 'render_block_core/paragraph', 'laborde_drop_empty_bound_paragraph', 10, 2 );

/**
 * Whether a link URL is a placeholder: empty, "#", or WhatsApp without a number (https://wa.me/).
 *
 * @param string $url Link URL as written in the markup.
 * @return bool
 */
function laborde_is_dead_url( $url ) {
	$url = trim( html_entity_decode( (string) $url ) );
	return '' === $url || '#' === $url || (bool) preg_match( '#^(https?:)?//(api\.)?wa\.me/?$#i', $url );
}

/**
 * Buttons with a placeholder link aren't output (the Hablemos and Contacto WhatsApp buttons
 * until a number is entered). They come back as soon as the block gets a real URL.
 *
 * @param string $block_content Rendered block.
 * @return string
 */
function laborde_drop_dead_button( $block_content ) {
	if ( preg_match( '#<a\b[^>]*\bhref="([^"]*)"#i', $block_content, $m ) && laborde_is_dead_url( $m[1] ) ) {
		return '';
	}
	return $block_content;
}
add_filter( 'render_block_core/button', 'laborde_drop_dead_button' );

/**
 * Social links with a placeholder URL aren't output: links inside the footer's social line, and
 * paragraphs that are a single link (the top bar's icons). A real URL brings them back.
 *
 * @param string $block_content Rendered block.
 * @return string
 */
function laborde_drop_dead_social_links( $block_content ) {
	$is_social = false !== strpos( $block_content, 'lm-footer__social' );
	$is_single = (bool) preg_match( '#^\s*<p\b[^>]*>\s*<a\b[^>]*>.*?</a>\s*</p>\s*$#is', $block_content );
	if ( ! $is_social && ! $is_single ) {
		return $block_content;
	}
	$out = preg_replace_callback(
		'#\s*<a\b[^>]*\bhref="([^"]*)"[^>]*>.*?</a>#is',
		function ( $m ) {
			return laborde_is_dead_url( $m[1] ) ? '' : $m[0];
		},
		$block_content
	);
	return preg_match( '#^\s*<p\b[^>]*>\s*</p>\s*$#', $out ) ? '' : $out;
}
add_filter( 'render_block_core/paragraph', 'laborde_drop_dead_social_links' );
