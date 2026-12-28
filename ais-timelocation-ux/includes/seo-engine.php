<?php
/**
 * Ancient Indian Stories — Comprehensive SEO, Metadata, Structured Data & XML Sitemap Engine
 * Ensures every section, page, and article has a clean crawlable URL, mandatory & optional SEO meta tags,
 * Open Graph & Twitter Cards, rich JSON-LD @graph structured data, and a valid XML sitemap.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Resolve clean absolute og:image URL (same-origin fallback to official emblem/cover)
 */
function ais_seo_default_image_url() {
	return 'https://kojd.ancientindianstories.com/images/og-cover.jpg';
}

/**
 * Output complete Mandatory + Optional SEO Meta Tags, Open Graph, Twitter Card & JSON-LD @graph
 *
 * @param array $args {
 *   @type string $title          Page <title>
 *   @type string $description    Meta description (140-160 chars)
 *   @type string $canonical      Clean canonical URL
 *   @type string $keywords       Optional meta keywords
 *   @type string $og_type        'website' or 'article'
 *   @type string $image          Featured/social image URL
 *   @type string $image_alt      Image alt description
 *   @type int    $image_width    Optional image width
 *   @type int    $image_height   Optional image height
 *   @type string $robots         Robots directive
 *   @type array  $article_meta   Optional article:published_time, modified_time, section, tags
 *   @type array  $json_ld_graph  Optional array of JSON-LD schema nodes to include in @graph
 *   @type bool   $skip_title     Skip printing <title> if WordPress title-tag already handles it
 * }
 */
