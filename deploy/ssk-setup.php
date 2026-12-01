<?php
/**
 * SSK Digital Marketing – one-time site setup (AdSense readiness).
 *
 * Run from the WordPress root on the server (cPanel Terminal):
 *     php deploy/ssk-setup.php
 *     php deploy/ssk-setup.php --adsense=ca-pub-1234567890123456 --ga4=G-XXXXXXX
 *     php deploy/ssk-setup.php --force      (re-write the legal/about pages)
 *
 * What it does (safe to run more than once):
 *  - fixes the empty "home" URL option
 *  - writes About, Contact, Privacy Policy, Terms, Disclaimer pages and publishes them
 *  - un-publishes the default "Sample Page"
 *  - swaps the post featured images for the new SSK covers
 *  - repairs "?" characters left by a bad import in the two articles
 *  - saves AdSense / GA4 / Search Console ids (Settings → Ads & Analytics)
 */

if ( 'cli' !== PHP_SAPI && isset( $_SERVER['REQUEST_METHOD'] ) ) {
	http_response_code( 404 );
	exit;
}

$root = dirname( __DIR__ );
if ( ! file_exists( $root . '/wp-load.php' ) ) {
	fwrite( STDERR, "wp-load.php not found in $root\n" );
	exit( 1 );
}

$_SERVER['HTTP_HOST']   = $_SERVER['HTTP_HOST'] ?? 'sskdigitalmarketing.com';
$_SERVER['REQUEST_URI'] = '/';
define( 'WP_USE_THEMES', false );
require $root . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/post.php';

$args = array();
foreach ( array_slice( $argv, 1 ) as $a ) {
	if ( preg_match( '/^--([a-z0-9_-]+)(?:=(.*))?$/i', $a, $m ) ) {
		$args[ strtolower( $m[1] ) ] = isset( $m[2] ) ? $m[2] : true;
	}
}
$force = ! empty( $args['force'] );

function ssk_log( $msg ) {
	echo '  • ' . $msg . "\n";
}

echo "SSK setup\n";

/* ---------------------------------------------------------------- URLs */
global $wpdb;
$raw_home    = $wpdb->get_var( "SELECT option_value FROM {$wpdb->options} WHERE option_name = 'home'" );
$raw_siteurl = $wpdb->get_var( "SELECT option_value FROM {$wpdb->options} WHERE option_name = 'siteurl'" );
if ( ! $raw_home && $raw_siteurl ) {
	$wpdb->update( $wpdb->options, array( 'option_value' => untrailingslashit( $raw_siteurl ) ), array( 'option_name' => 'home' ) );
	wp_cache_delete( 'alloptions', 'options' );
	ssk_log( "home URL was empty → set to $raw_siteurl" );
}

/* ------------------------------------------------------- Google ids */
$map = array(
	'adsense' => 'ssk_adsense_client',
	'ga4'     => 'ssk_ga4_id',
	'gsc'     => 'ssk_gsc_verification',
);
foreach ( $map as $arg => $opt ) {
	if ( isset( $args[ $arg ] ) && is_string( $args[ $arg ] ) ) {
		update_option( $opt, preg_replace( '/[^A-Za-z0-9_\-]/', '', $args[ $arg ] ) );
		ssk_log( "saved $opt" );
	}
}
// Keep the Search Console verification that was hard-coded in the old theme.
if ( false === get_option( 'ssk_gsc_verification', false ) ) {
	update_option( 'ssk_gsc_verification', 'hqGQLKOd7hV2OFJhYRwpBaDiI2hc_aXdP3DdLmOjMrg' );
	ssk_log( 'kept existing Search Console verification code' );
}

/* ------------------------------------------- Content (once per version) */
$version = 2;
if ( $force || (int) get_option( 'ssk_setup_version', 0 ) < $version ) {

	update_option( 'blogdescription', 'Practical digital marketing guides on SEO, paid ads, marketing automation and conversion optimisation.' );
	ssk_log( 'tagline updated' );

	require __DIR__ . '/ssk-pages.php';
	$pages = ssk_pages_content();

	foreach ( $pages as $slug => $page ) {
		$existing = get_page_by_path( $slug, OBJECT, 'page' );
		$data     = array(
			'post_type'      => 'page',
			'post_name'      => $slug,
			'post_title'     => $page['title'],
			'post_content'   => $page['content'],
			'post_status'    => 'publish',
			'comment_status' => 'closed',
			'ping_status'    => 'closed',
		);
		if ( $existing ) {
			$data['ID'] = $existing->ID;
			$id         = wp_update_post( wp_slash( $data ), true );
		} else {
			$data['post_author'] = 1;
			$id                  = wp_insert_post( wp_slash( $data ), true );
		}
		if ( is_wp_error( $id ) ) {
			ssk_log( "ERROR page $slug: " . $id->get_error_message() );
			continue;
		}
		ssk_log( "page /$slug/ published (ID $id)" );
		if ( 'privacy-policy' === $slug ) {
			update_option( 'wp_page_for_privacy_policy', $id );
		}
	}

	$sample = get_page_by_path( 'sample-page', OBJECT, 'page' );
	if ( $sample && 'publish' === $sample->post_status ) {
		wp_update_post( array( 'ID' => $sample->ID, 'post_status' => 'draft' ) );
		ssk_log( 'Sample Page moved to draft' );
	}

	// Repair a character lost in the original import ("week?pairing")
	// and re-colour old inline call-out boxes to the new palette.
	$posts = get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => -1 ) );
	foreach ( $posts as $p ) {
		$c = $p->post_content;
		$c = str_replace( 'per week?pairing', 'per week, pairing', $c );
		$c = str_ireplace( array( '#1d4ed8', '#f8fafc', '#2563eb' ), array( '#0f766e', '#ffffff', '#0f766e' ), $c );
		if ( $c !== $p->post_content ) {
			wp_update_post( wp_slash( array( 'ID' => $p->ID, 'post_content' => $c ) ) );
			ssk_log( "cleaned text in post {$p->ID}" );
		}
	}

	// Articles should not be signed "admin": give the account a public name.
	foreach ( get_users( array( 'who' => 'authors' ) ) as $u ) {
		if ( $u->display_name === $u->user_login ) {
			wp_update_user(
				array(
					'ID'           => $u->ID,
					'display_name' => 'SSK Editorial Team',
					'nickname'     => 'SSK Editorial Team',
				)
			);
			ssk_log( "author display name for user {$u->ID} set to \"SSK Editorial Team\"" );
		}
	}

	update_option( 'ssk_setup_version', $version );
}

