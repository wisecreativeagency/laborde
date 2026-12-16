<?php
/**
 * Title: Laborde Marcet · Equipo
 * Slug: laborde/about-equipo
 * Categories: laborde
 * Description: Team intro and group photo, then the management (post type "persona", área Dirección), without "Responsable" labels; "Trabaja con nosotros" at the end (#equipo).
 * Viewport Width: 1440
 *
 * Each area is a Query Loop filtered by its área, so people are added, ordered and edited in
 * Equipo (wp-admin), not here. The group photo is the library image tagged laborde_photo = equipo.
 *
 * @package laborde
 */

$laborde_eq_photo = laborde_photo( 'equipo' );
$laborde_eq_areas = function_exists( 'laborde_core_areas' ) ? laborde_core_areas() : array();
// Only the management is shown one by one (client, 14/12, for confidentiality): the first area,
// Dirección. The other areas stay in wp-admin, so they can come back by removing this line.
$laborde_eq_areas = array_slice( $laborde_eq_areas, 0, 1 );
?>
<!-- wp:group {"templateLock":"contentOnly","metadata":{"name":"Laborde Marcet · Equipo","patternName":"laborde/about-equipo"},"anchor":"equipo","align":"full","className":"lm-team","backgroundColor":"blanc-trencat","layout":{"type":"default"}} -->
<div id="equipo" class="wp-block-group alignfull lm-team has-blanc-trencat-background-color has-background">

	<?php echo laborde_section_head( __( 'Equipo', 'laborde' ), __( 'El equipo', 'laborde' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

	<!-- wp:group {"className":"lm-team__intro","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
	<div class="wp-block-group lm-team__intro">
		<!-- wp:paragraph {"className":"lm-team__lead"} -->
		<p class="lm-team__lead"><?php esc_html_e( 'Más de 25 profesionales con experiencia en consultoras internacionales, banca, arquitectura y derecho. Cada operación la lleva una persona de principio a fin, con trato directo y confidencialidad durante todo el proceso.', 'laborde' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"className":"lm-team__langs"} -->
		<p class="lm-team__langs"><span class="lm-team__langs-label"><?php esc_html_e( 'Idiomas del equipo', 'laborde' ); ?></span><br>Español, Català, English, Français, Русский, Deutsch, Italiano, العربية, 中文</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<?php echo laborde_image_block( 'equipo', 'lm-team__photo' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

	<!-- wp:group {"className":"lm-team__areas","layout":{"type":"default"}} -->
	<div class="wp-block-group lm-team__areas">
	<?php
	foreach ( $laborde_eq_areas as $laborde_i => $laborde_area ) :
		$laborde_q = array(
			'queryId' => 70 + $laborde_i,
			'query'   => array(
				'perPage'  => 40,
				'pages'    => 0,
				'offset'   => 0,
				'postType' => 'persona',
				'order'    => 'asc',
				'orderBy'  => 'title',
				'author'   => '',
				'search'   => '',
				'exclude'  => array(),
				'sticky'   => '',
				'inherit'  => false,
				'taxQuery' => array( 'laborde_area' => array( $laborde_area->term_id ) ),
			),
			'className' => 'lm-area__query',
		);
		$laborde_open = 0 === $laborde_i;
		?>

		<!-- wp:details {"className":"lm-area"<?php echo $laborde_open ? ',"showContent":true' : ''; ?>} -->
		<details class="wp-block-details lm-area"<?php echo $laborde_open ? ' open' : ''; ?>><summary><?php echo esc_html( $laborde_area->name ); ?></summary>
			<!-- wp:query <?php echo wp_json_encode( $laborde_q, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?> -->
			<div class="wp-block-query lm-area__query">
				<!-- wp:post-template {"className":"lm-area__grid","layout":{"type":"grid","columnCount":4}} -->

					<!-- wp:group {"className":"lm-persona","layout":{"type":"default"}} -->
					<div class="wp-block-group lm-persona">
						<!-- wp:post-featured-image {"aspectRatio":"4/5","className":"lm-persona__foto"} /-->

						<!-- wp:post-title {"level":3,"className":"lm-persona__nombre"} /-->

						<!-- wp:paragraph {"className":"lm-persona__cargo","metadata":{"bindings":{"content":{"source":"core/post-meta","args":{"key":"laborde_cargo"}}}}} -->
						<p class="lm-persona__cargo"></p>
						<!-- /wp:paragraph -->

						<!-- wp:paragraph {"className":"lm-persona__idiomas","metadata":{"bindings":{"content":{"source":"core/post-meta","args":{"key":"laborde_idiomas"}}}}} -->
						<p class="lm-persona__idiomas"></p>
						<!-- /wp:paragraph -->

						<!-- wp:details {"className":"lm-persona__bio"} -->
						<details class="wp-block-details lm-persona__bio"><summary><?php esc_html_e( 'Ver bio', 'laborde' ); ?></summary>
							<!-- wp:post-excerpt {"className":"lm-persona__excerpt"} /-->
						</details>
						<!-- /wp:details -->
					</div>
					<!-- /wp:group -->

				<!-- /wp:post-template -->
			</div>
			<!-- /wp:query -->
		</details>
		<!-- /wp:details -->
	<?php endforeach; ?>
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"lm-team__jobs","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
	<div class="wp-block-group lm-team__jobs">
		<!-- wp:group {"className":"lm-team__jobs-text","layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group lm-team__jobs-text">
			<!-- wp:heading {"level":3,"className":"lm-team__jobs-title"} -->
			<h3 class="wp-block-heading lm-team__jobs-title"><?php esc_html_e( '¿Quieres trabajar con nosotros?', 'laborde' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"lm-team__jobs-lead"} -->
			<p class="lm-team__jobs-lead"><?php echo wp_kses( __( 'Envía tu currículum a <a href="mailto:rrhh@labordemarcet.com">rrhh@labordemarcet.com</a> y consulta nuestras ofertas en LinkedIn.', 'laborde' ), array( 'a' => array( 'href' => array() ) ) ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:buttons {"className":"lm-team__jobs-buttons"} -->
		<div class="wp-block-buttons lm-team__jobs-buttons">
			<!-- wp:button {"className":"is-style-lm-outline","linkTarget":"_blank","rel":"noopener"} -->
			<div class="wp-block-button is-style-lm-outline"><a class="wp-block-button__link wp-element-button" href="https://www.linkedin.com/company/laborde-marcet/jobs/" target="_blank" rel="noopener"><?php esc_html_e( 'Ver ofertas en LinkedIn', 'laborde' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
