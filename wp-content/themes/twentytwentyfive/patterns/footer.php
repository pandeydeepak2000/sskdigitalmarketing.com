<?php
/**
 * Title: Footer
 * Slug: twentytwentyfive/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Description: SSK Digital Marketing Luxury Agency Footer
 */
$logo_url = home_url( '/wp-content/uploads/ssk-nav-logo.jpg' );
$home_url = home_url( '/' );
?>
<!-- wp:html -->
<footer class="ssk-footer">
	<div class="ssk-footer-inner">
		<div class="ssk-footer-grid">
			<!-- Col 1: About Agency -->
			<div class="ssk-footer-col ssk-footer-about">
				<div class="ssk-brand">
					<a href="<?php echo esc_url( $home_url ); ?>" class="ssk-logo-link">
						<img src="<?php echo esc_url( $logo_url ); ?>" alt="SSK Digital Marketing" class="ssk-logo-img" />
						<div class="ssk-brand-text">
							<span class="ssk-brand-title">SSK <span class="ssk-brand-highlight">DIGITAL</span></span>
							<span class="ssk-brand-sub">PERFORMANCE &amp; GROWTH LAB</span>
						</div>
					</a>
				</div>
				<p class="ssk-footer-desc">
					SSK Digital Marketing is an elite performance growth agency specializing in AI-driven media buying, high-intent SEO acquisition architecture, and full-funnel conversion engineering for modern enterprises.
				</p>
				<div class="ssk-trust-metrics">
					<div class="ssk-metric-item">
						<strong>$35M+</strong>
						<span>Client Pipeline Generated</span>
					</div>
					<div class="ssk-metric-item">
						<strong>5.2x</strong>
						<span>Average Blended ROAS</span>
					</div>
				</div>
			</div>

			<!-- Col 2: Growth Solutions -->
			<div class="ssk-footer-col">
				<h4 class="ssk-footer-heading">Growth Solutions</h4>
				<ul class="ssk-footer-links">
					<li><a href="<?php echo esc_url( $home_url . 'category/growth-engineering/' ); ?>">Revenue Architecture</a></li>
					<li><a href="<?php echo esc_url( $home_url . 'category/ai-automation/' ); ?>">AI Marketing Workflows</a></li>
					<li><a href="<?php echo esc_url( $home_url . 'category/performance-marketing/' ); ?>">Performance Media &amp; PPC</a></li>
					<li><a href="<?php echo esc_url( $home_url . 'category/conversion-funnels/' ); ?>">Conversion Rate Optimization</a></li>
					<li><a href="<?php echo esc_url( $home_url . 'category/performance-marketing/' ); ?>">Server-Side Attribution</a></li>
				</ul>
			</div>

			<!-- Col 3: Company & Trust -->
			<div class="ssk-footer-col">
				<h4 class="ssk-footer-heading">Company &amp; Legal</h4>
				<ul class="ssk-footer-links">
					<li><a href="<?php echo esc_url( $home_url . 'about-us/' ); ?>">About SSK Agency</a></li>
					<li><a href="<?php echo esc_url( $home_url . 'contact-us/' ); ?>">Request Agency Audit</a></li>
					<li><a href="<?php echo esc_url( $home_url . 'privacy-policy/' ); ?>">Privacy Policy</a></li>
					<li><a href="<?php echo esc_url( $home_url . 'terms-of-service/' ); ?>">Terms of Service</a></li>
					<li><a href="<?php echo esc_url( $home_url . 'disclaimer/' ); ?>">Earnings Disclaimer</a></li>
				</ul>
			</div>

			<!-- Col 4: Newsletter -->
			<div class="ssk-footer-col ssk-footer-newsletter">
				<h4 class="ssk-footer-heading">Executive Growth Intel</h4>
				<p class="ssk-newsletter-desc">Subscribe for bi-weekly deep dives into high-converting funnel breakdowns, algorithm updates, and proprietary ad testing frameworks.</p>
				<form class="ssk-newsletter-form" onsubmit="event.preventDefault(); alert('Subscribed to SSK Executive Growth Intel!');">
					<input type="email" placeholder="Corporate email address..." required class="ssk-newsletter-input" />
					<button type="submit" class="ssk-newsletter-btn">Get Growth Intel</button>
				</form>
				<span class="ssk-ssl-badge">🔒 256-Bit SSL Encrypted • No Spam Guarantee</span>
			</div>
		</div>

		<!-- Footer Bottom -->
		<div class="ssk-footer-bottom">
			<p>&copy; <?php echo date( 'Y' ); ?> SSK Digital Marketing LLC. All rights reserved. Built for high-growth enterprises.</p>
			<div class="ssk-trust-tags">
				<span>🏆 Google Premier Agency</span>
				<span>⚡ Meta Certified Partner</span>
				<span>🛡️ SOC-2 &amp; GDPR Compliant</span>
			</div>
		</div>
	</div>
</footer>
<!-- /wp:html -->