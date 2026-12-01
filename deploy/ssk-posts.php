<?php
/**
 * Imports articles from deploy/posts/*.html into WordPress.
 * Used by deploy/ssk-setup.php. Each file starts with a header comment:
 *
 * <!--
 * title: …
 * slug: …
 * category: growth-engineering
 * excerpt: …
 * cover_label: SEO          (only used to generate the cover image)
 * cover_title: …
 * art: search
 * -->
 *
 * Existing posts (same slug) are left alone unless --force is used,
 * so edits made in WP Admin are never overwritten by a normal deploy.
 */

if ( 'cli' !== PHP_SAPI && isset( $_SERVER['REQUEST_METHOD'] ) ) {
	http_response_code( 404 );
	exit;
}

/**
 * Parses one article file.
 *
 * @param string $file Path.
 * @return array{meta: array, html: string}|null
 */
function ssk_parse_post_file( $file ) {
	$src = file_get_contents( $file );
	if ( ! preg_match( '/^\s*<!--(.*?)-->/s', $src, $m ) ) {
		return null;
	}
	$meta = array();
	foreach ( explode( "\n", $m[1] ) as $line ) {
		if ( strpos( $line, ':' ) ) {
			list( $k, $v ) = array_map( 'trim', explode( ':', $line, 2 ) );
			$meta[ $k ] = $v;
		}
	}
	if ( empty( $meta['title'] ) || empty( $meta['slug'] ) ) {
		return null;
	}
	return array(
		'meta' => $meta,
		'html' => trim( substr( $src, strlen( $m[0] ) ) ),
	);
}

/**
 * Wraps plain HTML (h2/h3/p/ul/ol/table) in Gutenberg block comments so the
 * posts are editable as normal blocks in the WordPress editor.
 *
 * @param string $html Article HTML.
 * @return string
 */
function ssk_html_to_blocks( $html ) {
	preg_match_all( '#<(h[2-4]|p|ul|ol|table)(\s[^>]*)?>(.*?)</\1>#s', $html, $all, PREG_SET_ORDER );
	$out = '';
	foreach ( $all as $el ) {
		list( $full, $tag, $attrs, $inner ) = $el;
		$attrs = trim( (string) $attrs );

		if ( 'p' === $tag ) {
			$out .= "<!-- wp:paragraph -->\n<p>$inner</p>\n<!-- /wp:paragraph -->\n\n";
		} elseif ( 'h' === $tag[0] ) {
			$level = (int) substr( $tag, 1 );
			$json  = 2 === $level ? '' : ' {"level":' . $level . '}';
			$out  .= "<!-- wp:heading$json -->\n<$tag class=\"wp-block-heading\">$inner</$tag>\n<!-- /wp:heading -->\n\n";
		} elseif ( 'ul' === $tag || 'ol' === $tag ) {
			$json = array();
			if ( 'ol' === $tag ) {
				$json['ordered'] = true;
				if ( preg_match( '/start="(\d+)"/', $attrs, $s ) ) {
					$json['start'] = (int) $s[1];
				}
			}
			$open  = '<' . $tag . ( isset( $json['start'] ) ? ' start="' . $json['start'] . '"' : '' ) . ' class="wp-block-list">';
			$items = '';
			preg_match_all( '#<li>(.*?)</li>#s', $inner, $lis );
			foreach ( $lis[1] as $li ) {
				$items .= "<!-- wp:list-item -->\n<li>" . trim( $li ) . "</li>\n<!-- /wp:list-item -->\n";
			}
			$out .= '<!-- wp:list' . ( $json ? ' ' . wp_json_encode( $json ) : '' ) . " -->\n$open\n$items</$tag>\n<!-- /wp:list -->\n\n";
		} elseif ( 'table' === $tag ) {
			$out .= "<!-- wp:table -->\n<figure class=\"wp-block-table\"><table>$inner</table></figure>\n<!-- /wp:table -->\n\n";
		}
	}
	return trim( $out );
}

/**
 * Creates (or with $force, updates) every article in $dir.
 *
 * @param string $dir   Folder with *.html files.
 * @param bool   $force Overwrite existing posts with the same slug.
 */
function ssk_import_posts( $dir, $force = false ) {
	$files  = glob( rtrim( $dir, '/\\' ) . '/*.html' );
	$upload = wp_get_upload_dir();
	$base   = time();

	foreach ( $files as $i => $file ) {
		$post = ssk_parse_post_file( $file );
		if ( ! $post ) {
			ssk_log( 'skipped (bad header): ' . basename( $file ) );
			continue;
		}
		$meta     = $post['meta'];
		$existing = get_page_by_path( $meta['slug'], OBJECT, 'post' );
		if ( $existing && ! $force ) {
			continue;
		}

		$data = array(
			'post_type'    => 'post',
			'post_status'  => 'publish',
			'post_name'    => $meta['slug'],
			'post_title'   => $meta['title'],
			'post_excerpt' => isset( $meta['excerpt'] ) ? $meta['excerpt'] : '',
			'post_content' => ssk_html_to_blocks( $post['html'] ),
		);
		if ( $existing ) {
			$data['ID'] = $existing->ID;
			$id         = wp_update_post( wp_slash( $data ), true );
		} else {
			$data['post_author'] = 1;
			// Newest first in file order: 01 is the most recent.
			$data['post_date'] = wp_date( 'Y-m-d H:i:s', $base - $i * 3600 );
			$id                = wp_insert_post( wp_slash( $data ), true );
		}
		if ( is_wp_error( $id ) ) {
			ssk_log( 'ERROR ' . $meta['slug'] . ': ' . $id->get_error_message() );
			continue;
		}

		// Category (created if missing).
		if ( ! empty( $meta['category'] ) ) {
			$term = get_term_by( 'slug', $meta['category'], 'category' );
			if ( ! $term ) {
				$made = wp_insert_term( ucwords( str_replace( '-', ' ', $meta['category'] ) ), 'category', array( 'slug' => $meta['category'] ) );
				$term = is_wp_error( $made ) ? null : get_term( $made['term_id'], 'category' );
			}
			if ( $term ) {
				wp_set_post_categories( $id, array( (int) $term->term_id ) );
			}
		}

		// Cover image.
		$cover = $upload['basedir'] . '/ssk-covers/' . $meta['slug'] . '-cover.jpg';
		if ( file_exists( $cover ) && ! has_post_thumbnail( $id ) ) {
			$alt    = isset( $meta['cover_title'] ) ? $meta['cover_title'] : $meta['title'];
			$att_id = wp_insert_attachment(
				array(
					'post_mime_type' => 'image/jpeg',
					'post_title'     => $alt,
					'post_status'    => 'inherit',
				),
				$cover,
				$id
			);
			if ( $att_id && ! is_wp_error( $att_id ) ) {
				wp_update_attachment_metadata( $att_id, wp_generate_attachment_metadata( $att_id, $cover ) );
				update_post_meta( $att_id, '_wp_attachment_image_alt', $alt );
				set_post_thumbnail( $id, $att_id );
			}
		}

		ssk_log( ( $existing ? 'updated' : 'published' ) . ' post /' . $meta['slug'] . '/' );
	}
}
