<?php
/**
 * Structured data (JSON-LD):
 * - Organization (RealEstateAgent) on the home page and the «Laborde Marcet» page.
 * - FAQPage built from the questions actually on the page: every core/details block with the
 *   class "lm-faq__item" (summary = question, inner text = answer), so the markup always matches
 *   what editors wrote.
 *
 * @package laborde-core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Questions collected while the page renders.
 *
 * @param array|null $add One question to add.
 * @return array
 */
function laborde_core_faq_items( $add = null ) {
	static $items = array();
	if ( null !== $add ) {
		$items[] = $add;
	}
	return $items;
}

function laborde_core_collect_faq( $block_content, $block ) {
	if ( 'core/details' !== ( $block['blockName'] ?? '' ) || false === strpos( ' ' . ( $block['attrs']['className'] ?? '' ) . ' ', ' lm-faq__item ' ) ) {
		return $block_content;
	}
	if ( ! preg_match( '#<summary[^>]*>(.*?)</summary>(.*)</details>#s', $block_content, $m ) ) {
		return $block_content;
	}
	$question = trim( html_entity_decode( wp_strip_all_tags( $m[1] ) ) );
	$answer   = trim( preg_replace( '/\s+/', ' ', html_entity_decode( wp_strip_all_tags( $m[2] ) ) ) );
	if ( '' !== $question && '' !== $answer ) {
		laborde_core_faq_items(
			array(
				'@type'          => 'Question',
				'name'           => $question,
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => $answer,
				),
			)
		);
	}
	return $block_content;
}
add_filter( 'render_block', 'laborde_core_collect_faq', 10, 2 );

/**
 * The organization, from the published company facts.
 */
function laborde_core_organization() {
	return array(
		'@type'        => 'RealEstateAgent',
		'@id'          => home_url( '/#organization' ),
		'name'         => 'Laborde Marcet',
		'url'          => home_url( '/' ),
		'logo'         => get_theme_file_uri( 'assets/images/logo.svg' ),
		'foundingDate' => '2009',
		'founder'      => array(
			array(
				'@type' => 'Person',
				'name'  => 'Miquel Laborde',
			),
			array(
				'@type' => 'Person',
				'name'  => 'Gerard Marcet',
			),
		),
		'telephone'    => '+34 933 183 663',
		'email'        => 'info@labordemarcet.com',
		'address'      => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => 'Plaza Cataluña, 8, Principal',
			'postalCode'      => '08007',
			'addressLocality' => 'Barcelona',
			'addressCountry'  => 'ES',
		),
		'areaServed'   => 'Barcelona',
		'sameAs'       => array(
			'https://www.linkedin.com/company/laborde-marcet/',
		),
	);
}

function laborde_core_print_schema() {
	$graph = array();
	if ( is_front_page() || is_page( 'laborde-marcet' ) ) {
		$graph[] = laborde_core_organization();
	}
	$faq = laborde_core_faq_items();
	if ( $faq ) {
		$graph[] = array(
			'@type'      => 'FAQPage',
			'mainEntity' => $faq,
		);
	}
	if ( ! $graph ) {
		return;
	}
	$data = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
// Footer: the FAQ is only known once the content has rendered (block themes render it before wp_head,
// but printing late is safe either way).
add_action( 'wp_footer', 'laborde_core_print_schema', 20 );

/**
 * The old site's /equipo/, /historia/ and /la-casa-del-alcalde/ now live as sections of
 * /laborde-marcet/: send them there (301) once their own pages are gone.
 */
function laborde_core_about_redirects() {
	if ( ! is_404() ) {
		return;
	}
	$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$map  = array(
		'equipo'              => 'equipo',
		'historia'            => 'historia',
		'la-casa-del-alcalde' => 'oficina',
		'quienes-somos'       => '',
	);
	if ( isset( $map[ $path ] ) ) {
		wp_safe_redirect( home_url( '/laborde-marcet/' ) . ( $map[ $path ] ? '#' . $map[ $path ] : '' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'laborde_core_about_redirects' );

/**
 * Meta description from the page's excerpt (until an SEO plugin is chosen).
 */
function laborde_core_meta_description() {
	if ( ! is_page() || ! has_excerpt() ) {
		return;
	}
	echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( get_the_excerpt() ) ) . '">' . "\n";
}
add_action( 'wp_head', 'laborde_core_meta_description', 1 );

/**
 * Pages support an excerpt (used as the meta description).
 */
add_action(
	'init',
	static function () {
		add_post_type_support( 'page', 'excerpt' );
	}
);