function ais_render_seo_head_tags( $args = array() ) {
	$site_name = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Ancient Indian Stories';
	$home_url  = home_url( '/' );
	$logo_url  = function_exists( 'ais_get_official_logo_url' ) ? ais_get_official_logo_url() : home_url( '/wp-content/uploads/2022/11/cropped-20221119_145455_0000-1.jpg' );

	$title       = ! empty( $args['title'] ) ? wp_strip_all_tags( $args['title'] ) : ( $site_name . ' — The Bharatavarsha Legendarium' );
	$description = ! empty( $args['description'] ) ? wp_strip_all_tags( $args['description'] ) : 'Explore Ancient Indian Epics from the Mahabharata, Ramayana, Vedas, and Puranas by Chronological Sequence of Action, Interactive Genealogy Mind Map, and Sacred Geography of Bharatavarsha.';
	$canonical   = ! empty( $args['canonical'] ) ? $args['canonical'] : $home_url;
	$keywords    = ! empty( $args['keywords'] ) ? wp_strip_all_tags( $args['keywords'] ) : 'Ancient Indian Stories, Mahabharata, Ramayana, Puranas, Vedas, Bharatavarsha, Indian Mythology, Adi Parva, Vamshavali Family Tree, Sacred Geography';
	$og_type     = ! empty( $args['og_type'] ) ? $args['og_type'] : 'website';
	$image       = ! empty( $args['image'] ) ? $args['image'] : ais_seo_default_image_url();
	$image_alt   = ! empty( $args['image_alt'] ) ? wp_strip_all_tags( $args['image_alt'] ) : $title;
	$image_w     = ! empty( $args['image_width'] ) ? intval( $args['image_width'] ) : 1200;
	$image_h     = ! empty( $args['image_height'] ) ? intval( $args['image_height'] ) : 630;
	$robots      = ! empty( $args['robots'] ) ? $args['robots'] : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
	$skip_title  = ! empty( $args['skip_title'] );

	if ( ! $skip_title ) {
		echo "\t<title>" . esc_html( $title ) . "</title>\n";
	}
	// Preserve Google Search Console verification tag from Rank Math / WP options on standalone views
	$rm_general = get_option( 'rank-math-options-general', array() );
	if ( is_array( $rm_general ) && ! empty( $rm_general['google_verify'] ) ) {
		$gv = trim( (string) $rm_general['google_verify'] );
		if ( preg_match( '/content=["\']([^"\']+)["\']/', $gv, $m ) ) {
			$gv = $m[1];
		}
		if ( ! empty( $gv ) ) {
			echo "\t<meta name=\"google-site-verification\" content=\"" . esc_attr( $gv ) . "\">\n";
		}
	}
	echo "\t<meta name=\"description\" content=\"" . esc_attr( $description ) . "\">\n";
	echo "\t<meta name=\"keywords\" content=\"" . esc_attr( $keywords ) . "\">\n";
	echo "\t<meta name=\"author\" content=\"" . esc_attr( $site_name ) . "\">\n";
	echo "\t<meta name=\"application-name\" content=\"" . esc_attr( $site_name ) . "\">\n";
	echo "\t<meta name=\"robots\" content=\"" . esc_attr( $robots ) . "\">\n";
	echo "\t<meta name=\"googlebot\" content=\"" . esc_attr( $robots ) . "\">\n";
	echo "\t<meta name=\"theme-color\" content=\"#000000\">\n";
	echo "\t<link rel=\"canonical\" href=\"" . esc_url( $canonical ) . "\">\n";
	echo "\t<link rel=\"alternate\" type=\"application/rss+xml\" title=\"" . esc_attr( $site_name . ' RSS Feed' ) . "\" href=\"" . esc_url( get_bloginfo( 'rss2_url' ) ) . "\">\n";

	// Open Graph (Facebook, LinkedIn, WhatsApp, Discord)
	echo "\t<meta property=\"og:type\" content=\"" . esc_attr( $og_type ) . "\">\n";
	echo "\t<meta property=\"og:site_name\" content=\"" . esc_attr( $site_name ) . "\">\n";
	echo "\t<meta property=\"og:locale\" content=\"en_US\">\n";
	echo "\t<meta property=\"og:url\" content=\"" . esc_url( $canonical ) . "\">\n";
	echo "\t<meta property=\"og:title\" content=\"" . esc_attr( $title ) . "\">\n";
	echo "\t<meta property=\"og:description\" content=\"" . esc_attr( $description ) . "\">\n";
	echo "\t<meta property=\"og:image\" content=\"" . esc_url( $image ) . "\">\n";
	echo "\t<meta property=\"og:image:alt\" content=\"" . esc_attr( $image_alt ) . "\">\n";
	if ( $image_w > 0 && $image_h > 0 ) {
		echo "\t<meta property=\"og:image:width\" content=\"" . intval( $image_w ) . "\">\n";
		echo "\t<meta property=\"og:image:height\" content=\"" . intval( $image_h ) . "\">\n";
	}

	if ( 'article' === $og_type && ! empty( $args['article_meta'] ) && is_array( $args['article_meta'] ) ) {
		$am = $args['article_meta'];
		if ( ! empty( $am['published_time'] ) ) {
			echo "\t<meta property=\"article:published_time\" content=\"" . esc_attr( $am['published_time'] ) . "\">\n";
		}
		if ( ! empty( $am['modified_time'] ) ) {
			echo "\t<meta property=\"article:modified_time\" content=\"" . esc_attr( $am['modified_time'] ) . "\">\n";
		}
		if ( ! empty( $am['section'] ) ) {
			echo "\t<meta property=\"article:section\" content=\"" . esc_attr( $am['section'] ) . "\">\n";
		}
		if ( ! empty( $am['tags'] ) && is_array( $am['tags'] ) ) {
			foreach ( array_slice( $am['tags'], 0, 8 ) as $tag_name ) {
				echo "\t<meta property=\"article:tag\" content=\"" . esc_attr( $tag_name ) . "\">\n";
			}
		}
	}

	// Twitter / X Card
	echo "\t<meta name=\"twitter:card\" content=\"summary_large_image\">\n";
	echo "\t<meta name=\"twitter:url\" content=\"" . esc_url( $canonical ) . "\">\n";
	echo "\t<meta name=\"twitter:title\" content=\"" . esc_attr( $title ) . "\">\n";
	echo "\t<meta name=\"twitter:description\" content=\"" . esc_attr( $description ) . "\">\n";
	echo "\t<meta name=\"twitter:image\" content=\"" . esc_url( $image ) . "\">\n";
	echo "\t<meta name=\"twitter:image:alt\" content=\"" . esc_attr( $image_alt ) . "\">\n";

	// JSON-LD @graph Structured Data
	$graph = array(
		array(
			'@type' => 'Organization',
			'@id'   => $home_url . '#organization',
			'name'  => $site_name,
			'url'   => $home_url,
			'logo'  => array(
				'@type'  => 'ImageObject',
				'url'    => $logo_url,
				'width'  => 500,
				'height' => 345,
			),
		),
		array(
			'@type'           => 'WebSite',
			'@id'             => $home_url . '#website',
			'url'             => $home_url,
			'name'            => $site_name,
			'description'     => 'The Bharatavarsha Legendarium Project — Interconnected Chronicles, Interactive Genealogy Mind Map, Sacred Geography Atlas, and Kingdoms of Jambudvipa.',
			'publisher'       => array( '@id' => $home_url . '#organization' ),
			'inLanguage'      => 'en-US',
			'potentialAction' => array(
				'@type'       => 'SearchAction',
				'target'      => $home_url . '?s={search_term_string}',
				'query-input' => 'required name=search_term_string',
			),
		),
	);

	if ( ! empty( $args['json_ld_graph'] ) && is_array( $args['json_ld_graph'] ) ) {
		foreach ( $args['json_ld_graph'] as $node ) {
			$graph[] = $node;
		}
	}

	$ld_payload = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);
	echo "\t<script type=\"application/ld+json\">" . wp_json_encode( $ld_payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}

