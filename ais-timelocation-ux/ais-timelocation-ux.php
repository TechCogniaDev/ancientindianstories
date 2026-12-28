<?php
/**
 * Plugin Name: Ancient Indian Stories — Timelocation Atlas & UX Suite
 * Plugin URI:  https://ancientindianstories.com/
 * Description: Upgrades the user experience of ancientindianstories.com with an interactive Bharatavarsha Geospatial Story Map, a dual-mode Narrative Action & Textual Sequence Timeline, in-article Timelocation Passports, sequential story navigation, and Meta Box custom fields.
 * Version:     1.0.0
 * Author:      Ancient Indian Stories
 * License:     GPL-2.0+
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AIS_TIMELOCATION_VERSION', '3.5.1' );
define( 'AIS_GOOGLE_FONTS_URL', 'https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap' );
define( 'AIS_TIMELOCATION_DIR', plugin_dir_path( __FILE__ ) );
define( 'AIS_TIMELOCATION_URL', plugin_dir_url( __FILE__ ) );
define( 'AIS_EXPLORER_PAGE_SLUG', 'explore-ancient-indian-stories-by-sequence-of-action-sacred-geography' );
define( 'AIS_EXPLORER_PAGE_TITLE', 'Explore Ancient Indian Stories by Sequence of Action & Sacred Geography' );
define( 'AIS_FAMILY_TREE_PAGE_SLUG', 'family-tree' );
define( 'AIS_FAMILY_TREE_PAGE_TITLE', 'Family Tree (Vamshavali) of Bharatavarsha' );
define( 'AIS_STATISTICS_PAGE_SLUG', 'statistics' );
define( 'AIS_STATISTICS_PAGE_TITLE', 'Statistics of the Bharatavarsha Chronicles' );
define( 'AIS_KOJD_GAME_PAGE_SLUG', 'kingdoms-of-jambudvipa' );
define( 'AIS_KOJD_GAME_PAGE_TITLE', 'Kingdoms of Jambudvipa — Free Browser Grand Strategy MMO' );
define( 'AIS_KOJD_GAME_URL', 'https://kojd.ancientindianstories.com/' );
define( 'AIS_ABOUT_PAGE_SLUG', 'about' );
define( 'AIS_ABOUT_PAGE_TITLE', 'About Ancient Indian Stories' );
define( 'AIS_ORIGINAL_LOGO_REMOTE_URL', 'https://i0.wp.com/ancientindianstories.com/wp-content/uploads/2022/11/cropped-20221119_145455_0000-1.jpg?fit=500%2C345&ssl=1' );
define( 'AIS_ORIGINAL_LOGO_LOCAL_PATH', '/wp-content/uploads/2022/11/cropped-20221119_145455_0000-1.jpg' );

require_once AIS_TIMELOCATION_DIR . 'includes/story-seed-data.php';
require_once AIS_TIMELOCATION_DIR . 'includes/bharatavarsha-map-paths.php';
require_once AIS_TIMELOCATION_DIR . 'includes/seo-engine.php';
require_once AIS_TIMELOCATION_DIR . 'includes/razorpay-donations.php';

/**
 * 0. PREVENT BROKEN JETPACK BOOST CSS CONCATENATION, DISABLE WP EMOJI & EMBEDS, HIDE FRONTEND ADMIN BAR & PURGE STALE PRE-WP CACHE
 */
add_filter( 'show_admin_bar', '__return_false', 999 );
add_filter( 'jetpack_boost_should_concat_css', '__return_false', 99 );
add_filter( 'jetpack_boost_should_concat_js', '__return_false', 99 );
add_filter( 'css_do_concat', '__return_false', 99 );
add_filter( 'js_do_concat', '__return_false', 99 );

add_action( 'init', function() {
	if ( ! is_admin() ) {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'wp_head', 'wp_oembed_add_host_js' );
		remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
		remove_action( 'wp_head', 'wp_generator' );
		remove_action( 'wp_head', 'wlwmanifest_link' );
		remove_action( 'wp_head', 'rsd_link' );
		remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );
	}
}, 1 );

function ais_recursive_delete_dir_contents( $dir ) {
	if ( ! is_dir( $dir ) ) {
		return;
	}
	$items = @scandir( $dir );
	if ( ! is_array( $items ) ) {
		return;
	}
	foreach ( $items as $item ) {
		if ( '.' === $item || '..' === $item ) {
			continue;
		}
		$path = $dir . DIRECTORY_SEPARATOR . $item;
		if ( is_dir( $path ) ) {
			ais_recursive_delete_dir_contents( $path );
			@rmdir( $path );
		} else {
			@unlink( $path );
		}
	}
}

function ais_repair_broken_cache_and_css( $force = false ) {
	$repaired_version = get_option( 'ais_timelocation_cache_repaired', '' );
	if ( ! $force && $repaired_version === AIS_TIMELOCATION_VERSION ) {
		return;
	}

	// Disable broken Jetpack Boost modules that rewrite CSS to 404 /_jb_static/ URLs
	update_option( 'jetpack_boost_status_minify-css', false );
	update_option( 'jetpack_boost_status_minify-js', false );
	update_option( 'jetpack_boost_status_critical-css', false );
	update_option( 'jetpack_boost_status_cloud-css', false );
	update_option( 'jetpack_boost_status_render-blocking-js', false );
	update_option( 'jetpack_boost_status_page-cache', false );

	// Purge stale Jetpack Boost HTML cache directory
	$boost_cache_dir = WP_CONTENT_DIR . '/boost-cache/cache';
	if ( is_dir( $boost_cache_dir ) ) {
		ais_recursive_delete_dir_contents( $boost_cache_dir );
	}

	update_option( 'ais_timelocation_cache_repaired', AIS_TIMELOCATION_VERSION );
}
add_action( 'init', 'ais_repair_broken_cache_and_css', 1 );

/**
 * 0B. DOWNLOAD & CACHE OFFICIAL SITE LOGO LOCALLY + RESOLVE ZERO-CLS LOGO URL
 */
function ais_ensure_official_logo_cached( $force = false ) {
	$local_upload_file = ABSPATH . ltrim( AIS_ORIGINAL_LOGO_LOCAL_PATH, '/' );
	if ( file_exists( $local_upload_file ) && filesize( $local_upload_file ) > 1000 ) {
		return home_url( AIS_ORIGINAL_LOGO_LOCAL_PATH );
	}

	$cached_logo_path = AIS_TIMELOCATION_DIR . 'assets/images/ais-official-logo.jpg';
	if ( ! $force && file_exists( $cached_logo_path ) && filesize( $cached_logo_path ) > 1000 ) {
		return AIS_TIMELOCATION_URL . 'assets/images/ais-official-logo.jpg';
	}

	if ( function_exists( 'wp_remote_get' ) ) {
		$response = wp_remote_get( AIS_ORIGINAL_LOGO_REMOTE_URL, array( 'timeout' => 8 ) );
		if ( ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response ) ) {
			$body = wp_remote_retrieve_body( $response );
			if ( ! empty( $body ) && strlen( $body ) > 1000 ) {
				$img_dir = AIS_TIMELOCATION_DIR . 'assets/images';
				if ( ! is_dir( $img_dir ) ) {
					@wp_mkdir_p( $img_dir );
				}
				@file_put_contents( $cached_logo_path, $body );
				if ( file_exists( $cached_logo_path ) ) {
					return AIS_TIMELOCATION_URL . 'assets/images/ais-official-logo.jpg';
				}
			}
		}
	}

	return AIS_ORIGINAL_LOGO_REMOTE_URL;
}
add_action( 'init', 'ais_ensure_official_logo_cached', 2 );

function ais_get_official_logo_url() {
	$local_upload_file = ABSPATH . ltrim( AIS_ORIGINAL_LOGO_LOCAL_PATH, '/' );
	if ( file_exists( $local_upload_file ) && filesize( $local_upload_file ) > 1000 ) {
		return home_url( AIS_ORIGINAL_LOGO_LOCAL_PATH );
	}
	$cached_logo_path = AIS_TIMELOCATION_DIR . 'assets/images/ais-official-logo.jpg';
	if ( file_exists( $cached_logo_path ) && filesize( $cached_logo_path ) > 1000 ) {
		return AIS_TIMELOCATION_URL . 'assets/images/ais-official-logo.jpg';
	}
	return home_url( AIS_ORIGINAL_LOGO_LOCAL_PATH );
}

/**
 * 1. SEED / SYNC CURATED TIMELOCATION METADATA FOR EXISTING 32 STORIES
 */
function ais_seed_curated_stories( $force = false ) {
	$seeded_version = get_option( 'ais_timelocation_seed_version', '' );
	if ( ! $force && $seeded_version === AIS_TIMELOCATION_VERSION ) {
		return;
	}

	$seed_data = ais_get_curated_story_seed_data();
	foreach ( $seed_data as $post_id => $meta ) {
		$post_obj = get_post( $post_id );
		if ( ! $post_obj ) {
			continue;
		}
		update_post_meta( $post_id, '_ais_action_seq', intval( $meta['action_seq'] ) );
		update_post_meta( $post_id, '_ais_narration_seq', intval( $meta['narration_seq'] ) );
		update_post_meta( $post_id, '_ais_epic', sanitize_text_field( $meta['epic'] ) );
		update_post_meta( $post_id, '_ais_parva', sanitize_text_field( $meta['parva'] ) );
		update_post_meta( $post_id, '_ais_era_slug', sanitize_text_field( $meta['era_slug'] ) );
		update_post_meta( $post_id, '_ais_era_label', sanitize_text_field( $meta['era_label'] ) );
		update_post_meta( $post_id, '_ais_ancient_location', sanitize_text_field( $meta['ancient_location'] ) );
		update_post_meta( $post_id, '_ais_modern_location', sanitize_text_field( $meta['modern_location'] ) );
		update_post_meta( $post_id, '_ais_lat', floatval( $meta['lat'] ) );
		update_post_meta( $post_id, '_ais_lng', floatval( $meta['lng'] ) );
		update_post_meta( $post_id, '_ais_location_type', sanitize_text_field( $meta['location_type'] ) );
		update_post_meta( $post_id, '_ais_waypoints', wp_json_encode( $meta['waypoints'] ) );
		update_post_meta( $post_id, '_ais_characters', sanitize_text_field( $meta['characters'] ) );
		update_post_meta( $post_id, '_ais_sequence_summary', wp_kses_post( $meta['sequence_summary'] ) );
	}

	update_option( 'ais_timelocation_seed_version', AIS_TIMELOCATION_VERSION );
}
add_action( 'init', 'ais_seed_curated_stories' );

