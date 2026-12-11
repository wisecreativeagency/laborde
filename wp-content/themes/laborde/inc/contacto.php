<?php
/**
 * Contact page: the Contact Form 7 form, its assets and its GA4 event.
 *
 * The form is the CF7 form titled "Contacto" (fields: nombre, telefono, email, necesidad,
 * tipo-activo, mensaje, privacidad, origen). CF7's own stylesheet is off (theme.css styles the
 * form) and its script loads only on pages that show a form.
 *
 * @package laborde
 */

defined( 'ABSPATH' ) || exit;

const LABORDE_CONTACT_FORM_TITLE = 'Contacto';

/**
 * The "Contacto" form post, if Contact Form 7 is active and the form exists.
 *
 * @return WP_Post|null
 */
function laborde_contact_form_post() {
	if ( ! defined( 'WPCF7_VERSION' ) ) {
		return null;
	}
	$forms = get_posts(
		array(
			'post_type'      => 'wpcf7_contact_form',
			'post_status'    => 'publish',
			'title'          => LABORDE_CONTACT_FORM_TITLE,
			'posts_per_page' => 1,
		)
	);
	return $forms ? $forms[0] : null;
}

/**
 * Block markup for the contact form (CF7's own block), or a plain email line when the plugin
 * or the form is missing, so the page never shows an empty box.
 *
 * @return string
 */
function laborde_contact_form_block() {
	$post = laborde_contact_form_post();
	if ( ! $post || ! function_exists( 'wpcf7_contact_form' ) ) {
		return '<!-- wp:paragraph {"className":"lm-contacto__fallback"} -->' . "\n"
			. '<p class="lm-contacto__fallback">' . esc_html__( 'Escríbenos a', 'laborde' ) . ' <a href="mailto:info@labordemarcet.com">info@labordemarcet.com</a>.</p>' . "\n"
			. '<!-- /wp:paragraph -->' . "\n";
	}
	$form  = wpcf7_contact_form( $post->ID );
	$hash  = $form ? $form->hash() : '';
	$attrs = array(
		'id'        => $post->ID,
		'hash'      => $hash,
		'title'     => $post->post_title,
		'htmlClass' => 'lm-form',
	);
	return '<!-- wp:contact-form-7/contact-form-selector ' . wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . ' -->' . "\n"
		. '<div class="wp-block-contact-form-7-contact-form-selector">[contact-form-7 id="' . esc_attr( $hash ? $hash : $post->ID ) . '" title="' . esc_attr( $post->post_title ) . '" html_class="lm-form"]</div>' . "\n"
		. '<!-- /wp:contact-form-7/contact-form-selector -->' . "\n";
}

// The form markup in CF7 is written with its own wrappers: no automatic <p> and <br>.
add_filter( 'wpcf7_autop_or_not', '__return_false' );

// theme.css styles the form; CF7's script is enqueued only where a form is rendered (below).
add_filter( 'wpcf7_load_css', '__return_false' );
add_filter( 'wpcf7_load_js', '__return_false' );

/**
 * On a page with a CF7 form: CF7's script plus the theme's (preselects the selects from the
 * link the visitor came from, sends the GA4 event and opens the thank-you page).
 *
 * Block themes render the template before wp_head, so rendering the form only sets a flag and
 * the scripts are enqueued on wp_enqueue_scripts, once CF7 has registered its own.
 *
 * @param string $block_content Rendered block.
 * @return string
 */
function laborde_contact_form_flag( $block_content ) {
	$GLOBALS['laborde_has_contact_form'] = true;
	return $block_content;
}
add_filter( 'render_block_contact-form-7/contact-form-selector', 'laborde_contact_form_flag' );

function laborde_contact_form_assets() {
	if ( empty( $GLOBALS['laborde_has_contact_form'] ) ) {
		return;
	}
	if ( function_exists( 'wpcf7_enqueue_scripts' ) ) {
		wpcf7_enqueue_scripts();
	}
	$gracias = get_page_by_path( 'gracias' );
	wp_enqueue_script(
		'laborde-contacto',
		get_theme_file_uri( 'assets/js/contacto.js' ),
		array(),
		wp_get_theme()->get( 'Version' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_localize_script(
		'laborde-contacto',
		'labordeContacto',
		array(
			// Thank-you page (Bea's «Página de gracias»), once it is published; until then CF7 shows its message.
			'gracias' => $gracias && 'publish' === $gracias->post_status ? get_permalink( $gracias ) : '',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'laborde_contact_form_assets', 20 );