/**
 * Helper to build a BreadcrumbList schema node
 */
function ais_seo_breadcrumb_node( $canonical, $items ) {
	$list = array();
	$pos  = 1;
	foreach ( $items as $item ) {
		$list[] = array(
			'@type'    => 'ListItem',
			'position' => $pos++,
			'name'     => $item['name'],
			'item'     => $item['url'],
		);
	}
	return array(
		'@type'           => 'BreadcrumbList',
		'@id'             => $canonical . '#breadcrumb',
		'itemListElement' => $list,
	);
}

/**
 * Trim description cleanly at a word boundary without clipping mid-word
 */
function ais_seo_clean_excerpt( $text, $max_chars = 158 ) {
	$text = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $text ) ) );
	if ( strlen( $text ) <= $max_chars ) {
		return $text;
	}
	$cut = substr( $text, 0, $max_chars - 1 );
	$sp  = strrpos( $cut, ' ' );
	if ( false !== $sp && $sp > 80 ) {
		$cut = substr( $cut, 0, $sp );
	}
	return rtrim( $cut, " ,.;:-" ) . '…';
}

/**
 * Helper to look up curated story metadata by post ID
 */
function ais_seo_get_curated_story( $post_id ) {
	if ( ! function_exists( 'ais_get_all_timelocation_stories' ) ) {
		return null;
	}
	foreach ( ais_get_all_timelocation_stories() as $st ) {
		if ( intval( $st['id'] ) === intval( $post_id ) ) {
			return $st;
		}
	}
	return null;
}

/**
 * Enrich Rank Math's Article JSON-LD schema with Bharatavarsha Place & GeoCoordinates (zero duplicate schema!)
 */
add_filter( 'rank_math/json_ld', function( $data, $jsonld ) {
	if ( ! is_singular( 'post' ) || ! is_array( $data ) ) {
		return $data;
	}
	$post_id = get_queried_object_id();
	$curated = ais_seo_get_curated_story( $post_id );
	if ( ! $curated ) {
		return $data;
	}
	foreach ( $data as $key => &$entity ) {
		if ( ! is_array( $entity ) || empty( $entity['@type'] ) ) {
			continue;
		}
		$types = (array) $entity['@type'];
		if ( in_array( 'Article', $types, true ) || in_array( 'BlogPosting', $types, true ) || in_array( 'NewsArticle', $types, true ) ) {
			if ( ! empty( $curated['ancient_location'] ) ) {
				$entity['contentLocation'] = array(
					'@type' => 'Place',
					'name'  => $curated['ancient_location'],
					'geo'   => array(
						'@type'     => 'GeoCoordinates',
						'latitude'  => floatval( $curated['lat'] ),
						'longitude' => floatval( $curated['lng'] ),
					),
				);
			}
			if ( ! empty( $curated['parva'] ) && empty( $entity['articleSection'] ) ) {
				$entity['articleSection'] = $curated['parva'];
			}
			if ( ! empty( $curated['sequence_summary'] ) && empty( $entity['abstract'] ) ) {
				$entity['abstract'] = $curated['sequence_summary'];
			}
		}
	}
	unset( $entity );
	return $data;
}, 99, 2 );

