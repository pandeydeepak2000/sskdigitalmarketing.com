<?php
/**
 * SSK Digital Marketing – site features.
 *
 * Styles, SEO meta, Google AdSense / Analytics / Search Console settings,
 * a dynamic ads.txt, security hardening and small template shortcodes.
 *
 * Settings live in: WP Admin → Settings → Ads & Analytics.
 *
 * @package SSK_Digital
 */

defined( 'ABSPATH' ) || exit;

/* -------------------------------------------------------------------------
 * Settings helpers
 * ---------------------------------------------------------------------- */

/**
 * Returns a site setting. A matching constant in wp-config.php wins
 * (e.g. define( 'SSK_ADSENSE_CLIENT', 'ca-pub-123' );).
 *
 * @param string $key adsense_client | ga4_id | gsc_verification.
 * @return string
 */
function ssk_setting( $key ) {
	$const = 'SSK_' . strtoupper( $key );
	if ( defined( $const ) && constant( $const ) ) {
		return (string) constant( $const );
	}
	return (string) get_option( 'ssk_' . $key, '' );
}

/**
 * AdSense client id in "ca-pub-XXXXXXXXXXXXXXXX" form, or ''.
 */
function ssk_adsense_client() {
	$id = trim( ssk_setting( 'adsense_client' ) );
	if ( preg_match( '/(\d{10,20})/', $id, $m ) ) {
		return 'ca-pub-' . $m[1];
	}
	return '';
}

/* -------------------------------------------------------------------------
 * Styles & fonts
 * ---------------------------------------------------------------------- */

function ssk_enqueue_assets() {
	$css = get_parent_theme_file_path( 'assets/css/ssk-site.css' );
	wp_enqueue_style(
		'ssk-site',
		get_parent_theme_file_uri( 'assets/css/ssk-site.css' ),
		array( 'twentytwentyfive-style' ),
		file_exists( $css ) ? (string) filemtime( $css ) : null
	);

	$js = get_parent_theme_file_path( 'assets/js/ssk-site.js' );
	wp_enqueue_script(
		'ssk-site',
		get_parent_theme_file_uri( 'assets/js/ssk-site.js' ),
		array(),
		file_exists( $js ) ? (string) filemtime( $js ) : null,
		array( 'strategy' => 'defer', 'in_footer' => true )
	);
}
add_action( 'wp_enqueue_scripts', 'ssk_enqueue_assets', 20 );

/**
 * Preload the two web fonts used above the fold.
 */
function ssk_preload_fonts() {
	$fonts = array(
		'assets/fonts/manrope/Manrope-VariableFont_wght.woff2',
		'assets/fonts/literata/Literata72pt-Bold.woff2',
	);
	foreach ( $fonts as $f ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( get_parent_theme_file_uri( $f ) ) );
	}
}
add_action( 'wp_head', 'ssk_preload_fonts', 3 );

/**
 * Favicon fallback when no Site Icon is set in the Customizer.
 */
function ssk_favicon() {
	if ( has_site_icon() ) {
		return;
	}
	printf( '<link rel="icon" type="image/svg+xml" href="%s">' . "\n", esc_url( get_parent_theme_file_uri( 'assets/images/ssk-logo.svg' ) ) );
	echo '<meta name="theme-color" content="#0d4d45">' . "\n";
}
add_action( 'wp_head', 'ssk_favicon', 4 );

/* -------------------------------------------------------------------------
 * SEO meta + schema
 * ---------------------------------------------------------------------- */