/**
 * 1B. CREATE & RESOLVE DEDICATED PAGE: "Explore Ancient Indian Stories by Sequence of Action & Sacred Geography"
 */
function ais_ensure_explorer_page( $force = false ) {
	$saved_id = intval( get_option( 'ais_timelocation_explorer_page_id', 0 ) );
	if ( ! $force && $saved_id > 0 ) {
		$existing_post = get_post( $saved_id );
		if ( $existing_post && 'publish' === $existing_post->post_status && 'page' === $existing_post->post_type ) {
			return $saved_id;
		}
	}

	$by_path = get_page_by_path( AIS_EXPLORER_PAGE_SLUG, OBJECT, 'page' );
	if ( $by_path && 'publish' === $by_path->post_status ) {
		update_option( 'ais_timelocation_explorer_page_id', intval( $by_path->ID ) );
		return intval( $by_path->ID );
	}

	$page_id = wp_insert_post( array(
		'post_title'     => AIS_EXPLORER_PAGE_TITLE,
		'post_name'      => AIS_EXPLORER_PAGE_SLUG,
		'post_content'   => '[ais_timelocation_explorer view="split"]',
		'post_status'    => 'publish',
		'post_type'      => 'page',
		'comment_status' => 'closed',
		'ping_status'    => 'closed',
	) );

	if ( ! is_wp_error( $page_id ) && $page_id > 0 ) {
		update_option( 'ais_timelocation_explorer_page_id', intval( $page_id ) );
		// Purge Jetpack Boost cache if any
		$boost_cache_dir = WP_CONTENT_DIR . '/boost-cache/cache';
		if ( is_dir( $boost_cache_dir ) ) {
			ais_recursive_delete_dir_contents( $boost_cache_dir );
		}
		return intval( $page_id );
	}

	return 0;
}
add_action( 'init', 'ais_ensure_explorer_page', 5 );

function ais_get_explorer_page_url() {
	$page_id = intval( get_option( 'ais_timelocation_explorer_page_id', 0 ) );
	if ( $page_id > 0 ) {
		$url = get_permalink( $page_id );
		if ( $url ) {
			return $url;
		}
	}
	return home_url( '/' . AIS_EXPLORER_PAGE_SLUG . '/' );
}

function ais_is_explorer_page() {
	if ( ! is_page() ) {
		return false;
	}
	$page_id = intval( get_option( 'ais_timelocation_explorer_page_id', 0 ) );
	if ( $page_id > 0 && is_page( $page_id ) ) {
		return true;
	}
	return is_page( AIS_EXPLORER_PAGE_SLUG ) || is_page( AIS_EXPLORER_PAGE_TITLE );
}

/**
 * 1C. AUTO-CREATE & ROUTE DEDICATED KINGDOMS OF JAMBUDVIPA (KOJD) GAME MARKETING PAGE
 */
function ais_ensure_kojd_game_page( $force = false ) {
	$saved_id = intval( get_option( 'ais_kojd_game_page_id', 0 ) );
	if ( ! $force && $saved_id > 0 ) {
		$existing_post = get_post( $saved_id );
		if ( $existing_post && 'publish' === $existing_post->post_status && 'page' === $existing_post->post_type ) {
			return $saved_id;
		}
	}

	$by_path = get_page_by_path( AIS_KOJD_GAME_PAGE_SLUG, OBJECT, 'page' );
	if ( $by_path && 'publish' === $by_path->post_status ) {
		update_option( 'ais_kojd_game_page_id', intval( $by_path->ID ) );
		return intval( $by_path->ID );
	}

	$page_id = wp_insert_post( array(
		'post_title'     => AIS_KOJD_GAME_PAGE_TITLE,
		'post_name'      => AIS_KOJD_GAME_PAGE_SLUG,
		'post_content'   => 'Kingdoms of Jambudvipa — Free Browser Historical Grand Strategy MMO (https://kojd.ancientindianstories.com/).',
		'post_status'    => 'publish',
		'post_type'      => 'page',
		'comment_status' => 'closed',
		'ping_status'    => 'closed',
	) );

	if ( ! is_wp_error( $page_id ) && $page_id > 0 ) {
		update_option( 'ais_kojd_game_page_id', intval( $page_id ) );
		flush_rewrite_rules( false );
		return intval( $page_id );
	}

	return 0;
}
add_action( 'init', 'ais_ensure_kojd_game_page', 5 );

function ais_get_kojd_game_page_url() {
	$page_id = intval( get_option( 'ais_kojd_game_page_id', 0 ) );
	if ( $page_id > 0 ) {
		$url = get_permalink( $page_id );
		if ( $url ) {
			return $url;
		}
	}
	return home_url( '/' . AIS_KOJD_GAME_PAGE_SLUG . '/' );
}

function ais_is_kojd_game_page() {
	if ( is_admin() || wp_doing_ajax() || wp_is_json_request() || ! is_page() ) {
		return false;
	}
	$page_id = intval( get_option( 'ais_kojd_game_page_id', 0 ) );
	if ( $page_id > 0 && is_page( $page_id ) ) {
		return true;
	}
	return is_page( AIS_KOJD_GAME_PAGE_SLUG ) || is_page( AIS_KOJD_GAME_PAGE_TITLE );
}

/**
 * 1D. AUTO-CREATE & ROUTE DEDICATED ABOUT PAGE (/about/) — RESOLVES 404
 */
function ais_ensure_about_page( $force = false ) {
	$saved_id = intval( get_option( 'ais_about_page_id', 0 ) );
	if ( ! $force && $saved_id > 0 ) {
		$existing_post = get_post( $saved_id );
		if ( $existing_post && 'publish' === $existing_post->post_status && 'page' === $existing_post->post_type ) {
			return $saved_id;
		}
	}

	$by_path = get_page_by_path( AIS_ABOUT_PAGE_SLUG, OBJECT, 'page' );
	if ( $by_path ) {
		if ( 'publish' !== $by_path->post_status ) {
			wp_update_post( array(
				'ID'          => intval( $by_path->ID ),
				'post_status' => 'publish',
			) );
		}
		update_option( 'ais_about_page_id', intval( $by_path->ID ) );
		return intval( $by_path->ID );
	}

	$page_id = wp_insert_post( array(
		'post_title'     => AIS_ABOUT_PAGE_TITLE,
		'post_name'      => AIS_ABOUT_PAGE_SLUG,
		'post_content'   => 'About the Ancient Indian Stories initiative, roadmap, patronage options, and contributor nominations.',
		'post_status'    => 'publish',
		'post_type'      => 'page',
		'comment_status' => 'closed',
		'ping_status'    => 'closed',
	) );

	if ( ! is_wp_error( $page_id ) && $page_id > 0 ) {
		update_option( 'ais_about_page_id', intval( $page_id ) );
		flush_rewrite_rules( false );
		return intval( $page_id );
	}

	return 0;
}
add_action( 'init', 'ais_ensure_about_page', 5 );

function ais_get_about_page_url() {
	$page_id = intval( get_option( 'ais_about_page_id', 0 ) );
	if ( $page_id > 0 ) {
		$url = get_permalink( $page_id );
		if ( $url ) {
			return $url;
		}
	}
	return home_url( '/' . AIS_ABOUT_PAGE_SLUG . '/' );
}

function ais_is_about_page() {
	if ( is_admin() || wp_doing_ajax() || wp_is_json_request() ) {
		return false;
	}
	if ( is_page() ) {
		$page_id = intval( get_option( 'ais_about_page_id', 0 ) );
		if ( $page_id > 0 && is_page( $page_id ) ) {
			return true;
		}
		if ( is_page( AIS_ABOUT_PAGE_SLUG ) || is_page( AIS_ABOUT_PAGE_TITLE ) ) {
			return true;
		}
	}
	// Fallback match if /about/ is hit before rewrite flush completes
	$req_path = isset( $_SERVER['REQUEST_URI'] ) ? trim( (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ), '/' ) : '';
	return ( AIS_ABOUT_PAGE_SLUG === strtolower( $req_path ) );
}

/**
 * 1E. AUTO-CREATE & ROUTE DEDICATED SEO URLs FOR FAMILY TREE (/family-tree/) AND STATISTICS (/statistics/)
 */
function ais_ensure_named_page( $option_key, $slug, $title, $content, $force = false ) {
	$saved_id = intval( get_option( $option_key, 0 ) );
	if ( ! $force && $saved_id > 0 ) {
		$existing = get_post( $saved_id );
		if ( $existing && 'publish' === $existing->post_status && 'page' === $existing->post_type ) {
			return $saved_id;
		}
	}

	$by_path = get_page_by_path( $slug, OBJECT, 'page' );
	if ( $by_path ) {
		if ( 'publish' !== $by_path->post_status ) {
			wp_update_post( array( 'ID' => intval( $by_path->ID ), 'post_status' => 'publish' ) );
		}
		update_option( $option_key, intval( $by_path->ID ) );
		return intval( $by_path->ID );
	}

	$page_id = wp_insert_post( array(
		'post_title'     => $title,
		'post_name'      => $slug,
		'post_content'   => $content,
		'post_status'    => 'publish',
		'post_type'      => 'page',
		'comment_status' => 'closed',
		'ping_status'    => 'closed',
	) );

	if ( ! is_wp_error( $page_id ) && $page_id > 0 ) {
		update_option( $option_key, intval( $page_id ) );
		flush_rewrite_rules( false );
		return intval( $page_id );
	}
	return 0;
}

function ais_ensure_section_pages( $force = false ) {
	ais_ensure_named_page(
		'ais_family_tree_page_id',
		AIS_FAMILY_TREE_PAGE_SLUG,
		AIS_FAMILY_TREE_PAGE_TITLE,
		'Interactive Vamshavali Mind Map tracing the Cosmic, Bhargava, Lunar, Bharata, and Kuru dynasties of Bharatavarsha.',
		$force
	);
	ais_ensure_named_page(
		'ais_statistics_page_id',
		AIS_STATISTICS_PAGE_SLUG,
		AIS_STATISTICS_PAGE_TITLE,
		'Quantitative corpus analytics across Cosmic Eras, Mahabharata Sub-Parvas, Sacred Geography realms, and key hubs of Bharatavarsha.',
		$force
	);
}
add_action( 'init', 'ais_ensure_section_pages', 5 );

function ais_get_family_tree_page_url() {
	$page_id = intval( get_option( 'ais_family_tree_page_id', 0 ) );
	if ( $page_id > 0 ) {
		$url = get_permalink( $page_id );
		if ( $url ) {
			return $url;
		}
	}
	return home_url( '/' . AIS_FAMILY_TREE_PAGE_SLUG . '/' );
}