/**
 * Output complete Mandatory + Optional SEO Meta Tags & Rich Article JSON-LD on Single Story Posts & Archive Pages.
 * Automatically detects Rank Math SEO to prevent duplicate canonical/description/robots/og/twitter tags.
 */
add_action( 'init', function() {
	if ( ! is_admin() && ! class_exists( 'RankMath' ) ) {
		remove_action( 'wp_head', 'rel_canonical' );
	}
}, 20 );

add_action( 'wp_head', function() {
	if ( is_admin() || ais_is_lotr_portal_view() || ais_is_kojd_game_page() || ais_is_about_page() ) {
		return;
	}

	$home_url     = home_url( '/' );
	$site_name    = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Ancient Indian Stories';
	$has_rankmath = class_exists( 'RankMath' );

	if ( is_singular( 'post' ) ) {
		$post_id = get_queried_object_id();
		$post    = get_post( $post_id );
		if ( ! $post ) {
			return;
		}

		$permalink = get_permalink( $post_id );
		$raw_title = html_entity_decode( get_the_title( $post_id ), ENT_QUOTES, 'UTF-8' );
		$curated   = ais_seo_get_curated_story( $post_id );

		$keywords_arr = array( 'Ancient Indian Stories', 'Mahabharata' );
		$tags_arr     = array();
		if ( $curated ) {
			if ( ! empty( $curated['epic'] ) ) {
				$keywords_arr[] = $curated['epic'];
			}
			if ( ! empty( $curated['parva'] ) ) {
				$keywords_arr[] = $curated['parva'];
				$tags_arr[]     = $curated['parva'];
			}
			if ( ! empty( $curated['ancient_location'] ) ) {
				$keywords_arr[] = $curated['ancient_location'];
				$tags_arr[]     = $curated['ancient_location'];
			}
			if ( ! empty( $curated['characters'] ) ) {
				foreach ( array_slice( array_map( 'trim', explode( ',', $curated['characters'] ) ), 0, 5 ) as $ch ) {
					if ( $ch ) {
						$keywords_arr[] = $ch;
						$tags_arr[]     = $ch;
					}
				}
			}
		}

		// When Rank Math is active, it already outputs description, robots, canonical, og:*, twitter:*, and Article JSON-LD.
		// Emit only the non-duplicate optional metadata (keywords, author, application-name, theme-color, RSS link).
		if ( $has_rankmath ) {
			echo "\t<meta name=\"keywords\" content=\"" . esc_attr( implode( ', ', array_unique( $keywords_arr ) ) ) . "\">\n";
			echo "\t<meta name=\"author\" content=\"" . esc_attr( $site_name ) . "\">\n";
			echo "\t<meta name=\"application-name\" content=\"" . esc_attr( $site_name ) . "\">\n";
			echo "\t<meta name=\"theme-color\" content=\"#000000\">\n";
			return;
		}

		// Fallback full SEO output if Rank Math is not active
		$desc = '';
		if ( $curated && ! empty( $curated['sequence_summary'] ) ) {
			$desc = $curated['sequence_summary'];
			if ( ! empty( $curated['ancient_location'] ) ) {
				$desc .= ' Setting: ' . $curated['ancient_location'] . '.';
			}
		}
		if ( empty( $desc ) ) {
			$excerpt = has_excerpt( $post_id ) ? get_the_excerpt( $post_id ) : wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
			$desc    = $excerpt;
		}
		$desc = ais_seo_clean_excerpt( $desc, 158 );

		$img_url  = ais_seo_default_image_url();
		$img_w    = 1200;
		$img_h    = 630;
		$thumb_id = get_post_thumbnail_id( $post_id );
		if ( $thumb_id ) {
			$img_data = wp_get_attachment_image_src( $thumb_id, 'large' );
			if ( $img_data && ! empty( $img_data[0] ) ) {
				$img_url = preg_replace( '#^https?://i[0-3]\.wp\.com/([^?]+).*$#i', 'https://$1', $img_data[0] );
				$img_w   = intval( $img_data[1] );
				$img_h   = intval( $img_data[2] );
			}
		}

		$pub_iso = get_the_date( 'c', $post_id );
		$mod_iso = get_the_modified_date( 'c', $post_id );
		$section = ( $curated && ! empty( $curated['parva'] ) ) ? $curated['parva'] : 'Ancient Indian Epics';

		$article_schema = array(
			'@type'            => 'Article',
			'@id'              => $permalink . '#article',
			'mainEntityOfPage' => array(
				'@type' => 'WebPage',
				'@id'   => $permalink,
			),
			'headline'         => $raw_title,
			'description'      => $desc,
			'image'            => array(
				'@type'  => 'ImageObject',
				'url'    => $img_url,
				'width'  => $img_w,
				'height' => $img_h,
			),
			'datePublished'    => $pub_iso,
			'dateModified'     => $mod_iso,
			'articleSection'   => $section,
			'inLanguage'       => 'en-US',
			'author'           => array(
				'@type' => 'Organization',
				'name'  => $site_name,
				'url'   => $home_url,
			),
			'publisher'        => array( '@id' => $home_url . '#organization' ),
		);

		if ( $curated && ! empty( $curated['ancient_location'] ) ) {
			$article_schema['contentLocation'] = array(
				'@type' => 'Place',
				'name'  => $curated['ancient_location'],
				'geo'   => array(
					'@type'     => 'GeoCoordinates',
					'latitude'  => floatval( $curated['lat'] ),
					'longitude' => floatval( $curated['lng'] ),
				),
			);
		}

		$breadcrumbs = ais_seo_breadcrumb_node( $permalink, array(
			array( 'name' => 'Chronicles', 'url' => $home_url ),
			array( 'name' => $raw_title, 'url' => $permalink ),
		) );

		ais_render_seo_head_tags( array(
			'title'         => $raw_title . ' | ' . $site_name,
			'description'   => $desc,
			'canonical'     => $permalink,
			'keywords'      => implode( ', ', array_unique( $keywords_arr ) ),
			'og_type'       => 'article',
			'image'         => $img_url,
			'image_alt'     => $raw_title,
			'image_width'   => $img_w,
			'image_height'  => $img_h,
			'skip_title'    => true,
			'article_meta'  => array(
				'published_time' => $pub_iso,
				'modified_time'  => $mod_iso,
				'section'        => $section,
				'tags'           => array_unique( $tags_arr ),
			),
			'json_ld_graph' => array( $article_schema, $breadcrumbs ),
		) );
		return;
	}

	// Other Pages / Archives / Category Pages
	if ( $has_rankmath ) {
		echo "\t<meta name=\"application-name\" content=\"" . esc_attr( $site_name ) . "\">\n";
		echo "\t<meta name=\"theme-color\" content=\"#000000\">\n";
		return;
	}
	$canon = is_singular() ? get_permalink( get_queried_object_id() ) : home_url( add_query_arg( array(), $GLOBALS['wp']->request ) );
	$title = wp_get_document_title();
	$desc  = get_bloginfo( 'description' ) ? get_bloginfo( 'description' ) : 'Explore Ancient Indian Stories — chronicles from the Mahabharata, Ramayana, Vedas, and Puranas.';
	ais_render_seo_head_tags( array(
		'title'       => $title,
		'description' => $desc,
		'canonical'   => trailingslashit( $canon ),
		'skip_title'  => true,
	) );
}, 2 );