function ssk_seo_meta() {
	$site_name = get_bloginfo( 'name' );
	$site_desc = get_bloginfo( 'description' );
	$og_image  = get_parent_theme_file_uri( 'assets/images/ssk-og-default.jpg' );
	$logo_url  = get_parent_theme_file_uri( 'assets/images/ssk-logo.svg' );

	$gsc = ssk_setting( 'gsc_verification' );
	if ( $gsc ) {
		echo '<meta name="google-site-verification" content="' . esc_attr( $gsc ) . '" />' . "\n";
	}

	if ( is_singular() ) {
		$post      = get_queried_object();
		$title     = single_post_title( '', false );
		$excerpt   = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 28, '…' );
		$canonical = get_permalink( $post );
		$thumb_id  = get_post_thumbnail_id( $post );
		$image_url = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'large' ) : $og_image;
		$is_post   = 'post' === get_post_type( $post );

		echo '<meta name="description" content="' . esc_attr( $excerpt ) . '" />' . "\n";
		echo '<link rel="canonical" href="' . esc_url( $canonical ) . '" />' . "\n";
		echo '<meta property="og:type" content="' . ( $is_post ? 'article' : 'website' ) . '" />' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $title ) . '" />' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $excerpt ) . '" />' . "\n";
		echo '<meta property="og:url" content="' . esc_url( $canonical ) . '" />' . "\n";
		echo '<meta property="og:site_name" content="' . esc_attr( $site_name ) . '" />' . "\n";
		echo '<meta property="og:image" content="' . esc_url( $image_url ) . '" />' . "\n";
		echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";

		if ( $is_post ) {
			$author = get_the_author_meta( 'display_name', $post->post_author );
			$schema = array(
				'@context'         => 'https://schema.org',
				'@type'            => 'BlogPosting',
				'headline'         => wp_strip_all_tags( $title ),
				'description'      => $excerpt,
				'image'            => $image_url,
				'datePublished'    => get_the_date( 'c', $post ),
				'dateModified'     => get_the_modified_date( 'c', $post ),
				'author'           => array(
					'@type' => 'Person',
					'name'  => $author ? $author : 'SSK Editorial Team',
					'url'   => home_url( '/about-us/' ),
				),
				'publisher'        => array(
					'@type' => 'Organization',
					'name'  => $site_name,
					'logo'  => array( '@type' => 'ImageObject', 'url' => $logo_url ),
				),
				'mainEntityOfPage' => array( '@type' => 'WebPage', '@id' => $canonical ),
			);
			echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
		}
		return;
	}

	if ( is_front_page() || is_home() ) {
		$canonical = home_url( '/' );
		$paged     = (int) get_query_var( 'paged' );
		if ( $paged > 1 ) {
			$canonical = get_pagenum_link( $paged );
		}
		echo '<meta name="description" content="' . esc_attr( $site_desc ) . '" />' . "\n";
		echo '<link rel="canonical" href="' . esc_url( $canonical ) . '" />' . "\n";
		echo '<meta property="og:type" content="website" />' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $site_name ) . '" />' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $site_desc ) . '" />' . "\n";
		echo '<meta property="og:url" content="' . esc_url( $canonical ) . '" />' . "\n";
		echo '<meta property="og:image" content="' . esc_url( $og_image ) . '" />' . "\n";
		echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";

		$schema = array(
			'@context'        => 'https://schema.org',
			'@type'           => 'WebSite',
			'name'            => $site_name,
			'url'             => home_url( '/' ),
			'potentialAction' => array(
				'@type'       => 'SearchAction',
				'target'      => home_url( '/?s={search_term_string}' ),
				'query-input' => 'required name=search_term_string',
			),
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
		return;
	}

	if ( is_category() || is_tag() ) {
		$desc = wp_strip_all_tags( term_description() );
		if ( ! $desc ) {
			$desc = sprintf( 'Articles about %s from %s.', single_term_title( '', false ), $site_name );
		}
		echo '<meta name="description" content="' . esc_attr( $desc ) . '" />' . "\n";
	}

	if ( is_search() || is_404() ) {
		echo '<meta name="robots" content="noindex, follow" />' . "\n";
	}
}
add_action( 'wp_head', 'ssk_seo_meta', 1 );

/* -------------------------------------------------------------------------
 * Google AdSense + Analytics
 * ---------------------------------------------------------------------- */

function ssk_google_tags() {
	if ( is_user_logged_in() && current_user_can( 'edit_posts' ) ) {
		// Don't count / show ads to editors (avoids invalid self-clicks).
		$skip_ads = true;
	} else {
		$skip_ads = false;
	}

	$client = ssk_adsense_client();
	if ( $client ) {
		echo '<meta name="google-adsense-account" content="' . esc_attr( $client ) . '">' . "\n";
		if ( ! $skip_ads && ! is_404() && ! is_search() ) {
			echo '<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=' . esc_attr( $client ) . '" crossorigin="anonymous"></script>' . "\n";
		}
	}

	$ga = trim( ssk_setting( 'ga4_id' ) );
	if ( $ga && preg_match( '/^G-[A-Z0-9]+$/i', $ga ) && ! $skip_ads ) {
		?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $ga ); ?>"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', '<?php echo esc_js( $ga ); ?>');
</script>
		<?php
	}
}
add_action( 'wp_head', 'ssk_google_tags', 2 );

/**
 * Serve /ads.txt dynamically from the saved AdSense publisher id.
 */
