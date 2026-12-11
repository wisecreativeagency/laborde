<?php
/**
 * Title: Home · Off-market
 * Slug: laborde/home-offmarket
 * Categories: laborde
 * Description: Full-width photo with the off-market tag, a centred heading, text and a call to action (Figma "Off-market").
 * Viewport Width: 1440
 *
 * The photo is the media library image tagged with the meta laborde_photo = offmarket.
 *
 * @package laborde
 */

$laborde_off_ids = get_posts(
	array(
		'post_type'      => 'attachment',
		'post_status'    => 'inherit',
		'posts_per_page' => 1,
		'meta_key'       => 'laborde_photo', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'     => 'offmarket', // phpcs:ignore WordPress.DB.SlowDBQuery
		'fields'         => 'ids',
	)
);
$laborde_off_id  = $laborde_off_ids ? (int) $laborde_off_ids[0] : 0;
$laborde_off_url = $laborde_off_id ? wp_get_attachment_image_url( $laborde_off_id, 'full' ) : '';
$laborde_off_alt = $laborde_off_id ? get_post_meta( $laborde_off_id, '_wp_attachment_image_alt', true ) : '';

$laborde_off_attrs = array(
	'templateLock'       => 'contentOnly',
	'metadata'           => array(
		'name'        => 'Home · Off-market',
		'patternName' => 'laborde/home-offmarket',
	),
	'url'                => $laborde_off_url,
	'id'                 => $laborde_off_id,
	'alt'                => $laborde_off_alt,
	'dimRatio'           => 72,
	'customOverlayColor' => '#2E1712',
	'isUserOverlayColor' => true,
	'minHeight'          => 759,
	'minHeightUnit'      => 'px',
	'sizeSlug'           => 'full',
	'align'              => 'full',
	'className'          => 'lm-offmarket',
	'layout'             => array( 'type' => 'default' ),
);
?>
<!-- wp:cover <?php echo wp_json_encode( $laborde_off_attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?> -->
<div class="wp-block-cover alignfull lm-offmarket" style="min-height:759px"><img class="wp-block-cover__image-background wp-image-<?php echo $laborde_off_id; ?> size-full" alt="<?php echo esc_attr( $laborde_off_alt ); ?>" src="<?php echo esc_url( $laborde_off_url ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-70 has-background-dim" style="background-color:#2E1712"></span><div class="wp-block-cover__inner-container">

	<!-- wp:paragraph {"className":"lm-tag"} -->
	<p class="lm-tag"><?php esc_html_e( 'Off-market', 'laborde' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"className":"lm-offmarket__content","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
	<div class="wp-block-group lm-offmarket__content">
		<!-- wp:heading {"textAlign":"center","className":"lm-offmarket__title"} -->
		<h2 class="wp-block-heading has-text-align-center lm-offmarket__title"><?php esc_html_e( 'Hay oportunidades que empiezan con una conversación', 'laborde' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"align":"center","className":"lm-offmarket__text"} -->
		<p class="has-text-align-center lm-offmarket__text"><?php esc_html_e( 'Trabajamos con activos que no figuran en el catálogo público. Cuéntanos qué buscas y estudiamos contigo las opciones de forma confidencial.', 'laborde' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"className":"lm-offmarket__buttons","layout":{"type":"flex","justifyContent":"center"}} -->
		<div class="wp-block-buttons lm-offmarket__buttons">
			<!-- wp:button {"className":"lm-btn lm-btn--orange"} -->
			<div class="wp-block-button lm-btn lm-btn--orange"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contacto/?motivo=invertir' ) ); ?>"><?php esc_html_e( 'Compartir criterios de inversión', 'laborde' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->

</div></div>
<!-- /wp:cover -->
