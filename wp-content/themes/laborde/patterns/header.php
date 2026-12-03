<?php
/**
 * Title: Header
 * Slug: laborde/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: false
 *
 * @package laborde
 */

?>
<!-- wp:group {"tagName":"div","className":"lm-header","style":{"spacing":{"padding":{"left":"0","right":"0"}}},"backgroundColor":"gris-clar","layout":{"type":"default"}} -->
<div class="wp-block-group lm-header has-gris-clar-background-color has-background" style="padding-right:0;padding-left:0">

	<!-- wp:group {"className":"lm-topbar","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
	<div class="wp-block-group lm-topbar">
		<!-- wp:group {"className":"lm-topbar__social","layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group lm-topbar__social">
			<!-- wp:paragraph -->
			<p><a href="https://wa.me/34933183663" aria-label="WhatsApp">WA</a></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph -->
			<p><a href="https://www.linkedin.com/company/laborde-marcet/" aria-label="LinkedIn">in</a></p>
			<!-- /wp:paragraph -->
			<!-- wp:paragraph -->
			<p><a href="https://www.instagram.com/labordemarcet/" aria-label="Instagram">IG</a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:paragraph {"className":"lm-topbar__tel"} -->
		<p class="lm-topbar__tel"><a href="tel:+34933183663">+34 933 183 663</a></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"className":"lm-topbar__mail"} -->
		<p class="lm-topbar__mail"><a href="mailto:info@labordemarcet.com">info@labordemarcet.com</a></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"className":"lm-topbar__lang"} -->
		<p class="lm-topbar__lang"><a href="#" class="is-current" aria-current="true">ES</a> | <a href="#">EN</a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"lm-header__bar","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
	<div class="wp-block-group lm-header__bar">
		<!-- wp:image {"width":"209px","height":"95px","sizeSlug":"full","linkDestination":"custom","className":"lm-logo"} -->
		<figure class="wp-block-image size-full is-resized lm-logo"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo.svg' ) ); ?>" alt="<?php esc_attr_e( 'Laborde Marcet, inicio', 'laborde' ); ?>" style="width:209px;height:95px"/></a></figure>
		<!-- /wp:image -->

		<!-- wp:group {"className":"lm-header__nav","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
		<div class="wp-block-group lm-header__nav">
			<!-- wp:navigation {"overlayMenu":"never","className":"lm-nav","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
				<!-- wp:navigation-link {"label":"Laborde Marcet","url":"#","kind":"custom","className":"lm-has-menu lm-mega-for-laborde"} /-->
				<!-- wp:navigation-link {"label":"Sectores","url":"#","kind":"custom","className":"lm-has-menu lm-mega-for-sectores"} /-->
				<!-- wp:navigation-link {"label":"Servicios","url":"#","kind":"custom","className":"lm-has-menu lm-mega-for-servicios"} /-->
				<!-- wp:navigation-link {"label":"Casos de éxito","url":"#","kind":"custom"} /-->
				<!-- wp:navigation-link {"label":"Insights","url":"#","kind":"custom"} /-->
				<!-- wp:navigation-link {"label":"Propiedades","url":"#","kind":"custom"} /-->
			<!-- /wp:navigation -->

			<!-- wp:buttons {"className":"lm-header__cta"} -->
			<div class="wp-block-buttons lm-header__cta">
				<!-- wp:button {"className":"is-style-lm-pill-dark"} -->
				<div class="wp-block-button is-style-lm-pill-dark"><a class="wp-block-button__link wp-element-button" href="#">Contacto</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<?php echo laborde_mega_panels(); // phpcs:ignore WordPress.Security.EscapeOutput ?>

</div>
<!-- /wp:group -->
