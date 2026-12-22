<?php
/**
 * Sector pages (/sectores/retail/, then the other sectors). They share the header, section bar,
 * cifras, fuera de mercado, preguntas and contacto with the service pages (inc/servicios.php);
 * the sections of their own are built here. Texts live in patterns/sector-<sector>-*.php.
 *
 * @package laborde
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sector slug of the current page when it is /sectores/<slug>/, else ''.
 *
 * @return string
 */
function laborde_sector_page_slug() {
	if ( ! is_page() ) {
		return '';
	}
	$post   = get_queried_object();
	$parent = $post instanceof WP_Post && $post->post_parent ? get_post( $post->post_parent ) : null;
	return ( $parent && 'sectores' === $parent->post_name ) ? $post->post_name : '';
}

/**
 * Brand logos strip (track.js turns it into a slow marquee). Logos are media library images
 * tagged with the meta "laborde_logo" (slug); missing ones are skipped.
 *
 * @param string $pattern Pattern slug.
 * @param string $name    Section name in the editor.
 * @param string $label   Line above the logos.
 * @param array  $order   Logo slugs in the order wanted; empty = the Figma order.
 * @return string Block markup.
 */
function laborde_marcas( $pattern, $name, $label, $order = array() ) {
	// slug => Figma display box (width, height), in Figma order. Images fit inside them.
	$boxes = array(
		'latagliatella' => array( 122, 25 ),
		'calzedonia'    => array( 151, 21 ),
		'inditex'       => array( 82, 48 ),
		'mcdonalds'     => array( 58, 58 ),
		'sandwichez'    => array( 79, 31 ),
		'natura'        => array( 99, 17 ),
		'bibaylola'     => array( 62, 62 ),
		'mercadona'     => array( 100, 14 ),
		'nespresso'     => array( 114, 72 ),
		'hm'            => array( 83, 51 ),
		'kasajapo'      => array( 79, 52 ),
		'elfornet'      => array( 105, 45 ),
		'primor'        => array( 74, 23 ),
		'honestgreens'  => array( 68, 42 ),
		'lidl'          => array( 78, 73 ),
		'nudes'         => array( 73, 16 ),
		'goiko'         => array( 46, 67 ),
	);

	$ids = array();
	foreach ( get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 50,
			'meta_key'       => 'laborde_logo', // phpcs:ignore WordPress.DB.SlowDBQuery
			'fields'         => 'ids',
		)
	) as $id ) {
		$ids[ get_post_meta( $id, 'laborde_logo', true ) ] = (int) $id;
	}

	$logos = '';
	foreach ( $order ? $order : array_keys( $boxes ) as $slug ) {
		if ( empty( $ids[ $slug ] ) || empty( $boxes[ $slug ] ) ) {
			continue;
		}
		$id     = $ids[ $slug ];
		$w      = $boxes[ $slug ][0] . 'px';
		$h      = $boxes[ $slug ][1] . 'px';
		$logos .= laborde_srv_block(
			'image',
			array(
				'id'              => $id,
				'width'           => $w,
				'height'          => $h,
				'scale'           => 'contain',
				'sizeSlug'        => 'full',
				'linkDestination' => 'none',
				'className'       => 'lm-marca',
			),
			'<figure class="wp-block-image size-full is-resized lm-marca"><img src="' . esc_url( wp_get_attachment_image_url( $id, 'full' ) ) . '" alt="' . esc_attr( get_post_meta( $id, '_wp_attachment_image_alt', true ) ) . '" class="wp-image-' . $id . '" style="object-fit:contain;width:' . $w . ';height:' . $h . '"/></figure>'
		);
	}

	return laborde_srv_block(
		'group',
		array(
			'templateLock'    => 'contentOnly',
			'metadata'        => array(
				'name'        => $name,
				'patternName' => $pattern,
			),
			'align'           => 'full',
			'className'       => 'lm-marcas',
			'backgroundColor' => 'blanc-trencat',
			'layout'          => array( 'type' => 'default' ),
		),
		'<div class="wp-block-group alignfull lm-marcas has-blanc-trencat-background-color has-background">' . "\n"
		. laborde_srv_block( 'paragraph', array( 'className' => 'lm-marcas__label' ), '<p class="lm-marcas__label">' . esc_html( $label ) . '</p>' )
		. laborde_srv_block(
			'group',
			array(
				'className' => 'lm-marcas__track',
				'layout'    => array(
					'type'              => 'flex',
					'flexWrap'          => 'nowrap',
					'verticalAlignment' => 'center',
				),
			),
			'<div class="wp-block-group lm-marcas__track">' . "\n" . $logos . '</div>'
		)
		. '</div>'
	);
}

/**
 * Operaciones: three casos with the shop front on top and, below, where, which brand, when and
 * one sentence (the caso's extracto). Casos ticked "Mostrar en «…»" (query flag labordeServicio).
 *
 * @param array $a pattern, name, flag, label, title, more [ text, url ].
 * @return string Block markup.
 */
