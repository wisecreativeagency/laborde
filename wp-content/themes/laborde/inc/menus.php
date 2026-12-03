<?php
/**
 * Menus managed in Appearance → Menus.
 *
 * - "primary" draws the header navigation, the desktop megamenu panels (every top-level item
 *   with sub-items gets a panel) and, through assets/js/mobile-menu.js, the mobile menu.
 * - "footer-1/2/3" draw the footer's three link columns.
 *
 * Per-item photo, icon and panel side come from the laborde-core plugin (includes/menu-fields.php);
 * the row text is the item's Description. Rendering goes through the dynamic block laborde/menu,
 * so the header and footer parts stay current even if they are saved in the Site Editor.
 * The markup is core Navigation / Group / Image blocks with the same classes as before.
 *
 * @package laborde
 */

defined( 'ABSPATH' ) || exit;

/**
 * Menu locations (this also brings back Appearance → Menus for the block theme).
 */
function laborde_register_menus() {
	register_nav_menus(
		array(
			'primary'  => __( 'Menú principal (cabecera, megamenú y menú móvil)', 'laborde' ),
			'footer-1' => __( 'Pie · columna 1 (Laborde Marcet)', 'laborde' ),
			'footer-2' => __( 'Pie · columna 2 (Sectores)', 'laborde' ),
			'footer-3' => __( 'Pie · columna 3 (Servicios)', 'laborde' ),
		)
	);
}
add_action( 'after_setup_theme', 'laborde_register_menus' );

/**
 * The menu at a location as a tree.
 *
 * @param string $location Location slug.
 * @return array[] Items: id, title, url, target, description, classes, photo, icon, side, children.
 */
function laborde_menu_tree( $location ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return array();
	}
	$items = wp_get_nav_menu_items( $locations[ $location ], array( 'update_post_term_cache' => false ) );
	if ( empty( $items ) ) {
		return array();
	}
	$by_parent = array();
	foreach ( $items as $item ) {
		$by_parent[ (int) $item->menu_item_parent ][] = $item;
	}
	$build = static function ( $parent ) use ( &$build, $by_parent ) {
		$out = array();
		foreach ( $by_parent[ $parent ] ?? array() as $item ) {
			$out[] = array(
				'id'          => (int) $item->ID,
				'title'       => wp_strip_all_tags( $item->title ),
				'url'         => (string) $item->url,
				'target'      => (string) $item->target,
				'description' => trim( (string) $item->description ),
				'classes'     => array_values( array_filter( array_map( 'sanitize_html_class', (array) $item->classes ) ) ),
				'photo'       => (int) get_post_meta( $item->ID, '_laborde_menu_photo', true ),
				'icon'        => (string) get_post_meta( $item->ID, '_laborde_menu_icon', true ),
				'side'        => (string) get_post_meta( $item->ID, '_laborde_menu_side', true ),
				'children'    => $build( (int) $item->ID ),
			);
		}
		return $out;
	};
	return $build( 0 );
}

/**
 * Navigation block markup (core/navigation + navigation-link) for a list of items.
 *
 * @param array[] $items     Items from laborde_menu_tree().
 * @param array   $nav_attrs Navigation block attributes.
 * @param bool    $panels    Add the megamenu classes to items with sub-items.
 * @return string Rendered HTML.
 */
function laborde_menu_navigation( $items, $nav_attrs, $panels ) {
	$links = '';
	foreach ( $items as $item ) {
		$classes = $item['classes'];
		if ( $panels && $item['children'] ) {
			$classes[] = 'lm-has-menu';
			$classes[] = 'lm-mega-for-' . $item['id'];
		}
		$attrs = array(
			'label' => esc_html( $item['title'] ),
			'url'   => $item['url'],
			'kind'  => 'custom',
		);
		if ( $classes ) {
			$attrs['className'] = implode( ' ', $classes );
		}
		if ( '_blank' === $item['target'] ) {
			$attrs['opensInNewTab'] = true;
		}
		$links .= '<!-- wp:navigation-link ' . serialize_block_attributes( $attrs ) . ' /-->' . "\n";
	}
	return do_blocks( '<!-- wp:navigation ' . serialize_block_attributes( $nav_attrs ) . ' -->' . "\n" . $links . '<!-- /wp:navigation -->' );
}

