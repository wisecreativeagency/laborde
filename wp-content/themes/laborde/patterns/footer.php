<?php
/**
 * Title: Footer
 * Slug: laborde/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: false
 * Description: Site footer: logo, address, three link columns and the legal / social row (Figma "Pie de página").
 *
 * @package laborde
 */

$laborde_f_privacy = get_privacy_policy_url();
$laborde_f_privacy = $laborde_f_privacy ? $laborde_f_privacy : home_url( '/privacidad/' );

// Link columns: heading (edit here) + the menu at each location (Appearance → Menus).
$laborde_f_cols = array(
	'footer-1' => __( 'Laborde Marcet', 'laborde' ),
	'footer-2' => __( 'Sectores', 'laborde' ),
	'footer-3' => __( 'Servicios', 'laborde' ),
);
?>
<!-- wp:group {"align":"full","className":"lm-footer","backgroundColor":"marro-fosc","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull lm-footer has-marro-fosc-background-color has-background">

	<!-- wp:group {"className":"lm-footer__top","layout":{"type":"default"}} -->
	<div class="wp-block-group lm-footer__top">

		<!-- wp:group {"className":"lm-footer__brand","layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group lm-footer__brand">
			<!-- wp:image {"width":"256.6px","height":"116.9px","sizeSlug":"full","linkDestination":"custom","className":"lm-footer__logo"} -->
			<figure class="wp-block-image size-full is-resized lm-footer__logo"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo-light.svg' ) ); ?>" alt="<?php esc_attr_e( 'Laborde Marcet', 'laborde' ); ?>" style="width:256.6px;height:116.9px"/></a></figure>
			<!-- /wp:image -->

			<!-- wp:image {"width":"137px","height":"40.1px","sizeSlug":"full","linkDestination":"none","className":"lm-footer__tagline"} -->
			<figure class="wp-block-image size-full is-resized lm-footer__tagline"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/tagline-patrimonio.svg' ) ); ?>" alt="<?php esc_attr_e( 'Patrimonio & Inversiones', 'laborde' ); ?>" style="width:137px;height:40.1px"/></figure>
			<!-- /wp:image -->

			<!-- wp:paragraph {"className":"lm-footer__address"} -->
			<p class="lm-footer__address"><?php esc_html_e( 'Pl. Catalunya 8, Pral.', 'laborde' ); ?><br><?php esc_html_e( '08007 Barcelona', 'laborde' ); ?><br><a href="tel:+34933183663">+34 933 183 663</a><br><a href="mailto:info@labordemarcet.com">info@labordemarcet.com</a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

	<?php foreach ( $laborde_f_cols as $laborde_f_location => $laborde_f_title ) : ?>

		<!-- wp:group {"className":"lm-footer__col","layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group lm-footer__col">
			<!-- wp:paragraph {"className":"lm-footer__heading"} -->
			<p class="lm-footer__heading"><?php echo esc_html( $laborde_f_title ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:laborde/menu {"variant":"footer","location":"<?php echo esc_attr( $laborde_f_location ); ?>"} /-->
		</div>
		<!-- /wp:group -->
	<?php endforeach; ?>

	</div>
	<!-- /wp:group -->

	<!-- wp:separator {"className":"lm-footer__rule"} -->
	<hr class="wp-block-separator has-alpha-channel-opacity lm-footer__rule"/>
	<!-- /wp:separator -->

	<!-- wp:group {"className":"lm-footer__bottom","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"center"}} -->
	<div class="wp-block-group lm-footer__bottom">
		<!-- wp:paragraph {"className":"lm-footer__legal"} -->
		<p class="lm-footer__legal"><a href="<?php echo esc_url( home_url( '/aviso-legal/' ) ); ?>"><?php esc_html_e( 'Aviso legal', 'laborde' ); ?></a> · <a href="<?php echo esc_url( $laborde_f_privacy ); ?>"><?php esc_html_e( 'Privacidad', 'laborde' ); ?></a> · <a href="<?php echo esc_url( home_url( '/cookies/' ) ); ?>"><?php esc_html_e( 'Cookies', 'laborde' ); ?></a></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"className":"lm-footer__social"} -->
		<p class="lm-footer__social"><a href="https://www.linkedin.com/company/laborde-marcet/" target="_blank" rel="noopener">Linkedin</a> <a href="https://www.instagram.com/labordemarcet/" target="_blank" rel="noopener">Instagram</a> <a href="#">Youtube</a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
