<?php
/**
 * Title: List of posts, 1 column
 * Slug: twentytwentyfive/template-query-loop
 * Categories: query
 * Block Types: core/query
 * Description: SSK article card grid.
 */
?>
<!-- wp:query {"query":{"perPage":9,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true,"taxQuery":null,"parents":[]},"className":"ssk-loop","layout":{"type":"default"}} -->
<div class="wp-block-query ssk-loop">
	<!-- wp:post-template {"className":"ssk-cards","layout":{"type":"default"}} -->
		<!-- wp:group {"className":"ssk-card","layout":{"type":"default"}} -->
		<div class="wp-block-group ssk-card">
			<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","className":"ssk-card-media"} /-->
			<!-- wp:group {"className":"ssk-card-body","layout":{"type":"default"}} -->
			<div class="wp-block-group ssk-card-body">
				<!-- wp:post-terms {"term":"category","className":"ssk-card-cat"} /-->
				<!-- wp:post-title {"isLink":true,"level":3,"className":"ssk-card-title"} /-->
				<!-- wp:post-excerpt {"moreText":"Read article →","excerptLength":24,"className":"ssk-card-excerpt"} /-->
				<!-- wp:post-date {"format":"M j, Y","className":"ssk-card-date"} /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	<!-- /wp:post-template -->

	<!-- wp:query-no-results -->
	<!-- wp:paragraph {"className":"ssk-empty"} -->
	<p class="ssk-empty">No articles found. Try a different search or browse the topics above.</p>
	<!-- /wp:paragraph -->
	<!-- /wp:query-no-results -->

	<!-- wp:query-pagination {"paginationArrow":"arrow","className":"ssk-pagination","layout":{"type":"flex","justifyContent":"center"}} -->
		<!-- wp:query-pagination-previous /-->
		<!-- wp:query-pagination-numbers /-->
		<!-- wp:query-pagination-next /-->
	<!-- /wp:query-pagination -->
</div>
<!-- /wp:query -->