function ssk_serve_ads_txt() {
	$path = wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ); // phpcs:ignore
	if ( '/ads.txt' !== $path ) {
		return;
	}
	$client = ssk_adsense_client();
	if ( ! $client ) {
		return; // Let WordPress show its normal 404.
	}
	nocache_headers();
	header( 'Content-Type: text/plain; charset=utf-8' );
	echo 'google.com, ' . esc_html( str_replace( 'ca-', '', $client ) ) . ', DIRECT, f08c47fec0942fa0' . "\n";
	exit;
}
add_action( 'init', 'ssk_serve_ads_txt', 0 );

/* -------------------------------------------------------------------------
 * Admin settings page: Settings → Ads & Analytics
 * ---------------------------------------------------------------------- */

function ssk_register_settings() {
	$fields = array(
		'adsense_client'   => array( 'AdSense publisher ID', 'ca-pub-1234567890123456', 'From AdSense → Account → Account information. Adds the AdSense code + /ads.txt automatically.' ),
		'ga4_id'           => array( 'Google Analytics 4 ID', 'G-XXXXXXXXXX', 'Measurement ID of a GA4 web stream created for sskdigitalmarketing.com.' ),
		'gsc_verification' => array( 'Search Console verification code', 'abc123…', 'Only the content="…" value of the google-site-verification meta tag.' ),
	);

	add_settings_section( 'ssk_google', 'Google services', '__return_false', 'ssk-ads' );

	foreach ( $fields as $key => $f ) {
		register_setting(
			'ssk_ads',
			'ssk_' . $key,
			array(
				'type'              => 'string',
				'sanitize_callback' => static function ( $v ) {
					return preg_replace( '/[^A-Za-z0-9_\-]/', '', (string) $v );
				},
				'default'           => '',
			)
		);
		add_settings_field(
			'ssk_' . $key,
			$f[0],
			static function () use ( $key, $f ) {
				$const = 'SSK_' . strtoupper( $key );
				printf(
					'<input type="text" class="regular-text code" name="ssk_%1$s" id="ssk_%1$s" value="%2$s" placeholder="%3$s" %4$s><p class="description">%5$s</p>',
					esc_attr( $key ),
					esc_attr( get_option( 'ssk_' . $key, '' ) ),
					esc_attr( $f[1] ),
					defined( $const ) ? 'disabled' : '',
					esc_html( $f[2] ) . ( defined( $const ) ? ' <strong>(set in wp-config.php)</strong>' : '' )
				);
			},
			'ssk-ads',
			'ssk_google'
		);
	}
}
add_action( 'admin_init', 'ssk_register_settings' );

function ssk_settings_menu() {
	add_options_page(
		'Ads & Analytics',
		'Ads & Analytics',
		'manage_options',
		'ssk-ads',
		static function () {
			$client = ssk_adsense_client();
			echo '<div class="wrap"><h1>Ads &amp; Analytics</h1>';
			echo '<form method="post" action="options.php">';
			settings_fields( 'ssk_ads' );
			do_settings_sections( 'ssk-ads' );
			submit_button();
			echo '</form>';
			if ( $client ) {
				echo '<p>ads.txt is live at <a href="' . esc_url( home_url( '/ads.txt' ) ) . '" target="_blank" rel="noopener">' . esc_html( home_url( '/ads.txt' ) ) . '</a></p>';
			}
			echo '<p class="description">Ads and Analytics are not loaded for logged-in editors, so your own visits don\'t count.</p></div>';
		}
	);
}
add_action( 'admin_menu', 'ssk_settings_menu' );

/* -------------------------------------------------------------------------
 * Security hardening
 * ---------------------------------------------------------------------- */

