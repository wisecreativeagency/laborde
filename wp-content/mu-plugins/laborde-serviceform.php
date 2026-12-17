<?php
/**
 * Plugin Name: Laborde Serviceform
 * Description: Serviceform chatbot embed in the <head> of every front-end page. Code exactly as Serviceform sent it (2026-12-17). Staging only for now: delete this file to remove the chatbot.
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_head',
	function () {
		?>
<!-- Serviceform Embed --> <script> var tD=(new Date).toISOString().slice(0,10);window.sf3pid = "aXSgmweo33UYomm1uNfy";var u="https://dash.serviceform.com/embed/sf-pixel.js?"+tD,t=document.createElement("script");t.setAttribute("type","text/javascript"),t.setAttribute("src",u),t.async=!0,(document.getElementsByTagName("head")[0]||document.documentElement).appendChild(t); </script> <!-- End Serviceform Embed -->

		<?php
	},
	1
);