/**
 * Sector icons: slug => [ file, display width at 26px tall ].
 *
 * @return array
 */
function laborde_menu_icons() {
	return array(
		'retail'    => array( 'ic-retail-orange.svg', 28.4 ),
		'oficinas'  => array( 'ic-oficinas-orange.svg', 29.1 ),
		'hoteles'   => array( 'ic-hoteles-orange.svg', 25.2 ),
		'logistico' => array( 'ic-logistico-orange.svg', 24.8 ),
		'living'    => array( 'ic-living-orange.svg', 32.2 ),
	);
}

/**
 * The Servicios contact card: a synced pattern (Appearance → Editor → Patterns,
 * "Tarjeta del megamenú"), found by its slug.
 *
 * @return int Pattern ID or 0.
 */
function laborde_menu_card_id() {
	$card = get_page_by_path( 'laborde-tarjeta-megamenu', OBJECT, 'wp_block' );
	return ( $card && 'publish' === $card->post_status ) ? (int) $card->ID : 0;
}

/**
 * Megamenu panels for every top-level item with sub-items (block markup, then rendered).
 * Panel: title (item) + subtitle (description) | rows (sub-items) | photo or contact card.
 *
 * @param array[] $items Items from laborde_menu_tree().
 * @return string Rendered HTML.
 */
function laborde_menu_panels( $items ) {
	$image = static function ( $id, $class ) {
		$src = $id ? wp_get_attachment_image_url( $id, 'full' ) : '';
		if ( ! $src ) {
			return '';
		}
		return '<!-- wp:image {"id":' . (int) $id . ',"sizeSlug":"full","linkDestination":"none","className":"' . $class . '"} -->' . "\n"
			. '<figure class="wp-block-image size-full ' . $class . '"><img src="' . esc_url( $src ) . '" alt="" class="wp-image-' . (int) $id . '"/></figure>' . "\n"
			. '<!-- /wp:image -->' . "\n";
	};
	$icons = laborde_menu_icons();
	$icon  = static function ( $slug ) use ( $icons ) {
		if ( ! isset( $icons[ $slug ] ) ) {
			return '';
		}
		$w = $icons[ $slug ][1] . 'px';
		return '<!-- wp:image {"width":"' . $w . '","height":"26px","sizeSlug":"full","linkDestination":"none","className":"lm-mega__row-icon"} -->' . "\n"
			. '<figure class="wp-block-image size-full is-resized lm-mega__row-icon"><img src="' . esc_url( get_theme_file_uri( 'assets/images/sectores/' . $icons[ $slug ][0] ) ) . '" alt="" style="width:' . $w . ';height:26px"/></figure>' . "\n"
			. '<!-- /wp:image -->' . "\n";
	};
	$para = static function ( $class, $html ) {
		return '<!-- wp:paragraph {"className":"' . $class . '"} -->' . "\n" . '<p class="' . $class . '">' . $html . '</p>' . "\n" . '<!-- /wp:paragraph -->' . "\n";
	};
	$group_open  = static function ( $class, $anchor = '' ) {
		$attrs = array( 'className' => $class, 'layout' => array( 'type' => 'default' ) );
		if ( $anchor ) {
			$attrs = array( 'anchor' => $anchor ) + $attrs;
		}
		return '<!-- wp:group ' . serialize_block_attributes( $attrs ) . ' -->' . "\n"
			. '<div' . ( $anchor ? ' id="' . esc_attr( $anchor ) . '"' : '' ) . ' class="wp-block-group ' . esc_attr( $class ) . '">' . "\n";
	};
	$group_close = '</div>' . "\n" . '<!-- /wp:group -->' . "\n";

	$out = '';
	foreach ( $items as $item ) {
		if ( ! $item['children'] ) {
			continue;
		}
		$out .= $group_open( 'lm-mega', 'lm-mega-' . $item['id'] );
		$out .= $group_open( 'lm-mega__inner' );

		// Left: title + subtitle.
		$out .= $group_open( 'lm-mega__intro' );
		$out .= $para( 'lm-mega__title', esc_html( $item['title'] ) );
		if ( '' !== $item['description'] ) {
			$out .= $para( 'lm-mega__subtitle', esc_html( $item['description'] ) );
		}
		$out .= $group_close;

		// Middle: rows.
		$out .= $group_open( 'lm-mega__list' );
		foreach ( $item['children'] as $row ) {
			$target = '_blank' === $row['target'] ? ' target="_blank" rel="noopener"' : '';
			$out   .= $group_open( 'lm-mega__row' );
			$out   .= $para( 'lm-mega__row-title', '<a href="' . esc_url( $row['url'] ) . '"' . $target . '>' . esc_html( $row['title'] ) . '</a>' );
			if ( '' !== $row['description'] ) {
				$out .= $para( 'lm-mega__row-text', esc_html( $row['description'] ) );
			}
			$out .= $icon( $row['icon'] );
			$out .= $image( $row['photo'], 'lm-mega__row-img' );
			$out .= $group_close;
		}
		$out .= $group_close;

		// Right: the contact card, or the default photo (megamenu.js stacks the row photos on it).
		$card = 'card' === $item['side'] ? laborde_menu_card_id() : 0;
		if ( $card ) {
			$out .= '<!-- wp:block {"ref":' . $card . '} /-->' . "\n";
		} else {
			$out .= $image( $item['photo'], 'lm-mega__media' );
		}

		$out .= $group_close; // inner.
		$out .= $group_close; // panel.
	}
	return do_blocks( $out );
}