function laborde_sector_operaciones( $a ) {
	$bound = static function ( $class, $key ) {
		$attrs = array(
			'className' => $class,
			'metadata'  => array(
				'bindings' => array(
					'content' => array(
						'source' => 'laborde/caso',
						'args'   => array( 'key' => $key ),
					),
				),
			),
		);
		return laborde_srv_block( 'paragraph', $attrs, '<p class="' . $class . '"></p>' );
	};
	$query = array(
		'queryId'   => 72,
		'query'     => array(
			'perPage'         => 3,
			'pages'           => 0,
			'offset'          => 0,
			'postType'        => 'caso',
			'order'           => 'asc',
			'orderBy'         => 'menu_order',
			'author'          => '',
			'search'          => '',
			'exclude'         => array(),
			'sticky'          => '',
			'inherit'         => false,
			'labordeServicio' => $a['flag'],
		),
		'className' => 'lm-operaciones__query',
	);
	$card  = laborde_srv_block(
		'group',
		array(
			'className' => 'lm-operacion',
			'layout'    => array( 'type' => 'default' ),
		),
		'<div class="wp-block-group lm-operacion">' . "\n"
		. '<!-- wp:post-featured-image {"sizeSlug":"large","className":"lm-operacion__foto"} /-->' . "\n"
		. $bound( 'lm-operacion__lugar', 'ubicacion' )
		. '<!-- wp:post-title {"level":3,"isLink":true,"className":"lm-operacion__title"} /-->' . "\n"
		. $bound( 'lm-operacion__ano', 'apertura' )
		. $bound( 'lm-operacion__frase', 'entradilla' )
		. '</div>'
	);
	$inner = laborde_section_head( $a['label'], $a['title'], $a['more'][0], $a['more'][1] )
		. laborde_srv_block(
			'query',
			$query,
			'<div class="wp-block-query lm-operaciones__query">' . "\n"
			. laborde_srv_block(
				'post-template',
				array(
					'className' => 'lm-operaciones__grid',
					'layout'    => array(
						'type'        => 'grid',
						'columnCount' => 3,
					),
				),
				$card
			)
			. '</div>'
		);
	return laborde_srv_section( laborde_srv_section_attrs( $a['pattern'], $a['name'], 'operaciones', 'lm-operaciones', 'blanc-trencat' ), $inner );
}

/**
 * Cómo te ayudamos: one card per kind of client (title, text, button), a dark highlighted
 * service under them, and a last line with other services and the team link.
 *
 * @param array $a pattern, name, label, title, cards [ [ title, text, [ button, url ] ] ],
 *                 featured [ tag, title, text, button [ label, url ] ], others [ title, text ],
 *                 team [ label, url ].
 * @return string Block markup.
 */
