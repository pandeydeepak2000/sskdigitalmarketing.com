<?php
/**
 * Title: Header
 * Slug: twentytwentyfive/header
 * Categories: header
 * Block Types: core/template-part/header
 * Description: SSK Digital Marketing Luxury Agency Header
 */
$logo_url = home_url( '/wp-content/uploads/ssk-nav-logo.jpg' );
$home_url = home_url( '/' );
?>
<!-- wp:html -->
<header class="ssk-header">
	<div class="ssk-header-inner">
		<div class="ssk-brand">
			<a href="<?php echo esc_url( $home_url ); ?>" class="ssk-logo-link" title="SSK Digital Marketing - Growth &amp; Performance Lab">
				<img src="<?php echo esc_url( $logo_url ); ?>" alt="SSK Digital Marketing" class="ssk-logo-img" />
				<div class="ssk-brand-text">
					<span class="ssk-brand-title">SSK <span class="ssk-brand-highlight">DIGITAL</span></span>
					<span class="ssk-brand-sub">PERFORMANCE &amp; GROWTH LAB</span>
				</div>
			</a>
		</div>

		<nav class="ssk-nav" aria-label="Main Navigation">
			<ul class="ssk-nav-list">
				<li><a href="<?php echo esc_url( $home_url ); ?>" class="ssk-nav-item active">Home</a></li>
				<li><a href="<?php echo esc_url( $home_url . 'category/growth-engineering/' ); ?>" class="ssk-nav-item">Growth Engineering</a></li>
				<li><a href="<?php echo esc_url( $home_url . 'category/ai-automation/' ); ?>" class="ssk-nav-item">AI Automation</a></li>
				<li><a href="<?php echo esc_url( $home_url . 'category/performance-marketing/' ); ?>" class="ssk-nav-item">Performance Media</a></li>
				<li><a href="<?php echo esc_url( $home_url . 'category/conversion-funnels/' ); ?>" class="ssk-nav-item">Conversion Funnels</a></li>
			</ul>
		</nav>

		<div class="ssk-header-actions">
			<a href="<?php echo esc_url( $home_url . 'omnichannel-customer-acquisition-scaling-framework-2024/' ); ?>" class="ssk-btn-cta">
				<span>Growth Audit</span> &#128640;
			</a>
			<button class="ssk-mobile-toggle" aria-label="Toggle navigation" onclick="document.querySelector('.ssk-header').classList.toggle('ssk-mobile-open')">
				<span class="ssk-bar"></span>
				<span class="ssk-bar"></span>
				<span class="ssk-bar"></span>
			</button>
		</div>
	</div>
</header>
<!-- /wp:html -->
