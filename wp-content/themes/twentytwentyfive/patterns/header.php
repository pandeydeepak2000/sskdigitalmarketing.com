<?php
/**
 * Title: Header
 * Slug: twentytwentyfive/header
 * Categories: header
 * Block Types: core/template-part/header
 * Description: SSK Digital Marketing site header.
 */
$ssk_home = home_url( '/' );
$ssk_logo = get_parent_theme_file_uri( 'assets/images/ssk-logo.svg' );
?>
<!-- wp:html -->
<header class="ssk-header">
	<div class="ssk-wrap ssk-header-inner">
		<a href="<?php echo esc_url( $ssk_home ); ?>" class="ssk-brand" aria-label="SSK Digital Marketing – home">
			<img src="<?php echo esc_url( $ssk_logo ); ?>" alt="" width="40" height="40" class="ssk-brand-mark" />
			<span class="ssk-brand-text">
				<span class="ssk-brand-name">SSK <em>Digital</em></span>
				<span class="ssk-brand-tag">Marketing Journal</span>
			</span>
		</a>

		<button class="ssk-menu-btn" type="button" aria-controls="ssk-nav" aria-expanded="false">
			<span class="ssk-menu-bar"></span><span class="ssk-menu-bar"></span><span class="ssk-menu-bar"></span>
			<span class="screen-reader-text">Menu</span>
		</button>

		<nav class="ssk-nav" id="ssk-nav" aria-label="Main">
			<ul>
				<li><a href="<?php echo esc_url( $ssk_home . 'category/growth-engineering/' ); ?>">Growth</a></li>
				<li><a href="<?php echo esc_url( $ssk_home . 'category/ai-automation/' ); ?>">AI Automation</a></li>
				<li><a href="<?php echo esc_url( $ssk_home . 'category/performance-marketing/' ); ?>">Paid Media</a></li>
				<li><a href="<?php echo esc_url( $ssk_home . 'category/conversion-funnels/' ); ?>">Funnels &amp; CRO</a></li>
				<li><a href="<?php echo esc_url( $ssk_home . 'about-us/' ); ?>">About</a></li>
				<li class="ssk-nav-cta"><a href="<?php echo esc_url( $ssk_home . 'contact-us/' ); ?>">Contact</a></li>
			</ul>
		</nav>
	</div>
</header>
<!-- /wp:html -->