/**
 * Native XML Sitemap Generator (/sitemap_index.xml and /sitemap.xml)
 * Fixes the 404 sitemap advertised in robots.txt and lists every section + all published stories & pages.
 */
add_action( 'parse_request', function() {
	if ( is_admin() ) {
		return;
	}
	$req_path = isset( $_SERVER['REQUEST_URI'] ) ? trim( (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ), '/' ) : '';
	$lower    = strtolower( $req_path );
	if ( 'sitemap_index.xml' !== $lower && 'sitemap.xml' !== $lower && 'wp-sitemap.xml' !== $lower ) {
		return;
	}

	status_header( 200 );
	header( 'Content-Type: application/xml; charset=UTF-8' );
	header( 'X-Robots-Tag: noindex, follow' );

	$now_iso = gmdate( 'c' );
	$urls    = array(
		array(
			'loc'        => home_url( '/' ),
			'lastmod'    => $now_iso,
			'changefreq' => 'daily',
			'priority'   => '1.0',
		),
		array(
			'loc'        => function_exists( 'ais_get_family_tree_page_url' ) ? ais_get_family_tree_page_url() : home_url( '/family-tree/' ),
			'lastmod'    => $now_iso,
			'changefreq' => 'weekly',
			'priority'   => '0.9',
		),
		array(
			'loc'        => function_exists( 'ais_get_explorer_page_url' ) ? ais_get_explorer_page_url() : home_url( '/' . AIS_EXPLORER_PAGE_SLUG . '/' ),
			'lastmod'    => $now_iso,
			'changefreq' => 'weekly',
			'priority'   => '0.9',
		),
		array(
			'loc'        => function_exists( 'ais_get_statistics_page_url' ) ? ais_get_statistics_page_url() : home_url( '/statistics/' ),
			'lastmod'    => $now_iso,
			'changefreq' => 'weekly',
			'priority'   => '0.85',
		),
		array(
			'loc'        => function_exists( 'ais_get_kojd_game_page_url' ) ? ais_get_kojd_game_page_url() : home_url( '/kingdoms-of-jambudvipa/' ),
			'lastmod'    => $now_iso,
			'changefreq' => 'weekly',
			'priority'   => '0.95',
		),
		array(
			'loc'        => function_exists( 'ais_get_about_page_url' ) ? ais_get_about_page_url() : home_url( '/about/' ),
			'lastmod'    => $now_iso,
			'changefreq' => 'monthly',
			'priority'   => '0.8',
		),
	);

	$seen = array();
	foreach ( $urls as $u ) {
		$seen[ trailingslashit( $u['loc'] ) ] = true;
	}

	// All published posts (every individual story article)
	$posts = get_posts( array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 500,
		'orderby'        => 'modified',
		'order'          => 'DESC',
	) );
	foreach ( $posts as $p ) {
		$loc = get_permalink( $p->ID );
		if ( ! $loc || isset( $seen[ trailingslashit( $loc ) ] ) ) {
			continue;
		}
		$seen[ trailingslashit( $loc ) ] = true;
		$urls[] = array(
			'loc'        => $loc,
			'lastmod'    => get_post_modified_time( 'c', true, $p->ID ),
			'changefreq' => 'monthly',
			'priority'   => '0.85',
		);
	}

	// Any other published pages (e.g., Privacy Policy, Terms of Service)
	$pages = get_posts( array(
		'post_type'      => 'page',
		'post_status'    => 'publish',
		'posts_per_page' => 100,
		'orderby'        => 'modified',
		'order'          => 'DESC',
	) );
	foreach ( $pages as $pg ) {
		$loc = get_permalink( $pg->ID );
		if ( ! $loc || isset( $seen[ trailingslashit( $loc ) ] ) ) {
			continue;
		}
		$seen[ trailingslashit( $loc ) ] = true;
		$urls[] = array(
			'loc'        => $loc,
			'lastmod'    => get_post_modified_time( 'c', true, $pg->ID ),
			'changefreq' => 'monthly',
			'priority'   => '0.6',
		);
	}

	echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
	echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
	foreach ( $urls as $item ) {
		echo "\t<url>\n";
		echo "\t\t<loc>" . esc_url( $item['loc'] ) . "</loc>\n";
		if ( ! empty( $item['lastmod'] ) ) {
			echo "\t\t<lastmod>" . esc_html( $item['lastmod'] ) . "</lastmod>\n";
		}
		echo "\t\t<changefreq>" . esc_html( $item['changefreq'] ) . "</changefreq>\n";
		echo "\t\t<priority>" . esc_html( $item['priority'] ) . "</priority>\n";
		echo "\t</url>\n";
	}
	echo "</urlset>\n";
	exit;
}, 1 );

/**
 * Ensure robots.txt advertises our live XML sitemap cleanly
 */
add_filter( 'robots_txt', function( $output ) {
	if ( false === stripos( $output, 'Sitemap:' ) ) {
		$output .= "\nSitemap: " . home_url( '/sitemap_index.xml' ) . "\n";
	}
	return $output;
}, 99 );
