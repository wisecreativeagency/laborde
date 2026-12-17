<?php
/**
 * Title: Laborde Marcet · Historia
 * Slug: laborde/about-historia
 * Categories: laborde
 * Description: Three paragraphs of history next to a photo, then the milestones as a full-width timeline with large years (#historia).
 * Viewport Width: 1440
 *
 * The photo is the library image tagged laborde_photo = casa-oficina.
 *
 * @package laborde
 */

$laborde_hitos = array(
	array( '2009', __( 'Miquel Laborde y Gerard Marcet fundan Laborde Marcet.', 'laborde' ) ),
	array( '2024', __( 'A mediados de año nos trasladamos a la Casa del Alcalde, en Plaza Cataluña. Se incorporan Clara Matías como Directora de Retail High Street y Carlos Bajo como Managing Director.', 'laborde' ) ),
	array( '2025', __( 'Récord de actividad: más de 100 operaciones y 192 M€ de volumen de inversión.', 'laborde' ) ),
	array( '2026', __( 'Alianza estratégica con Grupo ST y nuevo servicio de Expansión (Tenant Representation).', 'laborde' ) ),
);
?>
<!-- wp:group {"templateLock":"contentOnly","metadata":{"name":"Laborde Marcet · Historia","patternName":"laborde/about-historia"},"anchor":"historia","align":"full","className":"lm-historia","backgroundColor":"blanc","layout":{"type":"default"}} -->
<div id="historia" class="wp-block-group alignfull lm-historia has-blanc-background-color has-background">

	<?php echo laborde_section_head( __( 'Historia', 'laborde' ), __( 'Nuestra historia', 'laborde' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>

	<!-- wp:group {"className":"lm-historia__row","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
	<div class="wp-block-group lm-historia__row">
		<!-- wp:group {"className":"lm-historia__text","layout":{"type":"default"}} -->
		<div class="wp-block-group lm-historia__text">
			<!-- wp:paragraph {"className":"lm-historia__lead"} -->
			<p class="lm-historia__lead"><?php esc_html_e( 'Miquel Laborde y Gerard Marcet fundaron Laborde Marcet en 2009 con una idea: que el asesoramiento inmobiliario podía hacerse desde la confianza, la cercanía y una visión a largo plazo. Miquel venía de la abogacía y de la gestión patrimonial; Gerard, de la fiscalidad y de la banca internacional.', 'laborde' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Desde el principio hemos acompañado a propietarios e inversores en sus decisiones sobre activos inmobiliarios, con un enfoque riguroso y orientado a proteger y hacer crecer su patrimonio. Con los años nos especializamos en locales comerciales en las calles prime de Barcelona, y hoy asesoramos a marcas nacionales e internacionales como Inditex, H&M, Starbucks o Chaumet.', 'laborde' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'En 2024, la incorporación de Carlos Bajo como Managing Director, arquitecto superior y MRICS, con una sólida trayectoria en consultoría inmobiliaria multinacional, impulsó una nueva etapa de transformación estratégica en Laborde Marcet. Esta evolución se centró en la profesionalización de procesos, el desarrollo de nuevas áreas de negocio y el fortalecimiento de un modelo de asesoramiento integral, con presencia en todas las tipologías de activos inmobiliarios: oficinas, retail, logística, hoteles, living y suelo. Una estrategia orientada al crecimiento sostenible, la especialización y la generación de valor para propietarios, inversores y operadores. Ese mismo año, la firma trasladó su sede a la emblemática Casa del Alcalde, en Plaza Cataluña.', 'laborde' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<?php echo laborde_image_block( 'casa-oficina', 'lm-historia__photo' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"lm-hitos","backgroundColor":"marro-fosc","layout":{"type":"default"}} -->
	<div class="wp-block-group lm-hitos has-marro-fosc-background-color has-background">
		<!-- wp:paragraph {"className":"lm-hitos__label"} -->
		<p class="lm-hitos__label"><?php esc_html_e( 'Hitos', 'laborde' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:group {"className":"lm-hitos__list","layout":{"type":"grid","columnCount":<?php echo count( $laborde_hitos ); ?>}} -->
		<div class="wp-block-group lm-hitos__list">
		<?php foreach ( $laborde_hitos as $laborde_hito ) : ?>

			<!-- wp:group {"className":"lm-hito","layout":{"type":"default"}} -->
			<div class="wp-block-group lm-hito">
				<!-- wp:paragraph {"className":"lm-hito__year"} -->
				<p class="lm-hito__year"><?php echo esc_html( $laborde_hito[0] ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"className":"lm-hito__text"} -->
				<p class="lm-hito__text"><?php echo esc_html( $laborde_hito[1] ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		<?php endforeach; ?>

		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

</div>
<!-- /wp:group -->
