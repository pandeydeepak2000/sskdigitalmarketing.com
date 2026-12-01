<?php
/**
 * Title: Footer
 * Slug: twentytwentyfive/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Description: SSK Digital Marketing site footer.
 */
$ssk_home = home_url( '/' );
$ssk_logo = get_parent_theme_file_uri( 'assets/images/ssk-logo.svg' );
?>
<!-- wp:html -->
<footer class="ssk-footer">
	<div class="ssk-wrap">
		<div class="ssk-footer-grid">
			<div class="ssk-footer-about">
				<a href="<?php echo esc_url( $ssk_home ); ?>" class="ssk-brand ssk-brand--light">
					<img src="<?php echo esc_url( $ssk_logo ); ?>" alt="" width="40" height="40" class="ssk-brand-mark" loading="lazy" />
					<span class="ssk-brand-text">
						<span class="ssk-brand-name">SSK <em>Digital</em></span>
						<span class="ssk-brand-tag">Marketing Journal</span>
					</span>
				</a>
				<p>Clear, practical guides on SEO, paid advertising, marketing automation and conversion optimisation &mdash; written for founders, marketers and small teams who want to grow without wasting budget.</p>
			</div>

			<div>
				<h2 class="ssk-footer-heading">Topics</h2>
				<div class="ssk-footer-links">
					<?php echo ssk_topic_links( 'ssk-footer-link' ); // phpcs:ignore ?>
				</div>
			</div>

			<div>
				<h2 class="ssk-footer-heading">Site</h2>
				<div class="ssk-footer-links">
					<a class="ssk-footer-link" href="<?php echo esc_url( $ssk_home . 'about-us/' ); ?>">About us</a>
					<a class="ssk-footer-link" href="<?php echo esc_url( $ssk_home . 'contact-us/' ); ?>">Contact</a>
					<a class="ssk-footer-link" href="<?php echo esc_url( $ssk_home . 'privacy-policy/' ); ?>">Privacy Policy</a>
					<a class="ssk-footer-link" href="<?php echo esc_url( $ssk_home . 'terms-of-service/' ); ?>">Terms of Service</a>
					<a class="ssk-footer-link" href="<?php echo esc_url( $ssk_home . 'disclaimer/' ); ?>">Disclaimer</a>
				</div>
			</div>

			<div>
				<h2 class="ssk-footer-heading">Get in touch</h2>
				<p>Questions, corrections or topic ideas? We read every message.</p>
				<a class="ssk-footer-btn" href="<?php echo esc_url( $ssk_home . 'contact-us/' ); ?>">Contact us &rarr;</a>
			</div>
		</div>

		<div class="ssk-footer-bottom">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> SSK Digital Marketing. All rights reserved.</p>
			<p><a href="<?php echo esc_url( $ssk_home . 'wp-sitemap.xml' ); ?>">Sitemap</a> &middot; <a href="<?php echo esc_url( $ssk_home . 'privacy-policy/' ); ?>">Privacy</a></p>
		</div>
	</div>
</footer>
<!-- /wp:html -->