function ais_get_statistics_page_url() {
	$page_id = intval( get_option( 'ais_statistics_page_id', 0 ) );
	if ( $page_id > 0 ) {
		$url = get_permalink( $page_id );
		if ( $url ) {
			return $url;
		}
	}
	return home_url( '/' . AIS_STATISTICS_PAGE_SLUG . '/' );
}

function ais_request_path_slug() {
	return isset( $_SERVER['REQUEST_URI'] ) ? strtolower( trim( (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ), '/' ) ) : '';
}

function ais_is_family_tree_page() {
	if ( is_admin() || wp_doing_ajax() || wp_is_json_request() ) {
		return false;
	}
	if ( is_page() ) {
		$page_id = intval( get_option( 'ais_family_tree_page_id', 0 ) );
		if ( ( $page_id > 0 && is_page( $page_id ) ) || is_page( AIS_FAMILY_TREE_PAGE_SLUG ) ) {
			return true;
		}
	}
	return ( AIS_FAMILY_TREE_PAGE_SLUG === ais_request_path_slug() );
}

function ais_is_statistics_page() {
	if ( is_admin() || wp_doing_ajax() || wp_is_json_request() ) {
		return false;
	}
	if ( is_page() ) {
		$page_id = intval( get_option( 'ais_statistics_page_id', 0 ) );
		if ( ( $page_id > 0 && is_page( $page_id ) ) || is_page( AIS_STATISTICS_PAGE_SLUG ) ) {
			return true;
		}
	}
	return ( AIS_STATISTICS_PAGE_SLUG === ais_request_path_slug() );
}

/**
 * Determine whether the current request should render the LOTRProject-style Bharatavarsha Portal Template
 */
function ais_is_lotr_portal_view() {
	if ( is_admin() || wp_doing_ajax() || wp_is_json_request() ) {
		return false;
	}
	return is_home() || is_front_page() || ais_is_explorer_page() || ais_is_family_tree_page() || ais_is_statistics_page();
}

add_filter( 'template_include', function( $template ) {
	if ( ais_is_about_page() ) {
		status_header( 200 );
		global $wp_query;
		if ( isset( $wp_query ) ) {
			$wp_query->is_404 = false;
		}
		$about_template = AIS_TIMELOCATION_DIR . 'includes/template-about.php';
		if ( file_exists( $about_template ) ) {
			return $about_template;
		}
	}
	if ( ais_is_kojd_game_page() ) {
		status_header( 200 );
		global $wp_query;
		if ( isset( $wp_query ) ) {
			$wp_query->is_404 = false;
		}
		$game_template = AIS_TIMELOCATION_DIR . 'includes/template-kojd-game.php';
		if ( file_exists( $game_template ) ) {
			return $game_template;
		}
	}
	if ( ais_is_lotr_portal_view() ) {
		status_header( 200 );
		global $wp_query;
		if ( isset( $wp_query ) ) {
			$wp_query->is_404 = false;
		}
		$portal_template = AIS_TIMELOCATION_DIR . 'includes/template-lotr-portal.php';
		if ( file_exists( $portal_template ) ) {
			return $portal_template;
		}
	}
	if ( is_singular( 'post' ) ) {
		$single_template = AIS_TIMELOCATION_DIR . 'includes/template-single-story.php';
		if ( file_exists( $single_template ) ) {
			return $single_template;
		}
	}
	return $template;
}, 99 );

register_activation_hook( __FILE__, function() {
	ais_repair_broken_cache_and_css( true );
	ais_seed_curated_stories( true );
	ais_ensure_explorer_page( true );
	ais_ensure_kojd_game_page( true );
	ais_ensure_about_page( true );
	ais_ensure_section_pages( true );
} );

/**
 * 2. REGISTER META BOX FIELDS FOR EASY EDITING IN WP ADMIN
 */
function ais_register_timelocation_meta_boxes( $meta_boxes ) {
	$meta_boxes[] = array(
		'id'         => 'ais-story-timelocation',
		'title'      => '🗺️ Story Timelocation & Narrative Sequence (Bharatavarsha Atlas)',
		'post_types' => array( 'post' ),
		'context'    => 'normal',
		'priority'   => 'high',
		'fields'     => array(
			array(
				'id'   => '_ais_action_seq',
				'name' => 'Chronological Action Sequence #',
				'type' => 'number',
				'step' => 'any',
				'desc' => 'Order in which the event actually occurred in the timeline of action (e.g., 1 = Creation, 11 = Yayati, 15 = Shakuntala & Bharata, 23 = Parikshit, 30 = Janamejaya Snake Sacrifice, 32 = Naimisharanya Narration).',
			),
			array(
				'id'   => '_ais_narration_seq',
				'name' => 'Textual / Frame Narration Sequence #',
				'type' => 'number',
				'step' => 'any',
				'desc' => 'Order in which the story is narrated in the sacred text (e.g., 1 = Sauti arriving at Naimisharanya in Adi Parva).',
			),
			array(
				'id'      => '_ais_epic',
				'name'    => 'Sacred Text / Epic',
				'type'    => 'select',
				'std'     => 'Mahabharata',
				'options' => array(
					'Mahabharata' => 'Mahabharata',
					'Ramayana'    => 'Ramayana',
					'Vedas'       => 'Vedas & Upanishads',
					'Puranas'     => 'Puranas',
				),
			),
			array(
				'id'   => '_ais_parva',
				'name' => 'Parva / Kanda / Section',
				'type' => 'text',
				'desc' => 'Example: Adi Parva · Sambhava Parva',
			),
			array(
				'id'      => '_ais_era_slug',
				'name'    => 'Narrative Era / Period',
				'type'    => 'select',
				'std'     => 'era-2-lunar-ancestors',
				'options' => array(
					'era-1-cosmic-dawn'         => 'Era I: Cosmic Dawn & Deva-Asura Wars',
					'era-2-lunar-ancestors'     => 'Era II: Rajarshis & The Lunar Ancestors',
					'era-3-rise-of-kurus'       => 'Era III: Rise of the Kurus & The Great Epic',
					'era-4-sarpa-satra'         => 'Era IV: Kuru Aftermath & The Snake Sacrifice',
					'era-5-naimisharanya-frame' => 'Era V: The Frame Narration at Naimisharanya',
				),
			),
			array(
				'id'   => '_ais_ancient_location',
				'name' => 'Ancient Geolocation Name (Bharatavarsha)',
				'type' => 'text',
				'desc' => 'Example: Pratishthana, Kanva Ashrama on the Malini River, Hastinapura, Samanta Panchaka, Takshashila, Naimisharanya',
			),
			array(
				'id'   => '_ais_modern_location',
				'name' => 'Modern Geolocation Equivalent',
				'type' => 'text',
				'desc' => 'Example: Jhusi, Prayagraj (Allahabad), Uttar Pradesh',
			),
			array(
				'id'   => '_ais_lat',
				'name' => 'Latitude (Decimal Degrees)',
				'type' => 'text',
				'desc' => 'Example: 25.4358',
			),
			array(
				'id'   => '_ais_lng',
				'name' => 'Longitude (Decimal Degrees)',
				'type' => 'text',
				'desc' => 'Example: 81.9110',
			),
			array(
				'id'      => '_ais_location_type',
				'name'    => 'Location Realm Type',
				'type'    => 'select',
				'std'     => 'terrestrial',
				'options' => array(
					'terrestrial' => 'Earthly Site in Bharatavarsha (Kingdom, Forest, River, Ashrama)',
					'celestial'   => 'Cosmic / Celestial / Nagaloka Realm (with Sacred Tirtha Anchor)',
				),
			),
			array(
				'id'   => '_ais_characters',
				'name' => 'Key Characters & Lineage Figures',
				'type' => 'text',
				'desc' => 'Comma-separated list of key figures in this story.',
			),
			array(
				'id'   => '_ais_sequence_summary',
				'name' => 'Sequence Cause & Effect Summary',
				'type' => 'textarea',
				'rows' => 3,
				'desc' => '1–2 sentences explaining how this story links the previous event to the next event in the sequence.',
			),
			array(
				'id'   => '_ais_waypoints',
				'name' => 'Multi-Stop Journey Waypoints (Optional JSON)',
				'type' => 'textarea',
				'rows' => 2,
				'desc' => 'Optional JSON array: [{"lat":25.43,"lng":81.91,"label":"Pratishthana"},{"lat":29.15,"lng":78.00,"label":"Hastinapura"}]',
			),
		),
	);
	return $meta_boxes;
}
add_filter( 'rwmb_meta_boxes', 'ais_register_timelocation_meta_boxes', 20 );

/**
 * Sync Era Label automatically when saving a post in WP Admin
 */
add_action( 'save_post_post', function( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	$era_map = array(
		'era-1-cosmic-dawn'         => 'Era I: Cosmic Dawn & Deva-Asura Wars',
		'era-2-lunar-ancestors'     => 'Era II: Rajarshis & The Lunar Ancestors',
		'era-3-rise-of-kurus'       => 'Era III: Rise of the Kurus & The Great Epic',
		'era-4-sarpa-satra'         => 'Era IV: Kuru Aftermath & The Snake Sacrifice',
		'era-5-naimisharanya-frame' => 'Era V: The Frame Narration at Naimisharanya',
	);
	$slug = get_post_meta( $post_id, '_ais_era_slug', true );
	if ( $slug && isset( $era_map[ $slug ] ) ) {
		update_post_meta( $post_id, '_ais_era_label', $era_map[ $slug ] );
	}
	delete_transient( 'ais_stories_payload_' . AIS_TIMELOCATION_VERSION );
}, 20 );

/**
 * 3. ADMIN COLUMNS IN WP ADMIN -> POSTS FOR AT-A-GLANCE SEQUENCING
 */
add_filter( 'manage_post_posts_columns', function( $columns ) {
	$new = array();
	foreach ( $columns as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'title' === $key ) {
			$new['ais_seq']      = '⚡ Action / 📜 Text Seq';
			$new['ais_location'] = '📍 Ancient Location';
			$new['ais_era']      = '🏛️ Era & Parva';
		}
	}
	return $new;
} );

