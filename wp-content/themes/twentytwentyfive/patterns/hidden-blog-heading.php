<?php
/**
 * Title: Hidden blog heading
 * Slug: twentytwentyfive/hidden-blog-heading
 * Description: SSK Digital Marketing home hero.
 * Inserter: no
 */
$ssk_count = (int) wp_count_posts()->publish;
?>
<!-- wp:html -->
<section class="ssk-hero">
	<div class="ssk-wrap ssk-hero-grid">
		<div class="ssk-hero-copy">
			<p class="ssk-eyebrow">Digital marketing, explained simply</p>
			<h1 class="ssk-hero-title">Practical guides to grow <em>traffic, leads</em> &amp; revenue.</h1>
			<p class="ssk-hero-lead">Step-by-step playbooks on SEO, Google &amp; Meta ads, marketing automation and conversion optimisation &mdash; tested, plain-English and free to read.</p>
			<div class="ssk-hero-actions">
				<a class="ssk-btn" href="#latest">Read the latest</a>
				<a class="ssk-btn ssk-btn--ghost" href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">About SSK</a>
			</div>
			<div class="ssk-hero-topics" aria-label="Topics">
				<?php echo ssk_topic_links( 'ssk-pill' ); // phpcs:ignore ?>
			</div>
		</div>
		<div class="ssk-hero-art">
			<img src="<?php echo esc_url( get_parent_theme_file_uri( 'assets/images/ssk-hero.svg' ) ); ?>" alt="" width="520" height="440" fetchpriority="high" />
		</div>
	</div>
</section>

<div class="ssk-wrap ssk-section-head" id="latest">
	<h2 class="ssk-section-title">Latest articles</h2>
	<span class="ssk-count"><?php echo esc_html( $ssk_count . ( 1 === $ssk_count ? ' article' : ' articles' ) ); ?></span>
</div>
<!-- /wp:html -->
