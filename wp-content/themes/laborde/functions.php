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
	add_editor_style( 'assets/css/theme.css' );
}
add_action( 'after_setup_theme', 'laborde_setup' );

function laborde_enqueue_assets() {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'laborde-theme', get_theme_file_uri( 'assets/css/theme.css' ), array(), $version );

	if ( is_front_page() ) {
		wp_enqueue_script(
			'laborde-figures',
			get_theme_file_uri( 'assets/js/figures.js' ),
			array(),
			$version,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
		wp_enqueue_script(
			'laborde-track',
			get_theme_file_uri( 'assets/js/track.js' ),
			array(),
			$version,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'laborde_enqueue_assets' );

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
}
add_action( 'init', 'laborde_register_block_styles' );
