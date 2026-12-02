<?php
/**
 * Title: Home · Marcas
 * Slug: laborde/home-marcas
 * Categories: laborde
 * Description: Brand logos that trusted Laborde Marcet, as a slow marquee (Figma "Marcas").
 * Viewport Width: 1440
 *
 * Logos are media library images tagged with the meta "laborde_logo" (slug), so the pattern
 * works on any copy of the site. Sizes are the Figma display boxes; images fit inside them.
 *
 * @package laborde
 */

// slug => Figma display box (width, height), in Figma order.
$laborde_logos = array(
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

$laborde_logo_ids = array();
foreach ( get_posts(
	array(
		'post_type'      => 'attachment',
		'post_status'    => 'inherit',
		'posts_per_page' => 50,
		'meta_key'       => 'laborde_logo', // phpcs:ignore WordPress.DB.SlowDBQuery
		'fields'         => 'ids',
	)
) as $laborde_logo_id ) {
	$laborde_logo_ids[ get_post_meta( $laborde_logo_id, 'laborde_logo', true ) ] = $laborde_logo_id;
}
?>
<!-- wp:group {"templateLock":"contentOnly","metadata":{"name":"Home · Marcas","patternName":"laborde/home-marcas"},"align":"full","className":"lm-marcas","backgroundColor":"blanc-trencat","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull lm-marcas has-blanc-trencat-background-color has-background">

	<!-- wp:paragraph {"className":"lm-marcas__label"} -->
	<p class="lm-marcas__label"><?php esc_html_e( 'Marcas que han confiado en nosotros', 'laborde' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"className":"lm-marcas__track","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
	<div class="wp-block-group lm-marcas__track">
	<?php
	foreach ( $laborde_logos as $laborde_slug => $laborde_box ) :
		if ( empty( $laborde_logo_ids[ $laborde_slug ] ) ) {
			continue;
		}
		$laborde_id  = (int) $laborde_logo_ids[ $laborde_slug ];
		$laborde_src = wp_get_attachment_image_url( $laborde_id, 'full' );
		$laborde_alt = get_post_meta( $laborde_id, '_wp_attachment_image_alt', true );
		$laborde_w   = $laborde_box[0] . 'px';
		$laborde_h   = $laborde_box[1] . 'px';
		?>
		<!-- wp:image {"id":<?php echo $laborde_id; ?>,"width":"<?php echo $laborde_w; ?>","height":"<?php echo $laborde_h; ?>","scale":"contain","sizeSlug":"full","linkDestination":"none","className":"lm-marca"} -->
		<figure class="wp-block-image size-full is-resized lm-marca"><img src="<?php echo esc_url( $laborde_src ); ?>" alt="<?php echo esc_attr( $laborde_alt ); ?>" class="wp-image-<?php echo $laborde_id; ?>" style="object-fit:contain;width:<?php echo $laborde_w; ?>;height:<?php echo $laborde_h; ?>"/></figure>
		<!-- /wp:image -->
	<?php endforeach; ?>
	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
