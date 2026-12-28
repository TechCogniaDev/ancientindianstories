<?php
/**
 * Ancient Indian Stories — About the Initiative, Roadmap, Donate & Contributor Nomination Page
 * Served cleanly at https://ancientindianstories.com/about/
 * Frameless editorial design aligned with Cinzel & Plus Jakarta Sans (0.000 CLS).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$home_url     = home_url( '/' );
$tree_url     = function_exists( 'ais_get_family_tree_page_url' ) ? ais_get_family_tree_page_url() : home_url( '/family-tree/' );
$atlas_url    = ais_get_explorer_page_url();
$stats_url    = function_exists( 'ais_get_statistics_page_url' ) ? ais_get_statistics_page_url() : home_url( '/statistics/' );
$game_page    = function_exists( 'ais_get_kojd_game_page_url' ) ? ais_get_kojd_game_page_url() : home_url( '/kingdoms-of-jambudvipa/' );
$about_url    = function_exists( 'ais_get_about_page_url' ) ? ais_get_about_page_url() : home_url( '/about/' );
$game_url     = defined( 'AIS_KOJD_GAME_URL' ) ? AIS_KOJD_GAME_URL : 'https://kojd.ancientindianstories.com/';
$logo_url     = function_exists( 'ais_get_official_logo_url' ) ? ais_get_official_logo_url() : home_url( '/wp-content/uploads/2022/11/cropped-20221119_145455_0000-1.jpg' );
$total_count  = count( ais_get_all_timelocation_stories() );
$site_name    = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Ancient Indian Stories';
$fonts_url    = defined( 'AIS_GOOGLE_FONTS_URL' ) ? AIS_GOOGLE_FONTS_URL : 'https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap';
$nominate_api = rest_url( 'ais/v1/nominate' );

$roadmap_phases = array(
	array(
		'num'   => '01',
		'stage' => 'Foundation · Live Now',
		'title' => 'Chronological & Textual Sequencing',
		'desc'  => 'Every episode is mapped both by its true Chronological Sequence of Action and its Classical Textual Frame Narration—starting with the Adi Parva (32 interconnected chronicles) and expanding across all 18 Parvas of the Mahabharata, the 7 Kandas of the Ramayana, and the Puranas.',
	),
	array(
		'num'   => '02',
		'stage' => 'In Progress',
		'title' => 'Deepening the Vamshavali & Sacred Atlas',
		'desc'  => 'Growing our interactive genealogy mind map to unite the Solar (Suryavamsha), Lunar (Chandravamsha), and great Rishi lineages while plotting hundreds of ancient kingdoms, rivers, tirthas, and forest hermitages to their real-world geography.',
	),
	array(
		'num'   => '03',
		'stage' => 'Expanding',
		'title' => 'Visual Storytelling & Interactive Worlds',
		'desc'  => 'Commissioning respectful, historically evocative artwork for every chronicle and expanding companion interactive worlds like Kingdoms of Jambudvipa so readers can both study and experience ancient Bharatavarsha.',
	),
	array(
		'num'   => '04',
		'stage' => 'Core Commitment',
		'title' => 'Open, Fast & Reader-First Preservation',
		'desc'  => 'Keeping the entire archive uncluttered, blazingly fast, and freely accessible for students, families, researchers, and epic enthusiasts worldwide—sustained by voluntary community patronage rather than intrusive paywalls.',
	),
);

$donation_tiers = array(
	array(
		'amount' => '$1',
		'label'  => 'Supporter Spark',
		'tag'    => '',
		'desc'   => 'A token of encouragement that helps keep the archive fast, online, and freely accessible to readers worldwide.',
	),
	array(
		'amount' => '$5',
		'label'  => 'Royal Patron',
		'tag'    => 'Popular',
		'desc'   => 'Our most popular patron tier—directly funds historical research, map expansion, and ongoing chronicle publishing.',
	),
	array(
		'amount' => '$10',
		'label'  => 'Imperial Benefactor',
		'tag'    => '',
		'desc'   => 'Accelerates new Parva series, original epic illustrations, and interactive genealogy & atlas engineering.',
	),
	array(
		'amount' => 'Custom',
		'label'  => '$1 – $10,000 USD',
		'tag'    => 'Flexible',
		'desc'   => 'Choose any custom patronage amount via Razorpay checkout with an optional patron message and verified receipt.',
	),
);
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
$about_title = 'About the Initiative, Roadmap, Donate & Contribute | ' . $site_name;
$about_desc  = 'Learn about the Ancient Indian Stories initiative, how we are building the Bharatavarsha Legendarium (chronology, interactive family tree & sacred atlas), how to donate, and how to nominate yourself to contribute stories, research, or artwork.';
$about_graph = array(
	array(
		'@type'       => 'AboutPage',
		'@id'         => $about_url . '#webpage',
		'url'         => $about_url,
		'name'        => $about_title,
		'description' => $about_desc,
		'isPartOf'    => array( '@id' => $home_url . '#website' ),
		'mainEntity'  => array( '@id' => $home_url . '#organization' ),
		'inLanguage'  => 'en-US',
	),
);
if ( function_exists( 'ais_seo_breadcrumb_node' ) ) {
	$about_graph[] = ais_seo_breadcrumb_node(
		$about_url,
		array(
			array( 'name' => 'Home', 'url' => $home_url ),
			array( 'name' => 'About', 'url' => $about_url ),
		)
	);
}
if ( function_exists( 'ais_render_seo_head_tags' ) ) {
	ais_render_seo_head_tags( array(
		'title'         => $about_title,
		'description'   => $about_desc,
		'canonical'     => $about_url,
		'keywords'      => 'About Ancient Indian Stories, Bharatavarsha Legendarium, Contribute Indian Mythology, Donate Ancient Indian Stories, Mahabharata Preservation Project',
		'og_type'       => 'website',
		'image'         => function_exists( 'ais_seo_default_image_url' ) ? ais_seo_default_image_url() : $logo_url,
		'image_alt'     => 'About Ancient Indian Stories — The Bharatavarsha Legendarium Initiative',
		'json_ld_graph' => $about_graph,
	) );
} else {
	echo "\t<title>" . esc_html( $about_title ) . "</title>\n";
	echo "\t<meta name=\"description\" content=\"" . esc_attr( $about_desc ) . "\">\n";
	echo "\t<link rel=\"canonical\" href=\"" . esc_url( $about_url ) . "\">\n";
}
?>
	<link rel="icon" type="image/jpeg" href="<?php echo esc_url( $logo_url ); ?>">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="<?php echo esc_url( $fonts_url ); ?>" rel="stylesheet">
	<style id="ais-about-page-css">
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
			--bp-bg-obsidian: #090d16;
			--bp-gold: #c89128;
			--bp-gold-bright: #eab84b;
			--bp-gold-light: #f6d889;
			--bp-crimson: #8f2416;
			--bp-teal: #14494d;
			--bp-text-dark: #1f110a;
			--bp-text-muted: #5e442e;
			--bp-text-light: #fbf5e9;
			--bp-hairline: rgba(139, 98, 48, 0.22);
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
			color: var(--bp-text-dark) !important;
			font-family: var(--bp-font-sans) !important;
			line-height: 1.65;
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

		/* 1. UNIFIED FRAMELESS TOP NAVIGATION BAR */
		.bp-masthead {
			background: #000000 !important;
			border-top: 3px solid var(--bp-crimson);
			border-bottom: 1.5px solid var(--bp-gold);
			color: var(--bp-text-light);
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
			color: var(--bp-text-light) !important;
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

		/* CONTAINER */
		.ab-container {
			max-width: 1220px;
			margin: 0 auto;
			padding: 0 20px;
		}

		/* 2. EDITORIAL HERO BANNER (PURE BLACK, ZERO BOXES) */
		.ab-hero {
			background:
				radial-gradient(ellipse 60% 80% at 72% 45%, rgba(200, 145, 40, 0.12) 0%, transparent 70%),
				#000000;
			border-bottom: 1px solid rgba(200, 145, 40, 0.32);
			color: var(--bp-text-light);
			padding: 46px 0 42px;
		}

		.ab-kicker {
			display: inline-flex;
			align-items: center;
			gap: 10px;
			font-size: 11px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.16em;
			color: var(--bp-gold-bright);
			margin-bottom: 12px;
		}

		.ab-kicker::before {
			content: '';
			width: 24px;
			height: 1px;
			background: linear-gradient(90deg, transparent 0%, var(--bp-gold-light) 100%);
		}

		.ab-hero-title {
			font-size: clamp(28px, 3.6vw, 44px);
			font-weight: 800;
			line-height: 1.16;
			color: #fffdf8;
			margin: 0 0 14px;
			max-width: 820px;
		}

		.ab-hero-title span {
			color: var(--bp-gold-light);
		}

		.ab-hero-lead {
			font-size: clamp(15px, 1.5vw, 17px);
			color: #d3c6b2;
			max-width: 720px;
			margin: 0 0 26px;
			line-height: 1.7;
		}

		.ab-hero-links {
			display: flex;
			align-items: center;
			flex-wrap: wrap;
			gap: 18px 28px;
		}

		.ab-link-underline {
			display: inline-flex;
			align-items: center;
			gap: 7px;
			color: var(--bp-gold-light) !important;
			font-size: 13.5px;
			font-weight: 600;
			text-decoration: none !important;
			padding-bottom: 4px;
			border-bottom: 1px solid rgba(246, 216, 137, 0.45);
			transition: color 0.18s ease, border-color 0.18s ease;
		}

		.ab-link-underline:hover {
			color: #ffffff !important;
			border-bottom-color: var(--bp-gold-light);
		}

		/* SHARED SECTION STYLING (FRAMELESS HAIRLINE ARCHITECTURE) */
		.ab-section {
			padding: 60px 0;
			border-bottom: 1px solid var(--bp-hairline);
		}

		.ab-section-kicker {
			display: inline-flex;
			align-items: center;
			gap: 10px;
			font-size: 11px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.15em;
			color: var(--bp-crimson);
			margin-bottom: 8px;
		}

		.ab-section-kicker::before {
			content: '';
			width: 22px;
			height: 1px;
			background: var(--bp-crimson);
			opacity: 0.65;
		}

		.ab-section-title {
			font-size: clamp(23px, 2.8vw, 33px);
			font-weight: 800;
			color: var(--bp-text-dark);
			margin: 0 0 12px;
			line-height: 1.2;
		}

		.ab-section-lead {
			font-size: 15.5px;
			color: var(--bp-text-muted);
			max-width: 740px;
			margin: 0 0 32px;
			line-height: 1.7;
		}

		/* 3. INITIATIVE STORY (2-COLUMN EDITORIAL) */
		.ab-story-grid {
			display: grid;
			grid-template-columns: 1.2fr 0.85fr;
			gap: 48px;
			align-items: start;
		}

		.ab-prose p {
			font-size: 15px;
			color: #3a271a;
			margin: 0 0 18px;
			line-height: 1.75;
		}

		.ab-prose p:last-child {
			margin-bottom: 0;
		}

		.ab-principles {
			border-left: 1px solid var(--bp-hairline);
			padding-left: 34px;
			display: flex;
			flex-direction: column;
			gap: 22px;
		}

		.ab-principle-item h3 {
			font-size: 16px;
			font-weight: 700;
			color: var(--bp-text-dark);
			margin: 0 0 5px;
			display: flex;
			align-items: center;
			gap: 8px;
		}

		.ab-principle-item h3 svg {
			width: 16px;
			height: 16px;
			color: var(--bp-crimson);
			flex-shrink: 0;
		}

		.ab-principle-item p {
			font-size: 13.5px;
			color: var(--bp-text-muted);
			margin: 0;
			line-height: 1.62;
		}

		/* 4. ROADMAP (4-COLUMN HAIRLINE GRID) */
		.ab-roadmap-grid {
			display: grid;
			grid-template-columns: repeat(4, minmax(0, 1fr));
			gap: 28px;
		}

		.ab-roadmap-col {
			padding-left: 20px;
			border-left: 1px solid var(--bp-hairline);
		}

		.ab-roadmap-col:first-child {
			padding-left: 0;
			border-left: none;
		}

		.ab-roadmap-num {
			font-family: var(--bp-font-display);
			font-size: 26px;
			font-weight: 800;
			color: var(--bp-gold);
			line-height: 1;
			margin-bottom: 6px;
		}

		.ab-roadmap-stage {
			font-size: 10.5px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.1em;
			color: var(--bp-crimson);
			margin-bottom: 8px;
		}

		.ab-roadmap-title {
			font-size: 16.5px;
			font-weight: 700;
			color: var(--bp-text-dark);
			margin: 0 0 8px;
			line-height: 1.3;
		}

		.ab-roadmap-desc {
			font-size: 13.5px;
			color: #4d3929;
			margin: 0;
			line-height: 1.65;
		}

		/* 5. DONATE / ROYAL PATRONAGE SECTION (DARK OBSIDIAN BAND, FRAMELESS) */
		.ab-donate-band {
			background:
				radial-gradient(ellipse 65% 80% at 80% 35%, rgba(200, 145, 40, 0.11) 0%, transparent 70%),
				#090d16;
			color: var(--bp-text-light);
			padding: 64px 0;
			border-bottom: 1px solid rgba(200, 145, 40, 0.28);
		}

		.ab-donate-grid {
			display: grid;
			grid-template-columns: 1.05fr 1.15fr;
			gap: 48px;
			align-items: start;
		}

		.ab-donate-band .ab-section-kicker {
			color: var(--bp-gold-bright);
		}

		.ab-donate-band .ab-section-kicker::before {
			background: var(--bp-gold-bright);
		}

		.ab-donate-band .ab-section-title {
			color: #fffdf8;
		}

		.ab-donate-band .ab-section-lead {
			color: #c8d0de;
			margin-bottom: 22px;
		}

		.ab-donate-points {
			list-style: none;
			padding: 0;
			margin: 0 0 28px;
			display: flex;
			flex-direction: column;
			gap: 11px;
			font-size: 14px;
			color: #d9dfd9;
		}

		.ab-donate-points li {
			display: flex;
			align-items: flex-start;
			gap: 10px;
		}

		.ab-donate-points svg {
			width: 16px;
			height: 16px;
			color: var(--bp-gold-light);
			flex-shrink: 0;
			margin-top: 3px;
		}

		.ab-cta-pill {
			position: relative;
			overflow: hidden;
			display: inline-flex;
			align-items: center;
			gap: 12px;
			padding: 8px 22px 8px 9px;
			border-radius: 999px;
			background: linear-gradient(135deg, #f6d884 0%, #d89b2b 58%, #b37416 100%);
			color: #140b07 !important;
			text-decoration: none !important;
			box-shadow: inset 0 1px 0 rgba(255, 252, 235, 0.6), 0 10px 28px -6px rgba(208, 148, 38, 0.48);
			transition: transform 0.2s ease, filter 0.2s ease;
		}

		.ab-cta-pill:hover {
			transform: translateY(-2px);
			filter: brightness(1.05);
		}

		.ab-cta-orb {
			width: 32px;
			height: 32px;
			border-radius: 50%;
			background: #140b07;
			color: var(--bp-gold-light);
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
		}

		.ab-cta-orb svg {
			width: 14px;
			height: 14px;
		}

		.ab-cta-label {
			font-family: var(--bp-font-display);
			font-size: 13.5px;
			font-weight: 800;
			letter-spacing: 0.05em;
			text-transform: uppercase;
		}

		.ab-donate-tiers {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 28px 32px;
			border-left: 1px solid rgba(200, 145, 40, 0.22);
			padding-left: 38px;
		}

		.ab-tier-row {
			padding-top: 14px;
			border-top: 1px solid rgba(200, 145, 40, 0.2);
		}

		.ab-tier-head {
			display: flex;
			align-items: baseline;
			justify-content: space-between;
			gap: 10px;
			margin-bottom: 4px;
		}

		.ab-tier-amt {
			font-family: var(--bp-font-display);
			font-size: 26px;
			font-weight: 800;
			color: var(--bp-gold-light);
			line-height: 1.1;
		}

		.ab-tier-tag {
			font-size: 10.5px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.1em;
			color: #fda4af;
		}

		.ab-tier-name {
			font-size: 14px;
			font-weight: 700;
			color: #fffdf8;
			margin-bottom: 5px;
		}

		.ab-tier-desc {
			font-size: 13px;
			color: #a9b4c7;
			margin: 0;
			line-height: 1.6;
		}

		.ab-donate-sec-note {
			margin-top: 18px;
			font-size: 12px;
			color: #8f9bb0;
		}

		/* 6. NOMINATE YOURSELF TO CONTRIBUTE (FRAMELESS SPLIT FORM) */
		.ab-contrib-grid {
			display: grid;
			grid-template-columns: 0.95fr 1.15fr;
			gap: 48px;
			align-items: start;
		}

		.ab-roles-list {
			list-style: none;
			padding: 0;
			margin: 0;
			display: flex;
			flex-direction: column;
			gap: 16px;
		}

		.ab-roles-list li {
			padding-bottom: 14px;
			border-bottom: 1px solid rgba(139, 98, 48, 0.16);
		}

		.ab-roles-list li:last-child {
			border-bottom: none;
			padding-bottom: 0;
		}

		.ab-role-title {
			font-family: var(--bp-font-display);
			font-size: 15px;
			font-weight: 700;
			color: var(--bp-text-dark);
			margin-bottom: 3px;
		}

		.ab-role-desc {
			font-size: 13px;
			color: var(--bp-text-muted);
			margin: 0;
		}

		/* Frameless Editorial Form */
		.ab-form-wrap {
			border-left: 1px solid var(--bp-hairline);
			padding-left: 40px;
		}

		.ab-form-grid {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 20px 24px;
		}

		.ab-field {
			display: flex;
			flex-direction: column;
			gap: 6px;
		}

		.ab-field--full {
			grid-column: 1 / -1;
		}

		.ab-label {
			font-size: 11px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.1em;
			color: #6b523c;
		}

		.ab-input,
		.ab-select,
		.ab-textarea {
			width: 100%;
			background: transparent;
			border: none;
			border-bottom: 1.5px solid rgba(139, 98, 48, 0.34);
			border-radius: 0;
			padding: 9px 2px;
			font-family: var(--bp-font-sans);
			font-size: 14px;
			color: var(--bp-text-dark);
			transition: border-color 0.18s ease;
		}

		.ab-input::placeholder,
		.ab-textarea::placeholder {
			color: #937b63;
		}

		.ab-input:focus,
		.ab-select:focus,
		.ab-textarea:focus {
			outline: none;
			border-bottom-color: var(--bp-crimson);
		}

		.ab-textarea {
			resize: vertical;
			min-height: 92px;
		}

		.ab-hp {
			position: absolute;
			left: -9999px;
			width: 1px;
			height: 1px;
			opacity: 0;
			pointer-events: none;
		}

		.ab-submit-row {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 16px;
			flex-wrap: wrap;
			margin-top: 24px;
		}

		.ab-submit-btn {
			appearance: none;
			border: none;
			border-radius: 999px;
			padding: 12px 26px;
			background: #140b07;
			color: var(--bp-gold-light);
			font-family: var(--bp-font-display);
			font-size: 13.5px;
			font-weight: 700;
			letter-spacing: 0.06em;
			text-transform: uppercase;
			cursor: pointer;
			display: inline-flex;
			align-items: center;
			gap: 9px;
			transition: background 0.18s ease, transform 0.18s ease;
		}

		.ab-submit-btn:hover:not(:disabled) {
			background: var(--bp-crimson);
			color: #ffffff;
			transform: translateY(-1px);
		}

		.ab-submit-btn:disabled {
			opacity: 0.6;
			cursor: not-allowed;
		}

		.ab-form-status {
			margin-top: 16px;
			font-size: 13.5px;
			font-weight: 600;
			min-height: 22px;
		}

		.ab-form-status.is-ok {
			color: #14532d;
		}

		.ab-form-status.is-err {
			color: var(--bp-crimson);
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
		@media (max-width: 1024px) {
			.ab-story-grid,
			.ab-donate-grid,
			.ab-contrib-grid {
				grid-template-columns: 1fr;
				gap: 32px;
			}
			.ab-principles,
			.ab-donate-tiers,
			.ab-form-wrap {
				border-left: none;
				border-top: 1px solid var(--bp-hairline);
				padding-left: 0;
				padding-top: 28px;
			}
			.ab-donate-tiers {
				border-top-color: rgba(200, 145, 40, 0.22);
			}
			.ab-roadmap-grid {
				grid-template-columns: repeat(2, minmax(0, 1fr));
			}
			.ab-roadmap-col,
			.ab-roadmap-col:first-child {
				padding-left: 0;
				border-left: none;
				padding-top: 16px;
				border-top: 1px solid var(--bp-hairline);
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
			.ab-roadmap-grid,
			.ab-donate-tiers,
			.ab-form-grid {
				grid-template-columns: 1fr;
			}
			.ab-section,
			.ab-donate-band {
				padding: 44px 0;
			}
		}
	</style>
</head>
<body class="ab-about-page">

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
				<a href="<?php echo esc_url( $game_page ); ?>" class="bp-nav-tab">
					<svg class="bp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 4l3 12h14l3-12-6 7-4-7-4 7-6-7z"/><path d="M5 20h14"/></svg>
					<span>Game</span>
				</a>
				<span class="bp-nav-divider" aria-hidden="true"></span>
				<a href="<?php echo esc_url( $about_url ); ?>" class="bp-nav-tab is-active" aria-current="page">
					<svg class="bp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
					<span>About</span>
				</a>
			</nav>
		</div>
	</header>

	<!-- 2. HERO BANNER -->
	<section class="ab-hero" aria-label="About Ancient Indian Stories">
		<div class="ab-container">
			<div class="ab-kicker">About the Initiative · Bharatavarsha Legendarium</div>
			<h1 class="ab-hero-title">
				Preserving Ancient Indian Epics as a <span>Living, Interconnected Atlas</span>
			</h1>
			<p class="ab-hero-lead">
				<strong>Ancient Indian Stories</strong> is an independent cultural, literary, and interactive storytelling initiative dedicated to presenting the <em>Mahabharata</em>, <em>Ramayana</em>, <em>Vedas</em>, and <em>Puranas</em> with chronological clarity, genealogical depth, and sacred geography—free for readers everywhere.
			</p>
			<div class="ab-hero-links">
				<a href="#initiative" class="ab-link-underline">The Initiative</a>
				<a href="#roadmap" class="ab-link-underline">How We Build This Site</a>
				<a href="#donate" class="ab-link-underline">Donate &amp; Support</a>
				<a href="#contribute" class="ab-link-underline">Nominate Yourself to Contribute &rarr;</a>
			</div>
		</div>
	</section>

	<main>

		<!-- 3. THE INITIATIVE -->
		<section id="initiative" class="ab-section">
			<div class="ab-container">
				<div class="ab-section-kicker">Why This Exists</div>
				<h2 class="ab-section-title">Bringing Structure &amp; Wonder Back to Classical Storytelling</h2>

				<div class="ab-story-grid">
					<div class="ab-prose">
						<p>
							India’s ancient epics are among the richest narrative universes ever composed—yet most modern readers encounter them only as isolated fragments, stripped of when events occurred relative to one another, how dynasties connect across generations, or where sacred kingdoms and hermitages stood on the map of Bharatavarsha.
						</p>
						<p>
							<strong>Ancient Indian Stories</strong> began with a simple conviction: the <em>Itihasas</em> and <em>Puranas</em> deserve the same loving cartographic and genealogical craft that modern literary worlds receive. Rather than publishing static, disconnected blog posts, we connect every story across three complementary lenses: <strong>Chronological Sequence of Action vs. Textual Frame Narration</strong>, an interactive <strong>Vamshavali (Genealogy Mind Map)</strong>, and a <strong>Sacred Geography Map of Bharatavarsha</strong>.
						</p>
						<p>
							Alongside the reading archive, our companion grand strategy project—<a href="<?php echo esc_url( $game_page ); ?>" style="color:#8f2416;font-weight:600;">Kingdoms of Jambudvipa</a>—invites history and strategy enthusiasts to step directly into the geopolitics of the Mahabharata, Maurya, Gupta, and Mughal eras.
						</p>
					</div>

					<div class="ab-principles">
						<div class="ab-principle-item">
							<h3>
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
								Rooted in Classical Sources
							</h3>
							<p>Every chronicle respects traditional textual framing (such as Ugrasrava Sauti’s recitation at Naimisharanya) while illuminating the underlying timeline of events.</p>
						</div>
						<div class="ab-principle-item">
							<h3>
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
								Connected Across Time &amp; Place
							</h3>
							<p>Readers can jump seamlessly from a character in the Family Tree mind map to their story, and trace their multi-stop pilgrimage directly on the terrain map.</p>
						</div>
						<div class="ab-principle-item">
							<h3>
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
								Built for Speed &amp; Serenity
							</h3>
							<p>No bloated pop-ups or visual noise—engineered to feel like an heirloom manuscript that loads instantaneously on any connection.</p>
						</div>
					</div>
				</div>
			</div>
		</section>

		<!-- 4. HOW WE INTEND TO BUILD THIS WEBSITE -->
		<section id="roadmap" class="ab-section">
			<div class="ab-container">
				<div class="ab-section-kicker">Living Blueprint</div>
				<h2 class="ab-section-title">How We Intend to Build This Website</h2>
				<p class="ab-section-lead">
					We are building <em>Ancient Indian Stories</em> iteratively—combining careful scriptural storytelling with custom interactive engineering and community contributions.
				</p>

				<div class="ab-roadmap-grid">
					<?php foreach ( $roadmap_phases as $phase ) : ?>
						<article class="ab-roadmap-col">
							<div class="ab-roadmap-num"><?php echo esc_html( $phase['num'] ); ?></div>
							<div class="ab-roadmap-stage"><?php echo esc_html( $phase['stage'] ); ?></div>
							<h3 class="ab-roadmap-title"><?php echo esc_html( $phase['title'] ); ?></h3>
							<p class="ab-roadmap-desc"><?php echo esc_html( $phase['desc'] ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<!-- 5. DONATE OPTIONS (ROYAL PATRONAGE) -->
		<section id="donate" class="ab-donate-band" aria-label="Donate and Support Options">
			<div class="ab-container">
				<div class="ab-donate-grid">
					<div>
						<div class="ab-section-kicker">Voluntary Patronage · Support the Initiative</div>
						<h2 class="ab-section-title">Help Keep Ancient Indian Stories Free &amp; Growing</h2>
						<p class="ab-section-lead">
							Every contribution—whether $1 or a custom patronage—directly supports hosting infrastructure, original artwork, historical research, and new interactive features across both <em>Ancient Indian Stories</em> and <em>Kingdoms of Jambudvipa</em>.
						</p>

						<ul class="ab-donate-points">
							<li>
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
								<span><strong>100% Reader-Supported Archive:</strong> Keeps all chronicles, mind maps, and sacred geography tools free to explore.</span>
							</li>
							<li>
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
								<span><strong>Funds New Parvas &amp; Artwork:</strong> Enables deeper research, visual illustrations, and upcoming Ramayana &amp; Puranic chapters.</span>
							</li>
							<li>
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
								<span><strong>Secure Razorpay Verification:</strong> Processed via TechCognia (OPC) Private Limited with instant HMAC-SHA256 receipts.</span>
							</li>
						</ul>

						<div style="display:flex;align-items:center;flex-wrap:wrap;gap:18px 24px;">
							<button type="button" class="ab-cta-pill" style="border:none;cursor:pointer;" data-ais-donate-open data-ais-donate-amount="5">
								<span class="ab-cta-orb" aria-hidden="true">
									<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
								</span>
								<span class="ab-cta-label">Donate Now via Razorpay</span>
							</button>
							<a href="<?php echo esc_url( $game_page . '#passes' ); ?>" class="ab-link-underline">
								Or Support via Game Passes &rarr;
							</a>
						</div>
						<p class="ab-donate-sec-note">
							Donate securely right here in USD via <strong>Razorpay</strong> (instant HMAC-SHA256 verified receipt), or contact <a href="mailto:sales@techcognia.com?subject=Ancient%20Indian%20Stories%20Patronage" style="color:#f6d889;">sales@techcognia.com</a> for institutional patronage.
						</p>
					</div>

					<div class="ab-donate-tiers">
						<?php foreach ( $donation_tiers as $tier ) :
							$tier_val = ( 'Custom' === $tier['amount'] ) ? 'custom' : ltrim( $tier['amount'], '$' );
							?>
							<div class="ab-tier-row">
								<div class="ab-tier-head">
									<span class="ab-tier-amt"><?php echo esc_html( $tier['amount'] ); ?></span>
									<?php if ( $tier['tag'] ) : ?>
										<span class="ab-tier-tag"><?php echo esc_html( $tier['tag'] ); ?></span>
									<?php endif; ?>
								</div>
								<div class="ab-tier-name"><?php echo esc_html( $tier['label'] ); ?></div>
								<p class="ab-tier-desc"><?php echo esc_html( $tier['desc'] ); ?></p>
								<button type="button" data-ais-donate-open data-ais-donate-amount="<?php echo esc_attr( $tier_val ); ?>" style="margin-top:10px;appearance:none;background:transparent;border:none;border-bottom:1px solid rgba(246,216,137,0.4);padding:2px 0;color:#f6d889;font-family:var(--bp-font-sans);font-size:12.5px;font-weight:700;cursor:pointer;">
									<?php echo 'Custom' === $tier['amount'] ? 'Choose Custom Amount &rarr;' : ( 'Donate ' . esc_html( $tier['amount'] ) . ' USD &rarr;' ); ?>
								</button>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</section>

		<!-- 6. NOMINATE YOURSELF TO CONTRIBUTE CONTENT -->
		<section id="contribute" class="ab-section" aria-label="Nominate Yourself as a Contributor">
			<div class="ab-container">
				<div class="ab-section-kicker">Community Co-Creation</div>
				<h2 class="ab-section-title">Nominate Yourself to Contribute Content</h2>
				<p class="ab-section-lead">
					The epics of Bharatavarsha belong to all of us. If you are passionate about ancient Indian literature, Sanskrit texts, sacred geography, genealogy, illustration, or storytelling, we invite you to nominate yourself and help expand this living archive—with full author credit on every published contribution.
				</p>

				<div class="ab-contrib-grid">
					<div>
						<h3 style="font-size:17px;margin:0 0 18px;color:var(--bp-text-dark);">Ways You Can Contribute</h3>
						<ul class="ab-roles-list">
							<li>
								<div class="ab-role-title">Epic Storytellers &amp; Writers</div>
								<p class="ab-role-desc">Craft clear, engaging retellings of episodes from the Mahabharata, Ramayana, Puranas, Upanishads, or regional classical folklore.</p>
							</li>
							<li>
								<div class="ab-role-title">Sanskrit &amp; Scriptural Researchers</div>
								<p class="ab-role-desc">Help verify Parva references, verse citations, character lineages, and textual variants across critical editions.</p>
							</li>
							<li>
								<div class="ab-role-title">Sacred Geography &amp; Genealogy Contributors</div>
								<p class="ab-role-desc">Map ancient janapadas, rivers, hermitages, pilgrimage routes, and lesser-known dynasty branches onto our Atlas and Vamshavali Mind Map.</p>
							</li>
							<li>
								<div class="ab-role-title">Illustrators, Translators &amp; Audio Narrators</div>
								<p class="ab-role-desc">Bring chronicles to life through original artwork, regional Indian language editions, or calm spoken-word story narrations.</p>
							</li>
						</ul>
					</div>

					<div class="ab-form-wrap">
						<h3 style="font-size:17px;margin:0 0 18px;color:var(--bp-text-dark);">Contributor Nomination Form</h3>
						<form id="ais-nominate-form" novalidate>
							<input type="text" name="website_hp" class="ab-hp" tabindex="-1" autocomplete="off" aria-hidden="true">

							<div class="ab-form-grid">
								<div class="ab-field">
									<label for="ab-name" class="ab-label">Full Name *</label>
									<input type="text" id="ab-name" name="name" class="ab-input" placeholder="e.g., Ananya Sharma" required maxlength="120">
								</div>

								<div class="ab-field">
									<label for="ab-email" class="ab-label">Email Address *</label>
									<input type="email" id="ab-email" name="email" class="ab-input" placeholder="you@example.com" required maxlength="160">
								</div>

								<div class="ab-field">
									<label for="ab-role" class="ab-label">Contribution Area *</label>
									<select id="ab-role" name="role" class="ab-select" required>
										<option value="Storytelling & Epic Writing">Storytelling &amp; Epic Writing</option>
										<option value="Sanskrit & Scriptural Research">Sanskrit &amp; Scriptural Research</option>
										<option value="Genealogy & Chronology Mapping">Genealogy &amp; Chronology Mapping</option>
										<option value="Sacred Geography & Cartography">Sacred Geography &amp; Cartography</option>
										<option value="Original Artwork & Illustration">Original Artwork &amp; Illustration</option>
										<option value="Translations & Audio Narration">Translations &amp; Audio Narration</option>
									</select>
								</div>

								<div class="ab-field">
									<label for="ab-topics" class="ab-label">Epics / Topics of Interest</label>
									<input type="text" id="ab-topics" name="topics" class="ab-input" placeholder="e.g., Sabha Parva, Ramayana, Puranas" maxlength="200">
								</div>

								<div class="ab-field ab-field--full">
									<label for="ab-sample" class="ab-label">Portfolio, Blog, or Writing Sample URL (Optional)</label>
									<input type="url" id="ab-sample" name="sample_url" class="ab-input" placeholder="https://..." maxlength="300">
								</div>

								<div class="ab-field ab-field--full">
									<label for="ab-pitch" class="ab-label">Tell Us About Yourself &amp; What You’d Like to Contribute *</label>
									<textarea id="ab-pitch" name="pitch" class="ab-textarea" placeholder="Share a brief intro, your background or interest in Indian epics, and the stories or research you’d love to work on..." required maxlength="2000"></textarea>
								</div>
							</div>

							<div class="ab-submit-row">
								<button type="submit" id="ais-nominate-btn" class="ab-submit-btn">
									<span>Submit Nomination</span>
									<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
								</button>
								<span style="font-size:12px;color:#7c6044;">We review every nomination personally and reply by email.</span>
							</div>

							<div id="ais-nominate-status" class="ab-form-status" role="status" aria-live="polite"></div>
						</form>
					</div>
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
		var form = document.getElementById('ais-nominate-form');
		var btn = document.getElementById('ais-nominate-btn');
		var statusEl = document.getElementById('ais-nominate-status');
		var endpoint = <?php echo wp_json_encode( $nominate_api ); ?>;

		if (!form) return;

		form.addEventListener('submit', function(ev) {
			ev.preventDefault();
			if (!statusEl) return;

			var name = (form.name.value || '').trim();
			var email = (form.email.value || '').trim();
			var role = (form.role.value || '').trim();
			var topics = (form.topics.value || '').trim();
			var sampleUrl = (form.sample_url.value || '').trim();
			var pitch = (form.pitch.value || '').trim();
			var hp = (form.website_hp.value || '').trim();

			if (!name || !email || email.indexOf('@') === -1 || !pitch) {
				statusEl.className = 'ab-form-status is-err';
				statusEl.textContent = 'Please provide your name, a valid email address, and a brief note on what you would like to contribute.';
				return;
			}

			btn.disabled = true;
			statusEl.className = 'ab-form-status';
			statusEl.textContent = 'Submitting your nomination...';

			fetch(endpoint, {
				method: 'POST',
				headers: { 'Content-Type': 'application/json' },
				body: JSON.stringify({
					name: name,
					email: email,
					role: role,
					topics: topics,
					sample_url: sampleUrl,
					pitch: pitch,
					website_hp: hp
				})
			})
			.then(function(res) {
				return res.json().then(function(data) { return { ok: res.ok, data: data }; });
			})
			.then(function(result) {
				if (result.ok && result.data && result.data.success) {
					statusEl.className = 'ab-form-status is-ok';
					statusEl.textContent = result.data.message || 'Thank you! Your contributor nomination has been received. We will reach out by email soon.';
					form.reset();
				} else {
					statusEl.className = 'ab-form-status is-err';
					statusEl.textContent = (result.data && result.data.message) ? result.data.message : 'Unable to submit right now. Please email us directly at sales@techcognia.com.';
				}
			})
			.catch(function() {
				statusEl.className = 'ab-form-status is-err';
				statusEl.textContent = 'Network error submitting nomination. You can also write directly to sales@techcognia.com.';
			})
			.finally(function() {
				btn.disabled = false;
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
	<?php
	if ( function_exists( 'ais_render_razorpay_donate_modal' ) ) {
		ais_render_razorpay_donate_modal( 'about' );
	}
	?>
</body>
</html>
