<?php
/**
 * Extra fields on menu items (Appearance → Menus): photo, sector icon and, on top-level items,
 * what the megamenu panel shows on the right. The row text is WordPress's own Description field.
 * The theme (laborde) reads these to draw the desktop megamenu and the mobile menu.
 *
 * Meta keys (on nav_menu_item posts):
 *   _laborde_menu_photo  attachment ID
 *   _laborde_menu_icon   one of laborde_core_menu_icons() keys
 *   _laborde_menu_side   '' (photo) or 'card' (the Servicios contact card)
 *
 * @package laborde-core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sector icons offered on menu items (files live in the theme, assets/images/sectores/).
 *
 * @return array slug => label
 */
function laborde_core_menu_icons() {
	return array(
		'retail'    => __( 'Retail', 'laborde-core' ),
		'oficinas'  => __( 'Oficinas', 'laborde-core' ),
		'hoteles'   => __( 'Hoteles', 'laborde-core' ),
		'logistico' => __( 'Logístico e industrial', 'laborde-core' ),
		'living'    => __( 'Living', 'laborde-core' ),
	);
}

/**
 * Fields under each menu item.
 *
 * @param int     $item_id Menu item ID.
 * @param WP_Post $item    Menu item.
 * @param int     $depth   Depth (0 = top level).
 */
