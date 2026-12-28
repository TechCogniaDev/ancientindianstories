<?php
/**
 * Ancient Indian Stories — Unified Editorial Chronicle Article Template
 * Applied cleanly to ALL single story articles (is_singular('post')) so every article follows
 * the exact same frameless, zero-CLS Bharatavarsha Legendarium framework.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'AIS_RENDERING_SINGLE_TEMPLATE' ) ) {
	define( 'AIS_RENDERING_SINGLE_TEMPLATE', true );
}

the_post();

$post_id      = get_the_ID();
$post_obj     = get_post( $post_id );
$permalink    = get_permalink( $post_id );
$raw_title    = html_entity_decode( get_the_title( $post_id ), ENT_QUOTES, 'UTF-8' );
$home_url     = home_url( '/' );
$tree_url     = function_exists( 'ais_get_family_tree_page_url' ) ? ais_get_family_tree_page_url() : home_url( '/family-tree/' );
$atlas_url    = ais_get_explorer_page_url();
$stats_url    = function_exists( 'ais_get_statistics_page_url' ) ? ais_get_statistics_page_url() : home_url( '/statistics/' );
$game_page    = function_exists( 'ais_get_kojd_game_page_url' ) ? ais_get_kojd_game_page_url() : home_url( '/kingdoms-of-jambudvipa/' );
$about_url    = function_exists( 'ais_get_about_page_url' ) ? ais_get_about_page_url() : home_url( '/about/' );
$logo_url     = function_exists( 'ais_get_official_logo_url' ) ? ais_get_official_logo_url() : home_url( '/wp-content/uploads/2022/11/cropped-20221119_145455_0000-1.jpg' );
$site_name    = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Ancient Indian Stories';
$fonts_url    = defined( 'AIS_GOOGLE_FONTS_URL' ) ? AIS_GOOGLE_FONTS_URL : 'https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap';

$all_stories  = ais_get_all_timelocation_stories();
$total_count  = count( $all_stories );

// Look up curated Bharatavarsha metadata for this article
$curated     = null;
$curated_idx = -1;
foreach ( $all_stories as $idx => $st ) {
	if ( intval( $st['id'] ) === intval( $post_id ) ) {
		$curated     = $st;
		$curated_idx = $idx;
		break;
	}
}

$prev_story = ( $curated_idx > 0 ) ? $all_stories[ $curated_idx - 1 ] : null;
$next_story = ( $curated_idx >= 0 && $curated_idx < $total_count - 1 ) ? $all_stories[ $curated_idx + 1 ] : null;

// Fallback WP prev/next for newly published articles not yet in curated sequence
if ( ! $curated ) {
	$wp_prev = get_previous_post();
	if ( $wp_prev instanceof WP_Post ) {
		$prev_story = array(
			'title'            => html_entity_decode( get_the_title( $wp_prev->ID ), ENT_QUOTES, 'UTF-8' ),
			'permalink'        => get_permalink( $wp_prev->ID ),
			'action_seq'       => '',
			'ancient_location' => get_the_date( 'M j, Y', $wp_prev->ID ),
		);
	}
	$wp_next = get_next_post();
	if ( $wp_next instanceof WP_Post ) {
		$next_story = array(
			'title'            => html_entity_decode( get_the_title( $wp_next->ID ), ENT_QUOTES, 'UTF-8' ),
			'permalink'        => get_permalink( $wp_next->ID ),
			'action_seq'       => '',
			'ancient_location' => get_the_date( 'M j, Y', $wp_next->ID ),
		);
	}
}

// Render article body cleanly (stripping Jetpack Photon proxy URLs & legacy inline plugin TOC wrappers if empty)
$raw_content = apply_filters( 'the_content', $post_obj ? $post_obj->post_content : '' );
$raw_content = preg_replace( '#https?://i[0-3]\.wp\.com/([^"\'\s\?]+)(?:\?[^"\'\s]*)?#i', 'https://$1', $raw_content );

// Remove redundant Jetpack sharing blocks injected into content
$raw_content = preg_replace( '#<div[^>]*class="[^"]*sharedaddy[^"]*"[^>]*>.*?</div>\s*</div>#is', '', $raw_content );

// Estimate reading time
$word_count   = str_word_count( wp_strip_all_tags( $raw_content ) );
$reading_mins = max( 1, intval( ceil( $word_count / 210 ) ) );

// Featured image (same-origin, stripped of Jetpack Photon)
$hero_img_url = '';
$hero_img_w   = 1200;
$hero_img_h   = 675;
$thumb_id     = get_post_thumbnail_id( $post_id );
if ( $thumb_id ) {
	$img_data = wp_get_attachment_image_src( $thumb_id, 'large' );
	if ( $img_data && ! empty( $img_data[0] ) ) {
		$hero_img_url = preg_replace( '#^https?://i[0-3]\.wp\.com/([^?]+).*$#i', 'https://$1', $img_data[0] );
		$hero_img_w   = ! empty( $img_data[1] ) ? intval( $img_data[1] ) : 1200;
		$hero_img_h   = ! empty( $img_data[2] ) ? intval( $img_data[2] ) : 675;
	}
}

// Era labels
$era_names = array(
	'era-1-cosmic-dawn'         => 'Era I: Cosmic Dawn',
	'era-2-lunar-ancestors'     => 'Era II: Lunar Dynasty',
	'era-3-rise-of-kurus'       => 'Era III: Rise of Kurus',
	'era-4-sarpa-satra'         => 'Era IV: Sarpa Satra',
	'era-5-naimisharanya-frame' => 'Era V: Naimisharanya',
);
$era_label = ( $curated && ! empty( $era_names[ $curated['era_slug'] ] ) ) ? $era_names[ $curated['era_slug'] ] : 'Sacred Chronicles';

// Related Chronicles (3 stories from same era or adjacent sequence, excluding self)
$related_stories = array();
if ( $curated ) {
	$same_era = array_values( array_filter( $all_stories, function( $s ) use ( $post_id, $curated ) {
		return intval( $s['id'] ) !== intval( $post_id ) && $s['era_slug'] === $curated['era_slug'];
	} ) );
	foreach ( $same_era as $cand ) {
		$related_stories[] = $cand;
		if ( count( $related_stories ) >= 3 ) {
			break;
		}
	}
}
if ( count( $related_stories ) < 3 ) {
	foreach ( $all_stories as $cand ) {
		if ( intval( $cand['id'] ) === intval( $post_id ) ) {
			continue;
		}
		$dup = false;
		foreach ( $related_stories as $ex ) {
			if ( intval( $ex['id'] ) === intval( $cand['id'] ) ) {
				$dup = true;
				break;
			}
		}
		if ( ! $dup ) {
			$related_stories[] = $cand;
		}
		if ( count( $related_stories ) >= 3 ) {
			break;
		}
	}
}

// SEO Metadata (respects custom Rank Math title/description if author authored them, else curated summary)
$rm_desc = trim( (string) get_post_meta( $post_id, 'rank_math_description', true ) );
$seo_desc = $rm_desc;
if ( empty( $seo_desc ) && $curated && ! empty( $curated['sequence_summary'] ) ) {
	$seo_desc = $curated['sequence_summary'];
}
if ( empty( $seo_desc ) ) {
	$seo_desc = has_excerpt( $post_id ) ? get_the_excerpt( $post_id ) : wp_strip_all_tags( $raw_content );
}
$seo_desc = function_exists( 'ais_seo_clean_excerpt' ) ? ais_seo_clean_excerpt( $seo_desc, 158 ) : wp_trim_words( $seo_desc, 26, '…' );

$pub_iso    = get_the_date( 'c', $post_id );
$mod_iso    = get_the_modified_date( 'c', $post_id );
$pub_human  = get_the_date( 'F j, Y', $post_id );
$section    = ( $curated && ! empty( $curated['parva'] ) ) ? $curated['parva'] : 'Ancient Indian Epics';
$seo_img    = $hero_img_url ? $hero_img_url : ( function_exists( 'ais_seo_default_image_url' ) ? ais_seo_default_image_url() : $logo_url );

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
$wp_tags = get_the_tags( $post_id );
if ( is_array( $wp_tags ) ) {
	foreach ( array_slice( $wp_tags, 0, 8 ) as $t ) {
		$tags_arr[] = $t->name;
	}
}

$article_schema = array(
	'@type'            => 'Article',
	'@id'              => $permalink . '#article',
	'mainEntityOfPage' => array(
		'@type' => 'WebPage',
		'@id'   => $permalink,
	),
	'headline'         => $raw_title,
	'description'      => $seo_desc,
	'image'            => array(
		'@type'  => 'ImageObject',
		'url'    => $seo_img,
		'width'  => $hero_img_w,
		'height' => $hero_img_h,
	),
	'datePublished'    => $pub_iso,
	'dateModified'     => $mod_iso,
	'articleSection'   => $section,
	'wordCount'        => $word_count,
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

$json_ld_nodes = array( $article_schema );
if ( function_exists( 'ais_seo_breadcrumb_node' ) ) {
	$json_ld_nodes[] = ais_seo_breadcrumb_node(
		$permalink,
		array(
			array( 'name' => 'Chronicles', 'url' => $home_url ),
			array( 'name' => $raw_title, 'url' => $permalink ),
		)
	);
}

$map_deep_url = $curated ? add_query_arg( 'story', intval( $post_id ), $atlas_url ) : $atlas_url;
$comments     = get_comments( array(
	'post_id' => $post_id,
	'status'  => 'approve',
	'order'   => 'ASC',
) );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
if ( function_exists( 'ais_render_seo_head_tags' ) ) {
	ais_render_seo_head_tags( array(
		'title'         => $raw_title . ' | ' . $site_name,
		'description'   => $seo_desc,
		'canonical'     => $permalink,
		'keywords'      => implode( ', ', array_unique( $keywords_arr ) ),
		'og_type'       => 'article',
		'image'         => $seo_img,
		'image_alt'     => $raw_title,
		'image_width'   => $hero_img_w,
		'image_height'  => $hero_img_h,
		'article_meta'  => array(
			'published_time' => $pub_iso,
			'modified_time'  => $mod_iso,
			'section'        => $section,
			'tags'           => array_unique( $tags_arr ),
		),
		'json_ld_graph' => $json_ld_nodes,
	) );
} else {
	echo "\t<title>" . esc_html( $raw_title . ' | ' . $site_name ) . "</title>\n";
	echo "\t<meta name=\"description\" content=\"" . esc_attr( $seo_desc ) . "\">\n";
	echo "\t<link rel=\"canonical\" href=\"" . esc_url( $permalink ) . "\">\n";
}
?>
	<link rel="icon" type="image/jpeg" href="<?php echo esc_url( $logo_url ); ?>">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="<?php echo esc_url( $fonts_url ); ?>" rel="stylesheet">
<?php if ( $hero_img_url ) : ?>
	<link rel="preload" as="image" href="<?php echo esc_url( $hero_img_url ); ?>" fetchpriority="high">
<?php endif; ?>
	<style id="ais-single-story-css">
		@font-face {
			font-family: 'Cinzel Fallback';
			src: local('Georgia'), local('Times New Roman');
			size-adjust: 108%;
			ascent-override: 95%;
			descent-override: 26%;
			line-gap-override: 0%;
		}

		@font-face {
			font-family: 'Plus Jakarta Sans Fallback';
			src: local('Segoe UI'), local('Arial'), local('Helvetica Neue');
			size-adjust: 103%;
			ascent-override: 96%;
			descent-override: 25%;
			line-gap-override: 0%;
		}

		:root {
			--bp-bg-parchment: #faf4e8;
			--bp-bg-obsidian: #070a12;
			--bp-gold: #c89128;
			--bp-gold-bright: #eab84b;
			--bp-gold-light: #f6d889;
			--bp-crimson: #8f2416;
			--bp-teal: #14494d;
			--bp-text-dark: #1f110a;
			--bp-text-body: #2d1e14;
			--bp-text-muted: #694e38;
			--bp-hairline: rgba(139, 98, 48, 0.2);
			--bp-hairline-dark: rgba(246, 216, 137, 0.16);
			--bp-font-display: 'Cinzel', 'Cinzel Fallback', Georgia, serif;
			--bp-font-sans: 'Plus Jakarta Sans', 'Plus Jakarta Sans Fallback', system-ui, -apple-system, sans-serif;
		}

		*, *::before, *::after {
			box-sizing: border-box;
		}

		html {
			scroll-behavior: smooth;
		}

		html, body {
			margin: 0 !important;
			padding: 0 !important;
			background-color: var(--bp-bg-parchment) !important;
			color: var(--bp-text-body) !important;
			font-family: var(--bp-font-sans) !important;
			line-height: 1.75;
			-webkit-font-smoothing: antialiased;
			overflow-x: hidden;
		}

		h1, h2, h3, h4 {
			font-family: var(--bp-font-display);
		}

		/* READING PROGRESS BAR */
		.st-progress {
			position: fixed;
			top: 0;
			left: 0;
			width: 0%;
			height: 2.5px;
			background: linear-gradient(90deg, #c89128 0%, #f6d889 100%);
			z-index: 10001;
			transition: width 0.08s linear;
			pointer-events: none;
		}

		/* 1. STICKY FRAMELESS MASTHEAD (UNIFIED ACROSS ENTIRE SITE) */
		.bp-masthead {
			background: #000000 !important;
			border-top: 3px solid var(--bp-crimson);
			border-bottom: 1.5px solid var(--bp-gold);
			color: #fbf5e9;
			position: sticky;
			top: 0;
			z-index: 9999;
			box-shadow: 0 6px 24px rgba(0, 0, 0, 0.65);
		}

		.bp-masthead-inner {
			max-width: 1360px;
			margin: 0 auto;
			padding: 10px 16px;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 16px;
			min-height: 58px;
		}

		.bp-brand {
			display: flex;
			align-items: center;
			text-decoration: none !important;
			color: #fbf5e9 !important;
			flex-shrink: 0;
		}

		.bp-brand-title {
			font-family: var(--bp-font-display);
			font-size: clamp(15px, 2.2vw, 20px);
			font-weight: 800;
			letter-spacing: 0.06em;
			text-transform: uppercase;
			color: var(--bp-gold-light);
			line-height: 1.15;
			margin: 0;
		}

		.bp-module-nav {
			display: flex;
			align-items: center;
			gap: 24px;
			padding: 0;
			background: transparent;
			border: none;
			overflow-x: auto;
			scrollbar-width: none;
			max-width: 100%;
		}

		.bp-module-nav::-webkit-scrollbar {
			display: none;
		}

		.bp-nav-tab {
			position: relative;
			appearance: none;
			background: transparent;
			border: none;
			color: #bfb29b !important;
			font-family: var(--bp-font-sans);
			font-size: 13.5px;
			font-weight: 500;
			letter-spacing: 0.02em;
			padding: 10px 2px;
			cursor: pointer;
			text-decoration: none !important;
			white-space: nowrap;
			display: inline-flex;
			align-items: center;
			gap: 7px;
			min-height: 40px;
			transition: color 0.18s ease;
		}

		.bp-nav-tab::after {
			content: '';
			position: absolute;
			left: 0;
			right: 0;
			bottom: 2px;
			height: 2px;
			background: linear-gradient(90deg, #c89128 0%, #f6d889 50%, #c89128 100%);
			border-radius: 2px;
			transform: scaleX(0);
			opacity: 0;
			transition: transform 0.22s cubic-bezier(0.2, 0.8, 0.2, 1), opacity 0.22s ease;
		}

		.bp-nav-icon {
			width: 15px;
			height: 15px;
			flex-shrink: 0;
			opacity: 0.65;
			transition: opacity 0.18s ease, color 0.18s ease;
		}

		.bp-nav-tab:hover {
			color: #fffaf0 !important;
		}

		.bp-nav-tab:hover .bp-nav-icon {
			opacity: 0.95;
		}

		.bp-nav-tab:hover::after {
			transform: scaleX(1);
			opacity: 0.35;
		}

		.bp-nav-tab.is-active {
			color: var(--bp-gold-light) !important;
			font-weight: 600;
		}

		.bp-nav-tab.is-active .bp-nav-icon {
			opacity: 1;
			color: var(--bp-gold-light);
		}

		.bp-nav-tab.is-active::after {
			transform: scaleX(1);
			opacity: 1;
			box-shadow: 0 0 8px rgba(246, 216, 137, 0.45);
		}

		.bp-nav-badge {
			font-size: 11px;
			line-height: 1;
			margin-left: 1px;
			color: rgba(246, 216, 137, 0.6);
			font-weight: 600;
			font-variant-numeric: tabular-nums;
		}

		.bp-nav-divider {
			width: 1px;
			height: 16px;
			background: rgba(200, 145, 40, 0.24);
			margin: 0 -4px;
			flex-shrink: 0;
		}

		.bp-nav-link-secondary {
			color: #a3967f !important;
		}

		.bp-nav-link-secondary:hover {
			color: var(--bp-gold-light) !important;
		}

		.bp-menu-toggle {
			display: none;
			appearance: none;
			background: transparent;
			border: none;
			color: #f6d889;
			width: 40px;
			height: 40px;
			padding: 0;
			margin: -4px -6px -4px 0;
			cursor: pointer;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}
		.bp-menu-toggle:hover { color: #fffdf8; }
		.bp-menu-toggle svg { width: 22px; height: 22px; }
		.bp-menu-toggle .bp-icon-close { display: none; }
		.bp-menu-toggle.is-open .bp-icon-bars { display: none; }
		.bp-menu-toggle.is-open .bp-icon-close { display: block; }

		/* 2. CINEMATIC EDITORIAL ARTICLE HERO */
		.st-hero {
			background:
				radial-gradient(ellipse 72% 65% at 50% 0%, rgba(200, 145, 40, 0.14) 0%, transparent 68%),
				linear-gradient(180deg, #000000 0%, #0b0a09 100%);
			color: #fbf5e9;
			padding: 46px 24px 50px;
			border-bottom: 1px solid rgba(200, 145, 40, 0.3);
		}

		.st-hero-inner {
			max-width: 1080px;
			margin: 0 auto;
		}

		.st-hero-grid {
			display: grid;
			grid-template-columns: 1.15fr 0.85fr;
			gap: 44px;
			align-items: center;
		}

		.st-hero-grid--no-img {
			grid-template-columns: 1fr;
			max-width: 820px;
		}

		.st-breadcrumbs {
			display: flex;
			align-items: center;
			flex-wrap: wrap;
			gap: 8px;
			font-size: 11.5px;
			font-weight: 600;
			letter-spacing: 0.08em;
			text-transform: uppercase;
			color: #a99b84;
			margin-bottom: 16px;
		}

		.st-breadcrumbs a {
			color: var(--bp-gold-light) !important;
			text-decoration: none;
			border-bottom: 1px solid transparent;
			transition: border-color 0.16s ease;
		}

		.st-breadcrumbs a:hover {
			border-bottom-color: var(--bp-gold-light);
		}

		.st-title {
			font-size: clamp(26px, 3.6vw, 42px);
			font-weight: 800;
			line-height: 1.16;
			color: #fffdf5;
			margin: 0 0 16px;
			letter-spacing: 0.015em;
		}

		.st-deck {
			font-size: 15.5px;
			line-height: 1.68;
			color: #cfc6b8;
			margin: 0 0 22px;
			max-width: 620px;
		}

		.st-meta-strip {
			display: flex;
			align-items: center;
			flex-wrap: wrap;
			gap: 8px 14px;
			font-size: 12.5px;
			color: #b4a792;
			padding-top: 16px;
			border-top: 1px solid var(--bp-hairline-dark);
		}

		.st-meta-strip strong {
			color: var(--bp-gold-light);
			font-weight: 600;
		}

		.st-meta-dot {
			width: 3px;
			height: 3px;
			border-radius: 50%;
			background: rgba(246, 216, 137, 0.45);
		}

		.st-hero-figure {
			margin: 0;
			border-radius: 12px;
			overflow: hidden;
			box-shadow: 0 26px 56px -14px rgba(0, 0, 0, 0.85), 0 0 0 1px rgba(246, 216, 137, 0.2);
			background: #120d0a;
		}

		.st-hero-figure img {
			width: 100%;
			height: auto;
			aspect-ratio: 16 / 10;
			object-fit: cover;
			display: block;
		}

		/* 3. FRAMELESS SACRED CONTEXT LEDGER (REPLACES BULKY PASSPORT BOX) */
		.st-context-band {
			background: #f5ecdc;
			border-bottom: 1px solid var(--bp-hairline);
			padding: 22px 24px;
		}

		.st-context-grid {
			max-width: 1080px;
			margin: 0 auto;
			display: grid;
			grid-template-columns: 1.15fr 1.15fr 0.9fr;
			gap: 0;
		}

		.st-ctx-col {
			padding: 2px 26px;
			border-left: 1px solid var(--bp-hairline);
		}

		.st-ctx-col:first-child {
			border-left: none;
			padding-left: 0;
		}

		.st-ctx-col:last-child {
			padding-right: 0;
		}

		.st-ctx-label {
			font-size: 10px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.13em;
			color: var(--bp-crimson);
			margin-bottom: 4px;
		}

		.st-ctx-value {
			font-family: var(--bp-font-display);
			font-size: 14.5px;
			font-weight: 700;
			color: var(--bp-text-dark);
			line-height: 1.35;
			margin-bottom: 3px;
		}

		.st-ctx-sub {
			font-size: 12px;
			color: var(--bp-text-muted);
			line-height: 1.45;
			margin-bottom: 6px;
		}

		.st-ctx-link {
			display: inline-flex;
			align-items: center;
			gap: 5px;
			font-size: 12px;
			font-weight: 700;
			color: var(--bp-crimson) !important;
			text-decoration: none !important;
			border-bottom: 1px solid rgba(143, 36, 22, 0.42);
			padding-bottom: 1px;
			transition: border-color 0.16s ease;
		}

		.st-ctx-link:hover {
			border-bottom-color: var(--bp-crimson);
		}

		/* 4. MAIN READING WORKSPACE (PROSE + STICKY MINIMAL TOC RAIL) */
		.st-shell {
			max-width: 1080px;
			margin: 0 auto;
			padding: 46px 24px 60px;
			display: grid;
			grid-template-columns: minmax(0, 740px) 256px;
			gap: 60px;
			align-items: start;
		}

		/* Editorial Article Typography */
		.st-prose {
			font-size: 16.8px;
			line-height: 1.84;
			color: var(--bp-text-body);
		}

		.st-prose p.st-dropcap::first-letter {
			font-family: var(--bp-font-display);
			font-size: 3.1em;
			font-weight: 800;
			float: left;
			line-height: 0.86;
			padding-right: 10px;
			padding-top: 5px;
			color: var(--bp-crimson);
		}

		.st-prose p {
			margin: 0 0 1.35em;
		}

		.st-prose h2 {
			font-family: var(--bp-font-display);
			font-size: clamp(21px, 2.5vw, 26px);
			font-weight: 800;
			color: var(--bp-text-dark);
			margin: 2.2em 0 0.7em;
			padding-bottom: 8px;
			border-bottom: 1px solid var(--bp-hairline);
			line-height: 1.24;
			scroll-margin-top: 82px;
		}

		.st-prose h3 {
			font-family: var(--bp-font-display);
			font-size: clamp(17.5px, 2vw, 20.5px);
			font-weight: 700;
			color: #361c10;
			margin: 1.8em 0 0.55em;
			line-height: 1.3;
			scroll-margin-top: 82px;
		}

		.st-prose h4 {
			font-family: var(--bp-font-display);
			font-size: 16px;
			font-weight: 700;
			color: var(--bp-crimson);
			margin: 1.5em 0 0.45em;
		}

		.st-prose a {
			color: var(--bp-crimson);
			text-decoration: none;
			border-bottom: 1px solid rgba(143, 36, 22, 0.38);
			transition: border-color 0.16s ease, color 0.16s ease;
		}

		.st-prose a:hover {
			color: #5e150b;
			border-bottom-color: #5e150b;
		}

		.st-prose ul,
		.st-prose ol {
			margin: 0 0 1.45em;
			padding-left: 1.35em;
		}

		.st-prose li {
			margin-bottom: 0.55em;
		}

		.st-prose li::marker {
			color: var(--bp-gold);
			font-weight: 700;
		}

		.st-prose blockquote {
			margin: 1.8em 0;
			padding: 4px 0 4px 22px;
			border-left: 2.5px solid var(--bp-gold);
			font-style: italic;
			font-size: 17.5px;
			color: #3d281a;
		}

		.st-prose img {
			max-width: 100%;
			height: auto !important;
			border-radius: 10px;
			display: block;
			margin: 1.6em auto;
			box-shadow: 0 16px 36px -14px rgba(31, 17, 10, 0.3);
		}

		.st-prose figure {
			margin: 2em 0;
		}

		.st-prose figcaption,
		.st-prose .wp-caption-text {
			text-align: center;
			font-size: 13px;
			color: var(--bp-text-muted);
			margin-top: 8px;
			font-style: italic;
		}

		.st-prose iframe {
			max-width: 100%;
			border-radius: 10px;
		}

		.st-prose table {
			width: 100%;
			border-collapse: collapse;
			margin: 1.8em 0;
			font-size: 14.5px;
		}

		.st-prose th,
		.st-prose td {
			padding: 10px 12px;
			border-bottom: 1px solid var(--bp-hairline);
			text-align: left;
		}

		.st-prose th {
			font-family: var(--bp-font-display);
			color: var(--bp-text-dark);
			font-weight: 700;
		}

		/* Hide redundant inline plugin TOC boxes if present, since Sticky TOC handles navigation cleanly */
		.st-prose #ez-toc-container {
			display: none !important;
		}

		/* Sticky Right Editorial Rail (Frameless — Zero Boxes) */
		.st-rail {
			position: sticky;
			top: 84px;
			border-left: 1px solid var(--bp-hairline);
			padding-left: 24px;
			font-size: 13px;
		}

		.st-rail-block {
			padding-bottom: 22px;
			margin-bottom: 22px;
			border-bottom: 1px solid var(--bp-hairline);
		}

		.st-rail-block:last-child {
			border-bottom: none;
			margin-bottom: 0;
			padding-bottom: 0;
		}

		.st-rail-title {
			font-size: 10.5px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.14em;
			color: var(--bp-crimson);
			margin: 0 0 12px;
		}

		.st-toc-list {
			list-style: none;
			margin: 0;
			padding: 0;
			display: flex;
			flex-direction: column;
			gap: 7px;
			max-height: 44vh;
			overflow-y: auto;
			scrollbar-width: thin;
		}

		.st-toc-link {
			display: block;
			color: var(--bp-text-muted) !important;
			text-decoration: none !important;
			font-size: 12.5px;
			line-height: 1.4;
			padding-left: 10px;
			border-left: 2px solid transparent;
			transition: color 0.16s ease, border-color 0.16s ease;
		}

		.st-toc-link--sub {
			padding-left: 20px;
			font-size: 12px;
			opacity: 0.88;
		}

		.st-toc-link:hover,
		.st-toc-link.is-active {
			color: var(--bp-text-dark) !important;
			border-left-color: var(--bp-crimson);
			font-weight: 600;
		}

		.st-share-row {
			display: flex;
			align-items: center;
			gap: 14px;
		}

		.st-share-btn {
			appearance: none;
			background: transparent;
			border: none;
			color: var(--bp-text-muted) !important;
			padding: 4px;
			cursor: pointer;
			display: inline-flex;
			align-items: center;
			gap: 5px;
			text-decoration: none !important;
			font-size: 12px;
			font-weight: 600;
			transition: color 0.16s ease;
		}

		.st-share-btn:hover {
			color: var(--bp-crimson) !important;
		}

		.st-share-btn svg {
			width: 16px;
			height: 16px;
		}

		.st-rail-cta-text {
			font-size: 12.5px;
			color: var(--bp-text-muted);
			line-height: 1.55;
			margin: 0 0 10px;
		}

		/* 5. FRAMELESS CHRONOLOGICAL PREV / NEXT NAVIGATION */
		.st-seq-nav {
			margin-top: 48px;
			padding-top: 28px;
			border-top: 1px solid var(--bp-hairline);
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 28px;
		}

		.st-seq-link {
			display: block;
			text-decoration: none !important;
			color: inherit;
			padding: 4px 0;
			transition: transform 0.18s ease;
		}

		.st-seq-link--next {
			text-align: right;
			border-left: 1px solid var(--bp-hairline);
			padding-left: 28px;
		}

		.st-seq-dir {
			font-size: 10.5px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.12em;
			color: var(--bp-crimson);
			margin-bottom: 6px;
		}

		.st-seq-name {
			font-family: var(--bp-font-display);
			font-size: 16px;
			font-weight: 700;
			color: var(--bp-text-dark);
			line-height: 1.32;
			margin-bottom: 4px;
			transition: color 0.16s ease;
		}

		.st-seq-link:hover .st-seq-name {
			color: var(--bp-crimson);
		}

		.st-seq-loc {
			font-size: 12px;
			color: var(--bp-text-muted);
		}

		/* Subtle Topic Tags Row (Max 6 Clean Links — Zero Tag Spam) */
		.st-topics-row {
			margin-top: 28px;
			padding-top: 18px;
			border-top: 1px solid var(--bp-hairline);
			display: flex;
			align-items: center;
			flex-wrap: wrap;
			gap: 6px 14px;
			font-size: 12px;
			color: var(--bp-text-muted);
		}

		.st-topics-row span.st-topic-lbl {
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.1em;
			font-size: 10.5px;
			color: var(--bp-text-dark);
		}

		.st-topic-item {
			color: var(--bp-text-muted);
		}

		/* 6. RELATED CHRONICLES (FRAMELESS 3-COLUMN EDITORIAL GALLERY) */
		.st-related-band {
			background: #f5ecdc;
			border-top: 1px solid var(--bp-hairline);
			padding: 52px 24px;
		}

		.st-related-inner {
			max-width: 1080px;
			margin: 0 auto;
		}

		.st-section-head {
			display: flex;
			align-items: baseline;
			justify-content: space-between;
			gap: 16px;
			flex-wrap: wrap;
			margin-bottom: 28px;
			padding-bottom: 12px;
			border-bottom: 1px solid var(--bp-hairline);
		}

		.st-section-title {
			font-size: 22px;
			font-weight: 800;
			color: var(--bp-text-dark);
			margin: 0;
		}

		.st-related-grid {
			display: grid;
			grid-template-columns: repeat(3, minmax(0, 1fr));
			gap: 28px;
		}

		.st-rel-card {
			display: flex;
			flex-direction: column;
			text-decoration: none !important;
			color: inherit;
		}

		.st-rel-img-wrap {
			position: relative;
			aspect-ratio: 16 / 10;
			border-radius: 10px;
			overflow: hidden;
			background: #1b110b;
			margin-bottom: 14px;
		}

		.st-rel-img-wrap img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			display: block;
			transition: transform 0.4s cubic-bezier(0.2, 0.8, 0.2, 1);
		}

		.st-rel-card:hover .st-rel-img-wrap img {
			transform: scale(1.04);
		}

		.st-rel-seq {
			position: absolute;
			top: 10px;
			left: 10px;
			background: rgba(12, 8, 5, 0.82);
			color: var(--bp-gold-light);
			font-size: 10.5px;
			font-weight: 700;
			padding: 3px 8px;
			border-radius: 999px;
			border: 1px solid rgba(246, 216, 137, 0.35);
		}

		.st-rel-kicker {
			font-size: 10.5px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.08em;
			color: var(--bp-crimson);
			margin-bottom: 5px;
		}

		.st-rel-title {
			font-family: var(--bp-font-display);
			font-size: 16.5px;
			font-weight: 700;
			color: var(--bp-text-dark);
			margin: 0 0 6px;
			line-height: 1.3;
			transition: color 0.16s ease;
		}

		.st-rel-card:hover .st-rel-title {
			color: var(--bp-crimson);
		}

		.st-rel-loc {
			font-size: 12.5px;
			color: var(--bp-text-muted);
			margin: 0;
		}

		/* 7. FRAMELESS READER DISCUSSION / COMMENTS */
		.st-comments-band {
			padding: 52px 24px 64px;
			border-top: 1px solid var(--bp-hairline);
		}

		.st-comments-inner {
			max-width: 740px;
			margin: 0 auto;
		}

		.st-comment-list {
			list-style: none;
			margin: 0 0 36px;
			padding: 0;
		}

		.st-comment-item {
			padding: 18px 0;
			border-bottom: 1px solid var(--bp-hairline);
		}

		.st-comment-head {
			display: flex;
			align-items: baseline;
			justify-content: space-between;
			gap: 12px;
			margin-bottom: 6px;
		}

		.st-comment-author {
			font-family: var(--bp-font-display);
			font-size: 14.5px;
			font-weight: 700;
			color: var(--bp-text-dark);
		}

		.st-comment-date {
			font-size: 11.5px;
			color: var(--bp-text-muted);
		}

		.st-comment-body {
			font-size: 14.5px;
			color: var(--bp-text-body);
			line-height: 1.65;
		}

		.st-comment-body p {
			margin: 0 0 8px;
		}

		.st-form-grid {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 20px;
			margin-bottom: 18px;
		}

		.st-field {
			margin-bottom: 18px;
		}

		.st-field label {
			display: block;
			font-size: 11px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.1em;
			color: var(--bp-text-muted);
			margin-bottom: 6px;
		}

		.st-input,
		.st-textarea {
			width: 100%;
			background: transparent;
			border: none;
			border-bottom: 1px solid rgba(139, 98, 48, 0.35);
			padding: 8px 0;
			font-family: var(--bp-font-sans);
			font-size: 14.5px;
			color: var(--bp-text-dark);
			outline: none;
			transition: border-color 0.18s ease;
		}

		.st-input:focus,
		.st-textarea:focus {
			border-bottom-color: var(--bp-crimson);
		}

		.st-textarea {
			min-height: 92px;
			resize: vertical;
		}

		.st-submit-btn {
			appearance: none;
			background: #140b05;
			color: var(--bp-gold-light);
			border: 1px solid rgba(200, 145, 40, 0.55);
			border-radius: 999px;
			padding: 11px 26px;
			font-family: var(--bp-font-display);
			font-size: 12.5px;
			font-weight: 700;
			letter-spacing: 0.08em;
			text-transform: uppercase;
			cursor: pointer;
			transition: background 0.18s ease, color 0.18s ease, transform 0.18s ease;
		}

		.st-submit-btn:hover {
			background: var(--bp-crimson);
			border-color: var(--bp-crimson);
			color: #fffdf5;
			transform: translateY(-1px);
		}

		/* FOOTER */
		.bp-footer {
			background: #000000;
			border-top: 2px solid var(--bp-gold);
			color: #decbb0;
			padding: 28px 16px;
			font-size: 13px;
		}

		.bp-footer-inner {
			max-width: 1360px;
			margin: 0 auto;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 16px;
			flex-wrap: wrap;
		}

		.bp-footer-logo-img {
			width: 64px;
			height: 44px;
			aspect-ratio: 500 / 345;
			object-fit: contain;
			display: block;
		}

		.bp-footer a {
			color: var(--bp-gold-light) !important;
			text-decoration: none;
		}

		/* RESPONSIVE */
		@media (max-width: 1040px) {
			.st-hero-grid {
				grid-template-columns: 1fr;
				gap: 28px;
			}
			.st-shell {
				grid-template-columns: 1fr;
				gap: 36px;
			}
			.st-rail {
				position: static;
				border-left: none;
				border-top: 1px solid var(--bp-hairline);
				padding-left: 0;
				padding-top: 26px;
			}
			.st-context-grid {
				grid-template-columns: 1fr;
				gap: 16px;
			}
			.st-ctx-col,
			.st-ctx-col:first-child {
				border-left: none;
				padding: 12px 0 0;
				border-top: 1px solid var(--bp-hairline);
			}
			.st-ctx-col:first-child {
				border-top: none;
				padding-top: 0;
			}
		}

		@media (max-width: 860px) {
			.bp-masthead-inner {
				flex-direction: row;
				flex-wrap: wrap;
				align-items: center;
				justify-content: space-between;
				gap: 0;
				padding: 12px 16px;
			}
			.bp-brand-title { font-size: 16.5px; }
			.bp-menu-toggle { display: inline-flex; }
			.bp-module-nav {
				display: none;
				flex-direction: column;
				align-items: stretch;
				flex-basis: 100%;
				width: 100%;
				gap: 0;
				margin-top: 10px;
				padding: 6px 0 4px;
				border-top: 1px solid rgba(200, 145, 40, 0.24);
				overflow-x: visible;
			}
			.bp-module-nav.is-open { display: flex; }
			.bp-nav-tab {
				width: 100%;
				justify-content: flex-start;
				font-size: 14.5px;
				padding: 13px 6px;
				min-height: 44px;
				border-bottom: 1px solid rgba(246, 216, 137, 0.09);
			}
			.bp-nav-tab:last-child { border-bottom: none; }
			.bp-nav-tab::after { display: none; }
			.bp-nav-tab.is-active {
				padding-left: 12px;
				border-left: 2.5px solid #f6d889;
			}
			.bp-nav-divider { display: none; }
		}

		@media (max-width: 767px) {
			.st-hero {
				padding: 32px 18px 34px;
			}
			.st-shell {
				padding: 32px 18px 44px;
			}
			.st-prose {
				font-size: 16px;
			}
			.st-seq-nav,
			.st-related-grid,
			.st-form-grid {
				grid-template-columns: 1fr;
			}
			.st-seq-link--next {
				text-align: left;
				border-left: none;
				border-top: 1px solid var(--bp-hairline);
				padding-left: 0;
				padding-top: 18px;
			}
		}
	</style>
</head>
<body class="ais-single-story-page">
	<div id="st-progress" class="st-progress" aria-hidden="true"></div>

	<!-- 1. UNIFIED FRAMELESS MASTHEAD + MOBILE HAMBURGER -->
	<header class="bp-masthead" role="banner">
		<div class="bp-masthead-inner">
			<a href="<?php echo esc_url( $home_url ); ?>" class="bp-brand">
				<span class="bp-brand-title">Ancient Indian Stories</span>
			</a>

			<button type="button" id="bp-menu-toggle" class="bp-menu-toggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="bp-mobile-nav">
				<svg class="bp-icon-bars" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
				<svg class="bp-icon-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
			</button>

			<nav id="bp-mobile-nav" class="bp-module-nav" aria-label="Bharatavarsha Project Modules">
				<a href="<?php echo esc_url( $home_url ); ?>" class="bp-nav-tab is-active" aria-current="page">
					<svg class="bp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
					<span>Chronicles</span>
					<span class="bp-nav-badge"><?php echo intval( $total_count ); ?></span>
				</a>
				<a href="<?php echo esc_url( $tree_url ); ?>" class="bp-nav-tab">
					<svg class="bp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="3" width="6" height="4" rx="1"/><rect x="2" y="17" width="6" height="4" rx="1"/><rect x="16" y="17" width="6" height="4" rx="1"/><path d="M12 7v5"/><path d="M5 17v-3a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v3"/></svg>
					<span>Family Tree</span>
				</a>
				<a href="<?php echo esc_url( $atlas_url ); ?>" class="bp-nav-tab">
					<svg class="bp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21"/><line x1="9" y1="3" x2="9" y2="18"/><line x1="15" y1="6" x2="15" y2="21"/></svg>
					<span>Map &amp; Timeline</span>
				</a>
				<a href="<?php echo esc_url( $stats_url ); ?>" class="bp-nav-tab">
					<svg class="bp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
					<span>Statistics</span>
				</a>
				<a href="<?php echo esc_url( $game_page ); ?>" class="bp-nav-tab">
					<svg class="bp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 4l3 12h14l3-12-6 7-4-7-4 7-6-7z"/><path d="M5 20h14"/></svg>
					<span>Game</span>
				</a>
				<span class="bp-nav-divider" aria-hidden="true"></span>
				<a href="<?php echo esc_url( $about_url ); ?>" class="bp-nav-tab bp-nav-link-secondary">
					<svg class="bp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
					<span>About</span>
				</a>
			</nav>
		</div>
	</header>

	<!-- 2. CINEMATIC EDITORIAL ARTICLE HERO -->
	<section class="st-hero">
		<div class="st-hero-inner">
			<div class="st-hero-grid <?php echo $hero_img_url ? '' : 'st-hero-grid--no-img'; ?>">
				<div>
					<nav class="st-breadcrumbs" aria-label="Breadcrumb">
						<a href="<?php echo esc_url( $home_url ); ?>">Chronicles</a>
						<span aria-hidden="true">&rsaquo;</span>
						<span><?php echo esc_html( $era_label ); ?></span>
						<?php if ( $curated ) : ?>
							<span aria-hidden="true">&rsaquo;</span>
							<span>Action #<?php echo intval( $curated['action_seq'] ); ?></span>
						<?php endif; ?>
					</nav>

					<h1 class="st-title"><?php echo esc_html( $raw_title ); ?></h1>

					<?php if ( $curated && ! empty( $curated['sequence_summary'] ) ) : ?>
						<p class="st-deck"><?php echo esc_html( $curated['sequence_summary'] ); ?></p>
					<?php elseif ( has_excerpt( $post_id ) ) : ?>
						<p class="st-deck"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt( $post_id ) ) ); ?></p>
					<?php endif; ?>

					<div class="st-meta-strip">
						<?php if ( $curated ) : ?>
							<span><strong>Action #<?php echo intval( $curated['action_seq'] ); ?></strong> of <?php echo intval( $total_count ); ?></span>
							<span class="st-meta-dot" aria-hidden="true"></span>
							<span>Narration #<?php echo intval( $curated['narration_seq'] ); ?></span>
							<span class="st-meta-dot" aria-hidden="true"></span>
							<span><?php echo esc_html( $curated['parva'] ); ?></span>
							<span class="st-meta-dot" aria-hidden="true"></span>
						<?php endif; ?>
						<span><?php echo intval( $reading_mins ); ?> min read</span>
						<span class="st-meta-dot" aria-hidden="true"></span>
						<time datetime="<?php echo esc_attr( $pub_iso ); ?>"><?php echo esc_html( $pub_human ); ?></time>
					</div>
				</div>

				<?php if ( $hero_img_url ) : ?>
					<figure class="st-hero-figure">
						<img
							src="<?php echo esc_url( $hero_img_url ); ?>"
							width="<?php echo intval( $hero_img_w ); ?>"
							height="<?php echo intval( $hero_img_h ); ?>"
							alt="<?php echo esc_attr( $raw_title ); ?>"
							loading="eager"
							fetchpriority="high"
							decoding="async"
						>
					</figure>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- 3. FRAMELESS SACRED CONTEXT LEDGER -->
	<?php if ( $curated ) : ?>
		<section class="st-context-band" aria-label="Chronicle Sacred Context">
			<div class="st-context-grid">
				<div class="st-ctx-col">
					<div class="st-ctx-label">Sacred Geography</div>
					<div class="st-ctx-value"><?php echo esc_html( $curated['ancient_location'] ); ?></div>
					<?php if ( ! empty( $curated['modern_location'] ) ) : ?>
						<div class="st-ctx-sub"><?php echo esc_html( $curated['modern_location'] ); ?></div>
					<?php endif; ?>
					<a href="<?php echo esc_url( $map_deep_url ); ?>" class="st-ctx-link">View on Bharatavarsha Map &rarr;</a>
				</div>

				<div class="st-ctx-col">
					<div class="st-ctx-label">Key Figures</div>
					<div class="st-ctx-value"><?php echo esc_html( ! empty( $curated['characters'] ) ? $curated['characters'] : 'Classical Epic Figures' ); ?></div>
					<div class="st-ctx-sub"><?php echo esc_html( $curated['epic'] . ' · ' . $curated['parva'] ); ?></div>
					<a href="<?php echo esc_url( $tree_url ); ?>" class="st-ctx-link">Explore Lineage Mind Map &rarr;</a>
				</div>

				<div class="st-ctx-col">
					<div class="st-ctx-label">Chronological Sequence</div>
					<div class="st-ctx-value">Episode #<?php echo intval( $curated['action_seq'] ); ?> of <?php echo intval( $total_count ); ?></div>
					<div class="st-ctx-sub">Textual Frame Order: #<?php echo intval( $curated['narration_seq'] ); ?></div>
					<?php if ( $next_story && ! empty( $next_story['permalink'] ) ) : ?>
						<a href="<?php echo esc_url( $next_story['permalink'] ); ?>" class="st-ctx-link">Next Chronicle (#<?php echo intval( $next_story['action_seq'] ); ?>) &rarr;</a>
					<?php else : ?>
						<a href="<?php echo esc_url( $home_url ); ?>" class="st-ctx-link">Return to All Chronicles &rarr;</a>
					<?php endif; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<!-- 4. MAIN READING CANVAS + STICKY EDITORIAL RAIL -->
	<main id="st-main">
		<div class="st-shell">
			<article class="st-article">
				<div id="st-prose" class="st-prose">
					<?php echo $raw_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>

				<?php if ( ! empty( $tags_arr ) ) : ?>
					<div class="st-topics-row" aria-label="Chronicle topics">
						<span class="st-topic-lbl">Topics:</span>
						<?php foreach ( array_slice( array_unique( $tags_arr ), 0, 6 ) as $topic ) : ?>
							<span class="st-topic-item">&middot; <?php echo esc_html( $topic ); ?></span>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<!-- 5. FRAMELESS PREV / NEXT SEQUENCE CONTINUATION -->
				<?php if ( $prev_story || $next_story ) : ?>
					<nav class="st-seq-nav" aria-label="Chronological Story Navigation">
						<div>
							<?php if ( $prev_story && ! empty( $prev_story['permalink'] ) ) : ?>
								<a href="<?php echo esc_url( $prev_story['permalink'] ); ?>" class="st-seq-link">
									<div class="st-seq-dir">&larr; Previous Chronicle<?php echo ! empty( $prev_story['action_seq'] ) ? ' · #' . intval( $prev_story['action_seq'] ) : ''; ?></div>
									<div class="st-seq-name"><?php echo esc_html( $prev_story['title'] ); ?></div>
									<?php if ( ! empty( $prev_story['ancient_location'] ) ) : ?>
										<div class="st-seq-loc"><?php echo esc_html( $prev_story['ancient_location'] ); ?></div>
									<?php endif; ?>
								</a>
							<?php endif; ?>
						</div>
						<div>
							<?php if ( $next_story && ! empty( $next_story['permalink'] ) ) : ?>
								<a href="<?php echo esc_url( $next_story['permalink'] ); ?>" class="st-seq-link st-seq-link--next">
									<div class="st-seq-dir">Next Chronicle<?php echo ! empty( $next_story['action_seq'] ) ? ' · #' . intval( $next_story['action_seq'] ) : ''; ?> &rarr;</div>
									<div class="st-seq-name"><?php echo esc_html( $next_story['title'] ); ?></div>
									<?php if ( ! empty( $next_story['ancient_location'] ) ) : ?>
										<div class="st-seq-loc"><?php echo esc_html( $next_story['ancient_location'] ); ?></div>
									<?php endif; ?>
								</a>
							<?php endif; ?>
						</div>
					</nav>
				<?php endif; ?>
			</article>

			<!-- Sticky Frameless Editorial Sidebar (Auto TOC + Share + World Links) -->
			<aside class="st-rail" aria-label="Article Navigation and Tools">
				<div id="st-toc-block" class="st-rail-block" style="display:none;">
					<h2 class="st-rail-title">In This Chronicle</h2>
					<ul id="st-toc-list" class="st-toc-list"></ul>
				</div>

				<div class="st-rail-block">
					<h2 class="st-rail-title">Share Chronicle</h2>
					<div class="st-share-row">
						<button type="button" id="st-copy-link" class="st-share-btn" title="Copy article link">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
							<span id="st-copy-lbl">Copy</span>
						</button>
						<a href="<?php echo esc_url( 'https://twitter.com/intent/tweet?text=' . rawurlencode( $raw_title ) . '&url=' . rawurlencode( $permalink ) ); ?>" target="_blank" rel="noopener noreferrer" class="st-share-btn" aria-label="Share on X">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 4l11.733 16h4.267l-11.733-16z"/><path d="M4 20l6.768-6.768m2.46-2.46L20 4"/></svg>
						</a>
						<a href="<?php echo esc_url( 'https://api.whatsapp.com/send?text=' . rawurlencode( $raw_title . ' ' . $permalink ) ); ?>" target="_blank" rel="noopener noreferrer" class="st-share-btn" aria-label="Share on WhatsApp">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
						</a>
						<a href="<?php echo esc_url( 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode( $permalink ) ); ?>" target="_blank" rel="noopener noreferrer" class="st-share-btn" aria-label="Share on LinkedIn">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/></svg>
						</a>
					</div>
				</div>

				<div class="st-rail-block">
					<h2 class="st-rail-title">Explore Bharatavarsha</h2>
					<p class="st-rail-cta-text">
						Step from this chronicle into our interactive terrain atlas, 18-generation lineage mind map, or live strategy campaigns.
					</p>
					<div style="display:flex;flex-direction:column;gap:8px;align-items:flex-start;">
						<a href="<?php echo esc_url( $map_deep_url ); ?>" class="st-ctx-link">Open Interactive Map &rarr;</a>
						<a href="<?php echo esc_url( $tree_url ); ?>" class="st-ctx-link">Vamshavali Family Tree &rarr;</a>
						<a href="<?php echo esc_url( $game_page ); ?>" class="st-ctx-link">Kingdoms of Jambudvipa &rarr;</a>
					</div>
				</div>
			</aside>
		</div>

		<!-- 6. RELATED CHRONICLES GALLERY -->
		<?php if ( ! empty( $related_stories ) ) : ?>
			<section class="st-related-band" aria-label="Continue Exploring">
				<div class="st-related-inner">
					<div class="st-section-head">
						<h2 class="st-section-title">Continue Exploring the Chronicles</h2>
						<a href="<?php echo esc_url( $home_url ); ?>" class="st-ctx-link">View All <?php echo intval( $total_count ); ?> Chronicles &rarr;</a>
					</div>

					<div class="st-related-grid">
						<?php foreach ( $related_stories as $rel ) : ?>
							<a href="<?php echo esc_url( $rel['permalink'] ); ?>" class="st-rel-card">
								<div class="st-rel-img-wrap">
									<?php if ( ! empty( $rel['thumbnail'] ) ) : ?>
										<img
											src="<?php echo esc_url( $rel['thumbnail'] ); ?>"
											width="480"
											height="300"
											alt="<?php echo esc_attr( $rel['title'] ); ?>"
											loading="lazy"
											decoding="async"
										>
									<?php endif; ?>
									<span class="st-rel-seq">#<?php echo intval( $rel['action_seq'] ); ?></span>
								</div>
								<div class="st-rel-kicker"><?php echo esc_html( $rel['parva'] ); ?></div>
								<h3 class="st-rel-title"><?php echo esc_html( $rel['title'] ); ?></h3>
								<p class="st-rel-loc"><?php echo esc_html( $rel['ancient_location'] ); ?></p>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<!-- 7. FRAMELESS READER DISCUSSION (COMMENTS) -->
		<?php if ( comments_open( $post_id ) || ! empty( $comments ) ) : ?>
			<section id="comments" class="st-comments-band" aria-label="Reader Reflections">
				<div class="st-comments-inner">
					<div class="st-section-head">
						<h2 class="st-section-title">
							Reader Reflections<?php echo ! empty( $comments ) ? ' (' . count( $comments ) . ')' : ''; ?>
						</h2>
					</div>

					<?php if ( ! empty( $comments ) ) : ?>
						<ol class="st-comment-list">
							<?php foreach ( $comments as $c ) : ?>
								<li id="comment-<?php echo intval( $c->comment_ID ); ?>" class="st-comment-item">
									<div class="st-comment-head">
										<span class="st-comment-author"><?php echo esc_html( $c->comment_author ); ?></span>
										<span class="st-comment-date"><?php echo esc_html( get_comment_date( 'M j, Y', $c ) ); ?></span>
									</div>
									<div class="st-comment-body">
										<?php echo wp_kses_post( wpautop( $c->comment_content ) ); ?>
									</div>
								</li>
							<?php endforeach; ?>
						</ol>
					<?php endif; ?>

					<?php if ( comments_open( $post_id ) ) : ?>
						<form action="<?php echo esc_url( site_url( '/wp-comments-post.php' ) ); ?>" method="post">
							<div class="st-field">
								<label for="st-comment">Leave a Reflection</label>
								<textarea id="st-comment" name="comment" class="st-textarea" required placeholder="Share your thoughts or questions on this chronicle..."></textarea>
							</div>
							<?php if ( ! is_user_logged_in() ) : ?>
								<div class="st-form-grid">
									<div class="st-field">
										<label for="st-author">Name *</label>
										<input type="text" id="st-author" name="author" class="st-input" required placeholder="Your name">
									</div>
									<div class="st-field">
										<label for="st-email">Email * (not published)</label>
										<input type="email" id="st-email" name="email" class="st-input" required placeholder="you@example.com">
									</div>
								</div>
							<?php endif; ?>
							<input type="hidden" name="comment_post_ID" value="<?php echo intval( $post_id ); ?>">
							<input type="hidden" name="comment_parent" value="0">
							<button type="submit" class="st-submit-btn">Post Reflection &rarr;</button>
						</form>
					<?php endif; ?>
				</div>
			</section>
		<?php endif; ?>
	</main>

	<!-- 8. UNIFIED BLACK FOOTER -->
	<footer class="bp-footer" role="contentinfo">
		<div class="bp-footer-inner">
			<div style="display:flex;align-items:center;gap:12px;">
				<img
					src="<?php echo esc_url( $logo_url ); ?>"
					width="64"
					height="44"
					alt="Ancient Indian Stories Logo"
					class="bp-footer-logo-img"
					loading="lazy"
					decoding="async"
				>
				<div>
					<strong>Ancient Indian Stories</strong> &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> &middot; The Bharatavarsha Legendarium Project
				</div>
			</div>
			<div style="display:flex;gap:16px;flex-wrap:wrap;">
				<a href="<?php echo esc_url( $tree_url ); ?>">Family Tree</a>
				<a href="<?php echo esc_url( $atlas_url ); ?>">Map &amp; Timeline</a>
				<a href="<?php echo esc_url( $stats_url ); ?>">Statistics</a>
				<a href="<?php echo esc_url( $game_page ); ?>">Kingdoms of Jambudvipa (Game)</a>
				<a href="<?php echo esc_url( $about_url ); ?>">About</a>
				<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a>
				<a href="<?php echo esc_url( home_url( '/terms-of-service/' ) ); ?>">Terms of Service</a>
				<a href="<?php echo esc_url( home_url( '/sitemap_index.xml' ) ); ?>">Sitemap</a>
			</div>
		</div>
	</footer>

	<script>
	(function() {
		'use strict';

		// 1. Mobile Hamburger Menu
		var menuToggleBtn = document.getElementById('bp-menu-toggle');
		var mobileNavEl = document.getElementById('bp-mobile-nav');
		if (menuToggleBtn && mobileNavEl) {
			var closeMenu = function() {
				menuToggleBtn.classList.remove('is-open');
				menuToggleBtn.setAttribute('aria-expanded', 'false');
				mobileNavEl.classList.remove('is-open');
			};
			menuToggleBtn.addEventListener('click', function(ev) {
				ev.stopPropagation();
				var open = !mobileNavEl.classList.contains('is-open');
				menuToggleBtn.classList.toggle('is-open', open);
				menuToggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
				mobileNavEl.classList.toggle('is-open', open);
			});
			mobileNavEl.querySelectorAll('a').forEach(function(a) { a.addEventListener('click', closeMenu); });
			document.addEventListener('click', function(ev) {
				if (mobileNavEl.classList.contains('is-open') && !mobileNavEl.contains(ev.target) && !menuToggleBtn.contains(ev.target)) closeMenu();
			});
			document.addEventListener('keydown', function(ev) { if (ev.key === 'Escape') closeMenu(); });
		}

		// 2. Reading Progress Hairline
		var progressEl = document.getElementById('st-progress');
		var proseEl = document.getElementById('st-prose');
		function updateProgress() {
			if (!progressEl || !proseEl) return;
			var rect = proseEl.getBoundingClientRect();
			var total = Math.max(1, proseEl.offsetHeight - window.innerHeight * 0.65);
			var passed = Math.max(0, -rect.top);
			var pct = Math.min(100, (passed / total) * 100);
			progressEl.style.width = pct.toFixed(1) + '%';
		}
		window.addEventListener('scroll', updateProgress, { passive: true });
		updateProgress();

		// 2b. Apply editorial drop-cap safely to first real prose paragraph
		if (proseEl) {
			var paras = proseEl.querySelectorAll(':scope > p');
			for (var pIdx = 0; pIdx < paras.length; pIdx++) {
				var pEl = paras[pIdx];
				if (!pEl.querySelector('img, iframe') && (pEl.textContent || '').trim().length > 100) {
					pEl.classList.add('st-dropcap');
					break;
				}
			}
		}

		// 3. Auto-Generated Live Scrollspy Table of Contents
		var tocBlock = document.getElementById('st-toc-block');
		var tocList = document.getElementById('st-toc-list');
		if (proseEl && tocBlock && tocList) {
			var headings = Array.prototype.slice.call(proseEl.querySelectorAll('h2, h3')).filter(function(h) {
				var t = (h.textContent || '').trim().toLowerCase();
				return t.length > 0 && t !== 'table of contents';
			});
			if (headings.length >= 2) {
				var tocLinks = [];
				headings.forEach(function(h, i) {
					if (!h.id) {
						h.id = 'sec-' + i + '-' + (h.textContent || '').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '').slice(0, 36);
					}
					var li = document.createElement('li');
					var a = document.createElement('a');
					a.href = '#' + h.id;
					a.textContent = (h.textContent || '').trim();
					a.className = 'st-toc-link' + (h.tagName === 'H3' ? ' st-toc-link--sub' : '');
					li.appendChild(a);
					tocList.appendChild(li);
					tocLinks.push({ id: h.id, el: h, link: a });
				});
				tocBlock.style.display = '';

				var updateActiveHeading = function() {
					var activeIdx = 0;
					for (var j = 0; j < tocLinks.length; j++) {
						if (tocLinks[j].el.getBoundingClientRect().top <= 125) {
							activeIdx = j;
						}
					}
					tocLinks.forEach(function(item, idx) {
						item.link.classList.toggle('is-active', idx === activeIdx);
					});
				};
				window.addEventListener('scroll', updateActiveHeading, { passive: true });
				updateActiveHeading();
			}
		}

		// 4. Copy Link Button
		var copyBtn = document.getElementById('st-copy-link');
		var copyLbl = document.getElementById('st-copy-lbl');
		if (copyBtn) {
			copyBtn.addEventListener('click', function() {
				var url = window.location.href;
				if (navigator.clipboard && navigator.clipboard.writeText) {
					navigator.clipboard.writeText(url).then(function() {
						if (copyLbl) copyLbl.textContent = 'Copied!';
						setTimeout(function() { if (copyLbl) copyLbl.textContent = 'Copy'; }, 2000);
					}).catch(function() {});
				}
			});
		}
	})();
	</script>
</body>
</html>