add_action( 'manage_post_posts_custom_column', function( $column, $post_id ) {
	if ( 'ais_seq' === $column ) {
		$act = get_post_meta( $post_id, '_ais_action_seq', true );
		$nar = get_post_meta( $post_id, '_ais_narration_seq', true );
		if ( $act || $nar ) {
			echo '<strong>Action #' . esc_html( $act ) . '</strong><br><span style="color:#666;font-size:12px;">Narration #' . esc_html( $nar ) . '</span>';
		} else {
			echo '<span style="color:#999;">—</span>';
		}
	} elseif ( 'ais_location' === $column ) {
		$anc = get_post_meta( $post_id, '_ais_ancient_location', true );
		$mod = get_post_meta( $post_id, '_ais_modern_location', true );
		if ( $anc ) {
			echo '<strong>' . esc_html( $anc ) . '</strong><br><span style="color:#666;font-size:12px;">' . esc_html( $mod ) . '</span>';
		} else {
			echo '<span style="color:#999;">—</span>';
		}
	} elseif ( 'ais_era' === $column ) {
		$era   = get_post_meta( $post_id, '_ais_era_label', true );
		$parva = get_post_meta( $post_id, '_ais_parva', true );
		if ( $era || $parva ) {
			echo '<span>' . esc_html( $era ) . '</span><br><small style="color:#666;">' . esc_html( $parva ) . '</small>';
		} else {
			echo '<span style="color:#999;">—</span>';
		}
	}
}, 10, 2 );

/**
 * 4. COLLECT ALL SEQUENCED STORIES FOR FRONTEND MAP & TIMELINE (CACHED VIA TRANSIENT FOR FAST TTFB/FCP/LCP)
 */
function ais_get_all_timelocation_stories() {
	static $memoized = null;
	if ( null !== $memoized ) {
		return $memoized;
	}

	$cache_key = 'ais_stories_payload_' . AIS_TIMELOCATION_VERSION;
	$cached    = get_transient( $cache_key );
	if ( is_array( $cached ) && ! empty( $cached ) ) {
		$memoized = $cached;
		return $cached;
	}

	$seed_fallback = ais_get_curated_story_seed_data();

	$query = new WP_Query( array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 200,
		'no_found_rows'  => true,
	) );

	$stories = array();
	foreach ( $query->posts as $p ) {
		$pid = $p->ID;
		$fb  = isset( $seed_fallback[ $pid ] ) ? $seed_fallback[ $pid ] : null;

		$action_seq = get_post_meta( $pid, '_ais_action_seq', true );
		if ( '' === $action_seq && $fb ) {
			$action_seq = $fb['action_seq'];
		}
		if ( '' === $action_seq ) {
			continue;
		}

		$narration_seq    = get_post_meta( $pid, '_ais_narration_seq', true );
		$epic             = get_post_meta( $pid, '_ais_epic', true );
		$parva            = get_post_meta( $pid, '_ais_parva', true );
		$era_slug         = get_post_meta( $pid, '_ais_era_slug', true );
		$era_label        = get_post_meta( $pid, '_ais_era_label', true );
		$ancient_location = get_post_meta( $pid, '_ais_ancient_location', true );
		$modern_location  = get_post_meta( $pid, '_ais_modern_location', true );
		$lat              = get_post_meta( $pid, '_ais_lat', true );
		$lng              = get_post_meta( $pid, '_ais_lng', true );
		$location_type    = get_post_meta( $pid, '_ais_location_type', true );
		$waypoints_raw    = get_post_meta( $pid, '_ais_waypoints', true );
		$characters       = get_post_meta( $pid, '_ais_characters', true );
		$sequence_summary = get_post_meta( $pid, '_ais_sequence_summary', true );

		$waypoints = array();
		if ( $waypoints_raw ) {
			$decoded = json_decode( $waypoints_raw, true );
			if ( is_array( $decoded ) ) {
				$waypoints = $decoded;
			}
		} elseif ( $fb && ! empty( $fb['waypoints'] ) ) {
			$waypoints = $fb['waypoints'];
		}

		$t_id  = get_post_thumbnail_id( $pid );
		$thumb = $t_id ? wp_get_attachment_image_url( $t_id, 'medium' ) : '';
		if ( ! $thumb && $t_id ) {
			$thumb = wp_get_attachment_image_url( $t_id, 'writeup-medium' );
		}
		if ( ! $thumb && ! empty( $p->post_content ) ) {
			if ( preg_match( '/<img[^>]+src=[\'"]([^\'"]+)[\'"]/i', $p->post_content, $img_m ) ) {
				$thumb = $img_m[1];
			}
		}

		// Strip Jetpack Photon i0.wp.com wrapper if present so images load directly from local origin without extra DNS/TLS lookup
		if ( $thumb ) {
			$thumb = preg_replace( '#^https?://i[0-2]\.wp\.com/ancientindianstories\.com/#i', 'https://ancientindianstories.com/', $thumb );
			$thumb = strtok( $thumb, '?' );
		}

		$srcset = $t_id ? wp_get_attachment_image_srcset( $t_id, 'medium' ) : '';
		if ( $srcset ) {
			$srcset = preg_replace( '#https?://i[0-2]\.wp\.com/ancientindianstories\.com/#i', 'https://ancientindianstories.com/', $srcset );
		}

		$stories[] = array(
			'id'               => intval( $pid ),
			'title'            => html_entity_decode( get_the_title( $pid ), ENT_QUOTES, 'UTF-8' ),
			'permalink'        => get_permalink( $pid ),
			'thumbnail'        => $thumb ? $thumb : '',
			'srcset'           => $srcset ? $srcset : '',
			'action_seq'       => floatval( $action_seq ),
			'narration_seq'    => floatval( '' !== $narration_seq ? $narration_seq : ( $fb ? $fb['narration_seq'] : $action_seq ) ),
			'epic'             => $epic ? $epic : ( $fb ? $fb['epic'] : 'Mahabharata' ),
			'parva'            => $parva ? $parva : ( $fb ? $fb['parva'] : 'Adi Parva' ),
			'era_slug'         => $era_slug ? $era_slug : ( $fb ? $fb['era_slug'] : 'era-2-lunar-ancestors' ),
			'era_label'        => $era_label ? $era_label : ( $fb ? $fb['era_label'] : 'Era II: Rajarshis & The Lunar Ancestors' ),
			'ancient_location' => $ancient_location ? $ancient_location : ( $fb ? $fb['ancient_location'] : 'Bharatavarsha' ),
			'modern_location'  => $modern_location ? $modern_location : ( $fb ? $fb['modern_location'] : 'India' ),
			'lat'              => floatval( '' !== $lat ? $lat : ( $fb ? $fb['lat'] : 28.6 ) ),
			'lng'              => floatval( '' !== $lng ? $lng : ( $fb ? $fb['lng'] : 78.0 ) ),
			'location_type'    => $location_type ? $location_type : ( $fb ? $fb['location_type'] : 'terrestrial' ),
			'waypoints'        => $waypoints,
			'characters'       => $characters ? $characters : ( $fb ? $fb['characters'] : '' ),
			'sequence_summary' => $sequence_summary ? $sequence_summary : ( $fb ? $fb['sequence_summary'] : wp_trim_words( strip_tags( $p->post_content ), 28 ) ),
		);
	}

	usort( $stories, function( $a, $b ) {
		return $a['action_seq'] <=> $b['action_seq'];
	} );

	set_transient( $cache_key, $stories, 12 * HOUR_IN_SECONDS );
	$memoized = $stories;
	return $stories;
}

/**
 * REST API Endpoints:
 * - GET  /wp-json/ais/v1/stories
 * - POST /wp-json/ais/v1/nominate (Contributor nominations from /about/)
 */
add_action( 'rest_api_init', function() {
	register_rest_route( 'ais/v1', '/stories', array(
		'methods'             => 'GET',
		'callback'            => function() {
			return rest_ensure_response( array(
				'count'   => count( ais_get_all_timelocation_stories() ),
				'stories' => ais_get_all_timelocation_stories(),
			) );
		},
		'permission_callback' => '__return_true',
	) );

	register_rest_route( 'ais/v1', '/nominate', array(
		'methods'             => 'POST',
		'callback'            => function( WP_REST_Request $request ) {
			$params = $request->get_json_params();
			if ( ! is_array( $params ) ) {
				$params = $request->get_params();
			}

			// Honeypot check (silently accept bots without saving/emailing)
			if ( ! empty( $params['website_hp'] ) ) {
				return rest_ensure_response( array(
					'success' => true,
					'message' => 'Thank you! Your contributor nomination has been received.',
				) );
			}

			// Lightweight IP rate limit (max 5 nominations per hour)
			$ip_raw   = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
			$rate_key = 'ais_nom_rate_' . md5( $ip_raw );
			$hits     = intval( get_transient( $rate_key ) );
			if ( $hits >= 5 ) {
				return new WP_REST_Response( array(
					'success' => false,
					'message' => 'Too many submissions from your connection. Please try again later or email sales@techcognia.com.',
				), 429 );
			}

			$name       = isset( $params['name'] ) ? sanitize_text_field( $params['name'] ) : '';
			$email      = isset( $params['email'] ) ? sanitize_email( $params['email'] ) : '';
			$role       = isset( $params['role'] ) ? sanitize_text_field( $params['role'] ) : 'Storytelling & Epic Writing';
			$topics     = isset( $params['topics'] ) ? sanitize_text_field( $params['topics'] ) : '';
			$sample_url = isset( $params['sample_url'] ) ? esc_url_raw( $params['sample_url'] ) : '';
			$pitch      = isset( $params['pitch'] ) ? sanitize_textarea_field( $params['pitch'] ) : '';

			if ( empty( $name ) || empty( $email ) || ! is_email( $email ) || empty( $pitch ) ) {
				return new WP_REST_Response( array(
					'success' => false,
					'message' => 'Please enter your name, a valid email address, and a brief note on what you would like to contribute.',
				), 400 );
			}

			$entry = array(
				'submitted_at' => gmdate( 'Y-m-d H:i:s' ) . ' UTC',
				'name'         => substr( $name, 0, 120 ),
				'email'        => substr( $email, 0, 160 ),
				'role'         => substr( $role, 0, 100 ),
				'topics'       => substr( $topics, 0, 200 ),
				'sample_url'   => substr( $sample_url, 0, 300 ),
				'pitch'        => substr( $pitch, 0, 2000 ),
			);

			$saved = get_option( 'ais_contributor_nominations', array() );
			if ( ! is_array( $saved ) ) {
				$saved = array();
			}
			array_unshift( $saved, $entry );
			if ( count( $saved ) > 500 ) {
				$saved = array_slice( $saved, 0, 500 );
			}
			update_option( 'ais_contributor_nominations', $saved, false );
			set_transient( $rate_key, $hits + 1, HOUR_IN_SECONDS );

			// Notify site admin & TechCognia editorial inbox
			$recipients = array_unique( array_filter( array( get_option( 'admin_email' ), 'sales@techcognia.com' ) ) );
			$subject    = '[Ancient Indian Stories] New Contributor Nomination: ' . $entry['name'] . ' (' . $entry['role'] . ')';
			$body       = "A new contributor has nominated themselves on ancientindianstories.com/about/\n\n"
				. "Name: {$entry['name']}\n"
				. "Email: {$entry['email']}\n"
				. "Contribution Area: {$entry['role']}\n"
				. "Epics / Topics: {$entry['topics']}\n"
				. "Sample / Portfolio URL: {$entry['sample_url']}\n"
				. "Submitted: {$entry['submitted_at']}\n\n"
				. "Pitch / Bio:\n{$entry['pitch']}\n";
			$headers    = array( 'Reply-To: ' . $entry['name'] . ' <' . $entry['email'] . '>' );
			@wp_mail( $recipients, $subject, $body, $headers );

			return rest_ensure_response( array(
				'success' => true,
				'message' => 'Thank you, ' . $entry['name'] . '! Your contributor nomination has been received. We will review it and reach out by email soon.',
			) );
		},
		'permission_callback' => '__return_true',
	) );
} );

