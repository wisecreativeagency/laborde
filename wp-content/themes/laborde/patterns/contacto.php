<?php
/**
 * Title: Contacto
 * Slug: laborde/contacto
 * Categories: laborde
 * Description: Contact page (Bea's wireframe «Página de contacto · versión 1, simple»): heading, intro and contact details with the Casa del Alcalde photo on the left, a single form on the right.
 * Viewport Width: 1440
 *
 * The form is the Contact Form 7 form titled "Contacto" (created by the contact seed). Its two
 * selects replace the three separate forms; inc/contacto.php preselects them from the links of
 * the rest of the site (?motivo=…&sector=…&origen=…) and sends the GA4 event.
 *
 * Photo: library image tagged laborde_photo = casa-fachada.
 *
 * @package laborde
 */

$laborde_ct_maps  = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( 'Laborde Marcet, Plaça de Catalunya 8, Barcelona' );
$laborde_ct_team  = home_url( '/laborde-marcet/#equipo' );
$laborde_ct_form  = function_exists( 'laborde_contact_form_block' ) ? laborde_contact_form_block() : '';
$laborde_ct_datos = array(
	array( __( 'Teléfono', 'laborde' ), '+34 933 183 663', 'tel:+34933183663' ),
	array( __( 'WhatsApp', 'laborde' ), __( 'Escríbenos por WhatsApp', 'laborde' ), 'https://wa.me/34933183663' ),
	array( __( 'Email', 'laborde' ), 'info@labordemarcet.com', 'mailto:info@labordemarcet.com' ),
);
?>
<!-- wp:group {"metadata":{"name":"Contacto","patternName":"laborde/contacto"},"align":"full","className":"lm-contacto","backgroundColor":"blanc-trencat","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull lm-contacto has-blanc-trencat-background-color has-background">

	<!-- wp:group {"className":"lm-contacto__info","layout":{"type":"default"}} -->
	<div class="wp-block-group lm-contacto__info">

		<!-- wp:group {"className":"lm-section-head lm-contacto__heading","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
		<div class="wp-block-group lm-section-head lm-contacto__heading">
			<!-- wp:group {"className":"lm-section-head__titles","layout":{"type":"flex","orientation":"vertical"}} -->
			<div class="wp-block-group lm-section-head__titles">
				<!-- wp:paragraph {"className":"lm-eyebrow"} -->
				<p class="lm-eyebrow"><?php esc_html_e( 'Contacto', 'laborde' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:heading {"level":1,"className":"lm-section-head__title lm-contacto__title"} -->
				<h1 class="wp-block-heading lm-section-head__title lm-contacto__title"><?php esc_html_e( 'Hablemos de tu operación', 'laborde' ); ?></h1>
				<!-- /wp:heading -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph {"className":"lm-contacto__intro"} -->
		<p class="lm-contacto__intro"><?php esc_html_e( 'Cuéntanos qué necesitas y te ponemos en contacto con la persona que lleva tu sector. Tratamos cada consulta con confidencialidad.', 'laborde' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:group {"className":"lm-contacto__datos","layout":{"type":"default"}} -->
		<div class="wp-block-group lm-contacto__datos">
		<?php foreach ( $laborde_ct_datos as $laborde_ct_dato ) : ?>
			<!-- wp:group {"className":"lm-contacto__dato","layout":{"type":"default"}} -->
			<div class="wp-block-group lm-contacto__dato">
				<!-- wp:paragraph {"className":"lm-contacto__label"} -->
				<p class="lm-contacto__label"><?php echo esc_html( $laborde_ct_dato[0] ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"className":"lm-contacto__valor"} -->
				<p class="lm-contacto__valor"><a href="<?php echo esc_url( $laborde_ct_dato[2] ); ?>"<?php echo 0 === strpos( $laborde_ct_dato[2], 'https' ) ? ' target="_blank" rel="noreferrer noopener"' : ''; ?>><?php echo esc_html( $laborde_ct_dato[1] ); ?></a></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		<?php endforeach; ?>

			<!-- wp:group {"className":"lm-contacto__dato lm-contacto__dato--oficina","layout":{"type":"default"}} -->
			<div class="wp-block-group lm-contacto__dato lm-contacto__dato--oficina">
				<!-- wp:paragraph {"className":"lm-contacto__label"} -->
				<p class="lm-contacto__label"><?php esc_html_e( 'Oficina', 'laborde' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"className":"lm-contacto__valor"} -->
				<p class="lm-contacto__valor"><?php esc_html_e( 'Casa del Alcalde', 'laborde' ); ?><br>Plaza Cataluña, 8, Principal<br>08007 Barcelona</p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"className":"lm-contacto__mapa"} -->
				<p class="lm-contacto__mapa"><a href="<?php echo esc_url( $laborde_ct_maps ); ?>" target="_blank" rel="noreferrer noopener"><?php esc_html_e( 'Cómo llegar', 'laborde' ); ?> ↗</a></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<?php echo laborde_image_block( 'casa-fachada', 'lm-contacto__foto' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

		<!-- wp:paragraph {"className":"lm-contacto__equipo"} -->
		<p class="lm-contacto__equipo"><a href="<?php echo esc_url( $laborde_ct_team ); ?>"><?php esc_html_e( '¿Prefieres hablar con alguien concreto? Conoce al equipo →', 'laborde' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"lm-contacto__card","backgroundColor":"gris-clar","layout":{"type":"default"}} -->
	<div class="wp-block-group lm-contacto__card has-gris-clar-background-color has-background">
		<!-- wp:heading {"className":"lm-contacto__card-title"} -->
		<h2 class="wp-block-heading lm-contacto__card-title"><?php esc_html_e( 'Escríbenos', 'laborde' ); ?></h2>
		<!-- /wp:heading -->

		<?php echo $laborde_ct_form; // phpcs:ignore WordPress.Security.EscapeOutput ?>

		<!-- wp:paragraph {"className":"lm-contacto__nota"} -->
		<p class="lm-contacto__nota"><?php esc_html_e( '* Campos obligatorios.', 'laborde' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
