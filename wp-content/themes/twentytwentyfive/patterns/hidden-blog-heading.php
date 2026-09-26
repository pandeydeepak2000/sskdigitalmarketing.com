<?php
/**
 * Title: Hidden blog heading
 * Slug: twentytwentyfive/hidden-blog-heading
 * Description: SSK Digital Marketing Executive Hero Banner
 * Inserter: no
 */
$home_url = home_url( '/' );
?>
<!-- wp:html -->
<section class="ssk-hero-section">
	<div class="ssk-hero-glow"></div>
	<div class="ssk-hero-content">
		<div class="ssk-hero-badge">
			<span class="ssk-badge-icon">⚡</span>
			<span>DATA • SCALE • ACQUISITION</span>
		</div>
		<h1 class="ssk-hero-title">
			Next-Gen Digital Marketing &amp; <span class="ssk-gradient-text">High-Velocity Customer Growth</span>
		</h1>
		<p class="ssk-hero-subtitle">
			We engineer predictable client acquisition pipelines, dominate competitive search keywords, and scale multi-channel paid media for ambitious brands and enterprise leaders.
		</p>
		<div class="ssk-hero-tags">
			<a href="<?php echo esc_url( $home_url . 'category/growth-engineering/' ); ?>" class="ssk-pill">#GrowthEngineering</a>
			<a href="<?php echo esc_url( $home_url . 'category/ai-automation/' ); ?>" class="ssk-pill">#AIAutomation</a>
			<a href="<?php echo esc_url( $home_url . 'category/performance-marketing/' ); ?>" class="ssk-pill">#PaidMedia</a>
			<a href="<?php echo esc_url( $home_url . 'category/conversion-funnels/' ); ?>" class="ssk-pill">#ConversionRate</a>
			<a href="<?php echo esc_url( $home_url . 'category/performance-marketing/' ); ?>" class="ssk-pill">#ROASScaling</a>
		</div>
	</div>
</section>

<div class="ssk-section-header">
	<div class="ssk-section-title-wrap">
		<span class="ssk-section-bar"></span>
		<h2 class="ssk-section-title">Featured Growth Blueprints &amp; Case Studies</h2>
		<span class="ssk-badge-count"><?php echo (int) wp_count_posts()->publish; ?> Blueprints</span>
	</div>
</div>
<!-- /wp:html -->