/* ---------------------------- v3: refresh dated titles of the first posts */
if ( (int) get_option( 'ssk_setup_version', 0 ) < 3 ) {
	$retitle = array(
		'ai-driven-digital-marketing-growth-automation-2024'      => 'AI-Driven Digital Marketing: How Smart Teams Automate Growth and Build Pipeline',
		'omnichannel-customer-acquisition-scaling-framework-2024' => 'Omnichannel Customer Acquisition: A Practical Framework for B2B and E-Commerce',
	);
	foreach ( $retitle as $slug => $title ) {
		$p = get_page_by_path( $slug, OBJECT, 'post' );
		if ( $p && false !== strpos( $p->post_title, '2024' ) ) {
			wp_update_post( wp_slash( array( 'ID' => $p->ID, 'post_title' => $title ) ) );
			ssk_log( "title refreshed for /$slug/ (URL unchanged)" );
		}
	}
	update_option( 'ssk_setup_version', 3 );
}

/* ------------------------------------- Category descriptions (if empty) */
$cat_desc = array(
	'growth-engineering'    => 'Guides on SEO, keyword research, local search and content strategy to grow free, long-term traffic from Google.',
	'ai-automation'         => 'Practical ways to use AI tools, chatbots and no-code automation in marketing – saving time without losing the human touch.',
	'performance-marketing' => 'Step-by-step guides to Google Ads, Meta ads, budgets and conversion tracking so every rupee of ad spend is measurable.',
	'conversion-funnels'    => 'Landing pages, WhatsApp, email and funnel tactics that turn visitors into leads and customers.',
);
foreach ( $cat_desc as $slug => $desc ) {
	$term = get_term_by( 'slug', $slug, 'category' );
	if ( $term && '' === trim( $term->description ) ) {
		wp_update_term( $term->term_id, 'category', array( 'description' => $desc ) );
		ssk_log( "description added to category /$slug/" );
	}
}

/* ---------------------------------------------- Articles (deploy/posts) */
require __DIR__ . '/ssk-posts.php';
ssk_import_posts( __DIR__ . '/posts', $force );

/* -------------------------------------------------- Featured images */
$covers = array(
	'ai-driven-digital-marketing-growth-automation-2024'      => array( 'ai-marketing-automation-cover.jpg', 'AI-driven digital marketing automation illustration' ),
	'omnichannel-customer-acquisition-scaling-framework-2024' => array( 'omnichannel-acquisition-cover.jpg', 'Omnichannel customer acquisition framework illustration' ),
);
$upload = wp_get_upload_dir();
foreach ( $covers as $slug => $cover ) {
	$post = get_page_by_path( $slug, OBJECT, 'post' );
	$file = $upload['basedir'] . '/ssk-covers/' . $cover[0];
	if ( ! $post || ! file_exists( $file ) ) {
		continue;
	}
	$att_id  = (int) get_post_thumbnail_id( $post );
	$current = $att_id ? get_attached_file( $att_id ) : '';
	if ( $current && wp_normalize_path( $current ) === wp_normalize_path( $file ) && ! $force ) {
		continue;
	}
	if ( ! $att_id ) {
		$att_id = wp_insert_attachment(
			array(
				'post_mime_type' => 'image/jpeg',
				'post_title'     => $cover[1],
				'post_status'    => 'inherit',
			),
			$file,
			$post->ID
		);
		set_post_thumbnail( $post, $att_id );
	}
	update_attached_file( $att_id, $file );
	wp_update_post( array( 'ID' => $att_id, 'post_title' => $cover[1], 'post_mime_type' => 'image/jpeg' ) );
	wp_update_attachment_metadata( $att_id, wp_generate_attachment_metadata( $att_id, $file ) );
	update_post_meta( $att_id, '_wp_attachment_image_alt', $cover[1] );
	ssk_log( "new cover image for /$slug/" );
}

/* ------------------------------------------------------------ Caches */
flush_rewrite_rules( false );
wp_cache_flush();
$cache_dir = WP_CONTENT_DIR . '/cache';
if ( is_dir( $cache_dir ) ) {
	$it = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $cache_dir, FilesystemIterator::SKIP_DOTS ), RecursiveIteratorIterator::CHILD_FIRST );
	foreach ( $it as $f ) {
		$f->isDir() ? @rmdir( $f->getPathname() ) : @unlink( $f->getPathname() );
	}
	ssk_log( 'page cache cleared' );
}

echo "Done. Home: " . home_url( '/' ) . "\n";
if ( ! ssk_adsense_client() ) {
	echo "Next: add your AdSense ID in WP Admin → Settings → Ads & Analytics (or re-run with --adsense=ca-pub-...).\n";
}