/**
 * 5. PAGESPEED INSIGHTS (CORE WEB VITALS, LCP, FCP, CLS & ACCESSIBILITY) ENGINE + ASSET ENQUEUE
 */

// 5A. Remove jQuery Migrate on the frontend to eliminate console warning & main-thread overhead
add_action( 'wp_default_scripts', function( $scripts ) {
	if ( ! is_admin() && isset( $scripts->registered['jquery'] ) ) {
		$script = $scripts->registered['jquery'];
		if ( $script->deps ) {
			$script->deps = array_diff( $script->deps, array( 'jquery-migrate' ) );
		}
	}
} );

// 5B. Preconnect to Google Fonts & Preload the LCP Hero Image in <head>
add_action( 'wp_head', function() {
	if ( is_admin() || ais_is_lotr_portal_view() ) {
		return;
	}
	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";

	// Preload the Featured Hero Image (LCP element) on Single Story Posts
	if ( is_singular( 'post' ) ) {
		$thumb_id = get_post_thumbnail_id( get_queried_object_id() );
		if ( $thumb_id ) {
			$src = wp_get_attachment_image_url( $thumb_id, 'writeup-large' );
			if ( $src ) {
				echo '<link rel="preload" as="image" href="' . esc_url( $src ) . '" fetchpriority="high">' . "\n";
			}
		}
	}
}, 1 );

// 5C. Optimize attachment image attributes (LCP fetchpriority, lazy loading, responsive sizes & missing alt text)
add_filter( 'wp_get_attachment_image_attributes', function( $attr, $attachment, $size ) {
	if ( is_admin() ) {
		return $attr;
	}
	static $image_counter = 0;
	$image_counter++;

	// Ensure every image has a descriptive alt attribute for Accessibility & SEO
	if ( empty( $attr['alt'] ) ) {
		$parent_title = get_the_title();
		if ( ! $parent_title && ! empty( $attachment->post_title ) ) {
			$parent_title = $attachment->post_title;
		}
		$attr['alt'] = $parent_title ? wp_strip_all_tags( $parent_title ) : get_bloginfo( 'name' );
	}

	$attr['decoding'] = 'async';

	if ( 'alx-small' === $size || 'writeup-small' === $size ) {
		$attr['sizes'] = '80px';
	} elseif ( 'writeup-medium' === $size ) {
		$attr['sizes'] = '(max-width: 479px) 92vw, (max-width: 719px) 48vw, 300px';
	} elseif ( 'writeup-large' === $size ) {
		$attr['sizes'] = '(max-width: 719px) 96vw, 720px';
	}

	// First content image on the page gets eager loading + high fetchpriority
	if ( 1 === $image_counter && ( is_home() || is_front_page() || is_singular() ) ) {
		$attr['loading']       = 'eager';
		$attr['fetchpriority'] = 'high';
	} else {
		$attr['loading'] = 'lazy';
	}

	return $attr;
}, 20, 3 );

// 5D. Enqueue Fonts, Conditional Leaflet & Dequeue Legacy Render-Blocking / Layout-Shifting Assets
add_action( 'wp_enqueue_scripts', function() {
	// Remove Writeup's unused Roboto Google Font
	remove_action( 'wp_enqueue_scripts', 'writeup_enqueue_google_fonts' );
	wp_dequeue_style( 'roboto' );

	// On the LOTRProject-style Bharatavarsha Portal (Home + Explorer Page), Game Page, and About Page,
	// dequeue ALL legacy theme & plugin styles/scripts for 0 render-blocking CSS/JS and 0.000 CLS
	if ( ais_is_lotr_portal_view() || ais_is_kojd_game_page() || ais_is_about_page() ) {
		global $wp_styles, $wp_scripts;
		if ( isset( $wp_styles->queue ) && is_array( $wp_styles->queue ) ) {
			foreach ( $wp_styles->queue as $st_handle ) {
				wp_dequeue_style( $st_handle );
				wp_deregister_style( $st_handle );
			}
		}
		if ( isset( $wp_scripts->queue ) && is_array( $wp_scripts->queue ) ) {
			foreach ( $wp_scripts->queue as $sc_handle ) {
				wp_dequeue_script( $sc_handle );
			}
		}
		wp_dequeue_script( 'jquery' );
		return;
	}

	// On Single Story Posts & Other Pages: dequeue OwlCarousel & FlexSlider so #owl-featured never causes layout shift
	wp_dequeue_script( 'writeup-owl-carousel' );
	wp_dequeue_script( 'writeup-flexslider' );
	wp_dequeue_style( 'posts-data-table' );
	wp_dequeue_script( 'posts-data-table' );

	// Align typography with kojd.ancientindianstories.com: Cinzel (600, 700, 800) + Plus Jakarta Sans (400, 500, 600, 700)
	wp_enqueue_style(
		'ais-ancient-google-fonts',
		AIS_GOOGLE_FONTS_URL,
		array(),
		null
	);

	wp_enqueue_style(
		'ais-timelocation-css',
		AIS_TIMELOCATION_URL . 'assets/css/ais-timelocation.css',
		array(),
		AIS_TIMELOCATION_VERSION
	);

	if ( is_singular( 'post' ) ) {
		wp_enqueue_style(
			'leaflet-css',
			'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css',
			array(),
			'1.9.4'
		);
		wp_enqueue_script(
			'leaflet-js',
			'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
			array(),
			'1.9.4',
			true
		);
		wp_enqueue_script(
			'ais-timelocation-js',
			AIS_TIMELOCATION_URL . 'assets/js/ais-timelocation.js',
			array( 'leaflet-js' ),
			AIS_TIMELOCATION_VERSION,
			true
		);
	}
}, 999 );

// 5E. Make Below-the-Fold Leaflet CSS Non-Render-Blocking (Never use onload print->all on fonts/icons as it triggers late CLS!)
add_filter( 'style_loader_tag', function( $html, $handle, $href, $media ) {
	if ( is_admin() ) {
		return $html;
	}
	if ( 'leaflet-css' === $handle ) {
		$noscript = '<noscript><link rel="stylesheet" href="' . esc_url( $href ) . '" media="all"></noscript>';
		$html     = str_replace( "media='all'", "media='print' onload=\"this.media='all'\"", $html );
		$html     = str_replace( 'media="all"', 'media="print" onload="this.media=\'all\'"', $html );
		return $html . $noscript . "\n";
	}
	return $html;
}, 20, 4 );

// 5F. Defer Non-Critical Frontend Scripts to Minimize Total Blocking Time (TBT)
add_filter( 'script_loader_tag', function( $tag, $handle, $src ) {
	if ( is_admin() ) {
		return $tag;
	}
	// On the Portal view, defer any script that any third-party plugin might inject
	if ( ais_is_lotr_portal_view() && false === strpos( $tag, ' defer' ) && false === strpos( $tag, ' async' ) ) {
		return str_replace( ' src=', ' defer src=', $tag );
	}
	$defer_handles = array(
		'ais-timelocation-js',
		'leaflet-js',
		'writeup-fitvids',
		'writeup-owl-carousel',
		'writeup-scripts',
		'writeup-nav-script',
		'writeup-flexslider',
		'comment-reply',
		'wp-embed',
	);
	if ( in_array( $handle, $defer_handles, true ) && false === strpos( $tag, ' defer' ) ) {
		return str_replace( ' src=', ' defer src=', $tag );
	}
	return $tag;
}, 20, 3 );

/**
 * 6. RENDER THE HERO TIMELOCATION EXPLORER HTML (MAP + SEQUENCE TIMELINE)
 */
