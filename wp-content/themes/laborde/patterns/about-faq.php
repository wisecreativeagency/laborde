<?php
/**
 * Title: Laborde Marcet · Preguntas frecuentes
 * Slug: laborde/about-faq
 * Categories: laborde
 * Description: Six questions as an accordion (core Details), with a short invitation to write on the left; laborde-core turns them into FAQPage structured data (#preguntas).
 * Viewport Width: 1440
 *
 * @package laborde
 */

$laborde_faq = array(
	array( __( '¿Qué es Laborde Marcet?', 'laborde' ), __( 'Una consultora inmobiliaria de Barcelona, fundada en 2009 por Miquel Laborde y Gerard Marcet, especializada en locales comerciales prime y en inversión inmobiliaria.', 'laborde' ) ),
	array( __( '¿Dónde están sus oficinas?', 'laborde' ), __( 'En la Casa del Alcalde, Plaza Cataluña, 8, Principal, 08007 Barcelona.', 'laborde' ) ),
	array( __( '¿En qué tipo de operaciones trabajan?', 'laborde' ), __( 'Alquiler, traspaso y compraventa de locales comerciales, y compraventa de edificios, oficinas, hoteles, naves logísticas y suelo.', 'laborde' ) ),
	array( __( '¿Con quién trabajan?', 'laborde' ), __( 'Con propietarios, family offices, fondos e inversores privados, y con marcas nacionales e internacionales.', 'laborde' ) ),
	array( __( '¿Atienden a inversores extranjeros?', 'laborde' ), __( 'Sí. El equipo trabaja en castellano, catalán, inglés, francés, ruso, alemán, italiano, árabe y chino, y acompaña todo el proceso de inversión en España.', 'laborde' ) ),
	array( __( '¿Publican todos sus activos?', 'laborde' ), __( 'No. Una parte de las operaciones que gestionamos se trabaja fuera de mercado. Si buscas algo concreto, cuéntanoslo y te llama un consultor.', 'laborde' ) ),
);
?>
<!-- wp:group {"templateLock":"contentOnly","metadata":{"name":"Laborde Marcet · Preguntas frecuentes","patternName":"laborde/about-faq"},"anchor":"preguntas","align":"full","className":"lm-faq","backgroundColor":"blanc","layout":{"type":"default"}} -->
<div id="preguntas" class="wp-block-group alignfull lm-faq has-blanc-background-color has-background">

	<?php echo laborde_section_head( __( 'Preguntas frecuentes', 'laborde' ), __( 'Preguntas frecuentes sobre Laborde Marcet', 'laborde' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

	<!-- wp:group {"className":"lm-faq__row","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
	<div class="wp-block-group lm-faq__row">
		<!-- wp:group {"className":"lm-faq__aside","layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group lm-faq__aside">
			<!-- wp:paragraph {"className":"lm-faq__aside-text"} -->
			<p class="lm-faq__aside-text"><?php esc_html_e( '¿No encuentras lo que buscas? Cuéntanos qué necesitas y te pondremos en contacto con el especialista adecuado.', 'laborde' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-lm-outline"} -->
				<div class="wp-block-button is-style-lm-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contacto/' ) ); ?>"><?php esc_html_e( 'Escríbenos', 'laborde' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"lm-faq__list","layout":{"type":"default"}} -->
		<div class="wp-block-group lm-faq__list">
		<?php foreach ( $laborde_faq as $laborde_f ) : ?>

			<!-- wp:details {"className":"lm-faq__item"} -->
			<details class="wp-block-details lm-faq__item"><summary><?php echo esc_html( $laborde_f[0] ); ?></summary>
				<!-- wp:paragraph -->
				<p><?php echo esc_html( $laborde_f[1] ); ?></p>
				<!-- /wp:paragraph -->
			</details>
			<!-- /wp:details -->
		<?php endforeach; ?>

		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
