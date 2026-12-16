<?php
/**
 * Title: Home · Equipo
 * Slug: laborde/home-equipo
 * Categories: laborde
 * Description: Team photo with the section heading, then an intro with two buttons and the office and languages (Figma "Equipo").
 * Viewport Width: 1440
 *
 * The photo is the media library image tagged with the meta laborde_photo = equipo
 * (a placeholder until the team shoot).
 *
 * @package laborde
 */

$laborde_eq_ids = get_posts(
	array(
		'post_type'      => 'attachment',
		'post_status'    => 'inherit',
		'posts_per_page' => 1,
		'meta_key'       => 'laborde_photo', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'     => 'equipo', // phpcs:ignore WordPress.DB.SlowDBQuery
		'fields'         => 'ids',
	)
);
$laborde_eq_id  = $laborde_eq_ids ? (int) $laborde_eq_ids[0] : 0;
$laborde_eq_url = $laborde_eq_id ? wp_get_attachment_image_url( $laborde_eq_id, 'full' ) : '';
$laborde_eq_alt = $laborde_eq_id ? get_post_meta( $laborde_eq_id, '_wp_attachment_image_alt', true ) : '';

$laborde_eq_cover = array(
	'url'                => $laborde_eq_url,
	'id'                 => $laborde_eq_id,
	'alt'                => $laborde_eq_alt,
	'dimRatio'           => 20,
	'customOverlayColor' => '#000000',
	'isUserOverlayColor' => true,
	'minHeight'          => 610,
	'minHeightUnit'      => 'px',
	'sizeSlug'           => 'full',
	'className'          => 'lm-equipo__photo',
	'layout'             => array( 'type' => 'default' ),
);
?>
<!-- wp:group {"templateLock":"contentOnly","metadata":{"name":"Home · Equipo","patternName":"laborde/home-equipo"},"align":"full","className":"lm-equipo","backgroundColor":"blanc-trencat","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull lm-equipo has-blanc-trencat-background-color has-background">

	<?php echo laborde_section_head( __( 'Laborde Marcet', 'laborde' ), __( 'El equipo que lleva tu operación', 'laborde' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

	<!-- wp:cover <?php echo wp_json_encode( $laborde_eq_cover, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?> -->
	<div class="wp-block-cover lm-equipo__photo" style="min-height:610px"><img class="wp-block-cover__image-background wp-image-<?php echo $laborde_eq_id; ?> size-full" alt="<?php echo esc_attr( $laborde_eq_alt ); ?>" src="<?php echo esc_url( $laborde_eq_url ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-20 has-background-dim" style="background-color:#000000"></span><div class="wp-block-cover__inner-container">


	</div></div>
	<!-- /wp:cover -->

	<!-- wp:group {"className":"lm-equipo__row","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"stretch"}} -->
	<div class="wp-block-group lm-equipo__row">

		<!-- wp:group {"className":"lm-equipo__intro","layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group lm-equipo__intro">
			<!-- wp:paragraph {"className":"lm-equipo__lead"} -->
			<p class="lm-equipo__lead"><?php echo esc_html__( 'Trato directo con quien lleva tu operación de principio a fin. Consultores sénior con años de experiencia en el sector inmobiliario, en Barcelona desde 2009.', 'laborde' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons {"className":"lm-equipo__buttons","style":{"spacing":{"blockGap":{"left":"23px"}}}} -->
			<div class="wp-block-buttons lm-equipo__buttons">
				<!-- wp:button {"className":"is-style-lm-outline"} -->
				<div class="wp-block-button is-style-lm-outline"><a class="wp-block-button__link wp-element-button" href="/equipo/"><?php esc_html_e( 'Conocer el equipo', 'laborde' ); ?></a></div>
				<!-- /wp:button -->

				<!-- wp:button {"className":"is-style-lm-outline"} -->
				<div class="wp-block-button is-style-lm-outline"><a class="wp-block-button__link wp-element-button" href="/quienes-somos/"><?php esc_html_e( 'Quiénes somos', 'laborde' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"lm-equipo__info","layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group lm-equipo__info">
			<!-- wp:paragraph {"className":"lm-equipo__office"} -->
			<p class="lm-equipo__office"><?php esc_html_e( 'Trabajamos desde la Casa del Alcalde, la planta principal de Pl. Catalunya 8.', 'laborde' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:separator {"className":"lm-equipo__rule"} -->
			<hr class="wp-block-separator has-alpha-channel-opacity lm-equipo__rule"/>
			<!-- /wp:separator -->

			<!-- wp:group {"className":"lm-equipo__langs","layout":{"type":"flex","orientation":"vertical"}} -->
			<div class="wp-block-group lm-equipo__langs">
				<!-- wp:paragraph {"className":"lm-equipo__langs-label"} -->
				<p class="lm-equipo__langs-label"><?php esc_html_e( 'Idiomas del equipo', 'laborde' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"className":"lm-equipo__langs-list"} -->
				<p class="lm-equipo__langs-list">Español, Català, English, Français, Русский, Deutsch, Italiano, العربية, 中文</p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