/**
 * Render callback of laborde/menu.
 *
 * @param array $attributes location, variant (nav | mega | footer).
 * @return string HTML.
 */
function laborde_render_menu_block( $attributes ) {
	$location = sanitize_key( $attributes['location'] ?? 'primary' );
	$variant  = $attributes['variant'] ?? 'nav';
	$items    = laborde_menu_tree( $location );
	if ( ! $items ) {
		return '';
	}
	if ( 'mega' === $variant ) {
		return laborde_menu_panels( $items );
	}
	if ( 'footer' === $variant ) {
		return laborde_menu_navigation(
			$items,
			array(
				'overlayMenu' => 'never',
				'className'   => 'lm-footer__nav',
				'layout'      => array(
					'type'        => 'flex',
					'orientation' => 'vertical',
				),
			),
			false
		);
	}
	return laborde_menu_navigation(
		$items,
		array(
			'overlayMenu' => 'never',
			'className'   => 'lm-nav',
			'layout'      => array(
				'type'           => 'flex',
				'flexWrap'       => 'nowrap',
				'justifyContent' => 'space-between',
			),
		),
		true
	);
}

/**
 * The laborde/menu block (no inserter: it is placed by the header and footer patterns).
 */
function laborde_register_menu_block() {
	wp_register_script(
		'laborde-menu-block',
		get_theme_file_uri( 'assets/js/menu-block.js' ),
		array( 'wp-blocks', 'wp-element', 'wp-block-editor' ),
		wp_get_theme()->get( 'Version' ),
		true
	);
	register_block_type(
		'laborde/menu',
		array(
			'api_version'           => 3,
			'title'                 => __( 'Menú (Apariencia → Menús)', 'laborde' ),
			'category'              => 'theme',
			'attributes'            => array(
				'location' => array(
					'type'    => 'string',
					'default' => 'primary',
				),
				'variant'  => array(
					'type'    => 'string',
					'default' => 'nav',
				),
			),
			'supports'              => array(
				'html'     => false,
				'inserter' => false,
			),
			'render_callback'       => 'laborde_render_menu_block',
			'editor_script_handles' => array( 'laborde-menu-block' ),
		)
	);
}
add_action( 'init', 'laborde_register_menu_block' );
