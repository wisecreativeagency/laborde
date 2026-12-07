<?php
/**
 * Title: Laborde Marcet · La Casa del Alcalde
 * Slug: laborde/about-oficina
 * Categories: laborde
 * Description: The office building: text, address and directions on the left, a mosaic of three photos on the right (#oficina).
 * Viewport Width: 1440
 *
 * Photos: library images tagged laborde_photo = casa-tribuna, casa-vidrieras, casa-artesonado.
 *
 * @package laborde
 */

$laborde_maps = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( 'Plaça de Catalunya 8, 08007 Barcelona' );
?>
<!-- wp:group {"templateLock":"contentOnly","metadata":{"name":"Laborde Marcet · La Casa del Alcalde","patternName":"laborde/about-oficina"},"anchor":"oficina","align":"full","className":"lm-oficina","backgroundColor":"gris-clar","layout":{"type":"default"}} -->
<div id="oficina" class="wp-block-group alignfull lm-oficina has-gris-clar-background-color has-background">

	<?php echo laborde_section_head( __( 'Nuestra oficina', 'laborde' ), __( 'La Casa del Alcalde', 'laborde' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

	<!-- wp:group {"className":"lm-oficina__row","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"stretch"}} -->
	<div class="wp-block-group lm-oficina__row">
		<!-- wp:group {"className":"lm-oficina__text","layout":{"type":"default"}} -->
		<div class="wp-block-group lm-oficina__text">
			<!-- wp:paragraph {"className":"lm-oficina__lead"} -->
			<p class="lm-oficina__lead"><?php esc_html_e( 'Desde finales de 2024 trabajamos en la planta principal de la Casa Bosch i Alsina, en la esquina de Plaza Cataluña con Ronda Universidad.', 'laborde' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'La encargó en 1891 Ròmul Bosch i Alsina, médico, naviero y alcalde de Barcelona en 1905, que vivió en ella hasta su muerte. La proyectaron los hermanos Bonaventura y Joaquim Bassegoda en estilo neogótico.', 'laborde' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Su seña de identidad es la tribuna de piedra, hierro y cristal de la esquina, sobre la plaza, con ménsulas rematadas en cabezas de dragón. Aquí recibimos a nuestros clientes y trabaja todo el equipo, entre artesonados, vidrieras y techos originales.', 'laborde' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:group {"className":"lm-oficina__address","layout":{"type":"flex","orientation":"vertical"}} -->
			<div class="wp-block-group lm-oficina__address">
				<!-- wp:paragraph {"className":"lm-oficina__address-label"} -->
				<p class="lm-oficina__address-label"><?php esc_html_e( 'Dirección', 'laborde' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"className":"lm-oficina__address-text"} -->
				<p class="lm-oficina__address-text">Plaza Cataluña, 8, Principal · 08007 Barcelona</p>
				<!-- /wp:paragraph -->

				<!-- wp:buttons {"className":"lm-oficina__buttons"} -->
				<div class="wp-block-buttons lm-oficina__buttons">
					<!-- wp:button {"className":"is-style-lm-outline","linkTarget":"_blank","rel":"noopener"} -->
					<div class="wp-block-button is-style-lm-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $laborde_maps ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Cómo llegar', 'laborde' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"lm-oficina__photos","layout":{"type":"default"}} -->
		<div class="wp-block-group lm-oficina__photos">
			<?php echo laborde_image_block( 'casa-tribuna', 'lm-oficina__photo lm-oficina__photo--main' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php echo laborde_image_block( 'casa-vidrieras', 'lm-oficina__photo' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php echo laborde_image_block( 'casa-artesonado', 'lm-oficina__photo' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
