<?php
/**
 * Language switcher (laborde/idiomas): the "ES | EN" links of the header top bar,
 * drawn from WPML's active languages (WPML → Languages). Each link goes to the
 * translation of the current page, or to that language's home when there is none.
 * Without WPML it shows the current language only.
 *
 * @package laborde
 */

defined( 'ABSPATH' ) || exit;

/**
 * Active languages, default language first, then WPML's order.
 *
 * @return array[] Each: code, url, active (bool).
 */
function laborde_idiomas() {
	$languages = apply_filters(
		'wpml_active_languages',
		null,
		array(
			'skip_missing' => 0,
			'orderby'      => 'custom',
		)
	);
	if ( empty( $languages ) || ! is_array( $languages ) ) {
		return array(
			array(
				'code'   => 'es',
				'url'    => home_url( '/' ),
				'active' => true,
			),
		);
	}
	$default = apply_filters( 'wpml_default_language', null );
	$list    = array();
	foreach ( $languages as $language ) {
		$item = array(
			'code'   => $language['language_code'] ?? $language['code'] ?? '',
			'url'    => $language['url'] ?? '',
			'active' => ! empty( $language['active'] ),
		);
		if ( $item['code'] === $default ) {
			array_unshift( $list, $item );
		} else {
			$list[] = $item;
		}
	}
	return $list;
}

/**
 * Render callback of laborde/idiomas: <p class="lm-topbar__lang">ES | EN</p>.
 *
 * @return string HTML.
 */
function laborde_render_idiomas_block() {
	$links = array();
	foreach ( laborde_idiomas() as $language ) {
		$code  = strtolower( $language['code'] );
		// WPML codes can carry a region (en-us): show the language only.
		$label = strtoupper( strtok( $code, '-' ) );
		if ( $language['active'] ) {
			$links[] = sprintf(
				'<a href="%1$s" class="is-current" aria-current="true" lang="%2$s">%3$s</a>',
				esc_url( $language['url'] ),
				esc_attr( $code ),
				esc_html( $label )
			);
		} else {
			$links[] = sprintf(
				'<a href="%1$s" hreflang="%2$s" lang="%2$s">%3$s</a>',
				esc_url( $language['url'] ),
				esc_attr( $code ),
				esc_html( $label )
			);
		}
	}
	return '<p class="lm-topbar__lang">' . implode( ' | ', $links ) . '</p>';
}

/**
 * The laborde/idiomas block (no inserter: it is placed by the header pattern).
 */
function laborde_register_idiomas_block() {
	wp_register_script(
		'laborde-idiomas-block',
		get_theme_file_uri( 'assets/js/idiomas-block.js' ),
		array( 'wp-blocks', 'wp-element', 'wp-block-editor' ),
		wp_get_theme()->get( 'Version' ),
		true
	);
	register_block_type(
		'laborde/idiomas',
		array(
			'api_version'           => 3,
			'title'                 => __( 'Selector de idioma (WPML)', 'laborde' ),
			'category'              => 'theme',
			'supports'              => array(
				'html'     => false,
				'inserter' => false,
			),
			'render_callback'       => 'laborde_render_idiomas_block',
			'editor_script_handles' => array( 'laborde-idiomas-block' ),
		)
	);
}
add_action( 'init', 'laborde_register_idiomas_block' );
