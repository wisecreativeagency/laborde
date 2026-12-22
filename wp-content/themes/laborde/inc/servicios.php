<?php
/**
 * Service pages (Propietarios, Marcas y operadores, Inversores · Capital Markets).
 *
 * The three pages share one template (Bea, 17/12): cabecera with breadcrumb, section bar,
 * cifras, operaciones, fuera de mercado, cómo te ayudamos, tipos de activo, cómo trabajamos,
 * preguntas frecuentes and contacto. Each page has its own patterns (servicio-<page>-*) with its
 * texts; the markup of each section is built here once, so all three pages stay identical.
 *
 * @package laborde
 */

/**
 * Cabecera: the About page hero (photo, breadcrumb, H1, intro, two buttons).
 *
 * @param array $a {
 *     @type string $pattern  Pattern slug (block metadata, so the editor names the section).
 *     @type string $name     Section name in the editor's list view.
 *     @type string $photo    laborde_photo key of the background photo.
 *     @type float  $focal_y  Vertical focal point, 0–1.
 *     @type string $page     Page name, last breadcrumb item.
 *     @type string $title    H1.
 *     @type string $text     Intro.
 *     @type array  $buttons  Up to two [ label, url ] pairs: the first is the main (orange) one.
 *     @type string $parent   Optional middle breadcrumb item (default «Servicios»).
 *     @type array  $link     Optional [ label, url ]: a discreet text link under the buttons.
 * }
 * @return string Block markup.
 */
function laborde_servicio_hero( $a ) {
	$img   = laborde_photo( $a['photo'] );
	$fy    = isset( $a['focal_y'] ) ? (float) $a['focal_y'] : 0.5;
	$cover = array(
		'templateLock'       => 'contentOnly',
		'metadata'           => array(
			'name'        => $a['name'],
			'patternName' => $a['pattern'],
		),
		'url'                => $img['url'],
		'id'                 => $img['id'],
		'alt'                => $img['alt'],
		'dimRatio'           => 30,
		'customOverlayColor' => '#000000',
		'isUserOverlayColor' => true,
		'focalPoint'         => array(
			'x' => 0.5,
			'y' => $fy,
		),
		'minHeight'          => 760,
		'minHeightUnit'      => 'px',
		'sizeSlug'           => 'full',
		'align'              => 'full',
		'className'          => 'lm-hero lm-hero--page lm-hero--servicio',
		'anchor'             => 'inicio',
		'layout'             => array( 'type' => 'default' ),
	);
	$pos   = '50% ' . round( $fy * 100 ) . '%';

	// Breadcrumb: Inicio > Servicios (or Sectores) > page. The middle item has no page of its
	// own (the menu item only opens the dropdown), so it is plain text.
	$crumbs = '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Inicio', 'laborde' ) . '</a>'
		. '<span aria-hidden="true">/</span>' . esc_html( $a['parent'] ?? __( 'Servicios', 'laborde' ) )
		. '<span aria-hidden="true">/</span>' . esc_html( $a['page'] );

	$buttons = '';
	foreach ( array_slice( $a['buttons'], 0, 2 ) as $i => $b ) {
		$class    = 0 === $i ? 'lm-btn lm-btn--orange' : 'lm-btn lm-btn--light';
		$buttons .= '<!-- wp:button {"className":"' . $class . '"} -->' . "\n"
			. '<div class="wp-block-button ' . $class . '"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $b[1] ) . '">' . esc_html( $b[0] ) . '</a></div>' . "\n"
			. '<!-- /wp:button -->' . "\n";
	}

	$link = '';
	if ( ! empty( $a['link'] ) ) {
		$link = '<!-- wp:paragraph {"className":"lm-hero__link"} -->' . "\n"
			. '<p class="lm-hero__link"><a href="' . esc_url( $a['link'][1] ) . '">' . esc_html( $a['link'][0] ) . '</a></p>' . "\n"
			. '<!-- /wp:paragraph -->' . "\n";
	}

	return '<!-- wp:cover ' . wp_json_encode( $cover, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . ' -->' . "\n"
		. '<div id="inicio" class="wp-block-cover alignfull lm-hero lm-hero--page lm-hero--servicio" style="min-height:760px"><img class="wp-block-cover__image-background wp-image-' . (int) $img['id'] . ' size-full" alt="' . esc_attr( $img['alt'] ) . '" src="' . esc_url( $img['url'] ) . '" style="object-position:' . $pos . '" data-object-fit="cover" data-object-position="' . $pos . '"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-30 has-background-dim" style="background-color:#000000"></span><div class="wp-block-cover__inner-container">' . "\n"
		. '<!-- wp:group {"className":"lm-hero__intro","style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"flex","orientation":"vertical"}} -->' . "\n"
		. '<div class="wp-block-group lm-hero__intro">' . "\n"
		. '<!-- wp:paragraph {"className":"lm-hero__eyebrow lm-hero__breadcrumb"} -->' . "\n"
		. '<p class="lm-hero__eyebrow lm-hero__breadcrumb">' . $crumbs . '</p>' . "\n"
		. '<!-- /wp:paragraph -->' . "\n"
		. '<!-- wp:heading {"level":1,"className":"lm-hero__title"} -->' . "\n"
		. '<h1 class="wp-block-heading lm-hero__title">' . esc_html( $a['title'] ) . '</h1>' . "\n"
		. '<!-- /wp:heading -->' . "\n"
		. '</div>' . "\n"
		. '<!-- /wp:group -->' . "\n"
		. '<!-- wp:group {"className":"lm-hero__lead","style":{"spacing":{"blockGap":"31px"}},"layout":{"type":"flex","orientation":"vertical"}} -->' . "\n"
		. '<div class="wp-block-group lm-hero__lead">' . "\n"
		. '<!-- wp:paragraph {"className":"lm-hero__text"} -->' . "\n"
		. '<p class="lm-hero__text">' . esc_html( $a['text'] ) . '</p>' . "\n"
		. '<!-- /wp:paragraph -->' . "\n"
		. '<!-- wp:buttons {"className":"lm-hero__buttons","style":{"spacing":{"blockGap":{"left":"10px"}}}} -->' . "\n"
		. '<div class="wp-block-buttons lm-hero__buttons">' . "\n" . $buttons . '</div>' . "\n"
		. '<!-- /wp:buttons -->' . "\n"
		. $link
		. '</div>' . "\n"
		. '<!-- /wp:group -->' . "\n"
		. '</div></div>' . "\n"
		. '<!-- /wp:cover -->' . "\n";
}

