<?php
/**
 * Title: Gracias
 * Slug: laborde/gracias
 * Categories: laborde
 * Description: Thank-you page for every form (Bea's «Página de gracias»): label, heading, three next steps, back home and an urgent-call line; below, a box with Virgili's illustration and a link to the casos.
 * Viewport Width: 1440
 *
 * One page for all forms, noindex (inc/contacto.php). The form that sent the visitor here is in
 * the URL (?form=contacto-vender&activo=oficinas), for GA4 and Google Ads.
 * Illustration: library image tagged laborde_photo = ilustracion-gracias; until it exists the
 * box shows the text alone.
 *
 * @package laborde
 */

$laborde_gr_casos = get_post_type_archive_link( 'caso' );
$laborde_gr_casos = $laborde_gr_casos ? $laborde_gr_casos : home_url( '/casos-de-exito/' );
$laborde_gr_pasos = array(
	array( __( 'Revisamos tu mensaje.', 'laborde' ), __( 'Nos pondremos en contacto contigo lo antes posible.', 'laborde' ) ),
	array( __( 'Te contactamos.', 'laborde' ), __( 'Por teléfono o email, para entender qué necesitas.', 'laborde' ) ),
	array( __( 'Te proponemos cómo plantearlo.', 'laborde' ), __( 'Con confidencialidad durante todo el proceso.', 'laborde' ) ),
);
?>
<!-- wp:group {"metadata":{"name":"Gracias","patternName":"laborde/gracias"},"align":"full","className":"lm-gracias","backgroundColor":"blanc-trencat","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull lm-gracias has-blanc-trencat-background-color has-background">

	<!-- wp:group {"className":"lm-section-head lm-gracias__heading","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group lm-section-head lm-gracias__heading">
		<!-- wp:group {"className":"lm-section-head__titles","layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group lm-section-head__titles">
			<!-- wp:paragraph {"className":"lm-eyebrow"} -->
			<p class="lm-eyebrow"><?php esc_html_e( 'Mensaje enviado', 'laborde' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1,"className":"lm-section-head__title lm-gracias__title"} -->
			<h1 class="wp-block-heading lm-section-head__title lm-gracias__title"><?php esc_html_e( 'Gracias por contactarnos. Ya tenemos tu mensaje.', 'laborde' ); ?></h1>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:heading {"className":"lm-gracias__subtitle"} -->
	<h2 class="wp-block-heading lm-gracias__subtitle"><?php esc_html_e( 'Próximos pasos', 'laborde' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:group {"className":"lm-gracias__pasos","layout":{"type":"default"}} -->
	<div class="wp-block-group lm-gracias__pasos">
	<?php foreach ( $laborde_gr_pasos as $laborde_gr_i => $laborde_gr_paso ) : ?>
		<!-- wp:group {"className":"lm-gracias__paso","layout":{"type":"default"}} -->
		<div class="wp-block-group lm-gracias__paso">
			<!-- wp:paragraph {"className":"lm-gracias__num"} -->
			<p class="lm-gracias__num"><?php echo esc_html( (string) ( $laborde_gr_i + 1 ) ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"lm-gracias__paso-text"} -->
			<p class="lm-gracias__paso-text"><strong><?php echo esc_html( $laborde_gr_paso[0] ); ?></strong> <?php echo esc_html( $laborde_gr_paso[1] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	<?php endforeach; ?>
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"lm-gracias__actions","layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
	<div class="wp-block-group lm-gracias__actions">
		<!-- wp:buttons {"className":"lm-gracias__buttons"} -->
		<div class="wp-block-buttons lm-gracias__buttons">
			<!-- wp:button {"className":"lm-btn lm-btn--orange"} -->
			<div class="wp-block-button lm-btn lm-btn--orange"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Volver al inicio', 'laborde' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->

		<!-- wp:paragraph {"className":"lm-gracias__urgente"} -->
		<p class="lm-gracias__urgente"><?php esc_html_e( '¿Es urgente? Llámanos al', 'laborde' ); ?> <a href="tel:+34933183663">+34 933 183 663</a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"lm-gracias__box","backgroundColor":"gris-clar","layout":{"type":"default"}} -->
	<div class="wp-block-group lm-gracias__box has-gris-clar-background-color has-background">
		<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"lm-gracias__ilustracion"} -->
		<figure class="wp-block-image size-full lm-gracias__ilustracion"><img alt=""/></figure>
		<!-- /wp:image -->

		<!-- wp:group {"className":"lm-gracias__box-text","layout":{"type":"default"}} -->
		<div class="wp-block-group lm-gracias__box-text">
			<!-- wp:heading {"className":"lm-gracias__box-title"} -->
			<h2 class="wp-block-heading lm-gracias__box-title"><?php esc_html_e( 'Mientras tanto', 'laborde' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"lm-gracias__box-par"} -->
			<p class="lm-gracias__box-par"><?php esc_html_e( 'Conoce algunas de las operaciones que hemos cerrado.', 'laborde' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons {"className":"lm-gracias__box-buttons"} -->
			<div class="wp-block-buttons lm-gracias__box-buttons">
				<!-- wp:button {"className":"is-style-lm-outline"} -->
				<div class="wp-block-button is-style-lm-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $laborde_gr_casos ); ?>"><?php esc_html_e( 'Ver casos de éxito', 'laborde' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