function ais_render_timelocation_explorer_html( $initial_view = 'split' ) {
	static $already_rendered = false;
	if ( $already_rendered ) {
		return '';
	}
	$already_rendered = true;

	$stories = ais_get_all_timelocation_stories();
	$total   = count( $stories );

	$era_counts = array(
		'all'                       => $total,
		'era-1-cosmic-dawn'         => 0,
		'era-2-lunar-ancestors'     => 0,
		'era-3-rise-of-kurus'       => 0,
		'era-4-sarpa-satra'         => 0,
		'era-5-naimisharanya-frame' => 0,
	);
	foreach ( $stories as $s ) {
		if ( isset( $era_counts[ $s['era_slug'] ] ) ) {
			$era_counts[ $s['era_slug'] ]++;
		}
	}

	ob_start();
	?>
	<section id="ais-timelocation-explorer" class="ais-hero-explorer-section" aria-label="Interactive Story Timelocation Atlas and Sequence Timeline">
		<div class="ais-explorer-container">

			<!-- Header & Mission Overview -->
			<div class="ais-explorer-header">
				<div class="ais-explorer-title-group">
					<span class="ais-explorer-eyebrow">✨ Bharatavarsha Geospatial &amp; Narrative Sequence Atlas</span>
					<h2 class="ais-explorer-title">Explore Ancient Indian Stories by <span>Sequence of Action</span> &amp; <span>Sacred Geography</span></h2>
					<p class="ais-explorer-subtitle">
						Trace every episode from Cosmic Creation and the Lunar Dynasty ancestors (Yayati, Dushmanta, Shakuntala &amp; Bharata) to Kurukshetra, King Janamejaya’s Snake Sacrifice at Takshashila, and Ugrasrava Sauti’s narration at Naimisharanya.
					</p>
				</div>
				<div class="ais-explorer-stats">
					<div class="ais-stat-pill">
						<span class="ais-stat-num"><?php echo intval( $total ); ?></span>
						<span class="ais-stat-label">Sequenced Stories</span>
					</div>
					<div class="ais-stat-pill">
						<span class="ais-stat-num">5</span>
						<span class="ais-stat-label">Narrative Eras</span>
					</div>
					<div class="ais-stat-pill">
						<span class="ais-stat-num">22+</span>
						<span class="ais-stat-label">Ancient Sites</span>
					</div>
				</div>
			</div>

			<!-- Control Bar: Sequence Mode Toggle + Search + View Switcher -->
			<div class="ais-control-bar">
				<div class="ais-mode-switch-group" role="group" aria-label="Timeline Sequence Mode">
					<span class="ais-mode-label">Sequence Order:</span>
					<button type="button" class="ais-seq-mode-btn is-active" data-seq-mode="action">
						⚡ Chronological Order of Action (1 &rarr; <?php echo intval( $total ); ?>)
					</button>
					<button type="button" class="ais-seq-mode-btn" data-seq-mode="narration">
						📜 Textual / Frame Narration Order (Adi Parva)
					</button>
				</div>

				<div class="ais-toolbar-right">
					<div class="ais-search-input-wrap">
						<span class="ais-search-icon">🔍</span>
						<input type="search" id="ais-story-search" class="ais-search-input" placeholder="Search king, rishi, place, parva..." aria-label="Search stories by character or location" />
					</div>

					<div class="ais-view-tabs" role="tablist" aria-label="Explorer Layout View">
						<button type="button" class="ais-view-tab <?php echo 'split' === $initial_view ? 'is-active' : ''; ?>" data-view-mode="split">Split (Map + Timeline)</button>
						<button type="button" class="ais-view-tab <?php echo 'map' === $initial_view ? 'is-active' : ''; ?>" data-view-mode="map">Full Map</button>
						<button type="button" class="ais-view-tab <?php echo 'timeline' === $initial_view ? 'is-active' : ''; ?>" data-view-mode="timeline">Full Timeline</button>
					</div>
				</div>
			</div>

			<!-- Narrative Period / Era Filter Bar -->
			<div class="ais-era-filter-bar" role="navigation" aria-label="Filter by Narrative Period">
				<button type="button" class="ais-era-pill is-active" data-era="all">
					<span>All Sacred Eras</span>
					<span class="ais-era-count"><?php echo intval( $era_counts['all'] ); ?></span>
				</button>
				<button type="button" class="ais-era-pill" data-era="era-1-cosmic-dawn">
					<span class="ais-era-dot" style="background:#D49B27;"></span>
					<span>I. Cosmic Dawn &amp; Deva-Asura</span>
					<span class="ais-era-count"><?php echo intval( $era_counts['era-1-cosmic-dawn'] ); ?></span>
				</button>
				<button type="button" class="ais-era-pill" data-era="era-2-lunar-ancestors">
					<span class="ais-era-dot" style="background:#B83B2A;"></span>
					<span>II. Rajarshis &amp; Lunar Dynasty</span>
					<span class="ais-era-count"><?php echo intval( $era_counts['era-2-lunar-ancestors'] ); ?></span>
				</button>
				<button type="button" class="ais-era-pill" data-era="era-3-rise-of-kurus">
					<span class="ais-era-dot" style="background:#1E5E63;"></span>
					<span>III. Rise of Kurus &amp; Great Epic</span>
					<span class="ais-era-count"><?php echo intval( $era_counts['era-3-rise-of-kurus'] ); ?></span>
				</button>
				<button type="button" class="ais-era-pill" data-era="era-4-sarpa-satra">
					<span class="ais-era-dot" style="background:#7A3E26;"></span>
					<span>IV. Kuru Aftermath &amp; Snake Sacrifice</span>
					<span class="ais-era-count"><?php echo intval( $era_counts['era-4-sarpa-satra'] ); ?></span>
				</button>
				<button type="button" class="ais-era-pill" data-era="era-5-naimisharanya-frame">
					<span class="ais-era-dot" style="background:#4A2545;border:1px solid #F1C96B;"></span>
					<span>V. Naimisharanya Frame Narration</span>
					<span class="ais-era-count"><?php echo intval( $era_counts['era-5-naimisharanya-frame'] ); ?></span>
				</button>
			</div>

			<!-- Interactive Sequence Scrubber & Journey Playback Ribbon -->
			<div class="ais-scrubber-bar">
				<div class="ais-playback-controls">
					<button type="button" id="ais-prev-step-btn" class="ais-step-btn" title="Previous Story in Sequence">&#9664; Prev</button>
					<button type="button" id="ais-play-btn" class="ais-play-btn" title="Auto-play the story journey across the map">&#9654; Play Sequence</button>
					<button type="button" id="ais-next-step-btn" class="ais-step-btn" title="Next Story in Sequence">Next &#9654;</button>
				</div>
				<div id="ais-scrubber-track" class="ais-scrubber-track" aria-label="Story sequence step nodes"></div>
			</div>

			<!-- Dual-Module Workspace: Geospatial Map (Left) + Narrative Sequence Timeline (Right) -->
			<div class="ais-explorer-workspace" data-view="<?php echo esc_attr( $initial_view ); ?>">

				<!-- MODULE 1: GEOSPATIAL STORY ORIGIN & JOURNEY MAP -->
				<div class="ais-map-pane">
					<div class="ais-pane-topbar">
						<h3 class="ais-pane-title">🗺️ Geospatial Story Origin &amp; Journey Map (Bharatavarsha)</h3>
						<div class="ais-map-Quickfilters">
							<button type="button" class="ais-mini-chip is-active" data-realm-filter="all">All Sites</button>
							<button type="button" class="ais-mini-chip" data-realm-filter="terrestrial">🏛️ Earthly Kingdoms &amp; Ashramas</button>
							<button type="button" class="ais-mini-chip" data-realm-filter="celestial">✨ Cosmic / Tirtha Anchors</button>
							<button type="button" id="ais-map-fit-btn" class="ais-mini-chip" title="Zoom to fit all visible story pins">⊡ Fit Map</button>
						</div>
					</div>

					<div class="ais-map-canvas-wrap">
						<div id="ais-bharatavarsha-map"></div>
					</div>

					<!-- Active Story Spotlight Footer inside Map Pane -->
					<div class="ais-map-spotlight-bar">
						<div class="ais-spotlight-info">
							<div id="ais-spotlight-meta" class="ais-spotlight-meta">Action Sequence #1</div>
							<h4 id="ais-spotlight-title" class="ais-spotlight-title">Select any numbered pin or timeline step</h4>
							<p id="ais-spotlight-loc" class="ais-spotlight-loc">📍 Ancient India</p>
						</div>
						<a id="ais-spotlight-cta" href="#" class="ais-spotlight-cta">Read Full Story &rarr;</a>
					</div>
				</div>

				<!-- MODULE 2: NARRATIVE SEQUENCE TIMELINE -->
				<div class="ais-timeline-pane">
					<div class="ais-pane-topbar">
						<h3 class="ais-pane-title">⏳ Narrative Sequence Timeline</h3>
						<span id="ais-visible-count" style="font-size:12px;color:#cfc5b4;font-weight:600;"><?php echo intval( $total ); ?> Stories in Sequence</span>
					</div>

					<div class="ais-timeline-scroll">
						<div id="ais-timeline-list" class="ais-timeline-list"></div>
					</div>
				</div>

			</div>

		</div>
	</section>
	<?php
	return ob_get_clean();
}

/**
 * Register Shortcodes for Flexible Page Placement
 */
add_shortcode( 'ais_timelocation_explorer', function( $atts ) {
	$a = shortcode_atts( array( 'view' => 'split' ), $atts );
	return ais_render_timelocation_explorer_html( $a['view'] );
} );

add_shortcode( 'ais_story_map', function() {
	return ais_render_timelocation_explorer_html( 'map' );
} );

add_shortcode( 'ais_story_timeline', function() {
	return ais_render_timelocation_explorer_html( 'timeline' );
} );

/**
 * 7. INJECT HEADER RIBBON, NAV MENU LINK & DEDICATED ATLAS PAGE LAYOUT
 */
add_action( 'wp_head', function() {
	$logo_icon = esc_url( ais_get_official_logo_url() );
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/jpeg" href="' . $logo_icon . '">' . "\n";
		echo '<link rel="apple-touch-icon" href="' . $logo_icon . '">' . "\n";
	}
}, 5 );

add_filter( 'body_class', function( $classes ) {
	// Pre-populate Writeup's responsive sidebar collapse classes in initial HTML to eliminate CLS
	$classes[] = 's1-collapse';
	$classes[] = 's2-collapse';
	if ( ais_is_explorer_page() ) {
		$classes[] = 'ais-dedicated-atlas-page';
	}
	return $classes;
} );

/**
 * Add "Explore by Sequence & Geography" link to the site's navigation menu
 */
add_filter( 'wp_nav_menu_items', function( $items, $args ) {
	$atlas_url = esc_url( ais_get_explorer_page_url() );
	if ( false !== strpos( $items, $atlas_url ) ) {
		return $items;
	}
	$active_class = ais_is_explorer_page() ? ' current-menu-item current_page_item' : '';
	$items       .= '<li class="menu-item ais-menu-item-atlas' . $active_class . '"><span class="menu-item-wrapper"><a href="' . $atlas_url . '">🗺️ Story Map &amp; Timeline</a></span></li>';
	return $items;
}, 10, 2 );

function ais_render_reading_progress_bar() {
	static $rendered = false;
	if ( $rendered ) {
		return;
	}
	$rendered = true;

	// Reading Progress Bar on Single Story Posts
	if ( is_singular( 'post' ) ) {
		echo '<div class="ais-reading-progress-wrap"><div id="ais-reading-progress-bar" class="ais-reading-progress-bar"></div></div>';
	}
}
add_action( 'wp_body_open', 'ais_render_reading_progress_bar', 5 );

/**
 * Render the LOTRProject-style Sticky Masthead HTML for Single Story Posts & Archive Pages
 * IMPORTANT: Never use ob_start() inside this function because it is invoked inside an ob_start() output buffer callback!
 */
