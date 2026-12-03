<?php
/**
 * Title: Home · Hablemos
 * Slug: laborde/home-hablemos
 * Categories: laborde
 * Description: Closing call to action: centred title with WhatsApp and contact buttons; the page's #hablemos anchor (Figma "Hablemos").
 * Viewport Width: 1440
 *
 * @package laborde
 */

?>
<!-- wp:group {"templateLock":"contentOnly","metadata":{"name":"Home · Hablemos","patternName":"laborde/home-hablemos"},"anchor":"hablemos","align":"full","className":"lm-hablemos","backgroundColor":"gris-clar","layout":{"type":"default"}} -->
<div id="hablemos" class="wp-block-group alignfull lm-hablemos has-gris-clar-background-color has-background">

	<!-- wp:separator {"className":"lm-hablemos__rule"} -->
	<hr class="wp-block-separator has-alpha-channel-opacity lm-hablemos__rule"/>
	<!-- /wp:separator -->

	<!-- wp:heading {"textAlign":"center","className":"lm-hablemos__title"} -->
	<h2 class="wp-block-heading has-text-align-center lm-hablemos__title"><?php echo wp_kses( __( '¿Tienes un activo o buscas uno?<br>Hablemos', 'laborde' ), array( 'br' => array() ) ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:buttons {"className":"lm-hablemos__buttons","layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons lm-hablemos__buttons">
		<!-- wp:button {"className":"is-style-lm-outline","linkTarget":"_blank","rel":"noopener"} -->
		<div class="wp-block-button is-style-lm-outline"><a class="wp-block-button__link wp-element-button" href="https://wa.me/" target="_blank" rel="noopener">WhatsApp</a></div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"lm-btn lm-btn--orange"} -->
		<div class="wp-block-button lm-btn lm-btn--orange"><a class="wp-block-button__link wp-element-button" href="/contacto/"><?php esc_html_e( 'Contactar', 'laborde' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->

</div>
<!-- /wp:group -->