function laborde_core_menu_item_fields( $item_id, $item, $depth ) {
	$photo = (int) get_post_meta( $item_id, '_laborde_menu_photo', true );
	$icon  = (string) get_post_meta( $item_id, '_laborde_menu_icon', true );
	$side  = (string) get_post_meta( $item_id, '_laborde_menu_side', true );
	$thumb = $photo ? wp_get_attachment_image_url( $photo, 'thumbnail' ) : '';
	wp_nonce_field( 'laborde_menu_fields', 'laborde_menu_nonce', false );
	?>
	<div class="laborde-menu-fields description-wide" style="margin:8px 0 12px;padding:10px 12px;background:#f6f7f7;border-left:3px solid #ff6400">
		<p style="margin:0 0 6px"><strong><?php esc_html_e( 'Megamenú (Laborde Marcet)', 'laborde-core' ); ?></strong></p>

		<div class="laborde-menu-photo" style="margin:0 0 10px">
			<span style="display:block;margin-bottom:4px">
				<?php
				echo 0 === $depth
					? esc_html__( 'Foto por defecto del panel', 'laborde-core' )
					: esc_html__( 'Foto al pasar el ratón por esta fila', 'laborde-core' );
				?>
			</span>
			<input type="hidden" class="laborde-menu-photo__id" name="laborde_menu_photo[<?php echo esc_attr( $item_id ); ?>]" value="<?php echo esc_attr( $photo ? $photo : '' ); ?>">
			<img class="laborde-menu-photo__preview" src="<?php echo esc_url( $thumb ); ?>" alt="" style="display:<?php echo $thumb ? 'block' : 'none'; ?>;width:96px;height:64px;object-fit:cover;margin:0 0 6px;border-radius:4px">
			<button type="button" class="button laborde-menu-photo__choose"><?php esc_html_e( 'Elegir foto', 'laborde-core' ); ?></button>
			<button type="button" class="button-link laborde-menu-photo__remove" style="margin-left:8px;display:<?php echo $photo ? 'inline' : 'none'; ?>"><?php esc_html_e( 'Quitar', 'laborde-core' ); ?></button>
		</div>

		<label style="display:block;margin:0 0 10px">
			<?php esc_html_e( 'Icono (filas de Sectores)', 'laborde-core' ); ?><br>
			<select name="laborde_menu_icon[<?php echo esc_attr( $item_id ); ?>]">
				<option value=""><?php esc_html_e( 'Sin icono', 'laborde-core' ); ?></option>
				<?php foreach ( laborde_core_menu_icons() as $slug => $label ) : ?>
					<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $icon, $slug ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>

		<?php if ( 0 === $depth ) : ?>
			<label style="display:block">
				<?php esc_html_e( 'Derecha del panel', 'laborde-core' ); ?><br>
				<select name="laborde_menu_side[<?php echo esc_attr( $item_id ); ?>]">
					<option value="" <?php selected( $side, '' ); ?>><?php esc_html_e( 'Foto (cambia al pasar por cada fila)', 'laborde-core' ); ?></option>
					<option value="card" <?php selected( $side, 'card' ); ?>><?php esc_html_e( 'Tarjeta de contacto', 'laborde-core' ); ?></option>
				</select>
			</label>
			<p class="description" style="margin:6px 0 0"><?php esc_html_e( 'Si este elemento tiene subelementos, abre un panel: el título es el del elemento y el subtítulo su descripción.', 'laborde-core' ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}
add_action( 'wp_nav_menu_item_custom_fields', 'laborde_core_menu_item_fields', 10, 3 );

/**
 * Save the fields.
 *
 * @param int $menu_id         Menu ID.
 * @param int $menu_item_db_id Menu item ID.
 */
function laborde_core_save_menu_item_fields( $menu_id, $menu_item_db_id ) {
	if ( ! isset( $_POST['laborde_menu_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['laborde_menu_nonce'] ) ), 'laborde_menu_fields' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	// phpcs:disable WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitised per field below.
	$photos = isset( $_POST['laborde_menu_photo'] ) ? (array) wp_unslash( $_POST['laborde_menu_photo'] ) : array();
	$icons  = isset( $_POST['laborde_menu_icon'] ) ? (array) wp_unslash( $_POST['laborde_menu_icon'] ) : array();
	$sides  = isset( $_POST['laborde_menu_side'] ) ? (array) wp_unslash( $_POST['laborde_menu_side'] ) : array();
	// phpcs:enable

	// Only items whose fields were on the page (a partial save must not wipe the others).
	if ( ! array_key_exists( $menu_item_db_id, $photos ) && ! array_key_exists( $menu_item_db_id, $icons ) ) {
		return;
	}

	$photo = absint( $photos[ $menu_item_db_id ] ?? 0 );
	if ( $photo && 'attachment' === get_post_type( $photo ) ) {
		update_post_meta( $menu_item_db_id, '_laborde_menu_photo', $photo );
	} else {
		delete_post_meta( $menu_item_db_id, '_laborde_menu_photo' );
	}

	$icon = sanitize_key( $icons[ $menu_item_db_id ] ?? '' );
	if ( isset( laborde_core_menu_icons()[ $icon ] ) ) {
		update_post_meta( $menu_item_db_id, '_laborde_menu_icon', $icon );
	} else {
		delete_post_meta( $menu_item_db_id, '_laborde_menu_icon' );
	}

	if ( array_key_exists( $menu_item_db_id, $sides ) ) {
		if ( 'card' === sanitize_key( $sides[ $menu_item_db_id ] ) ) {
			update_post_meta( $menu_item_db_id, '_laborde_menu_side', 'card' );
		} else {
			delete_post_meta( $menu_item_db_id, '_laborde_menu_side' );
		}
	}
}
add_action( 'wp_update_nav_menu_item', 'laborde_core_save_menu_item_fields', 10, 2 );

/**
 * Media picker on the Menus screen.
 *
 * @param string $hook Admin page.
 */
function laborde_core_menu_fields_assets( $hook ) {
	if ( 'nav-menus.php' !== $hook ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script(
		'laborde-core-menu-fields',
		plugins_url( 'assets/menu-fields.js', LABORDE_CORE_FILE ),
		array( 'jquery' ),
		LABORDE_CORE_VERSION,
		true
	);
}
add_action( 'admin_enqueue_scripts', 'laborde_core_menu_fields_assets' );

/**
 * Show "Description" and "CSS Classes" on the Menus screen by default (WordPress hides them).
 *
 * @param string[]  $hidden Hidden columns.
 * @param WP_Screen $screen Screen.
 * @return string[]
 */
function laborde_core_menu_default_columns( $hidden, $screen ) {
	if ( 'nav-menus' === $screen->id ) {
		$hidden = array_diff( $hidden, array( 'description', 'css-classes' ) );
	}
	return $hidden;
}
add_filter( 'default_hidden_columns', 'laborde_core_menu_default_columns', 10, 2 );
