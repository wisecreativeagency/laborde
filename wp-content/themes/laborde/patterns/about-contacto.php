<?php
/**
 * Title: Laborde Marcet · Contacto
 * Slug: laborde/about-contacto
 * Categories: laborde
 * Description: The home "Hablemos" closing, with three ways in (sell or rent, investment criteria, find a space) as cards above the buttons (#contacto).
 * Viewport Width: 1440
 *
 * Until there is a contact form, each card opens an email to info@ with its own subject.
 *
 * @package laborde
 */

$laborde_accesos = array(
	array( __( 'Vender o alquilar un activo', 'laborde' ), __( 'Estudiamos contigo cómo plantear la operación, de forma confidencial.', 'laborde' ), 'Vender o alquilar un activo' ),
	array( __( 'Compartir criterios de inversión', 'laborde' ), __( 'Te avisamos de oportunidades, también fuera de mercado.', 'laborde' ), 'Criterios de inversión' ),
	array( __( 'Buscar un local u oficina', 'laborde' ), __( 'Te ponemos en contacto con el equipo del sector.', 'laborde' ), 'Busco un local u oficina' ),
);
?>
<!-- wp:group {"templateLock":"contentOnly","metadata":{"name":"Laborde Marcet · Contacto","patternName":"laborde/about-contacto"},"anchor":"contacto","align":"full","className":"lm-hablemos lm-hablemos--accesos","backgroundColor":"gris-clar","layout":{"type":"default"}} -->
<div id="contacto" class="wp-block-group alignfull lm-hablemos lm-hablemos--accesos has-gris-clar-background-color has-background">

	<!-- wp:separator {"className":"lm-hablemos__rule"} -->
	<hr class="wp-block-separator has-alpha-channel-opacity lm-hablemos__rule"/>
	<!-- /wp:separator -->

	<!-- wp:heading {"textAlign":"center","className":"lm-hablemos__title"} -->
	<h2 class="wp-block-heading has-text-align-center lm-hablemos__title"><?php esc_html_e( 'Hablemos de tu operación', 'laborde' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","className":"lm-hablemos__text"} -->
	<p class="has-text-align-center lm-hablemos__text"><?php esc_html_e( 'Cuéntanos qué necesitas y te ponemos en contacto con la persona que lleva tu sector.', 'laborde' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"className":"lm-accesos","layout":{"type":"grid","columnCount":3}} -->
	<div class="wp-block-group lm-accesos">
	<?php foreach ( $laborde_accesos as $laborde_ac ) : ?>

		<!-- wp:group {"className":"lm-acceso","backgroundColor":"blanc","layout":{"type":"default"}} -->
		<div class="wp-block-group lm-acceso has-blanc-background-color has-background">
			<!-- wp:heading {"level":3,"className":"lm-acceso__title"} -->
			<h3 class="wp-block-heading lm-acceso__title"><a href="<?php echo esc_url( 'mailto:info@labordemarcet.com?subject=' . rawurlencode( $laborde_ac[2] ) ); ?>"><?php echo esc_html( $laborde_ac[0] ); ?></a></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"lm-acceso__text"} -->
			<p class="lm-acceso__text"><?php echo esc_html( $laborde_ac[1] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	<?php endforeach; ?>

	</div>
	<!-- /wp:group -->

	<!-- wp:buttons {"className":"lm-hablemos__buttons","layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons lm-hablemos__buttons">
		<!-- wp:button {"className":"is-style-lm-outline"} -->
		<div class="wp-block-button is-style-lm-outline"><a class="wp-block-button__link wp-element-button" href="tel:+34933183663">+34 933 183 663</a></div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"is-style-lm-outline","linkTarget":"_blank","rel":"noopener"} -->
		<div class="wp-block-button is-style-lm-outline"><a class="wp-block-button__link wp-element-button" href="https://wa.me/" target="_blank" rel="noopener">WhatsApp</a></div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"lm-btn lm-btn--orange"} -->
		<div class="wp-block-button lm-btn lm-btn--orange"><a class="wp-block-button__link wp-element-button" href="mailto:info@labordemarcet.com"><?php esc_html_e( 'Contactar', 'laborde' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->

</div>
<!-- /wp:group -->