/**
 * Section bar: the About page's sticky bar of in-page links (subnav.js marks the current one).
 *
 * @param string $pattern Pattern slug.
 * @param string $name    Section name in the editor.
 * @param array  $links   anchor => label.
 * @return string Block markup.
 */
function laborde_servicio_subnav( $pattern, $name, $links ) {
	$group = array(
		'templateLock'    => 'contentOnly',
		'metadata'        => array(
			'name'        => $name,
			'patternName' => $pattern,
		),
		'tagName'         => 'nav',
		'align'           => 'full',
		'className'       => 'lm-subnav',
		'backgroundColor' => 'blanc',
		'layout'          => array( 'type' => 'default' ),
	);
	$items = '';
	foreach ( $links as $id => $label ) {
		$items .= '<!-- wp:list-item -->' . "\n" . '<li><a href="#' . esc_attr( $id ) . '">' . esc_html( $label ) . '</a></li>' . "\n" . '<!-- /wp:list-item -->' . "\n";
	}
	return '<!-- wp:group ' . wp_json_encode( $group, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . ' -->' . "\n"
		. '<nav class="wp-block-group alignfull lm-subnav has-blanc-background-color has-background" aria-label="' . esc_attr__( 'Secciones de la página', 'laborde' ) . '">' . "\n"
		. '<!-- wp:list {"className":"lm-subnav__list"} -->' . "\n"
		. '<ul class="wp-block-list lm-subnav__list">' . "\n" . $items . '</ul>' . "\n"
		. '<!-- /wp:list -->' . "\n"
		. '</nav>' . "\n"
		. '<!-- /wp:group -->' . "\n";
}

/**
 * Cifras: the home key-figures strip (count-up, dividers), with the page's own figures.
 *
 * @param string $pattern Pattern slug.
 * @param string $name    Section name in the editor.
 * @param array  $figures [ number, label ] pairs (three on the service pages).
 * @return string Block markup.
 */
function laborde_servicio_cifras( $pattern, $name, $figures ) {
	$group = array(
		'templateLock'    => 'contentOnly',
		'metadata'        => array(
			'name'        => $name,
			'patternName' => $pattern,
		),
		'anchor'          => 'cifras',
		'align'           => 'full',
		'className'       => 'lm-figures lm-figures--servicio',
		'backgroundColor' => 'blanc',
		'layout'          => array( 'type' => 'default' ),
	);
	$items = '';
	foreach ( $figures as $f ) {
		$items .= '<!-- wp:group {"className":"lm-figure","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->' . "\n"
			. '<div class="wp-block-group lm-figure">' . "\n"
			. '<!-- wp:paragraph {"className":"lm-figure__number"} -->' . "\n"
			. '<p class="lm-figure__number">' . esc_html( $f[0] ) . '</p>' . "\n"
			. '<!-- /wp:paragraph -->' . "\n"
			. '<!-- wp:paragraph {"className":"lm-figure__label"} -->' . "\n"
			. '<p class="lm-figure__label">' . esc_html( $f[1] ) . '</p>' . "\n"
			. '<!-- /wp:paragraph -->' . "\n"
			. '</div>' . "\n"
			. '<!-- /wp:group -->' . "\n";
	}
	return '<!-- wp:group ' . wp_json_encode( $group, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . ' -->' . "\n"
		. '<div id="cifras" class="wp-block-group alignfull lm-figures lm-figures--servicio has-blanc-background-color has-background">' . "\n"
		. '<!-- wp:group {"className":"lm-figures__row","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->' . "\n"
		. '<div class="wp-block-group lm-figures__row">' . "\n" . $items . '</div>' . "\n"
		. '<!-- /wp:group -->' . "\n"
		. '</div>' . "\n"
		. '<!-- /wp:group -->' . "\n";
}

/**
 * Operaciones: three caso cards (the home card) in a row, with the section heading and a link
 * to all casos. The casos are the ones ticked "Mostrar en «…»" in their "Datos del caso" panel
 * (laborde-core, query flag labordeServicio), in their "Order".
 *
 * @param string $pattern Pattern slug.
 * @param string $name    Section name in the editor.
 * @param string $servicio propietarios | marcas | inversores.
 * @param string $label   Eyebrow.
 * @param string $title   H2.
 * @return string Block markup.
 */
function laborde_servicio_operaciones( $pattern, $name, $servicio, $label, $title ) {
	$casos_url = get_post_type_archive_link( 'caso' );
	$casos_url = $casos_url ? $casos_url : home_url( '/casos-de-exito/' );
	$group     = array(
		'templateLock'    => 'contentOnly',
		'metadata'        => array(
			'name'        => $name,
			'patternName' => $pattern,
		),
		'anchor'          => 'operaciones',
		'align'           => 'full',
		'className'       => 'lm-seleccion',
		'backgroundColor' => 'blanc-trencat',
		'layout'          => array( 'type' => 'default' ),
	);
	$query     = array(
		'queryId'   => 71,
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
			'labordeServicio' => $servicio,
		),
		'className' => 'lm-seleccion__query',
	);
	return '<!-- wp:group ' . wp_json_encode( $group, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . ' -->' . "\n"
		. '<div id="operaciones" class="wp-block-group alignfull lm-seleccion has-blanc-trencat-background-color has-background">' . "\n"
		. laborde_section_head( $label, $title, __( 'Ver todas las operaciones →', 'laborde' ), $casos_url )
		. '<!-- wp:query ' . wp_json_encode( $query, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . ' -->' . "\n"
		. '<div class="wp-block-query lm-seleccion__query">' . "\n"
		. '<!-- wp:post-template {"className":"lm-seleccion__grid","layout":{"type":"grid","columnCount":3}} -->' . "\n"
		. '<!-- wp:cover {"useFeaturedImage":true,"dimRatio":0,"isUserOverlayColor":true,"minHeight":526,"minHeightUnit":"px","contentPosition":"bottom left","className":"lm-caso","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-cover has-custom-content-position is-position-bottom-left lm-caso" style="min-height:526px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container">' . "\n"
		. '<!-- wp:paragraph {"className":"lm-caso__tipo","metadata":{"bindings":{"content":{"source":"laborde/caso-kicker"}}}} -->' . "\n"
		. '<p class="lm-caso__tipo"></p>' . "\n"
		. '<!-- /wp:paragraph -->' . "\n"
		. '<!-- wp:post-title {"level":3,"isLink":true,"className":"lm-caso__title"} /-->' . "\n"
		. '<!-- wp:paragraph {"className":"lm-caso__dato","metadata":{"bindings":{"content":{"source":"core/post-meta","args":{"key":"laborde_dato"}}}}} -->' . "\n"
		. '<p class="lm-caso__dato"></p>' . "\n"
		. '<!-- /wp:paragraph -->' . "\n"
		. '<!-- wp:paragraph {"className":"lm-caso__direccion","metadata":{"bindings":{"content":{"source":"core/post-meta","args":{"key":"laborde_direccion"}}}}} -->' . "\n"
		. '<p class="lm-caso__direccion"></p>' . "\n"
		. '<!-- /wp:paragraph -->' . "\n"
		. '<!-- wp:paragraph {"className":"lm-caso__papel","metadata":{"bindings":{"content":{"source":"laborde/caso-asesoramos"}}}} -->' . "\n"
		. '<p class="lm-caso__papel"></p>' . "\n"
		. '<!-- /wp:paragraph -->' . "\n"
		. '</div></div>' . "\n"
		. '<!-- /wp:cover -->' . "\n"
		. '<!-- /wp:post-template -->' . "\n"
		. '</div>' . "\n"
		. '<!-- /wp:query -->' . "\n"
		. '</div>' . "\n"
		. '<!-- /wp:group -->' . "\n";
}

/**
 * Comment-delimited markup of one block (opening, inner HTML, closing).
 *
 * @param string $name  Block name without "core/" for core blocks.
 * @param array  $attrs Block attributes.
 * @param string $html  Inner HTML.
 * @return string
 */
function laborde_srv_block( $name, $attrs, $html ) {
	$json = $attrs ? ' ' . wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) : '';
	return '<!-- wp:' . $name . $json . ' -->' . "\n" . $html . "\n" . '<!-- /wp:' . $name . ' -->' . "\n";
}

/**
 * Section group attributes shared by the service sections.
 *
 * @param string $pattern Pattern slug.
 * @param string $name    Section name in the editor.
 * @param string $anchor  Section id (target of the section bar).
 * @param string $class   Classes.
 * @param string $bg      Background colour slug.
 * @return array
 */
function laborde_srv_section_attrs( $pattern, $name, $anchor, $class, $bg ) {
	return array(
		'templateLock'    => 'contentOnly',
		'metadata'        => array(
			'name'        => $name,
			'patternName' => $pattern,
		),
		'anchor'          => $anchor,
		'align'           => 'full',
		'className'       => $class,
		'backgroundColor' => $bg,
		'layout'          => array( 'type' => 'default' ),
	);
}

/**
 * Wraps inner blocks in a full-width section group.
 */
function laborde_srv_section( $attrs, $inner ) {
	$classes = 'wp-block-group alignfull ' . $attrs['className'] . ' has-' . $attrs['backgroundColor'] . '-background-color has-background';
	return laborde_srv_block( 'group', $attrs, '<div id="' . esc_attr( $attrs['anchor'] ) . '" class="' . esc_attr( $classes ) . '">' . "\n" . $inner . '</div>' );
}

/**
 * Fuera de mercado: the home off-market photo block (photo laborde_photo = offmarket), with the
 * page's tag, heading, paragraphs and one button.
 *
 * @param array $a pattern, name, tag, title, texts (array), button [ label, url ].
 * @return string
 */
function laborde_servicio_fuera( $a ) {
	$img   = laborde_photo( 'offmarket' );
	$cover = array(
		'templateLock'       => 'contentOnly',
		'metadata'           => array(
			'name'        => $a['name'],
			'patternName' => $a['pattern'],
		),
		'url'                => $img['url'],
		'id'                 => $img['id'],
		'alt'                => $img['alt'],
		'dimRatio'           => 72,
		'customOverlayColor' => '#2E1712',
		'isUserOverlayColor' => true,
		'minHeight'          => 759,
		'minHeightUnit'      => 'px',
		'sizeSlug'           => 'full',
		'align'              => 'full',
		'className'          => 'lm-offmarket lm-offmarket--servicio',
		'anchor'             => 'fuera',
		'layout'             => array( 'type' => 'default' ),
	);
	$texts = '';
	foreach ( $a['texts'] as $t ) {
		$texts .= laborde_srv_block( 'paragraph', array( 'align' => 'center', 'className' => 'lm-offmarket__text' ), '<p class="has-text-align-center lm-offmarket__text">' . esc_html( $t ) . '</p>' );
	}
	$inner = laborde_srv_block( 'paragraph', array( 'className' => 'lm-tag' ), '<p class="lm-tag">' . esc_html( $a['tag'] ) . '</p>' )
		. laborde_srv_block(
			'group',
			array(
				'className' => 'lm-offmarket__content',
				'layout'    => array(
					'type'           => 'flex',
					'orientation'    => 'vertical',
					'justifyContent' => 'center',
				),
			),
			'<div class="wp-block-group lm-offmarket__content">' . "\n"
			. laborde_srv_block( 'heading', array( 'textAlign' => 'center', 'className' => 'lm-offmarket__title' ), '<h2 class="wp-block-heading has-text-align-center lm-offmarket__title">' . esc_html( $a['title'] ) . '</h2>' )
			. $texts
			. laborde_srv_block(
				'buttons',
				array(
					'className' => 'lm-offmarket__buttons',
					'layout'    => array(
						'type'           => 'flex',
						'justifyContent' => 'center',
					),
				),
				'<div class="wp-block-buttons lm-offmarket__buttons">' . "\n"
				. laborde_srv_block( 'button', array( 'className' => 'lm-btn lm-btn--orange' ), '<div class="wp-block-button lm-btn lm-btn--orange"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $a['button'][1] ) . '">' . esc_html( $a['button'][0] ) . '</a></div>' )
				. '</div>'
			)
			. '</div>'
		);
	return laborde_srv_block(
		'cover',
		$cover,
		'<div id="fuera" class="wp-block-cover alignfull lm-offmarket lm-offmarket--servicio" style="min-height:759px"><img class="wp-block-cover__image-background wp-image-' . (int) $img['id'] . ' size-full" alt="' . esc_attr( $img['alt'] ) . '" src="' . esc_url( $img['url'] ) . '" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-70 has-background-dim" style="background-color:#2E1712"></span><div class="wp-block-cover__inner-container">' . "\n"
		. $inner
		. '</div></div>'
	);
}

/**
 * Cómo te ayudamos: the home dark three-column block (title + text per column, no buttons),
 * with a closing line under the columns.
 *
 * @param array $a pattern, name, label, title, columns [ [ title, text ] ], closing.
 * @return string
 */
function laborde_servicio_ayudamos( $a ) {
	$cols = '';
	foreach ( $a['columns'] as $c ) {
		$cols .= laborde_srv_block(
			'column',
			array( 'className' => 'lm-ayuda' ),
			'<div class="wp-block-column lm-ayuda">' . "\n"
			. laborde_srv_block( 'heading', array( 'level' => 3, 'className' => 'lm-ayuda__title' ), '<h3 class="wp-block-heading lm-ayuda__title">' . esc_html( $c[0] ) . '</h3>' )
			. laborde_srv_block( 'paragraph', array( 'className' => 'lm-ayuda__text' ), '<p class="lm-ayuda__text">' . esc_html( $c[1] ) . '</p>' )
			. '</div>'
		);
	}
	$inner = laborde_section_head( $a['label'], $a['title'] )
		. laborde_srv_block( 'separator', array( 'className' => 'lm-ayudamos__rule' ), '<hr class="wp-block-separator has-alpha-channel-opacity lm-ayudamos__rule"/>' )
		. laborde_srv_block(
			'columns',
			array(
				'className' => 'lm-ayudamos__columns',
				'style'     => array( 'spacing' => array( 'blockGap' => array( 'left' => '40px' ) ) ),
			),
			'<div class="wp-block-columns lm-ayudamos__columns">' . "\n" . $cols . '</div>'
		)
		. laborde_srv_block( 'paragraph', array( 'className' => 'lm-ayudamos__closing' ), '<p class="lm-ayudamos__closing">' . esc_html( $a['closing'] ) . '</p>' );
	return laborde_srv_section( laborde_srv_section_attrs( $a['pattern'], $a['name'], 'ayudamos', 'lm-ayudamos lm-ayudamos--servicio', 'marro-fosc' ), $inner );
}

/**
 * Tipos de activo: one card per asset type (the About contact cards: title linking to the sector
 * page, one line, arrow), three per row.
 *
 * @param array $a pattern, name, label, title, cards [ [ title, text, url ] ], note (optional
 *                 paragraph under the cards).
 * @return string
 */
function laborde_servicio_activos( $a ) {
	$cards = '';
	foreach ( $a['cards'] as $c ) {
		$cards .= laborde_srv_block(
			'group',
			array(
				'className'       => 'lm-acceso',
				'backgroundColor' => 'blanc',
				'layout'          => array( 'type' => 'default' ),
			),
			'<div class="wp-block-group lm-acceso has-blanc-background-color has-background">' . "\n"
			. laborde_srv_block( 'heading', array( 'level' => 3, 'className' => 'lm-acceso__title' ), '<h3 class="wp-block-heading lm-acceso__title"><a href="' . esc_url( $c[2] ) . '">' . esc_html( $c[0] ) . '</a></h3>' )
			. laborde_srv_block( 'paragraph', array( 'className' => 'lm-acceso__text' ), '<p class="lm-acceso__text">' . esc_html( $c[1] ) . '</p>' )
			. '</div>'
		);
	}
	$inner = laborde_section_head( $a['label'], $a['title'] )
		. laborde_srv_block(
			'group',
			array(
				'className' => 'lm-accesos',
				'layout'    => array(
					'type'        => 'grid',
					'columnCount' => 3,
				),
			),
			'<div class="wp-block-group lm-accesos">' . "\n" . $cards . '</div>'
		);
	if ( ! empty( $a['note'] ) ) {
		$inner .= laborde_srv_block( 'paragraph', array( 'className' => 'lm-activos__nota' ), '<p class="lm-activos__nota">' . wp_kses( $a['note'], array( 'a' => array( 'href' => array() ) ) ) . '</p>' );
	}
	return laborde_srv_section( laborde_srv_section_attrs( $a['pattern'], $a['name'], 'activos', 'lm-activos', 'blanc-trencat' ), $inner );
}

/**
 * Cómo trabajamos: the six steps of an operation, numbered, three per row, with a closing line.
 *
 * @param array $a pattern, name, label, title, steps [ [ title, text ] ], closing.
 * @return string
 */
function laborde_servicio_trabajamos( $a ) {
	$steps = '';
	foreach ( $a['steps'] as $i => $s ) {
		$steps .= laborde_srv_block(
			'group',
			array(
				'className' => 'lm-paso',
				'layout'    => array( 'type' => 'default' ),
			),
			'<div class="wp-block-group lm-paso">' . "\n"
			. laborde_srv_block( 'paragraph', array( 'className' => 'lm-paso__num' ), '<p class="lm-paso__num">' . esc_html( sprintf( '%02d', $i + 1 ) ) . '</p>' )
			. laborde_srv_block( 'heading', array( 'level' => 3, 'className' => 'lm-paso__title' ), '<h3 class="wp-block-heading lm-paso__title">' . esc_html( $s[0] ) . '</h3>' )
			. laborde_srv_block( 'paragraph', array( 'className' => 'lm-paso__text' ), '<p class="lm-paso__text">' . esc_html( $s[1] ) . '</p>' )
			. '</div>'
		);
	}
	$inner = laborde_section_head( $a['label'], $a['title'] )
		. laborde_srv_block(
			'group',
			array(
				'className' => 'lm-pasos',
				'layout'    => array(
					'type'        => 'grid',
					'columnCount' => 3,
				),
			),
			'<div class="wp-block-group lm-pasos">' . "\n" . $steps . '</div>'
		)
		. laborde_srv_block( 'paragraph', array( 'className' => 'lm-pasos__closing' ), '<p class="lm-pasos__closing">' . esc_html( $a['closing'] ) . '</p>' );
	return laborde_srv_section( laborde_srv_section_attrs( $a['pattern'], $a['name'], 'trabajamos', 'lm-trabajamos', 'blanc' ), $inner );
}

/**
 * Preguntas frecuentes: the About accordion (core Details; laborde-core builds FAQPage from it),
 * with the invitation to write on the left.
 *
 * @param array $a pattern, name, label, title, aside, button [ label, url ], items [ [ q, a ] ].
 * @return string
 */
function laborde_servicio_faq( $a ) {
	$items = '';
	foreach ( $a['items'] as $f ) {
		$items .= laborde_srv_block(
			'details',
			array( 'className' => 'lm-faq__item' ),
			'<details class="wp-block-details lm-faq__item"><summary>' . esc_html( $f[0] ) . '</summary>' . "\n"
			. laborde_srv_block( 'paragraph', array(), '<p>' . esc_html( $f[1] ) . '</p>' )
			. '</details>'
		);
	}
	$aside = laborde_srv_block(
		'group',
		array(
			'className' => 'lm-faq__aside',
			'layout'    => array(
				'type'        => 'flex',
				'orientation' => 'vertical',
			),
		),
		'<div class="wp-block-group lm-faq__aside">' . "\n"
		. laborde_srv_block( 'paragraph', array( 'className' => 'lm-faq__aside-text' ), '<p class="lm-faq__aside-text">' . esc_html( $a['aside'] ) . '</p>' )
		. laborde_srv_block(
			'buttons',
			array(),
			'<div class="wp-block-buttons">' . "\n"
			. laborde_srv_block( 'button', array( 'className' => 'is-style-lm-outline' ), '<div class="wp-block-button is-style-lm-outline"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $a['button'][1] ) . '">' . esc_html( $a['button'][0] ) . '</a></div>' )
			. '</div>'
		)
		. '</div>'
	);
	$inner = laborde_section_head( $a['label'], $a['title'] )
		. laborde_srv_block(
			'group',
			array(
				'className' => 'lm-faq__row',
				'layout'    => array(
					'type'              => 'flex',
					'flexWrap'          => 'nowrap',
					'justifyContent'    => 'space-between',
					'verticalAlignment' => 'top',
				),
			),
			'<div class="wp-block-group lm-faq__row">' . "\n"
			. $aside
			. laborde_srv_block( 'group', array( 'className' => 'lm-faq__list', 'layout' => array( 'type' => 'default' ) ), '<div class="wp-block-group lm-faq__list">' . "\n" . $items . '</div>' )
			. '</div>'
		);
	return laborde_srv_section( laborde_srv_section_attrs( $a['pattern'], $a['name'], 'preguntas', 'lm-faq', 'blanc' ), $inner );
}

/**
 * Contacto: the contact page's layout (heading, intro, ways in, details on the left; the form
 * card on the right). The ways in choose the form's option without leaving the page
 * (contacto.js), or with a reload when JS is off.
 *
 * @param array $a pattern, name, label, title, intro, optional accesos [ [ label, motivo ] ], more [ text, url ].
 * @return string
 */
function laborde_servicio_contacto( $a ) {
	$datos = array(
		array( __( 'Teléfono', 'laborde' ), '+34 933 183 663', 'tel:+34933183663' ),
		array( __( 'WhatsApp', 'laborde' ), __( 'Escríbenos por WhatsApp', 'laborde' ), 'https://wa.me/34933183663' ),
		array( __( 'Email', 'laborde' ), 'info@labordemarcet.com', 'mailto:info@labordemarcet.com' ),
	);
	$accesos = '';
	foreach ( ( $a['accesos'] ?? array() ) as $i => $ac ) {
		$class    = 0 === $i ? 'lm-btn lm-btn--orange' : 'is-style-lm-outline';
		$accesos .= laborde_srv_block( 'button', array( 'className' => $class ), '<div class="wp-block-button ' . $class . '"><a class="wp-block-button__link wp-element-button" href="?motivo=' . esc_attr( $ac[1] ) . '#contacto">' . esc_html( $ac[0] ) . '</a></div>' );
	}
	$dl = '';
	foreach ( $datos as $d ) {
		$target = 0 === strpos( $d[2], 'https' ) ? ' target="_blank" rel="noreferrer noopener"' : '';
		$dl    .= laborde_srv_block(
			'group',
			array(
				'className' => 'lm-contacto__dato',
				'layout'    => array( 'type' => 'default' ),
			),
			'<div class="wp-block-group lm-contacto__dato">' . "\n"
			. laborde_srv_block( 'paragraph', array( 'className' => 'lm-contacto__label' ), '<p class="lm-contacto__label">' . esc_html( $d[0] ) . '</p>' )
			. laborde_srv_block( 'paragraph', array( 'className' => 'lm-contacto__valor' ), '<p class="lm-contacto__valor"><a href="' . esc_url( $d[2] ) . '"' . $target . '>' . esc_html( $d[1] ) . '</a></p>' )
			. '</div>'
		);
	}
	$form = function_exists( 'laborde_contact_form_block' ) ? laborde_contact_form_block() : '';
	$info = laborde_srv_block(
		'group',
		array(
			'className' => 'lm-contacto__info',
			'layout'    => array( 'type' => 'default' ),
		),
		'<div class="wp-block-group lm-contacto__info">' . "\n"
		. laborde_section_head( $a['label'], $a['title'] )
		. laborde_srv_block( 'paragraph', array( 'className' => 'lm-contacto__intro' ), '<p class="lm-contacto__intro">' . esc_html( $a['intro'] ) . '</p>' )
		. ( $accesos ? laborde_srv_block( 'buttons', array( 'className' => 'lm-contacto__accesos' ), '<div class="wp-block-buttons lm-contacto__accesos">' . "\n" . $accesos . '</div>' ) : '' )
		. laborde_srv_block( 'group', array( 'className' => 'lm-contacto__datos', 'layout' => array( 'type' => 'default' ) ), '<div class="wp-block-group lm-contacto__datos">' . "\n" . $dl . '</div>' )
		. laborde_srv_block( 'paragraph', array( 'className' => 'lm-contacto__equipo' ), '<p class="lm-contacto__equipo"><a href="' . esc_url( $a['more'][1] ) . '">' . esc_html( $a['more'][0] ) . '</a></p>' )
		. '</div>'
	);
	$card = laborde_srv_block(
		'group',
		array(
			'className'       => 'lm-contacto__card',
			'backgroundColor' => 'gris-clar',
			'layout'          => array( 'type' => 'default' ),
		),
		'<div class="wp-block-group lm-contacto__card has-gris-clar-background-color has-background">' . "\n"
		. laborde_srv_block( 'heading', array( 'level' => 3, 'className' => 'lm-contacto__card-title' ), '<h3 class="wp-block-heading lm-contacto__card-title">' . esc_html__( 'Escríbenos', 'laborde' ) . '</h3>' )
		. $form
		. laborde_srv_block( 'paragraph', array( 'className' => 'lm-contacto__nota' ), '<p class="lm-contacto__nota">' . esc_html__( '* Campos obligatorios.', 'laborde' ) . '</p>' )
		. '</div>'
	);
	return laborde_srv_section( laborde_srv_section_attrs( $a['pattern'], $a['name'], 'contacto', 'lm-contacto lm-contacto--servicio', 'blanc-trencat' ), $info . $card );
}

/**
 * URL of a sector page (laborde_sector term archive), or the casos archive if the term is missing.
 *
 * @param string $slug Term slug.
 * @return string
 */
function laborde_srv_sector_url( $slug ) {
	$link = get_term_link( $slug, 'laborde_sector' );
	if ( is_wp_error( $link ) ) {
		$link = get_post_type_archive_link( 'caso' );
	}
	return $link ? $link : home_url( '/' );
}

/**
 * Service pages: SEO title from page meta laborde_seo_title and BreadcrumbList schema
 * (Inicio / Servicios / page); the meta description comes from laborde-core. Only on pages that set
 * laborde_seo_title, so the rest of the site is untouched (and an SEO plugin can take over later).
 */
function laborde_srv_seo_page() {
	if ( ! is_page() ) {
		return 0;
	}
	$id = get_queried_object_id();
	return ( $id && get_post_meta( $id, 'laborde_seo_title', true ) ) ? $id : 0;
}

add_filter(
	'pre_get_document_title',
	function ( $title ) {
		$id = laborde_srv_seo_page();
		return $id ? (string) get_post_meta( $id, 'laborde_seo_title', true ) : $title;
	},
	20
);

add_action(
	'wp_head',
	function () {
		$id = laborde_srv_seo_page();
		if ( ! $id ) {
			return;
		}
		$post = get_post( $id );
		// The meta description (from the excerpt) is printed by laborde-core for every page.
		$items = array(
			array( 'name' => 'Inicio', 'item' => home_url( '/' ) ),
		);
		// A draft parent (Servicios has no page yet) has no public URL, so it's left out.
		if ( $post->post_parent && 'publish' === get_post_status( $post->post_parent ) ) {
			$items[] = array( 'name' => html_entity_decode( get_the_title( $post->post_parent ), ENT_QUOTES, 'UTF-8' ), 'item' => get_permalink( $post->post_parent ) );
		}
		$items[] = array( 'name' => html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' ), 'item' => get_permalink( $post ) );
		$list    = array();
		foreach ( $items as $i => $it ) {
			$list[] = array(
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'name'     => $it['name'],
				'item'     => $it['item'],
			);
		}
		$schema = array(
			'@context'        => 'https://schema.org',
			'@type'           => 'BreadcrumbList',
			'itemListElement' => $list,
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
	},
	5
);