add_filter( 'xmlrpc_enabled', '__return_false' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

// Block ?author=N user enumeration on the front end.
function ssk_block_author_scan() {
	if ( ! is_admin() && isset( $_GET['author'] ) ) { // phpcs:ignore
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'ssk_block_author_scan', 1 );

/**
 * Hide the WordPress version from asset URLs but keep cache-busting versions
 * for theme/plugin files (needed because .htaccess caches CSS/JS for a year).
 */
function ssk_strip_wp_version( $src ) {
	global $wp_version;
	if ( $src && false !== strpos( $src, 'ver=' . $wp_version ) ) {
		$src = remove_query_arg( 'ver', $src );
	}
	return $src;
}
add_filter( 'style_loader_src', 'ssk_strip_wp_version', 9999 );
add_filter( 'script_loader_src', 'ssk_strip_wp_version', 9999 );

/**
 * This theme lives in the "twentytwentyfive" folder, so a WordPress.org
 * update would overwrite the custom design. Never offer that update.
 */
function ssk_block_theme_update( $value ) {
	if ( is_object( $value ) && isset( $value->response['twentytwentyfive'] ) ) {
		unset( $value->response['twentytwentyfive'] );
	}
	return $value;
}
add_filter( 'site_transient_update_themes', 'ssk_block_theme_update' );

/* -------------------------------------------------------------------------
 * Template shortcodes (used inside block templates)
 * ---------------------------------------------------------------------- */

/**
 * [ssk_reading_time] → "6 min read".
 */
function ssk_reading_time_shortcode() {
	$post = get_post();
	if ( ! $post ) {
		return '';
	}
	$words = str_word_count( wp_strip_all_tags( $post->post_content ) );
	$mins  = max( 1, (int) ceil( $words / 220 ) );
	return '<span class="ssk-reading-time">' . esc_html( $mins ) . ' min read</span>';
}
add_shortcode( 'ssk_reading_time', 'ssk_reading_time_shortcode' );

/**
 * [ssk_author_box] → author card under articles.
 */
function ssk_author_box_shortcode() {
	$post = get_post();
	if ( ! $post ) {
		return '';
	}
	$author_id = (int) $post->post_author;
	$name      = get_the_author_meta( 'display_name', $author_id );
	$bio       = get_the_author_meta( 'description', $author_id );
	if ( ! $bio ) {
		$bio = 'The SSK editorial team researches and writes practical guides on SEO, paid advertising, marketing automation and conversion optimisation. Every article is reviewed and updated when platforms change.';
	}
	$avatar = get_avatar( $author_id, 72, '', '', array( 'class' => 'ssk-author-avatar' ) );

	ob_start();
	?>
	<aside class="ssk-author-box" aria-label="About the author">
		<?php echo $avatar; // phpcs:ignore ?>
		<div>
			<p class="ssk-author-kicker">Written by</p>
			<p class="ssk-author-name"><?php echo esc_html( $name ? $name : 'SSK Editorial Team' ); ?></p>
			<p class="ssk-author-bio"><?php echo esc_html( $bio ); ?></p>
			<p class="ssk-author-links">
				<a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">About us</a>
				<a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact</a>
				<a href="<?php echo esc_url( home_url( '/disclaimer/' ) ); ?>">Disclaimer</a>
			</p>
		</div>
	</aside>
	<?php
	return ob_get_clean();
}
add_shortcode( 'ssk_author_box', 'ssk_author_box_shortcode' );

/**
 * [ssk_related_posts] → 3 related articles (same category first).
 */
function ssk_related_posts_shortcode() {
	$post = get_post();
	if ( ! $post ) {
		return '';
	}
	$cats  = wp_get_post_categories( $post->ID );
	$args  = array(
		'post__not_in'        => array( $post->ID ),
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	);
	$query = new WP_Query( $args + ( $cats ? array( 'category__in' => $cats ) : array() ) );
	if ( $query->post_count < 3 ) {
		$query = new WP_Query( $args );
	}
	if ( ! $query->have_posts() ) {
		return '';
	}

	ob_start();
	echo '<section class="ssk-related"><h2 class="ssk-related-title">Keep reading</h2><div class="ssk-related-grid">';
	while ( $query->have_posts() ) {
		$query->the_post();
		$cat = get_the_category();
		echo '<a class="ssk-related-card" href="' . esc_url( get_permalink() ) . '">';
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) );
		}
		echo '<span class="ssk-related-cat">' . esc_html( $cat ? $cat[0]->name : '' ) . '</span>';
		echo '<span class="ssk-related-name">' . esc_html( get_the_title() ) . '</span></a>';
	}
	echo '</div></section>';
	wp_reset_postdata();
	return ob_get_clean();
}
add_shortcode( 'ssk_related_posts', 'ssk_related_posts_shortcode' );

/**
 * Topic links (categories that have posts) for the hero + footer.
 *
 * @param string $class CSS class for each link.
 * @return string
 */
function ssk_topic_links( $class = 'ssk-pill' ) {
	$cats = get_categories(
		array(
			'hide_empty' => true,
			'exclude'    => array( (int) get_option( 'default_category' ) ),
			'orderby'    => 'count',
			'order'      => 'DESC',
			'number'     => 8,
		)
	);
	$out = '';
	foreach ( $cats as $c ) {
		$out .= '<a class="' . esc_attr( $class ) . '" href="' . esc_url( get_category_link( $c ) ) . '">' . esc_html( $c->name ) . '</a>';
	}
	return $out;
}

/**
 * The query loop's excerpt "more" link reads best as plain text.
 */
add_filter(
	'excerpt_length',
	static function () {
		return 24;
	}
);
