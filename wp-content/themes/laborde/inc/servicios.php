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

	// Breadcrumb: Inicio > Servicios > page. «Servicios» has no page of its own (the menu
	// item only opens the dropdown), so it is plain text.
	$crumbs = '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Inicio', 'laborde' ) . '</a>'
		. '<span aria-hidden="true">/</span>' . esc_html__( 'Servicios', 'laborde' )
		. '<span aria-hidden="true">/</span>' . esc_html( $a['page'] );

	$buttons = '';
	foreach ( array_slice( $a['buttons'], 0, 2 ) as $i => $b ) {
		$class    = 0 === $i ? 'lm-btn lm-btn--orange' : 'lm-btn lm-btn--light';
		$buttons .= '<!-- wp:button {"className":"' . $class . '"} -->' . "\n"
			. '<div class="wp-block-button ' . $class . '"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $b[1] ) . '">' . esc_html( $b[0] ) . '</a></div>' . "\n"
			. '<!-- /wp:button -->' . "\n";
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
