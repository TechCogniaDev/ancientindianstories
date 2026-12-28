<?php
/**
 * Ancient Indian Stories — Kingdoms of Jambudvipa (KOJD) Game Marketing & Info Page
 * Dedicated high-conversion landing page for https://kojd.ancientindianstories.com/
 * Features: Overview & Launch Game CTA, 4 Historical Eras, Core Features, Gameplay Guide,
 * Multi-Server Imperial Passes & Account Gold Vault, and Royal Patronage Donate Options.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$home_url    = home_url( '/' );
$tree_url    = function_exists( 'ais_get_family_tree_page_url' ) ? ais_get_family_tree_page_url() : home_url( '/family-tree/' );
$atlas_url   = ais_get_explorer_page_url();
$stats_url   = function_exists( 'ais_get_statistics_page_url' ) ? ais_get_statistics_page_url() : home_url( '/statistics/' );
$game_page   = ais_get_kojd_game_page_url();
$about_url   = function_exists( 'ais_get_about_page_url' ) ? ais_get_about_page_url() : home_url( '/about/' );
$game_url    = defined( 'AIS_KOJD_GAME_URL' ) ? AIS_KOJD_GAME_URL : 'https://kojd.ancientindianstories.com/';
$logo_url    = function_exists( 'ais_get_official_logo_url' ) ? ais_get_official_logo_url() : home_url( '/wp-content/uploads/2022/11/cropped-20221119_145455_0000-1.jpg' );
$total_count = count( ais_get_all_timelocation_stories() );
$site_name   = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Ancient Indian Stories';
$fonts_url   = defined( 'AIS_GOOGLE_FONTS_URL' ) ? AIS_GOOGLE_FONTS_URL : 'https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap';

$kojd_assets = array(
	'emblem'      => 'https://kojd.ancientindianstories.com/images/koj-logo-512.png',
	'cover'       => 'https://kojd.ancientindianstories.com/images/og-cover.jpg',
	'era_itihasa' => 'https://kojd.ancientindianstories.com/images/eras/era-itihasa.jpg',
	'era_maurya'  => 'https://kojd.ancientindianstories.com/images/eras/era-chakravartins.jpg',
	'era_gupta'   => 'https://kojd.ancientindianstories.com/images/eras/era-suvarna.jpg',
	'era_mughal'  => 'https://kojd.ancientindianstories.com/images/eras/era-citadels.jpg',
);

$historical_eras = array(
	array(
		'era'      => 'Mahabharata Era · Epic Antiquity',
		'name'     => 'Age of Itihasa',
		'img'      => $kojd_assets['era_itihasa'],
		'desc'     => 'Lead legendary kingdoms of Kurukshetra and Bharatavarsha with Ratha chariots, war elephants, and epic heroes in an age of oaths, rivalries, and dharmic conquest.',
	),
	array(
		'era'      => 'Maurya Era · Classical Empire',
		'name'     => 'Age of Chakravartins',
		'img'      => $kojd_assets['era_maurya'],
		'desc'     => 'Forge a continental empire inspired by Chandragupta Maurya and Kautilya’s Arthashastra — balancing statecraft, covert intelligence, and disciplined legions.',
	),
	array(
		'era'      => 'Gupta Golden Age · Classical Splendor',
		'name'     => 'Suvarna Yuga',
		'img'      => $kojd_assets['era_gupta'],
		'desc'     => 'Expand across fertile plains and maritime trade routes from the Ganges to Suvarnabhumi while advancing weapons research, festivals, and architectural wonders.',
	),
	array(
		'era'      => 'Mughal & Deccan Era · Gunpowder & Citadels',
		'name'     => 'Age of Citadels & Fire',
		'img'      => $kojd_assets['era_mughal'],
		'desc'     => 'Besiege fortified hill citadels and coastal sultanates with armored cavalry, matchlock regiments, and allied naval armadas across South and Southeast Asia.',
	),
);

$imperial_passes = array(
	array(
		'name'       => '7-Day Samrat Pass',
		'price'      => '$10',
		'duration'   => '7 Days',
		'gold'       => '75,000 Vault Gold',
		'gold_note'  => 'Credited upfront to your Account Gold Vault',
		'boost'      => '+5% Production Boost',
		'badge'      => '',
		'highlight'  => false,
		'desc'       => '75,000 Vault Gold upfront plus a +5% resource production boost across every active server you rule.',
	),
	array(
		'name'       => '15-Day Maharaja Pass',
		'price'      => '$20',
		'duration'   => '15 Days',
		'gold'       => '200,000 Vault Gold',
		'gold_note'  => 'Credited upfront to your Account Gold Vault',
		'boost'      => '+7% Production Boost',
		'badge'      => 'Popular',
		'highlight'  => true,
		'desc'       => '200,000 Vault Gold upfront plus a +7% production boost across all active servers for half a campaign.',
	),
	array(
		'name'       => '30-Day Chakravartin Pass',
		'price'      => '$40',
		'duration'   => '30 Days',
		'gold'       => '450,000 Total Gold',
		'gold_note'  => '15,000 Vault Gold delivered every day',
		'boost'      => '+10% Production Boost',
		'badge'      => '15k / Day',
		'highlight'  => false,
		'desc'       => 'Steady daily imperial revenue of 15,000 Gold per day (450k total) paired with a +10% multi-server production boost.',
	),
	array(
		'name'       => '90-Day Digvijaya Pass',
		'price'      => '$80',
		'duration'   => '90 Days',
		'gold'       => '1,800,000 Total Gold',
		'gold_note'  => '20,000 Vault Gold delivered every day',
		'boost'      => '+15% Production Boost',
		'badge'      => 'Best Value',
		'highlight'  => true,
		'desc'       => '20,000 Gold every single day (1.8M total across 90 days) plus the maximum +15% production boost across all servers.',
	),
);

$gold_packs = array(
	array(
		'name'   => 'Sovereign Pouch',
		'price'  => '$5',
		'gold'   => '30,000 Gold',
		'badge'  => '',
		'desc'   => 'Quick treasury boost for immediate troop recruitment, urgent hospital upgrades, or Shreni Haat market buys.',
	),
	array(
		'name'   => 'Royal Coffer',
		'price'  => '$10',
		'gold'   => '75,000 Gold',
		'badge'  => 'Popular',
		'desc'   => 'Fund a major campaign push, border fortifications, or 24-hour espionage operations across rival courts.',
	),
	array(
		'name'   => 'Imperial Treasury',
		'price'  => '$25',
		'gold'   => '225,000 Gold',
		'badge'  => '+20% Value',
		'desc'   => 'Substantial multi-server war chest delivering +20% bonus gold per dollar directly into your Account Gold Vault.',
	),
	array(
		'name'   => 'Chakravartin Hoard',
		'price'  => '$50',
		'gold'   => '550,000 Gold',
		'badge'  => 'Best Value',
		'desc'   => 'Massive empire-spanning reserve ready to allocate on demand into any active Era server you command.',
	),
);

$donation_tiers = array(
	array(
		'amount' => '$1',
		'label'  => 'Supporter Spark',
		'badge'  => '',
		'desc'   => 'A token of patronage that helps keep 24-hour UTC servers running smoothly for free-to-play monarchs.',
	),
	array(
		'amount' => '$5',
		'label'  => 'Royal Patron',
		'badge'  => 'Popular',
		'desc'   => 'Our most popular community tier — fuels ongoing historical research, balance updates, and server uptime.',
	),
	array(
		'amount' => '$10',
		'label'  => 'Imperial Benefactor',
		'badge'  => '',
		'desc'   => 'Accelerates development of upcoming eras, custom historical artwork, and new strategic diplomacy features.',
	),
	array(
		'amount' => 'Custom',
		'label'  => '$1 – $10,000 USD',
		'badge'  => 'Flexible',
		'desc'   => 'Choose any custom amount inside the Royal Patronage dialog, optionally attach a patron note, and receive a verified Razorpay receipt.',
	),
);
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
$kojd_title = 'Kingdoms of Jambudvipa — Free Browser Grand Strategy MMO | ' . $site_name;
$kojd_desc  = 'Play Kingdoms of Jambudvipa free in your browser. Command ancient Indian empires across 78 historic provinces in 4 historical eras — Mahabharata, Maurya, Gupta & Mughal. Explore features, gameplay, Imperial Passes, Gold Vault packs, and Royal Patronage donations.';
$kojd_graph = array(
	array(
		'@type'       => 'WebPage',
		'@id'         => $game_page . '#webpage',
		'url'         => $game_page,
		'name'        => $kojd_title,
		'description' => $kojd_desc,
		'isPartOf'    => array( '@id' => $home_url . '#website' ),
		'inLanguage'  => 'en-US',
	),
	array(
		'@type'               => 'VideoGame',
		'@id'                 => $game_page . '#videogame',
		'name'                => 'Kingdoms of Jambudvipa',
		'alternateName'       => array( 'Samrajya', 'KOJD', 'Kingdoms of Jambudvipa MMO' ),
		'url'                 => $game_url,
		'mainEntityOfPage'    => $game_page,
		'image'               => $kojd_assets['cover'],
		'description'         => 'Free-to-play historical grand strategy browser MMO spanning 78 provinces across ancient India (Jambudvipa), Persia, Suvarnabhumi, and Nusantara across 4 historical eras.',
		'genre'               => array( 'Grand Strategy', 'MMO', 'Historical Strategy', '4X' ),
		'gamePlatform'        => 'Web Browser',
		'applicationCategory' => 'Game',
		'operatingSystem'     => 'Web Browser',
		'offers'              => array(
			'@type'        => 'Offer',
			'price'        => '0',
			'priceCurrency'=> 'USD',
			'availability' => 'https://schema.org/InStock',
			'url'          => $game_url,
		),
		'publisher'           => array( '@id' => $home_url . '#organization' ),
	),
);
if ( function_exists( 'ais_seo_breadcrumb_node' ) ) {
	$kojd_graph[] = ais_seo_breadcrumb_node(
		$game_page,
		array(
			array( 'name' => 'Home', 'url' => $home_url ),
			array( 'name' => 'Kingdoms of Jambudvipa (Game)', 'url' => $game_page ),
		)
	);
}
if ( function_exists( 'ais_render_seo_head_tags' ) ) {
	ais_render_seo_head_tags( array(
		'title'         => $kojd_title,
		'description'   => $kojd_desc,
		'canonical'     => $game_page,
		'keywords'      => 'Kingdoms of Jambudvipa, KOJD, Ancient India Strategy Game, Free Browser MMO, Mahabharata Strategy Game, Maurya Empire Game, Gupta Empire, Grand Strategy Browser Game, Imperial Passes',
		'og_type'       => 'website',
		'image'         => $kojd_assets['cover'],
		'image_alt'     => 'Kingdoms of Jambudvipa — Free Historical Browser Grand Strategy MMO',
		'json_ld_graph' => $kojd_graph,
	) );
} else {
	echo "\t<title>" . esc_html( $kojd_title ) . "</title>\n";
	echo "\t<meta name=\"description\" content=\"" . esc_attr( $kojd_desc ) . "\">\n";
	echo "\t<link rel=\"canonical\" href=\"" . esc_url( $game_page ) . "\">\n";
}
?>
	<link rel="icon" type="image/jpeg" href="<?php echo esc_url( $logo_url ); ?>">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="<?php echo esc_url( $fonts_url ); ?>" rel="stylesheet">
	<link rel="preload" as="image" href="<?php echo esc_url( $kojd_assets['cover'] ); ?>" fetchpriority="high">
	<style id="ais-kojd-game-css">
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
			--bp-bg-obsidian: #090d16;
			--bp-bg-surface: #101625;
			--bp-bg-card: #141c2e;
			--bp-bg-parchment: #faf4e8;
			--bp-gold: #c89128;
			--bp-gold-bright: #eab84b;
			--bp-gold-light: #f6d889;
			--bp-crimson: #8f2416;
			--bp-emerald: #10b981;
			--bp-rose: #f43f5e;
			--bp-text-light: #fef3c7;
			--bp-text-body: #d6d3cd;
			--bp-text-muted: #9aa5b8;
			--bp-border-subtle: rgba(200, 145, 40, 0.22);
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
			background-color: var(--bp-bg-obsidian) !important;
			color: var(--bp-text-body) !important;
			font-family: var(--bp-font-sans) !important;
			line-height: 1.6;
			-webkit-font-smoothing: antialiased;
			overflow-x: hidden;
		}

		h1, h2, h3, h4, .font-regal {
			font-family: var(--bp-font-display);
		}

		#wrapper, #header, #subheader, #page, #footer, #wpadminbar, .ais-header-ribbon, .site-header {
			display: none !important;
			height: 0 !important;
			margin: 0 !important;
			padding: 0 !important;
		}

		/* 1. STICKY FRAMELESS MASTHEAD (UNIFIED WITH PORTAL) */
		.bp-masthead {
			background: #000000 !important;
			border-top: 3px solid var(--bp-crimson);
			border-bottom: 1.5px solid var(--bp-gold);
			color: #fbf5e9;
			position: sticky;
			top: 0;
			z-index: 9999;
			box-shadow: 0 6px 24px rgba(0, 0, 0, 0.75);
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
			-webkit-overflow-scrolling: touch;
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

		.bp-nav-tab:focus-visible {
			outline: 2px solid var(--bp-gold-light);
			outline-offset: 4px;
			border-radius: 4px;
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

		/* SHARED LAYOUT */
		.kj-container {
			max-width: 1240px;
			margin: 0 auto;
			padding: 0 20px;
		}

		/* 2. CINEMATIC HERO SECTION */
		.kj-hero {
			position: relative;
			background:
				radial-gradient(ellipse 80% 60% at 50% 0%, rgba(200, 145, 40, 0.16) 0%, transparent 65%),
				linear-gradient(180deg, #000000 0%, #090d16 100%);
			border-bottom: 1px solid rgba(200, 145, 40, 0.28);
			padding: 46px 0 42px;
		}

		.kj-hero-grid {
			display: grid;
			grid-template-columns: 1.15fr 0.95fr;
			gap: 36px;
			align-items: center;
		}

		.kj-hero-kicker {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			font-size: 11.5px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.14em;
			color: var(--bp-gold-light);
			margin-bottom: 14px;
		}

		.kj-hero-kicker-dot {
			width: 7px;
			height: 7px;
			border-radius: 50%;
			background: var(--bp-emerald);
			box-shadow: 0 0 10px rgba(16, 185, 129, 0.75);
		}

		.kj-hero-title {
			font-size: clamp(28px, 4vw, 46px);
			font-weight: 800;
			line-height: 1.14;
			letter-spacing: 0.02em;
			color: #fffdf5;
			margin: 0 0 14px;
		}

		.kj-hero-title span {
			color: var(--bp-gold-light);
		}

		.kj-hero-lead {
			font-size: clamp(15px, 1.5vw, 17px);
			color: #d7d2c8;
			margin: 0 0 24px;
			max-width: 600px;
			line-height: 1.65;
		}

		.kj-cta-row {
			display: flex;
			align-items: center;
			flex-wrap: wrap;
			gap: 14px;
			margin-bottom: 28px;
		}

		.kj-btn-launch {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 10px;
			padding: 14px 28px;
			border-radius: 10px;
			background: linear-gradient(135deg, #f5d377 0%, #c89128 100%);
			color: #120904 !important;
			font-family: var(--bp-font-display);
			font-size: 15px;
			font-weight: 800;
			letter-spacing: 0.05em;
			text-transform: uppercase;
			text-decoration: none !important;
			box-shadow: inset 0 1px 0 rgba(255, 252, 235, 0.55), 0 10px 28px rgba(200, 145, 40, 0.34);
			transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease;
		}

		.kj-btn-launch:hover {
			transform: translateY(-2px);
			filter: brightness(1.06);
			box-shadow: inset 0 1px 0 rgba(255, 252, 235, 0.65), 0 14px 34px rgba(200, 145, 40, 0.45);
		}

		.kj-btn-secondary {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			padding: 13px 20px;
			border-radius: 10px;
			background: rgba(255, 255, 255, 0.04);
			border: 1px solid rgba(246, 216, 137, 0.3);
			color: var(--bp-gold-light) !important;
			font-size: 13.5px;
			font-weight: 600;
			text-decoration: none !important;
			transition: background 0.18s ease, border-color 0.18s ease, color 0.18s ease;
		}

		.kj-btn-secondary:hover {
			background: rgba(246, 216, 137, 0.1);
			border-color: var(--bp-gold-light);
			color: #ffffff !important;
		}

		.kj-hero-stats {
			display: grid;
			grid-template-columns: repeat(4, minmax(0, 1fr));
			gap: 14px;
			padding-top: 20px;
			border-top: 1px solid rgba(200, 145, 40, 0.2);
		}

		.kj-stat-val {
			font-family: var(--bp-font-display);
			font-size: 20px;
			font-weight: 800;
			color: var(--bp-gold-light);
			line-height: 1.15;
		}

		.kj-stat-lbl {
			font-size: 11.5px;
			color: var(--bp-text-muted);
			margin-top: 3px;
		}

		.kj-hero-visual {
			position: relative;
			border-radius: 16px;
			overflow: hidden;
			border: 1px solid rgba(200, 145, 40, 0.4);
			box-shadow: 0 24px 60px rgba(0, 0, 0, 0.72);
			background: #0d1322;
		}

		.kj-hero-cover {
			width: 100%;
			height: auto;
			aspect-ratio: 1200 / 630;
			object-fit: cover;
			display: block;
		}

		.kj-hero-visual-bar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			padding: 14px 18px;
			background: linear-gradient(90deg, rgba(16, 22, 37, 0.96) 0%, rgba(26, 19, 12, 0.96) 100%);
			border-top: 1px solid rgba(200, 145, 40, 0.25);
		}

		.kj-emblem-wrap {
			display: flex;
			align-items: center;
			gap: 12px;
			min-width: 0;
		}

		.kj-emblem-img {
			width: 42px;
			height: 42px;
			border-radius: 10px;
			object-fit: contain;
			flex-shrink: 0;
		}

		.kj-emblem-title {
			font-family: var(--bp-font-display);
			font-size: 14px;
			font-weight: 700;
			color: var(--bp-gold-light);
			line-height: 1.2;
		}

		.kj-emblem-sub {
			font-size: 11.5px;
			color: var(--bp-text-muted);
		}

		.kj-browser-tag {
			font-size: 11px;
			font-weight: 700;
			color: #a7f3d0;
			background: rgba(16, 185, 129, 0.14);
			border: 1px solid rgba(16, 185, 129, 0.32);
			padding: 4px 10px;
			border-radius: 999px;
			white-space: nowrap;
		}

		/* 3. SUB-NAVIGATION ANCHOR BAR (FRAMELESS) */
		.kj-subnav {
			background: rgba(12, 17, 29, 0.92);
			border-bottom: 1px solid rgba(200, 145, 40, 0.16);
		}

		.kj-subnav-inner {
			display: flex;
			align-items: center;
			gap: 26px;
			overflow-x: auto;
			scrollbar-width: none;
			padding: 12px 0;
		}

		.kj-subnav-inner::-webkit-scrollbar {
			display: none;
		}

		.kj-subnav a {
			color: #bfb5a3 !important;
			text-decoration: none !important;
			font-size: 13px;
			font-weight: 600;
			white-space: nowrap;
			transition: color 0.18s ease;
		}

		.kj-subnav a:hover {
			color: var(--bp-gold-light) !important;
		}

		/* SECTION COMMONS */
		.kj-section {
			padding: 64px 0;
			border-bottom: 1px solid rgba(200, 145, 40, 0.12);
		}

		.kj-section--alt {
			background: linear-gradient(180deg, #0c1220 0%, #090d16 100%);
		}

		.kj-section-head {
			max-width: 760px;
			margin-bottom: 34px;
		}

		.kj-eyebrow {
			font-size: 11.5px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.14em;
			color: var(--bp-gold-bright);
			margin-bottom: 8px;
		}

		.kj-section-title {
			font-size: clamp(24px, 3vw, 34px);
			font-weight: 700;
			color: #fffdf5;
			margin: 0 0 10px;
			line-height: 1.2;
		}

		.kj-section-sub {
			font-size: 15px;
			color: var(--bp-text-muted);
			margin: 0;
			line-height: 1.65;
		}

		/* 4. HISTORICAL ERAS GRID */
		.kj-eras-grid {
			display: grid;
			grid-template-columns: repeat(4, minmax(0, 1fr));
			gap: 20px;
		}

		.kj-era-card {
			background: var(--bp-bg-card);
			border: 1px solid var(--bp-border-subtle);
			border-radius: 14px;
			overflow: hidden;
			display: flex;
			flex-direction: column;
			transition: transform 0.2s ease, border-color 0.2s ease;
		}

		.kj-era-card:hover {
			transform: translateY(-3px);
			border-color: rgba(246, 216, 137, 0.55);
		}

		.kj-era-img-wrap {
			aspect-ratio: 16 / 10;
			background: #0a0f1c;
			overflow: hidden;
		}

		.kj-era-img-wrap img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			display: block;
		}

		.kj-era-body {
			padding: 18px;
			display: flex;
			flex-direction: column;
			flex: 1;
		}

		.kj-era-tag {
			font-size: 11px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.08em;
			color: var(--bp-gold-bright);
			margin-bottom: 6px;
		}

		.kj-era-name {
			font-size: 18px;
			font-weight: 700;
			color: #fffdf5;
			margin: 0 0 8px;
		}

		.kj-era-desc {
			font-size: 13.5px;
			color: #bfc7d5;
			margin: 0;
			line-height: 1.6;
		}

		/* 5. CORE FEATURES GRID */
		.kj-features-grid {
			display: grid;
			grid-template-columns: repeat(3, minmax(0, 1fr));
			gap: 20px;
		}

		.kj-feature-card {
			background: rgba(20, 28, 46, 0.72);
			border: 1px solid rgba(200, 145, 40, 0.18);
			border-radius: 14px;
			padding: 24px;
			transition: border-color 0.2s ease, background 0.2s ease;
		}

		.kj-feature-card:hover {
			border-color: rgba(246, 216, 137, 0.45);
			background: rgba(24, 34, 56, 0.9);
		}

		.kj-feature-icon {
			width: 40px;
			height: 40px;
			border-radius: 10px;
			background: rgba(200, 145, 40, 0.12);
			border: 1px solid rgba(200, 145, 40, 0.28);
			color: var(--bp-gold-light);
			display: inline-flex;
			align-items: center;
			justify-content: center;
			margin-bottom: 14px;
		}

		.kj-feature-icon svg {
			width: 20px;
			height: 20px;
		}

		.kj-feature-title {
			font-size: 17px;
			font-weight: 700;
			color: #fffdf5;
			margin: 0 0 8px;
		}

		.kj-feature-desc {
			font-size: 13.5px;
			color: #bfc7d5;
			margin: 0;
			line-height: 1.65;
		}

		/* 6. GAMEPLAY STEPS & FAQ */
		.kj-steps-grid {
			display: grid;
			grid-template-columns: repeat(5, minmax(0, 1fr));
			gap: 16px;
			margin-bottom: 36px;
		}

		.kj-step-card {
			background: rgba(16, 22, 37, 0.85);
			border: 1px solid rgba(200, 145, 40, 0.2);
			border-top: 2px solid var(--bp-gold);
			border-radius: 12px;
			padding: 20px 16px;
		}

		.kj-step-num {
			font-family: var(--bp-font-display);
			font-size: 12px;
			font-weight: 800;
			letter-spacing: 0.12em;
			color: var(--bp-gold-light);
			text-transform: uppercase;
			margin-bottom: 8px;
		}

		.kj-step-title {
			font-size: 15.5px;
			font-weight: 700;
			color: #fffdf5;
			margin: 0 0 8px;
			line-height: 1.3;
		}

		.kj-step-desc {
			font-size: 13px;
			color: #b7c0d0;
			margin: 0;
			line-height: 1.6;
		}

		.kj-gameplay-notes {
			display: grid;
			grid-template-columns: repeat(3, minmax(0, 1fr));
			gap: 18px;
		}

		.kj-note-card {
			background: rgba(200, 145, 40, 0.05);
			border: 1px solid rgba(200, 145, 40, 0.2);
			border-radius: 12px;
			padding: 20px;
		}

		.kj-note-card h3 {
			font-size: 15.5px;
			color: var(--bp-gold-light);
			margin: 0 0 8px;
		}

		.kj-note-card p {
			font-size: 13.5px;
			color: #c7ceda;
			margin: 0;
			line-height: 1.6;
		}

		/* 7. PASSES & GOLD VAULT */
		.kj-pricing-tabs {
			display: flex;
			align-items: center;
			gap: 28px;
			border-bottom: 1px solid rgba(200, 145, 40, 0.2);
			margin-bottom: 28px;
		}

		.kj-pricing-tab {
			position: relative;
			appearance: none;
			background: transparent;
			border: none;
			color: #a6b0c3;
			font-family: var(--bp-font-sans);
			font-size: 14.5px;
			font-weight: 600;
			padding: 12px 2px;
			cursor: pointer;
			transition: color 0.18s ease;
		}

		.kj-pricing-tab::after {
			content: '';
			position: absolute;
			left: 0;
			right: 0;
			bottom: -1px;
			height: 2px;
			background: var(--bp-gold-light);
			transform: scaleX(0);
			transition: transform 0.2s ease;
		}

		.kj-pricing-tab.is-active {
			color: var(--bp-gold-light);
		}

		.kj-pricing-tab.is-active::after {
			transform: scaleX(1);
		}

		.kj-pricing-panel {
			display: none;
		}

		.kj-pricing-panel.is-active {
			display: block;
		}

		.kj-pricing-grid {
			display: grid;
			grid-template-columns: repeat(4, minmax(0, 1fr));
			gap: 18px;
		}

		.kj-tier-card {
			position: relative;
			background: var(--bp-bg-card);
			border: 1px solid rgba(200, 145, 40, 0.24);
			border-radius: 14px;
			padding: 24px 20px;
			display: flex;
			flex-direction: column;
			justify-content: space-between;
			transition: transform 0.2s ease, border-color 0.2s ease;
		}

		.kj-tier-card:hover {
			transform: translateY(-3px);
			border-color: rgba(246, 216, 137, 0.58);
		}

		.kj-tier-card--featured {
			border-color: rgba(246, 216, 137, 0.55);
			background: linear-gradient(180deg, rgba(200, 145, 40, 0.12) 0%, #141c2e 45%);
		}

		.kj-tier-badge {
			align-self: flex-start;
			font-size: 10.5px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.08em;
			color: #140b07;
			background: var(--bp-gold-light);
			padding: 3px 9px;
			border-radius: 999px;
			margin-bottom: 10px;
		}

		.kj-tier-name {
			font-size: 17px;
			font-weight: 700;
			color: #fffdf5;
			margin: 0 0 6px;
		}

		.kj-tier-price-row {
			display: flex;
			align-items: baseline;
			gap: 6px;
			margin: 8px 0 14px;
		}

		.kj-tier-price {
			font-family: var(--bp-font-display);
			font-size: 30px;
			font-weight: 800;
			color: var(--bp-gold-light);
			line-height: 1;
		}

		.kj-tier-currency {
			font-size: 12px;
			color: var(--bp-text-muted);
			font-weight: 600;
		}

		.kj-tier-perks {
			list-style: none;
			margin: 0 0 16px;
			padding: 0;
			display: flex;
			flex-direction: column;
			gap: 8px;
		}

		.kj-tier-perks li {
			font-size: 13px;
			color: #e4e8f0;
			display: flex;
			align-items: flex-start;
			gap: 8px;
		}

		.kj-check {
			color: var(--bp-emerald);
			font-weight: 700;
			flex-shrink: 0;
		}

		.kj-tier-desc {
			font-size: 12.5px;
			color: var(--bp-text-muted);
			margin: 0 0 18px;
			line-height: 1.55;
		}

		.kj-tier-btn {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 6px;
			width: 100%;
			padding: 10px 14px;
			border-radius: 8px;
			border: 1px solid rgba(246, 216, 137, 0.35);
			background: rgba(200, 145, 40, 0.1);
			color: var(--bp-gold-light) !important;
			font-size: 13px;
			font-weight: 700;
			text-decoration: none !important;
			transition: background 0.18s ease, color 0.18s ease, border-color 0.18s ease;
		}

		.kj-tier-btn:hover {
			background: linear-gradient(135deg, #f5d377 0%, #c89128 100%);
			border-color: transparent;
			color: #140b07 !important;
		}

		.kj-store-foot {
			margin-top: 24px;
			padding: 16px 20px;
			border-radius: 12px;
			background: rgba(16, 22, 37, 0.85);
			border: 1px solid rgba(200, 145, 40, 0.2);
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 16px;
			flex-wrap: wrap;
			font-size: 13px;
			color: #c5ccd9;
		}

		/* 8. DONATE / ROYAL PATRONAGE */
		.kj-donate-shell {
			display: grid;
			grid-template-columns: 1fr 1.25fr;
			gap: 32px;
			align-items: start;
		}

		.kj-donate-info {
			background: linear-gradient(160deg, rgba(244, 63, 94, 0.08) 0%, rgba(200, 145, 40, 0.08) 55%, rgba(16, 22, 37, 0.92) 100%);
			border: 1px solid rgba(244, 63, 94, 0.28);
			border-radius: 16px;
			padding: 28px;
		}

		.kj-donate-list {
			list-style: none;
			padding: 0;
			margin: 18px 0 24px;
			display: flex;
			flex-direction: column;
			gap: 10px;
			font-size: 13.5px;
			color: #dbe1ec;
		}

		.kj-donate-list li {
			display: flex;
			align-items: flex-start;
			gap: 10px;
		}

		.kj-donate-tiers {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 16px;
		}

		.kj-donate-card {
			background: var(--bp-bg-card);
			border: 1px solid rgba(200, 145, 40, 0.22);
			border-radius: 14px;
			padding: 20px;
			display: flex;
			flex-direction: column;
			justify-content: space-between;
		}

		.kj-donate-card--popular {
			border-color: rgba(244, 63, 94, 0.45);
			background: linear-gradient(180deg, rgba(244, 63, 94, 0.08) 0%, #141c2e 55%);
		}

		.kj-donate-amt {
			font-family: var(--bp-font-display);
			font-size: 26px;
			font-weight: 800;
			color: var(--bp-gold-light);
			line-height: 1.1;
		}

		.kj-donate-lbl {
			font-size: 13.5px;
			font-weight: 700;
			color: #fffdf5;
			margin: 6px 0;
		}

		.kj-donate-desc {
			font-size: 12.5px;
			color: var(--bp-text-muted);
			margin: 0;
			line-height: 1.55;
		}

		/* 9. FINAL CTA BANNER */
		.kj-final-cta {
			padding: 64px 0;
			background:
				radial-gradient(ellipse 70% 80% at 50% 50%, rgba(200, 145, 40, 0.16) 0%, transparent 70%),
				#070a12;
			text-align: center;
		}

		.kj-final-cta h2 {
			font-size: clamp(26px, 3.4vw, 38px);
			color: #fffdf5;
			margin: 0 0 12px;
		}

		.kj-final-cta p {
			font-size: 15.5px;
			color: #c5ccd9;
			max-width: 640px;
			margin: 0 auto 26px;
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
		@media (max-width: 1080px) {
			.kj-hero-grid,
			.kj-donate-shell {
				grid-template-columns: 1fr;
			}
			.kj-eras-grid,
			.kj-pricing-grid {
				grid-template-columns: repeat(2, minmax(0, 1fr));
			}
			.kj-steps-grid {
				grid-template-columns: repeat(2, minmax(0, 1fr));
			}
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
			transition: color 0.16s ease;
		}
		.bp-menu-toggle:hover { color: #fffdf8; }
		.bp-menu-toggle svg { width: 22px; height: 22px; }
		.bp-menu-toggle .bp-icon-close { display: none; }
		.bp-menu-toggle.is-open .bp-icon-bars { display: none; }
		.bp-menu-toggle.is-open .bp-icon-close { display: block; }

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
			.kj-hero {
				padding: 32px 0 30px;
			}
			.kj-hero-stats {
				grid-template-columns: repeat(2, minmax(0, 1fr));
			}
			.kj-eras-grid,
			.kj-features-grid,
			.kj-steps-grid,
			.kj-gameplay-notes,
			.kj-pricing-grid,
			.kj-donate-tiers {
				grid-template-columns: 1fr;
			}
			.kj-section {
				padding: 44px 0;
			}
		}
	</style>
</head>
<body class="kj-game-page">

	<!-- 1. UNIFIED FRAMELESS TOP NAVIGATION BAR -->
	<header class="bp-masthead" role="banner">
		<div class="bp-masthead-inner">
			<a href="<?php echo esc_url( $home_url ); ?>" class="bp-brand">
				<span class="bp-brand-title">Ancient Indian Stories</span>
			</a>

			<button type="button" id="bp-menu-toggle" class="bp-menu-toggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="bp-mobile-nav">
				<svg class="bp-icon-bars" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
				<svg class="bp-icon-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
			</button>

			<nav id="bp-mobile-nav" class="bp-module-nav" aria-label="Bharatavarsha Project Navigation">
				<a href="<?php echo esc_url( $home_url ); ?>" class="bp-nav-tab">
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
				<a href="<?php echo esc_url( $game_page ); ?>" class="bp-nav-tab is-active" aria-current="page">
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

	<!-- 2. HERO BANNER WITH LAUNCH GAME CTA -->
	<section class="kj-hero" aria-label="Kingdoms of Jambudvipa Overview">
		<div class="kj-container">
			<div class="kj-hero-grid">
				<div>
					<div class="kj-hero-kicker">
						<span class="kj-hero-kicker-dot" aria-hidden="true"></span>
						Official Browser Grand Strategy MMO · Free to Play
					</div>
					<h1 class="kj-hero-title">
						Kingdoms of <span>Jambudvipa</span>
					</h1>
					<p class="kj-hero-lead">
						Command ancient Indian empires across <strong>78 historic provinces</strong> spanning Jambudvipa, Persia, Suvarnabhumi, and Nusantara. Forge Mega-Alliances, deploy covert spies, build naval armadas, summon legendary heroes, and compete in real-time <strong>60-day multiplayer campaigns</strong> directly in your browser.
					</p>

					<div class="kj-cta-row">
						<a href="<?php echo esc_url( $game_url ); ?>" target="_blank" rel="noopener noreferrer" class="kj-btn-launch">
							<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="6 4 20 12 6 20 6 4"/></svg>
							Launch Game — Play Free
						</a>
						<a href="#passes" class="kj-btn-secondary">
							Imperial Passes &amp; Gold
						</a>
						<a href="#donate" class="kj-btn-secondary">
							Donate &amp; Support
						</a>
					</div>

					<div class="kj-hero-stats">
						<div>
							<div class="kj-stat-val">78</div>
							<div class="kj-stat-lbl">Historic Provinces</div>
						</div>
						<div>
							<div class="kj-stat-val">4 Eras</div>
							<div class="kj-stat-lbl">Mahabharata to Mughal</div>
						</div>
						<div>
							<div class="kj-stat-val">60 Days</div>
							<div class="kj-stat-lbl">1x Classic &amp; 4x Blitz</div>
						</div>
						<div>
							<div class="kj-stat-val">Free</div>
							<div class="kj-stat-lbl">Zero Downloads Needed</div>
						</div>
					</div>
				</div>

				<div class="kj-hero-visual">
					<img
						src="<?php echo esc_url( $kojd_assets['cover'] ); ?>"
						width="1200"
						height="630"
						alt="Kingdoms of Jambudvipa — Historical Grand Strategy MMO Banner"
						class="kj-hero-cover"
						loading="eager"
						fetchpriority="high"
						decoding="async"
					>
					<div class="kj-hero-visual-bar">
						<div class="kj-emblem-wrap">
							<img
								src="<?php echo esc_url( $kojd_assets['emblem'] ); ?>"
								width="42"
								height="42"
								alt="Kingdoms of Jambudvipa Crest"
								class="kj-emblem-img"
								loading="eager"
								decoding="async"
							>
							<div>
								<div class="kj-emblem-title">Samrajya · kojd.ancientindianstories.com</div>
								<div class="kj-emblem-sub">Sign in with Email, Google, or Mobile SMS</div>
							</div>
						</div>
						<span class="kj-browser-tag">Desktop Browser</span>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- 3. IN-PAGE SECTION JUMP BAR -->
	<nav class="kj-subnav" aria-label="Game Information Sections">
		<div class="kj-container">
			<div class="kj-subnav-inner">
				<a href="#eras">4 Historical Eras</a>
				<a href="#features">Core Features</a>
				<a href="#gameplay">Gameplay &amp; How to Win</a>
				<a href="#passes">Buy Passes &amp; Gold Vault</a>
				<a href="#donate">Donate (Royal Patronage)</a>
			</div>
		</div>
	</nav>

	<main id="kj-main">

		<!-- 4. FOUR PLAYABLE HISTORICAL ERAS -->
		<section id="eras" class="kj-section">
			<div class="kj-container">
				<div class="kj-section-head">
					<div class="kj-eyebrow">Four Playable Historical Worlds</div>
					<h2 class="kj-section-title">Choose Your Era Across Ancient &amp; Classical Bharatavarsha</h2>
					<p class="kj-section-sub">
						Join <strong>1x Classic</strong> or <strong>4x Blitz</strong> speed servers across four richly researched historical eras—each featuring distinct dynasties, military doctrines, architectural monuments, and summonable legendary heroes.
					</p>
				</div>

				<div class="kj-eras-grid">
					<?php foreach ( $historical_eras as $era ) : ?>
						<article class="kj-era-card">
							<div class="kj-era-img-wrap">
								<img
									src="<?php echo esc_url( $era['img'] ); ?>"
									width="640"
									height="400"
									alt="<?php echo esc_attr( $era['name'] ); ?>"
									loading="lazy"
									decoding="async"
								>
							</div>
							<div class="kj-era-body">
								<div class="kj-era-tag"><?php echo esc_html( $era['era'] ); ?></div>
								<h3 class="kj-era-name"><?php echo esc_html( $era['name'] ); ?></h3>
								<p class="kj-era-desc"><?php echo esc_html( $era['desc'] ); ?></p>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<!-- 5. CORE GRAND STRATEGY FEATURES -->
		<section id="features" class="kj-section kj-section--alt">
			<div class="kj-container">
				<div class="kj-section-head">
					<div class="kj-eyebrow">Core Grand Strategy Features</div>
					<h2 class="kj-section-title">Statecraft, Warfare, Espionage &amp; Maritime Trade</h2>
					<p class="kj-section-sub">
						Built for deep strategic play without downloads—every province, sea lane, market order, and diplomatic pact shapes the fate of Jambudvipa.
					</p>
				</div>

				<div class="kj-features-grid">
					<article class="kj-feature-card">
						<div class="kj-feature-icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21"/><line x1="9" y1="3" x2="9" y2="18"/><line x1="15" y1="6" x2="15" y2="21"/></svg>
						</div>
						<h3 class="kj-feature-title">78 Interconnected Provinces</h3>
						<p class="kj-feature-desc">
							Navigate mountain passes, river valleys, jungles, deserts, and direct sea routes across Jambudvipa, Persia &amp; Khorasan, Saptasindhu, Lankadwipa, Suvarnabhumi, and Nusantara with interactive Fog of War.
						</p>
					</article>

					<article class="kj-feature-card">
						<div class="kj-feature-icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
						</div>
						<h3 class="kj-feature-title">Pacts &amp; Mega-Alliances</h3>
						<p class="kj-feature-desc">
							Negotiate 1-on-1 diplomatic treaties, coordinate inside private alliance chats, grant shared allied troop transit across borders, and pursue either Solo Supremacy or Coalition Victory.
						</p>
					</article>

					<article class="kj-feature-card">
						<div class="kj-feature-icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
						</div>
						<h3 class="kj-feature-title">Espionage &amp; Counter-Intel</h3>
						<p class="kj-feature-desc">
							Dispatch spies into rival courts to unlock detailed 24-hour intelligence reports on troop counts and fort levels, intercept hostile agents, or execute sabotage that drains enemy Utsav morale.
						</p>
					</article>

					<article class="kj-feature-card">
						<div class="kj-feature-icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M12 8v8"/><path d="M8 12h8"/></svg>
						</div>
						<h3 class="kj-feature-title">Troop Health, Hospitals &amp; Navies</h3>
						<p class="kj-feature-desc">
							Combats produce both casualties and wounded regiments—station injured soldiers in provinces with upgraded Hospitals to recover daily strength, while commanding Light Ships, Warships, and Flagships at sea.
						</p>
					</article>

					<article class="kj-feature-card">
						<div class="kj-feature-icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
						</div>
						<h3 class="kj-feature-title">Shreni Haat Live Market</h3>
						<p class="kj-feature-desc">
							Trade Grain, Timber, Iron, and Stone on a live player-driven order book. Place buy or sell listings and unlock dynamic trading fee discounts scaled by your empire’s average Shreni Haat level.
						</p>
					</article>

					<article class="kj-feature-card">
						<div class="kj-feature-icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 4l3 12h14l3-12-6 7-4-7-4 7-6-7z"/><path d="M5 20h14"/></svg>
						</div>
						<h3 class="kj-feature-title">Utsav Morale &amp; Legendary Heroes</h3>
						<p class="kj-feature-desc">
							Construct 12 province structures—including Temples, Nyaya Sabhas, Pleasure Gardens, Arenas, and Hero Halls—to raise Utsav morale and summon or forge iconic historical commanders for decisive battles.
						</p>
					</article>
				</div>
			</div>
		</section>

		<!-- 6. GAMEPLAY LOOP & HOW TO WIN -->
		<section id="gameplay" class="kj-section">
			<div class="kj-container">
				<div class="kj-section-head">
					<div class="kj-eyebrow">Gameplay Overview</div>
					<h2 class="kj-section-title">How a 60-Day Campaign Plays Out</h2>
					<p class="kj-section-sub">
						Every Era server runs on a unified 24-hour UTC clock (1x Classic or 4x Blitz speed), giving busy strategists and hardcore alliance leaders alike a fair, persistent theatre of war.
					</p>
				</div>

				<div class="kj-steps-grid">
					<div class="kj-step-card">
						<div class="kj-step-num">Step 01</div>
						<h3 class="kj-step-title">Enter Free in Browser</h3>
						<p class="kj-step-desc">Launch directly at kojd.ancientindianstories.com and sign in with Email, Google, or Mobile SMS—no app store download required.</p>
					</div>
					<div class="kj-step-card">
						<div class="kj-step-num">Step 02</div>
						<h3 class="kj-step-title">Claim Your Throne</h3>
						<p class="kj-step-desc">Select a historic Power Kingdom, take command of a regional District, or establish your own Custom Frontier Realm on any open server.</p>
					</div>
					<div class="kj-step-card">
						<div class="kj-step-num">Step 03</div>
						<h3 class="kj-step-title">Grow Economy &amp; Utsav</h3>
						<p class="kj-step-desc">Upgrade Granaries, Lumber Mills, Foundries, Markets, Hospitals, and Temples while maintaining high Utsav morale through justice and festivals.</p>
					</div>
					<div class="kj-step-card">
						<div class="kj-step-num">Step 04</div>
						<h3 class="kj-step-title">Outmaneuver Rivals</h3>
						<p class="kj-step-desc">Attach Legendary Heroes to combined-arms armies and fleets, run 24-hour spy intelligence, and coordinate allied pushes with your Mega-Alliance.</p>
					</div>
					<div class="kj-step-card">
						<div class="kj-step-num">Step 05</div>
						<h3 class="kj-step-title">Ascend to Chakravartin</h3>
						<p class="kj-step-desc">Win immediately by uniting all 78 provinces, or hold the largest territorial share at Day 60 to earn permanent medals and Hall of Fame honours.</p>
					</div>
				</div>

				<div class="kj-gameplay-notes">
					<div class="kj-note-card">
						<h3>What is Utsav (Kingdom Morale)?</h3>
						<p>Utsav begins at 75% and rises as you build Hospitals, Temples, Nyaya Sabhas, Pleasure Gardens, upgrade Town Halls, recruit Heroes, host festivals, and keep treasuries stocked. Over-extending into too many wars, ignoring wounded soldiers, or suffering enemy sabotage reduces Utsav.</p>
					</div>
					<div class="kj-note-card">
						<h3>How Do Hospitals &amp; Wounded Troops Work?</h3>
						<p>Battles yield both fatalities and injured regiments. Garrisoning wounded forces in any province with a Hospital restores their combat strength each in-game day based on your Hospital level—rewarding disciplined logistics.</p>
					</div>
					<div class="kj-note-card">
						<h3>1x Classic vs. 4x Blitz Servers</h3>
						<p>Prefer thoughtful daily statecraft or rapid weekend conquest? Play 1x Classic for measured 60-day geopolitical arcs, or join 4x Blitz servers for accelerated movement, construction, and battle resolution.</p>
					</div>
				</div>
			</div>
		</section>

		<!-- 7. BUY IMPERIAL PASSES & ACCOUNT GOLD VAULT -->
		<section id="passes" class="kj-section kj-section--alt">
			<div class="kj-container">
				<div class="kj-section-head">
					<div class="kj-eyebrow">Royal Treasury Store · Optional Upgrades</div>
					<h2 class="kj-section-title">Buy Imperial Passes &amp; Account Gold Vault Packs</h2>
					<p class="kj-section-sub">
						<em>Kingdoms of Jambudvipa</em> is completely free to play. For rulers who command multiple realms or wish to accelerate their campaigns, <strong>Multi-Server Imperial Passes</strong> grant account-wide resource production boosts across every active server you rule and deposit gold into your collective <strong>Account Gold Vault</strong>, which you can allocate into any server on demand.
					</p>
				</div>

				<div class="kj-pricing-tabs" role="tablist" aria-label="Royal Treasury Store Categories">
					<button type="button" role="tab" aria-selected="true" class="kj-pricing-tab is-active" data-kj-store-tab="passes">
						Multi-Server Imperial Passes (4 Tiers)
					</button>
					<button type="button" role="tab" aria-selected="false" class="kj-pricing-tab" data-kj-store-tab="gold">
						Account Gold Vault Packs (4 Packs)
					</button>
				</div>

				<!-- PANEL A: IMPERIAL PASSES -->
				<div id="kj-store-passes" class="kj-pricing-panel is-active">
					<div class="kj-pricing-grid">
						<?php foreach ( $imperial_passes as $pass ) : ?>
							<article class="kj-tier-card <?php echo $pass['highlight'] ? 'kj-tier-card--featured' : ''; ?>">
								<div>
									<?php if ( $pass['badge'] ) : ?>
										<div class="kj-tier-badge"><?php echo esc_html( $pass['badge'] ); ?></div>
									<?php endif; ?>
									<h3 class="kj-tier-name"><?php echo esc_html( $pass['name'] ); ?></h3>
									<div class="kj-tier-price-row">
										<span class="kj-tier-price"><?php echo esc_html( $pass['price'] ); ?></span>
										<span class="kj-tier-currency">USD · <?php echo esc_html( $pass['duration'] ); ?></span>
									</div>
									<ul class="kj-tier-perks">
										<li><span class="kj-check" aria-hidden="true">✓</span><span><strong><?php echo esc_html( $pass['gold'] ); ?></strong> (<?php echo esc_html( $pass['gold_note'] ); ?>)</span></li>
										<li><span class="kj-check" aria-hidden="true">✓</span><span><strong><?php echo esc_html( $pass['boost'] ); ?></strong> across all active servers</span></li>
										<li><span class="kj-check" aria-hidden="true">✓</span><span>Allocate Vault Gold into any kingdom you rule</span></li>
									</ul>
									<p class="kj-tier-desc"><?php echo esc_html( $pass['desc'] ); ?></p>
								</div>
								<a href="<?php echo esc_url( $game_url ); ?>" target="_blank" rel="noopener noreferrer" class="kj-tier-btn">
									Launch Game to Buy Pass &rarr;
								</a>
							</article>
						<?php endforeach; ?>
					</div>
				</div>

				<!-- PANEL B: GOLD VAULT PACKS -->
				<div id="kj-store-gold" class="kj-pricing-panel">
					<div class="kj-pricing-grid">
						<?php foreach ( $gold_packs as $pack ) : ?>
							<article class="kj-tier-card <?php echo ! empty( $pack['badge'] ) ? 'kj-tier-card--featured' : ''; ?>">
								<div>
									<?php if ( $pack['badge'] ) : ?>
										<div class="kj-tier-badge"><?php echo esc_html( $pack['badge'] ); ?></div>
									<?php endif; ?>
									<h3 class="kj-tier-name"><?php echo esc_html( $pack['name'] ); ?></h3>
									<div class="kj-tier-price-row">
										<span class="kj-tier-price"><?php echo esc_html( $pack['price'] ); ?></span>
										<span class="kj-tier-currency">USD · One-Time</span>
									</div>
									<ul class="kj-tier-perks">
										<li><span class="kj-check" aria-hidden="true">✓</span><span><strong><?php echo esc_html( $pack['gold'] ); ?></strong> added instantly to Account Vault</span></li>
										<li><span class="kj-check" aria-hidden="true">✓</span><span>Flexible allocation to any active Era server</span></li>
									</ul>
									<p class="kj-tier-desc"><?php echo esc_html( $pack['desc'] ); ?></p>
								</div>
								<a href="<?php echo esc_url( $game_url ); ?>" target="_blank" rel="noopener noreferrer" class="kj-tier-btn">
									Launch Game to Buy Gold &rarr;
								</a>
							</article>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="kj-store-foot">
					<div>
						<strong>How to Purchase:</strong> Sign in at <a href="<?php echo esc_url( $game_url ); ?>" target="_blank" rel="noopener noreferrer" style="color:#f6d889;">kojd.ancientindianstories.com</a> and click <strong>Passes &amp; Gold</strong> in the top game bar to open the Royal Treasury Store.
					</div>
					<div style="color:#9aa5b8;font-size:12px;">
						Secured by <strong>Razorpay</strong> · TechCognia (OPC) Private Limited (sales@techcognia.com) · Server-verified HMAC-SHA256 settlement
					</div>
				</div>
			</div>
		</section>

		<!-- 8. DONATE OPTIONS (ROYAL PATRONAGE) -->
		<section id="donate" class="kj-section">
			<div class="kj-container">
				<div class="kj-donate-shell">
					<div class="kj-donate-info">
						<div class="kj-eyebrow" style="color:#fda4af;">Royal Patronage · Community Support</div>
						<h2 class="kj-section-title" style="font-size:clamp(22px,2.6vw,30px);">Support Kingdoms of Jambudvipa</h2>
						<p class="kj-section-sub" style="color:#d6dce6;">
							Voluntary patronage keeps our persistent multiplayer servers fast, funds new historical eras, and supports independent game &amp; lore development while keeping the game free for all players.
						</p>

						<ul class="kj-donate-list">
							<li>
								<span class="kj-check" aria-hidden="true">♥</span>
								<span><strong>24/7 Server Infrastructure:</strong> Sustains real-time 1x Classic and 4x Blitz multiplayer campaigns worldwide.</span>
							</li>
							<li>
								<span class="kj-check" aria-hidden="true">♥</span>
								<span><strong>New Historical Eras &amp; Artwork:</strong> Funds original era art, historically researched factions, and legendary heroes.</span>
							</li>
							<li>
								<span class="kj-check" aria-hidden="true">♥</span>
								<span><strong>Verified Razorpay Checkout:</strong> Secure USD processing via TechCognia (OPC) Private Limited with instant verification and contribution history inside your account.</span>
							</li>
						</ul>

						<a href="<?php echo esc_url( $game_url ); ?>" target="_blank" rel="noopener noreferrer" class="kj-btn-launch" style="width:100%;">
							Launch Game to Donate &rarr;
						</a>
						<p style="font-size:12px;color:#9aa5b8;margin:12px 0 0;text-align:center;">
							Inside the game, click the <strong>Donate (♥)</strong> button in the header to choose a tier or custom amount.
						</p>
					</div>

					<div class="kj-donate-tiers">
						<?php foreach ( $donation_tiers as $tier ) : ?>
							<article class="kj-donate-card <?php echo 'Popular' === $tier['badge'] ? 'kj-donate-card--popular' : ''; ?>">
								<div>
									<?php if ( $tier['badge'] ) : ?>
										<div class="kj-tier-badge" style="<?php echo 'Popular' === $tier['badge'] ? 'background:#fda4af;color:#1f0910;' : ''; ?>">
											<?php echo esc_html( $tier['badge'] ); ?>
										</div>
									<?php endif; ?>
									<div class="kj-donate-amt"><?php echo esc_html( $tier['amount'] ); ?></div>
									<div class="kj-donate-lbl"><?php echo esc_html( $tier['label'] ); ?></div>
									<p class="kj-donate-desc"><?php echo esc_html( $tier['desc'] ); ?></p>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</section>

		<!-- 9. FINAL LAUNCH CTA -->
		<section class="kj-final-cta" aria-label="Launch Kingdoms of Jambudvipa">
			<div class="kj-container">
				<div class="kj-eyebrow">Your Throne Awaits</div>
				<h2>Ready to Unite Jambudvipa?</h2>
				<p>
					Step directly from the sacred epics of <em>Ancient Indian Stories</em> into live grand strategy. Enter your first 60-day campaign free in seconds.
				</p>
				<div class="kj-cta-row" style="justify-content:center;margin-bottom:0;">
					<a href="<?php echo esc_url( $game_url ); ?>" target="_blank" rel="noopener noreferrer" class="kj-btn-launch">
						<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="6 4 20 12 6 20 6 4"/></svg>
						Launch Kingdoms of Jambudvipa
					</a>
					<a href="<?php echo esc_url( $home_url ); ?>" class="kj-btn-secondary">
						Explore Epic Chronicles &rarr;
					</a>
				</div>
			</div>
		</section>

	</main>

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
					<strong>Ancient Indian Stories</strong> &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> &middot; Kingdoms of Jambudvipa Powered by TechCognia (OPC) Private Limited
				</div>
			</div>
			<div style="display:flex;gap:16px;flex-wrap:wrap;">
				<a href="<?php echo esc_url( $game_url ); ?>" target="_blank" rel="noopener noreferrer">Play Game</a>
				<a href="<?php echo esc_url( $tree_url ); ?>">Family Tree</a>
				<a href="<?php echo esc_url( $atlas_url ); ?>">Map &amp; Timeline</a>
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
		var tabs = document.querySelectorAll('[data-kj-store-tab]');
		var panels = {
			passes: document.getElementById('kj-store-passes'),
			gold: document.getElementById('kj-store-gold')
		};
		tabs.forEach(function(tab) {
			tab.addEventListener('click', function() {
				var target = tab.getAttribute('data-kj-store-tab');
				tabs.forEach(function(t) {
					var active = t === tab;
					t.classList.toggle('is-active', active);
					t.setAttribute('aria-selected', active ? 'true' : 'false');
				});
				Object.keys(panels).forEach(function(k) {
					if (panels[k]) {
						panels[k].classList.toggle('is-active', k === target);
					}
				});
			});
		});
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
	})();
	</script>
</body>
</html>