function laborde_sector_ayudamos( $a ) {
	$flow   = array( 'type' => 'default' );
	$button = static function ( $class, $b ) {
		return laborde_srv_block(
			'buttons',
			array(),
			'<div class="wp-block-buttons">' . "\n"
			. laborde_srv_block( 'button', array( 'className' => $class ), '<div class="wp-block-button ' . $class . '"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $b[1] ) . '">' . esc_html( $b[0] ) . '</a></div>' )
			. '</div>'
		);
	};

	$cards = '';
	foreach ( $a['cards'] as $c ) {
		$cards .= laborde_srv_block(
			'group',
			array(
				'className'       => 'lm-perfil',
				'backgroundColor' => 'blanc-trencat',
				'layout'          => $flow,
			),
			'<div class="wp-block-group lm-perfil has-blanc-trencat-background-color has-background">' . "\n"
			. laborde_srv_block( 'heading', array( 'level' => 3, 'className' => 'lm-perfil__title' ), '<h3 class="wp-block-heading lm-perfil__title">' . esc_html( $c[0] ) . '</h3>' )
			. laborde_srv_block( 'paragraph', array( 'className' => 'lm-perfil__text' ), '<p class="lm-perfil__text">' . esc_html( $c[1] ) . '</p>' )
			. $button( 'is-style-lm-outline', $c[2] )
			. '</div>'
		);
	}

	$f        = $a['featured'];
	$featured = laborde_srv_block(
		'group',
		array(
			'className'       => 'lm-servicio-nuevo',
			'backgroundColor' => 'marro-fosc',
			'layout'          => $flow,
		),
		'<div class="wp-block-group lm-servicio-nuevo has-marro-fosc-background-color has-background">' . "\n"
		. laborde_srv_block(
			'group',
			array(
				'className' => 'lm-servicio-nuevo__head',
				'layout'    => $flow,
			),
			'<div class="wp-block-group lm-servicio-nuevo__head">' . "\n"
			. laborde_srv_block( 'paragraph', array( 'className' => 'lm-tag' ), '<p class="lm-tag">' . esc_html( $f['tag'] ) . '</p>' )
			. laborde_srv_block( 'heading', array( 'level' => 3, 'className' => 'lm-servicio-nuevo__title' ), '<h3 class="wp-block-heading lm-servicio-nuevo__title">' . esc_html( $f['title'] ) . '</h3>' )
			. '</div>'
		)
		. laborde_srv_block(
			'group',
			array(
				'className' => 'lm-servicio-nuevo__body',
				'layout'    => $flow,
			),
			'<div class="wp-block-group lm-servicio-nuevo__body">' . "\n"
			. laborde_srv_block( 'paragraph', array( 'className' => 'lm-servicio-nuevo__text' ), '<p class="lm-servicio-nuevo__text">' . esc_html( $f['text'] ) . '</p>' )
			. $button( 'lm-btn lm-btn--orange', $f['button'] )
			. '</div>'
		)
		. '</div>'
	);

	$others = laborde_srv_block(
		'group',
		array(
			'className' => 'lm-otros',
			'layout'    => $flow,
		),
		'<div class="wp-block-group lm-otros">' . "\n"
		. laborde_srv_block( 'heading', array( 'level' => 3, 'className' => 'lm-otros__title' ), '<h3 class="wp-block-heading lm-otros__title">' . esc_html( $a['others'][0] ) . '</h3>' )
		. laborde_srv_block( 'paragraph', array( 'className' => 'lm-otros__text' ), '<p class="lm-otros__text">' . esc_html( $a['others'][1] ) . '</p>' )
		. laborde_srv_block( 'paragraph', array( 'className' => 'lm-otros__link' ), '<p class="lm-otros__link"><a href="' . esc_url( $a['team'][1] ) . '">' . esc_html( $a['team'][0] ) . '</a></p>' )
		. '</div>'
	);

	$inner = laborde_section_head( $a['label'], $a['title'] )
		. laborde_srv_block(
			'group',
			array(
				'className' => 'lm-perfiles',
				'layout'    => array(
					'type'        => 'grid',
					'columnCount' => 2,
				),
			),
			'<div class="wp-block-group lm-perfiles">' . "\n" . $cards . '</div>'
		)
		. $featured
		. $others;
	return laborde_srv_section( laborde_srv_section_attrs( $a['pattern'], $a['name'], 'ayudamos', 'lm-ayudamos-sector', 'blanc' ), $inner );
}

/**
 * Ejes: heading and text on the left; on the right the prime streets as a large list and the
 * other areas as short texts. Plain text, no links (Bea, v.3).
 *
 * @param array $a pattern, name, label, title, text, prime [ title, streets[] ], areas [ [ title, text ] ].
 * @return string Block markup.
 */
function laborde_sector_ejes( $a ) {
	$flow    = array( 'type' => 'default' );
	$streets = '';
	foreach ( $a['prime'][1] as $street ) {
		$streets .= laborde_srv_block( 'list-item', array(), '<li>' . esc_html( $street ) . '</li>' );
	}
	$right = laborde_srv_block( 'heading', array( 'level' => 3, 'className' => 'lm-ejes__title' ), '<h3 class="wp-block-heading lm-ejes__title">' . esc_html( $a['prime'][0] ) . '</h3>' )
		. laborde_srv_block( 'list', array( 'className' => 'lm-ejes__prime' ), '<ul class="wp-block-list lm-ejes__prime">' . "\n" . $streets . '</ul>' );
	foreach ( $a['areas'] as $area ) {
		$right .= laborde_srv_block( 'heading', array( 'level' => 3, 'className' => 'lm-ejes__title' ), '<h3 class="wp-block-heading lm-ejes__title">' . esc_html( $area[0] ) . '</h3>' )
			. laborde_srv_block( 'paragraph', array( 'className' => 'lm-ejes__text' ), '<p class="lm-ejes__text">' . esc_html( $area[1] ) . '</p>' );
	}
	$inner = laborde_srv_block(
		'group',
		array(
			'className' => 'lm-ejes__intro',
			'layout'    => $flow,
		),
		'<div class="wp-block-group lm-ejes__intro">' . "\n"
		. laborde_section_head( $a['label'], $a['title'] )
		. laborde_srv_block( 'paragraph', array( 'className' => 'lm-ejes__lead' ), '<p class="lm-ejes__lead">' . esc_html( $a['text'] ) . '</p>' )
		. '</div>'
	)
	. laborde_srv_block(
		'group',
		array(
			'className' => 'lm-ejes__zonas',
			'layout'    => $flow,
		),
		'<div class="wp-block-group lm-ejes__zonas">' . "\n" . $right . '</div>'
	);
	return laborde_srv_section( laborde_srv_section_attrs( $a['pattern'], $a['name'], 'ejes', 'lm-ejes', 'blanc-trencat' ), $inner );
}