function ais_get_lotr_sticky_masthead_html() {
	$home_url    = esc_url( home_url( '/' ) );
	$tree_url    = esc_url( ais_get_family_tree_page_url() );
	$atlas_url   = esc_url( ais_get_explorer_page_url() );
	$stats_url   = esc_url( ais_get_statistics_page_url() );
	$game_page   = esc_url( ais_get_kojd_game_page_url() );
	$about_url   = esc_url( ais_get_about_page_url() );
	$total_count = intval( count( ais_get_all_timelocation_stories() ) );
	$story_cls   = is_singular( 'post' ) ? ' is-active' : '';
	$about_cls   = is_page( 'about' ) ? ' is-active' : '';

	return <<<HTML
	<style id="ais-lotr-single-masthead-css">
		html, body { margin-top: 0 !important; padding-top: 0 !important; }
		#header, #subheader, #owl-featured, #wpadminbar, .ais-header-ribbon { display: none !important; height: 0 !important; margin: 0 !important; padding: 0 !important; }
		.bp-masthead {
			background: #000000 !important;
			border-top: 3px solid #8f2416;
			border-bottom: 1.5px solid #c89128;
			color: #fbf5e9;
			position: sticky;
			top: 0;
			z-index: 9999;
			box-shadow: 0 6px 24px rgba(0, 0, 0, 0.75);
			font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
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
		.bp-brand-text { display: flex; flex-direction: column; }
		.bp-brand-title {
			font-family: 'Cinzel', Georgia, serif;
			font-size: clamp(15px, 2.2vw, 20px);
			font-weight: 800;
			letter-spacing: 0.06em;
			text-transform: uppercase;
			color: #f6d889;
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
			-webkit-overflow-scrolling: touch;
			max-width: 100%;
		}
		.bp-module-nav::-webkit-scrollbar { display: none; }
		.bp-nav-tab {
			position: relative;
			background: transparent;
			border: none;
			color: #bfb29b !important;
			font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
			font-size: 13.5px;
			font-weight: 500;
			letter-spacing: 0.02em;
			padding: 10px 2px;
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
		.bp-nav-tab:hover { color: #fffaf0 !important; }
		.bp-nav-tab:hover .bp-nav-icon { opacity: 0.95; }
		.bp-nav-tab:hover::after { transform: scaleX(1); opacity: 0.35; }
		.bp-nav-tab.is-active { color: #f6d889 !important; font-weight: 600; }
		.bp-nav-tab.is-active .bp-nav-icon { opacity: 1; color: #f6d889; }
		.bp-nav-tab.is-active::after { transform: scaleX(1); opacity: 1; box-shadow: 0 0 8px rgba(246, 216, 137, 0.45); }
		.bp-nav-badge { font-size: 11px; line-height: 1; margin-left: 1px; color: rgba(246, 216, 137, 0.65); font-weight: 600; font-variant-numeric: tabular-nums; }
		.bp-nav-divider { width: 1px; height: 16px; background: rgba(200, 145, 40, 0.24); margin: 0 -4px; flex-shrink: 0; }
		.bp-nav-link-secondary { color: #a3967f !important; }
		.bp-nav-link-secondary:hover { color: #f6d889 !important; }
		.bp-menu-toggle { display: none; appearance: none; background: transparent; border: none; color: #f6d889; width: 40px; height: 40px; padding: 0; margin: -4px -6px -4px 0; cursor: pointer; align-items: center; justify-content: center; flex-shrink: 0; }
		.bp-menu-toggle:hover { color: #fffdf8; }
		.bp-menu-toggle svg { width: 22px; height: 22px; }
		.bp-menu-toggle .bp-icon-close { display: none; }
		.bp-menu-toggle.is-open .bp-icon-bars { display: none; }
		.bp-menu-toggle.is-open .bp-icon-close { display: block; }
		@media (max-width: 860px) {
			.bp-masthead-inner { flex-direction: row; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0; padding: 12px 16px; }
			.bp-brand-title { font-size: 16.5px; }
			.bp-menu-toggle { display: inline-flex; }
			.bp-module-nav { display: none; flex-direction: column; align-items: stretch; flex-basis: 100%; width: 100%; gap: 0; margin-top: 10px; padding: 6px 0 4px; border-top: 1px solid rgba(200, 145, 40, 0.24); overflow-x: visible; }
			.bp-module-nav.is-open { display: flex; }
			.bp-nav-tab { width: 100%; justify-content: flex-start; font-size: 14.5px; padding: 13px 6px; min-height: 44px; border-bottom: 1px solid rgba(246, 216, 137, 0.09); }
			.bp-nav-tab:last-child { border-bottom: none; }
			.bp-nav-tab::after { display: none; }
			.bp-nav-tab.is-active { padding-left: 12px; border-left: 2.5px solid #f6d889; }
			.bp-nav-divider { display: none; }
		}
	</style>
	<header class="bp-masthead" role="banner">
		<div class="bp-masthead-inner">
			<a href="{$home_url}" class="bp-brand">
				<span class="bp-brand-text"><span class="bp-brand-title">Ancient Indian Stories</span></span>
			</a>
			<button type="button" id="bp-menu-toggle" class="bp-menu-toggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="bp-mobile-nav">
				<svg class="bp-icon-bars" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
				<svg class="bp-icon-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
			</button>
			<nav id="bp-mobile-nav" class="bp-module-nav" aria-label="Bharatavarsha Project Modules">
				<a href="{$home_url}" class="bp-nav-tab{$story_cls}">
					<svg class="bp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
					<span>Chronicles</span>
					<span class="bp-nav-badge">{$total_count}</span>
				</a>
				<a href="{$tree_url}" class="bp-nav-tab">
					<svg class="bp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="3" width="6" height="4" rx="1"/><rect x="2" y="17" width="6" height="4" rx="1"/><rect x="16" y="17" width="6" height="4" rx="1"/><path d="M12 7v5"/><path d="M5 17v-3a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v3"/></svg>
					<span>Family Tree</span>
				</a>
				<a href="{$atlas_url}" class="bp-nav-tab">
					<svg class="bp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21"/><line x1="9" y1="3" x2="9" y2="18"/><line x1="15" y1="6" x2="15" y2="21"/></svg>
					<span>Map &amp; Timeline</span>
				</a>
				<a href="{$stats_url}" class="bp-nav-tab">
					<svg class="bp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
					<span>Statistics</span>
				</a>
				<a href="{$game_page}" class="bp-nav-tab">
					<svg class="bp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 4l3 12h14l3-12-6 7-4-7-4 7-6-7z"/><path d="M5 20h14"/></svg>
					<span>Game</span>
				</a>
				<span class="bp-nav-divider" aria-hidden="true"></span>
				<a href="{$about_url}" class="bp-nav-tab bp-nav-link-secondary{$about_cls}">
					<svg class="bp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
					<span>About</span>
				</a>
			</nav>
		</div>
	</header>
	<script>(function(){var b=document.getElementById('bp-menu-toggle'),n=document.getElementById('bp-mobile-nav');if(!b||!n)return;function c(){b.classList.remove('is-open');b.setAttribute('aria-expanded','false');n.classList.remove('is-open');}b.addEventListener('click',function(e){e.stopPropagation();var o=!n.classList.contains('is-open');b.classList.toggle('is-open',o);b.setAttribute('aria-expanded',o?'true':'false');n.classList.toggle('is-open',o);});document.addEventListener('click',function(e){if(n.classList.contains('is-open')&&!n.contains(e.target)&&!b.contains(e.target))c();});document.addEventListener('keydown',function(e){if(e.key==='Escape')c();});})();</script>
HTML;
}

/**
 * Server-Side HTML Optimizer (Zero-CLS Header Unification, Server-Side Story Card Chips & WCAG Accessibility Fixes)
 */
function ais_optimize_frontend_html( $html ) {
	if ( empty( $html ) || false === strpos( $html, '<body' ) || ais_is_lotr_portal_view() || ais_is_kojd_game_page() || ais_is_about_page() ) {
		return $html;
	}

	// 1. Replace Writeup's legacy #header and #subheader (#owl-featured carousel) with the Zero-CLS LOTRProject Masthead
	$lotr_masthead = ais_get_lotr_sticky_masthead_html();
	$replaced      = preg_replace(
		'/<header id="header"[\s\S]*?<\/header><!--\/#header-->(\s*<div id="subheader"[\s\S]*?<\/div><!--\/#subheader-->)?/i',
		$lotr_masthead,
		$html,
		1
	);
	if ( is_string( $replaced ) && '' !== $replaced ) {
		$html = $replaced;
	}

	// 2. Server-Side Story Card Timelocation Chips & Featured Hero Badges (Zero JS Layout Shift)
	$seeds = ais_get_curated_story_seed_data();
	if ( ! empty( $seeds ) ) {
		// Inject .ais-card-timelocation-strip into <article id="post-{ID}" ...>
		$html = preg_replace_callback(
			'/(<article\s+id="post-(\d+)"[^>]*>[\s\S]*?<h2\s+class="post-title">[\s\S]*?<\/h2><!--\/\.post-title-->)/i',
			function( $m ) use ( $seeds ) {
				$post_id = intval( $m[2] );
				if ( ! isset( $seeds[ $post_id ] ) || false !== strpos( $m[1], 'ais-card-timelocation-strip' ) ) {
					return $m[1];
				}
				$s     = $seeds[ $post_id ];
				$strip = "\n\t\t\t\t<div class=\"ais-card-timelocation-strip\">" .
					'<span class="ais-card-chip ais-card-chip--seq">⚡ Action #' . intval( $s['action_seq'] ) . ' &middot; 📜 Narration #' . intval( $s['narration_seq'] ) . '</span>' .
					'<span class="ais-card-chip ais-card-chip--loc">📍 ' . esc_html( $s['ancient_location'] ) . '</span>' .
					'<span class="ais-card-chip ais-card-chip--era">' . esc_html( $s['parva'] ) . '</span>' .
					'</div>';
				return $m[1] . $strip;
			},
			$html
		);
	}

	// 3. WCAG 2.1 AA Accessibility Fixes for Writeup Theme Controls & Links
	$a11y_replacements = array(
		'<button class="toggle-search">'                       => '<button class="toggle-search" aria-label="Toggle search">',
		'aria-controls="primary-menu" aria-expanded="false"'   => 'aria-label="Toggle navigation menu" aria-expanded="false"',
		'<button onClick="alxMediaMenu.toggleItem(this)">'     => '<button type="button" aria-label="Toggle submenu" onClick="alxMediaMenu.toggleItem(this)">',
		'<a id="back-to-top" href="#">'                        => '<a id="back-to-top" href="#" aria-label="Back to top">',
		'<a class="sidebar-toggle"'                            => '<a class="sidebar-toggle" href="#" role="button" aria-label="Toggle sidebar"',
		'<a class="post-comments"'                             => '<a class="post-comments" aria-label="Comments"',
		'<input type="text" class="search" name="s"'           => '<input type="text" class="search" name="s" aria-label="Search stories"',
		"<select  name='cat' id='cat'"                         => "<select name='cat' id='cat' aria-label='Select story category'",
		'<select name="cat" id="cat"'                          => '<select name="cat" id="cat" aria-label="Select story category"',
	);
	$html = str_replace( array_keys( $a11y_replacements ), array_values( $a11y_replacements ), $html );

	return $html;
}

add_action( 'template_redirect', function() {
	if ( ! is_admin() && ! wp_doing_ajax() && ! wp_is_json_request() && ! ais_is_lotr_portal_view() && ! ais_is_kojd_game_page() && ! ais_is_about_page() && ! is_singular( 'post' ) ) {
		ob_start( 'ais_optimize_frontend_html' );
	}
}, 1 );

/**
 * 8. ALLOW SORTING THE HOMEPAGE MAGAZINE FEED BY ACTION OR NARRATION SEQUENCE
 */
add_action( 'pre_get_posts', function( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_home() || $query->is_front_page() || $query->is_archive() ) {
		$sort = isset( $_GET['ais_sort'] ) ? sanitize_key( $_GET['ais_sort'] ) : '';
		if ( 'action_asc' === $sort ) {
			$query->set( 'meta_key', '_ais_action_seq' );
			$query->set( 'orderby', 'meta_value_num' );
			$query->set( 'order', 'ASC' );
			$query->set( 'post__not_in', array() );
		} elseif ( 'narration_asc' === $sort ) {
			$query->set( 'meta_key', '_ais_narration_seq' );
			$query->set( 'orderby', 'meta_value_num' );
			$query->set( 'order', 'ASC' );
			$query->set( 'post__not_in', array() );
		}
	}
}, 20 );

/**
 * Render Magazine Feed Sort Bar above the main loop on the Homepage
 */
add_action( 'loop_start', function( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! ( is_home() || is_front_page() ) ) {
		return;
	}
	static $sort_bar_shown = false;
	if ( $sort_bar_shown ) {
		return;
	}
	$sort_bar_shown = true;

	$current_sort = isset( $_GET['ais_sort'] ) ? sanitize_key( $_GET['ais_sort'] ) : 'latest';
	$base_url     = home_url( '/' );
	$atlas_url    = ais_get_explorer_page_url();
	?>
	<div class="ais-ancient-portal-card">
		<div class="ais-portal-body">
			<div class="ais-portal-text">
				<h2 class="ais-portal-heading">Explore Ancient Indian Stories by Sequence of Action &amp; Sacred Geography</h2>
				<p class="ais-portal-desc">
					Every chronicle from the <em>Mahabharata</em>, <em>Ramayana</em>, and <em>Vedas</em> is mapped to its ancient location across Bharatavarsha and ordered by its true narrative sequence of action.
				</p>
			</div>
			<div class="ais-portal-cta-wrap">
				<a href="<?php echo esc_url( $atlas_url ); ?>" class="ais-portal-gold-btn">
					🗺️ Open Interactive Map &amp; Sequence Timeline &rarr;
				</a>
			</div>
		</div>
	</div>

	<div id="ais-magazine-feed" class="ais-feed-sort-bar">
		<div class="ais-feed-sort-left">
			<span class="ais-sort-glyph">☸</span>
			<h3 class="ais-feed-sort-title">Sacred Chronicles Archive — Reading Sequence:</h3>
		</div>
		<div class="ais-feed-sort-buttons">
			<a href="<?php echo esc_url( $base_url . '#ais-magazine-feed' ); ?>" class="ais-feed-sort-btn <?php echo 'latest' === $current_sort ? 'is-active' : ''; ?>">
				✦ Latest Published
			</a>
			<a href="<?php echo esc_url( add_query_arg( 'ais_sort', 'action_asc', $base_url ) . '#ais-magazine-feed' ); ?>" class="ais-feed-sort-btn <?php echo 'action_asc' === $current_sort ? 'is-active' : ''; ?>">
				⚡ Sequence of Action (1 &rarr; 32)
			</a>
			<a href="<?php echo esc_url( add_query_arg( 'ais_sort', 'narration_asc', $base_url ) . '#ais-magazine-feed' ); ?>" class="ais-feed-sort-btn <?php echo 'narration_asc' === $current_sort ? 'is-active' : ''; ?>">
				📜 Textual Narration (Adi Parva)
			</a>
		</div>
	</div>
	<?php
} );

/**
 * 9. SINGLE STORY POST: IN-ARTICLE TIMELOCATION PASSPORT, MINI-MAP & SEQUENCE PREV/NEXT NAVIGATOR
 */
add_filter( 'the_content', function( $content ) {
	if ( defined( 'AIS_RENDERING_SINGLE_TEMPLATE' ) || ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	$post_id = get_the_ID();
	$stories = ais_get_all_timelocation_stories();
	$total   = count( $stories );

	$current_story = null;
	$current_idx   = -1;
	foreach ( $stories as $idx => $s ) {
		if ( intval( $s['id'] ) === intval( $post_id ) ) {
			$current_story = $s;
			$current_idx   = $idx;
			break;
		}
	}

	if ( ! $current_story ) {
		return $content;
	}

	$prev_story = ( $current_idx > 0 ) ? $stories[ $current_idx - 1 ] : null;
	$next_story = ( $current_idx >= 0 && $current_idx < $total - 1 ) ? $stories[ $current_idx + 1 ] : null;

	// Estimate reading time
	$word_count   = str_word_count( wp_strip_all_tags( $content ) );
	$reading_mins = max( 1, ceil( $word_count / 200 ) );

	// 1. Top Passport Card + Mini-Map
	ob_start();
	?>
	<aside class="ais-article-passport" aria-label="Story Timelocation Passport">
		<div class="ais-passport-top">
			<div class="ais-passport-badges">
				<span class="ais-passport-badge ais-passport-badge--action">
					⚡ Action Sequence #<?php echo esc_html( $current_story['action_seq'] ); ?> of <?php echo intval( $total ); ?>
				</span>
				<span class="ais-passport-badge ais-passport-badge--narration">
					📜 Textual Narration #<?php echo esc_html( $current_story['narration_seq'] ); ?>
				</span>
				<span class="ais-passport-badge ais-passport-badge--era">
					<?php echo esc_html( $current_story['era_label'] ); ?>
				</span>
			</div>
			<span style="font-size:12px;color:#cfc5b4;">⏱️ <?php echo intval( $reading_mins ); ?> min read</span>
		</div>

		<div class="ais-passport-grid">
			<div class="ais-passport-box">
				<span class="ais-passport-box-label">📍 Ancient Location (Bharatavarsha)</span>
				<div class="ais-passport-box-val"><?php echo esc_html( $current_story['ancient_location'] ); ?></div>
				<div class="ais-passport-box-sub">Modern: <?php echo esc_html( $current_story['modern_location'] ); ?></div>
			</div>
			<div class="ais-passport-box">
				<span class="ais-passport-box-label">📖 Sacred Text &amp; Section</span>
				<div class="ais-passport-box-val"><?php echo esc_html( $current_story['epic'] ); ?></div>
				<div class="ais-passport-box-sub"><?php echo esc_html( $current_story['parva'] ); ?></div>
			</div>
			<div class="ais-passport-box">
				<span class="ais-passport-box-label">👥 Key Figures &amp; Lineage</span>
				<div class="ais-passport-box-val" style="font-size:13px;"><?php echo esc_html( $current_story['characters'] ); ?></div>
			</div>
		</div>

		<?php if ( ! empty( $current_story['sequence_summary'] ) ) : ?>
			<div class="ais-passport-summary">
				<strong>Where this fits in the Sequence of Action:</strong> <?php echo esc_html( $current_story['sequence_summary'] ); ?>
			</div>
		<?php endif; ?>

		<div class="ais-passport-minimap-wrap">
			<div
				id="ais-single-story-minimap"
				data-lat="<?php echo esc_attr( $current_story['lat'] ); ?>"
				data-lng="<?php echo esc_attr( $current_story['lng'] ); ?>"
				data-seq="<?php echo esc_attr( $current_story['action_seq'] ); ?>"
				data-title="<?php echo esc_attr( $current_story['title'] ); ?>"
				data-ancient="<?php echo esc_attr( $current_story['ancient_location'] ); ?>"
				data-modern="<?php echo esc_attr( $current_story['modern_location'] ); ?>"
				data-waypoints="<?php echo esc_attr( wp_json_encode( $current_story['waypoints'] ) ); ?>"
			></div>
		</div>
	</aside>
	<?php
	$passport_html = ob_get_clean();

	// 2. Bottom Narrative Sequence Prev/Next Navigator
	ob_start();
	?>
	<nav class="ais-sequence-navigator" aria-label="Narrative Sequence Story Navigation">
		<div class="ais-seq-nav-header">
			<h3 class="ais-seq-nav-title">🧭 Continue in Narrative Sequence of Action</h3>
			<a href="<?php echo esc_url( ais_get_explorer_page_url() ); ?>" class="ais-feed-sort-btn is-active">
				🗺️ Explore Full 32-Story Atlas &amp; Timeline Page &rarr;
			</a>
		</div>
		<div class="ais-seq-nav-grid">
			<?php if ( $prev_story ) : ?>
				<a href="<?php echo esc_url( $prev_story['permalink'] ); ?>" class="ais-seq-nav-card">
					<div>
						<div class="ais-seq-nav-dir">&larr; Previous in Action Sequence (#<?php echo esc_html( $prev_story['action_seq'] ); ?>)</div>
						<div class="ais-seq-nav-story-title"><?php echo esc_html( $prev_story['title'] ); ?></div>
					</div>
					<div class="ais-seq-nav-loc">📍 <?php echo esc_html( $prev_story['ancient_location'] ); ?></div>
				</a>
			<?php else : ?>
				<div class="ais-seq-nav-card" style="opacity:0.6;">
					<div class="ais-seq-nav-dir">Beginning of Action Sequence</div>
					<div class="ais-seq-nav-story-title">This is Action Sequence #1 (Cosmic Dawn)</div>
				</div>
			<?php endif; ?>

			<?php if ( $next_story ) : ?>
				<a href="<?php echo esc_url( $next_story['permalink'] ); ?>" class="ais-seq-nav-card" style="text-align:right;">
					<div>
						<div class="ais-seq-nav-dir">Next in Action Sequence (#<?php echo esc_html( $next_story['action_seq'] ); ?>) &rarr;</div>
						<div class="ais-seq-nav-story-title"><?php echo esc_html( $next_story['title'] ); ?></div>
					</div>
					<div class="ais-seq-nav-loc">📍 <?php echo esc_html( $next_story['ancient_location'] ); ?></div>
				</a>
			<?php else : ?>
				<div class="ais-seq-nav-card" style="text-align:right;opacity:0.6;">
					<div class="ais-seq-nav-dir">Culmination of Current Sequence</div>
					<div class="ais-seq-nav-story-title">Frame Narration at Naimisharanya</div>
				</div>
			<?php endif; ?>
		</div>
	</nav>
	<?php
	$navigator_html = ob_get_clean();

	return $passport_html . $content . $navigator_html;
}, 15 );

