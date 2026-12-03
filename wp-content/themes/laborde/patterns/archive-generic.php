<?php
/**
 * Title: Archive · Generic list
 * Slug: laborde/archive-generic
 * Categories: laborde
 * Inserter: false
 * Description: Fallback for any other list (archives, search, blog): heading with the archive title and a simple list of entries.
 *
 * @package laborde
 */

?>
<!-- wp:group {"className":"lm-archive lm-archive-generic","layout":{"type":"default"}} -->
<div class="wp-block-group lm-archive lm-archive-generic">

	<!-- wp:group {"className":"lm-section-head","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
	<div class="wp-block-group lm-section-head">
		<!-- wp:group {"className":"lm-section-head__titles","layout":{"type":"flex","orientation":"vertical"}} -->
		<div class="wp-block-group lm-section-head__titles">
			<!-- wp:query-title {"type":"archive","showPrefix":false,"level":2,"className":"lm-section-head__title"} /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:query {"queryId":53,"query":{"inherit":true},"className":"lm-archive__query"} -->
	<div class="wp-block-query lm-archive__query">
		<!-- wp:post-template {"className":"lm-archive__list","layout":{"type":"default"}} -->
			<!-- wp:post-title {"level":3,"isLink":true,"className":"lm-archive__item-title"} /-->
			<!-- wp:post-date {"format":"j F Y","className":"lm-archive__item-date"} /-->
			<!-- wp:post-excerpt {"moreText":"","className":"lm-archive__item-excerpt"} /-->
		<!-- /wp:post-template -->

		<!-- wp:query-pagination {"className":"lm-archive__pagination","layout":{"type":"flex","justifyContent":"center"}} -->
			<!-- wp:query-pagination-previous {"label":"Anterior"} /-->
			<!-- wp:query-pagination-numbers /-->
			<!-- wp:query-pagination-next {"label":"Siguiente"} /-->
		<!-- /wp:query-pagination -->

		<!-- wp:query-no-results -->
			<!-- wp:paragraph {"className":"lm-archive__empty"} -->
			<p class="lm-archive__empty"><?php esc_html_e( 'Todavía no hay contenido publicado aquí.', 'laborde' ); ?></p>
			<!-- /wp:paragraph -->
		<!-- /wp:query-no-results -->
	</div>
	<!-- /wp:query -->

</div>
<!-- /wp:group -->
