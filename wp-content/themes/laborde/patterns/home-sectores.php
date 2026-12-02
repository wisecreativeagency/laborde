<?php
/**
 * Title: Home · Sectores
 * Slug: laborde/home-sectores
 * Categories: laborde
 * Description: Five sector cards in a bento grid, each linking to its sector archive (Figma "Sectores", proposal 1; Retail first at the client's request).
 * Viewport Width: 1440
 *
 * Photos are media library images tagged with the meta "laborde_sector_photo"; links come
 * from the laborde_sector taxonomy (laborde-core plugin), so they follow slug changes.
 *
 * @package laborde
 */

// Order = grid order: tall left, top middle, top right, bottom middle, bottom right.
$laborde_sectores = array(
	array(
		'photo' => 'retail',
		'term'  => 'retail',
		'title' => __( 'Retail', 'laborde' ),
		'text'  => __( 'En rentabilidad y para usuario que compra', 'laborde' ),
		'icon'  => array( 'ic-retail.svg', 47.4912, 43.5 ),
		'focal' => array( 0.35, 0.5 ), // keeps the lit shop front in the tall card.
		'span'  => array( 'rowSpan' => 2 ),
	),
	array(
		'photo' => 'oficinas',
		'term'  => 'oficinas',
		'title' => __( 'Oficinas', 'laborde' ),
		'text'  => __( 'En rentabilidad y para usuario que compra', 'laborde' ),
		'icon'  => array( 'ic-oficinas.svg', 57, 51 ),
		'focal' => null,
		'span'  => array( 'columnSpan' => 2 ),
	),
	array(
		'photo' => 'hoteles',
		'term'  => 'hoteles',
		'title' => __( 'Hoteles', 'laborde' ),
		'text'  => __( 'Hospitality', 'laborde' ),
		'icon'  => array( 'ic-hoteles.svg', 47, 48.5 ),
		'focal' => null,
		'span'  => null,
	),
	array(
		'photo' => 'logistico',
		'term'  => 'logistica',
		'title' => __( 'Logístico e industrial', 'laborde' ),
		'text'  => __( 'Naves, naves vacías y suelo', 'laborde' ),
		'icon'  => array( 'ic-logistico.svg', 40.5, 42.5 ),
		'focal' => null,
		'span'  => null,
	),
	array(
		'photo' => 'living',
		'term'  => 'living',
		'title' => __( 'Living', 'laborde' ),
		'text'  => __( 'Residencial y residencias', 'laborde' ),
		'icon'  => array( 'ic-living.svg', 58.83, 47.5 ),
		'focal' => null,
		'span'  => array( 'columnSpan' => 2 ),
	),
);

$laborde_photo_ids = array();
foreach ( get_posts(
	array(
		'post_type'      => 'attachment',
		'post_status'    => 'inherit',
		'posts_per_page' => 20,
		'meta_key'       => 'laborde_sector_photo', // phpcs:ignore WordPress.DB.SlowDBQuery
		'fields'         => 'ids',
	)
) as $laborde_photo_id ) {
	$laborde_photo_ids[ get_post_meta( $laborde_photo_id, 'laborde_sector_photo', true ) ] = $laborde_photo_id;
}
?>
<!-- wp:group {"align":"full","className":"lm-sectores","backgroundColor":"gris-clar","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull lm-sectores has-gris-clar-background-color has-background">

	<!-- wp:paragraph {"className":"lm-eyebrow"} -->
	<p class="lm-eyebrow"><?php esc_html_e( 'Sectores', 'laborde' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"className":"lm-sectores__title"} -->
	<h2 class="wp-block-heading lm-sectores__title"><?php esc_html_e( 'Especialistas por tipo de activo', 'laborde' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:group {"className":"lm-sectores__grid","layout":{"type":"grid","columnCount":4}} -->
	<div class="wp-block-group lm-sectores__grid">
	<?php
	foreach ( $laborde_sectores as $laborde_i => $laborde_s ) :
		$laborde_id   = (int) ( $laborde_photo_ids[ $laborde_s['photo'] ] ?? 0 );
		$laborde_url  = $laborde_id ? wp_get_attachment_image_url( $laborde_id, 'full' ) : '';
		$laborde_link = get_term_link( $laborde_s['term'], 'laborde_sector' );
		$laborde_link = is_wp_error( $laborde_link ) ? home_url( '/' ) : $laborde_link;
		$laborde_icon = get_theme_file_uri( 'assets/images/sectores/' . $laborde_s['icon'][0] );
		// Every icon 47px tall, width from its own ratio, so titles line up across a row.
		$laborde_iw   = round( $laborde_s['icon'][1] * 47 / $laborde_s['icon'][2], 1 ) . 'px';
		$laborde_ih   = '47px';

		$laborde_attrs = array(
			'url'                => $laborde_url,
			'id'                 => $laborde_id,
			'dimRatio'           => 25,
			'customOverlayColor' => '#2E1712',
			'isUserOverlayColor' => true,
			'contentPosition'    => 'bottom left',
			'sizeSlug'           => 'full',
			'className'          => 'lm-sector lm-sector--' . $laborde_s['photo'],
			'layout'             => array( 'type' => 'default' ),
		);
		$laborde_pos = '';
		if ( $laborde_s['focal'] ) {
			$laborde_attrs['focalPoint'] = array(
				'x' => $laborde_s['focal'][0],
				'y' => $laborde_s['focal'][1],
			);
			$laborde_pos = ( $laborde_s['focal'][0] * 100 ) . '% ' . ( $laborde_s['focal'][1] * 100 ) . '%';
		}
		if ( $laborde_s['span'] ) {
			$laborde_attrs['style'] = array( 'layout' => $laborde_s['span'] );
		}
		?>
		<!-- wp:cover <?php echo wp_json_encode( $laborde_attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?> -->
		<div class="wp-block-cover has-custom-content-position is-position-bottom-left lm-sector lm-sector--<?php echo esc_attr( $laborde_s['photo'] ); ?>"><img class="wp-block-cover__image-background wp-image-<?php echo $laborde_id; ?> size-full" alt="" src="<?php echo esc_url( $laborde_url ); ?>"<?php echo $laborde_pos ? ' style="object-position:' . esc_attr( $laborde_pos ) . '"' : ''; ?> data-object-fit="cover"<?php echo $laborde_pos ? ' data-object-position="' . esc_attr( $laborde_pos ) . '"' : ''; ?>/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-30 has-background-dim" style="background-color:#2E1712"></span><div class="wp-block-cover__inner-container">
			<!-- wp:image {"width":"<?php echo $laborde_iw; ?>","height":"<?php echo $laborde_ih; ?>","sizeSlug":"full","linkDestination":"none","className":"lm-sector__icon"} -->
			<figure class="wp-block-image size-full is-resized lm-sector__icon"><img src="<?php echo esc_url( $laborde_icon ); ?>" alt="" style="width:<?php echo $laborde_iw; ?>;height:<?php echo $laborde_ih; ?>"/></figure>
			<!-- /wp:image -->

			<!-- wp:heading {"level":3,"className":"lm-sector__title"} -->
			<h3 class="wp-block-heading lm-sector__title"><a href="<?php echo esc_url( $laborde_link ); ?>"><?php echo esc_html( $laborde_s['title'] ); ?></a></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"lm-sector__text"} -->
			<p class="lm-sector__text"><?php echo esc_html( $laborde_s['text'] ); ?></p>
			<!-- /wp:paragraph -->
		</div></div>
		<!-- /wp:cover -->
	<?php endforeach; ?>
	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
