<?php
/**
 * Ancient Indian Stories — The Bharatavarsha Project Portal Template
 * Inspired by LOTRProject.com (Chronicles, Genealogy Family Tree, Interactive Map, Timeline & Statistics)
 * Engineered for 0.000 CLS and 95-100 Mobile & Desktop Core Web Vitals.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$all_stories = ais_get_all_timelocation_stories();
$total_count = count( $all_stories );

// Determine default active tab & sort mode
$is_atlas_page = ais_is_explorer_page();
$active_tab    = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : ( $is_atlas_page ? 'map' : 'chronicles' );
if ( 'timeline' === $active_tab ) {
	$active_tab = 'map';
}
if ( ! in_array( $active_tab, array( 'chronicles', 'tree', 'map', 'stats' ), true ) ) {
	$active_tab = 'chronicles';
}

$current_sort = isset( $_GET['ais_sort'] ) ? sanitize_key( $_GET['ais_sort'] ) : 'action_asc';
if ( ! in_array( $current_sort, array( 'action_asc', 'narration_asc', 'latest' ), true ) ) {
	$current_sort = 'action_asc';
}

// Sort stories for initial server-side rendering
$display_stories = $all_stories;
if ( 'narration_asc' === $current_sort ) {
	usort( $display_stories, function( $a, $b ) {
		return intval( $a['narration_seq'] ) <=> intval( $b['narration_seq'] );
	} );
} elseif ( 'latest' === $current_sort ) {
	usort( $display_stories, function( $a, $b ) {
		return intval( $b['id'] ) <=> intval( $a['id'] );
	} );
}

// Count stories per era and per location type
$era_meta = array(
	'era-1-cosmic-dawn'         => array( 'short' => 'Era I: Cosmic Dawn', 'full' => 'Era I: Cosmic Dawn & Deva-Asura Wars', 'color' => '#c89128', 'count' => 0 ),
	'era-2-lunar-ancestors'     => array( 'short' => 'Era II: Lunar Dynasty', 'full' => 'Era II: Rajarshis & The Lunar Ancestors', 'color' => '#a83223', 'count' => 0 ),
	'era-3-rise-of-kurus'       => array( 'short' => 'Era III: Rise of Kurus', 'full' => 'Era III: Rise of the Kurus & The Great Epic', 'color' => '#1e5e63', 'count' => 0 ),
	'era-4-sarpa-satra'         => array( 'short' => 'Era IV: Sarpa Satra', 'full' => 'Era IV: Kuru Aftermath & The Snake Sacrifice', 'color' => '#7a3e24', 'count' => 0 ),
	'era-5-naimisharanya-frame' => array( 'short' => 'Era V: Naimisharanya', 'full' => 'Era V: The Frame Narration at Naimisharanya', 'color' => '#5b2c56', 'count' => 0 ),
);

$terrestrial_count = 0;
$celestial_count   = 0;
$journey_count     = 0;
$parva_counts      = array();

foreach ( $all_stories as $st ) {
	if ( isset( $era_meta[ $st['era_slug'] ] ) ) {
		$era_meta[ $st['era_slug'] ]['count']++;
	}
	if ( 'celestial' === $st['location_type'] ) {
		$celestial_count++;
	} else {
		$terrestrial_count++;
	}
	if ( ! empty( $st['waypoints'] ) && count( $st['waypoints'] ) > 1 ) {
		$journey_count++;
	}
	$p_label = $st['parva'];
	if ( ! isset( $parva_counts[ $p_label ] ) ) {
		$parva_counts[ $p_label ] = 0;
	}
	$parva_counts[ $p_label ]++;
}
arsort( $parva_counts );

// Spotlight story (Action #1 or first in sorted list)
$hero_story    = ! empty( $display_stories[0] ) ? $display_stories[0] : null;
$hero_img_src  = $hero_story && ! empty( $hero_story['thumbnail'] ) ? $hero_story['thumbnail'] : '';
$hero_srcset   = $hero_story && ! empty( $hero_story['srcset'] ) ? $hero_story['srcset'] : '';
$hero_sizes    = '(max-width: 767px) 280px, 210px';

// Map story IDs to quick lookup for Family Tree links
$story_by_id = array();
foreach ( $all_stories as $st ) {
	$story_by_id[ intval( $st['id'] ) ] = $st;
}

// Genealogical Family Tree Dataset (LOTRProject-style Vamshavali across Cosmic, Bhargava, Lunar & Kuru houses)
$genealogy_branches = array(
	array(
		'branch_id'    => 'cosmic-kashyapa',
		'branch_title' => 'I. Cosmic & Kashyapa Lineage (Devas, Asuras, Garudas & Nagas)',
		'branch_sub'   => 'From Hiranyagarbha & Lord Brahma to the Devas, Danavas, Garuda, Shesha, Vasuki, Takshaka & Sage Astika',
		'house_color'  => '#c89128',
		'generations'  => array(
			array(
				'gen_label' => 'Gen 1 · Primordial Origin',
				'nodes'     => array(
					array(
						'id'        => 'narayana-brahma',
						'name'      => 'Narayana & Lord Brahma',
						'title'     => 'Creator from Hiranyagarbha',
						'house'     => 'Cosmic Source',
						'relation'  => 'Birthed the Prajapatis & Saptarishis',
						'story_ids' => array( 28, 579, 35 ),
					),
				),
			),
			array(
				'gen_label' => 'Gen 2 · Prajapatis & Cosmic Parents',
				'nodes'     => array(
					array(
						'id'        => 'daksha',
						'name'      => 'Daksha Prajapati',
						'title'     => 'Progenitor of Dynasties',
						'house'     => 'Prajapati',
						'relation'  => 'Father of Aditi, Diti, Danu, Kadru & Vinata',
						'story_ids' => array( 579 ),
					),
					array(
						'id'        => 'kashyapa',
						'name'      => 'Maharishi Kashyapa',
						'title'     => 'Son of Marichi · Cosmic Father',
						'house'     => 'Saptarishi',
						'relation'  => 'Wedded Daksha’s daughters; father of Devas, Asuras, Garudas & Nagas',
						'story_ids' => array( 579, 358, 369 ),
					),
				),
			),
			array(
				'gen_label' => 'Gen 3 · The Four Rival Maternal Houses',
				'nodes'     => array(
					array(
						'id'        => 'aditi-devas',
						'name'      => 'Aditi → The 12 Adityas (Indra & Vivasvan)',
						'title'     => 'House of the Devas',
						'house'     => 'Deva Lineage',
						'relation'  => 'Churned the Ocean for Amrita; Vivasvan fathered Manu',
						'story_ids' => array( 579, 310, 388, 712 ),
					),
					array(
						'id'        => 'diti-danu-asuras',
						'name'      => 'Diti & Danu → Daityas & Danavas (Vrishaparvan)',
						'title'     => 'House of the Asuras',
						'house'     => 'Asura Lineage',
						'relation'  => 'Guided by Guru Shukracharya; King Vrishaparvan fathered Sharmishtha',
						'story_ids' => array( 579, 310, 784, 789 ),
					),
					array(
						'id'        => 'vinata-garuda',
						'name'      => 'Vinata → Aruna & Garuda (Suparna)',
						'title'     => 'Celestial Eagle & Vehicle of Vishnu',
						'house'     => 'Suparna Lineage',
						'relation'  => 'Won the Amrita from Indraloka to free mother Vinata from slavery',
						'story_ids' => array( 358, 369, 388 ),
					),
					array(
						'id'        => 'kadru-nagas',
						'name'      => 'Kadru → Shesha, Vasuki, Takshaka & Jaratkaru',
						'title'     => 'House of the Nagas (Serpents)',
						'house'     => 'Naga Lineage',
						'relation'  => 'Cursed by mother Kadru to burn in Janamejaya’s Sarpa Satra',
						'story_ids' => array( 358, 395, 414, 131, 453 ),
					),
				),
			),
			array(
				'gen_label' => 'Gen 4 · The Savior of the Nagas',
				'nodes'     => array(
					array(
						'id'        => 'jaratkaru-couple',
						'name'      => 'Rishi Jaratkaru & Naga Princess Jaratkaru',
						'title'     => 'Sacred Union of Sage & Serpent',
						'house'     => 'Yayavara-Naga Union',
						'relation'  => 'Sister of Naga King Vasuki wedded ascetic Jaratkaru to save both lineages',
						'story_ids' => array( 395, 277 ),
					),
					array(
						'id'        => 'astika',
						'name'      => 'Sage Astika',
						'title'     => 'Nephew of Vasuki · Redeemer of the Sarpa Satra',
						'house'     => 'Yayavara-Naga',
						'relation'  => 'Halted Emperor Janamejaya’s Snake Sacrifice & saved Takshaka',
						'story_ids' => array( 277, 131, 453 ),
					),
				),
			),
		),
	),
	array(
		'branch_id'    => 'bhargava-angiras',
		'branch_title' => 'II. House of Bhrigu & Angiras (The Great Rishis & Preceptors)',
		'branch_sub'   => 'The priestly houses of Shukracharya, Brihaspati, Chyavana, Ruru & Ayoda-Dhaumya that shaped royal destiny',
		'house_color'  => '#7a3e24',
		'generations'  => array(
			array(
				'gen_label' => 'Gen 1 · Founders of the Priestly Houses',
				'nodes'     => array(
					array(
						'id'        => 'bhrigu-puloma',
						'name'      => 'Maharishi Bhrigu & Puloma',
						'title'     => 'Founder of the Bhargava Line',
						'house'     => 'Bhargava Lineage',
						'relation'  => 'Parents of Chyavana & ancestors of Ruru and Parashurama',
						'story_ids' => array( 154 ),
					),
					array(
						'id'        => 'shukracharya',
						'name'      => 'Kavya Shukracharya',
						'title'     => 'Master of Mritasanjivani · Guru of Asuras',
						'house'     => 'Bhargava Lineage',
						'relation'  => 'Father of Queen Devayani; grandfather of Yadu & Turvasu',
						'story_ids' => array( 784, 789, 802 ),
					),
					array(
						'id'        => 'brihaspati-kacha',
						'name'      => 'Brihaspati → Kacha',
						'title'     => 'Preceptor of the Devas & His Devoted Son',
						'house'     => 'Angirasa Lineage',
						'relation'  => 'Kacha learned the Mritasanjivani mantra from Shukracharya',
						'story_ids' => array( 784 ),
					),
				),
			),
			array(
				'gen_label' => 'Gen 2 · Descendants & Gurukula Preceptors',
				'nodes'     => array(
					array(
						'id'        => 'chyavana-ruru',
						'name'      => 'Chyavana & Sukanya → Pramati → Ruru & Pramadvara',
						'title'     => 'Bhargava Line of Ahimsa',
						'house'     => 'Bhargava Lineage',
						'relation'  => 'Ruru gave half his life to revive Pramadvara & learned Ahimsa from Sage Dundubha',
						'story_ids' => array( 154, 243 ),
					),
					array(
						'id'        => 'dhaumya-utanka',
						'name'      => 'Ayoda-Dhaumya → Aruni, Upamanyu & Veda → Utanka',
						'title'     => 'The Gurukula Lineage of Devotion',
						'house'     => 'Dhaumya Gurukula',
						'relation'  => 'Utanka defied Takshaka in Nagaloka & urged Janamejaya to begin the Sarpa Satra',
						'story_ids' => array( 84, 85, 91, 131 ),
					),
				),
			),
		),
	),
	array(
		'branch_id'    => 'lunar-paurava-kuru',
		'branch_title' => 'III. The Lunar, Paurava, Bharata & Kuru Royal Dynasty (Chandravamsha)',
		'branch_sub'   => 'Unbroken royal genealogy from Manu, Pururavas & Yayati to Shakuntala, Emperor Bharata, Kuru, the Pandavas, Parikshit & Janamejaya',
		'house_color'  => '#a83223',
		'generations'  => array(
			array(
				'gen_label' => 'Gen 1–3 · Dawn of the Lunar Dynasty at Pratishthana',
				'nodes'     => array(
					array(
						'id'        => 'manu-ila',
						'name'      => 'Vivasvan → Vaivasvata Manu → Ila & Budha',
						'title'     => 'Progenitor of Humanity & Lunar Origins',
						'house'     => 'Solar-Lunar Bridge',
						'relation'  => 'Parents of Emperor Pururavas, first ruler of Pratishthana',
						'story_ids' => array( 579, 823 ),
					),
					array(
						'id'        => 'pururavas-nahusha',
						'name'      => 'Pururavas & Urvashi → Ayus → King Nahusha',
						'title'     => 'Early Emperors of Pratishthana',
						'house'     => 'Chandravamsha',
						'relation'  => 'Nahusha fathered Yati and Emperor Yayati',
						'story_ids' => array( 579, 823 ),
					),
				),
			),
			array(
				'gen_label' => 'Gen 4–5 · Emperor Yayati, His Two Queens & Five Royal Sons',
				'nodes'     => array(
					array(
						'id'        => 'yayati-devayani',
						'name'      => 'Emperor Yayati + Queen Devayani',
						'title'     => 'Daughter of Shukracharya',
						'house'     => 'Chandravamsha-Bhargava',
						'relation'  => 'Parents of Yadu (progenitor of Yadavas & Lord Krishna) and Turvasu',
						'story_ids' => array( 789, 802, 603, 815 ),
					),
					array(
						'id'        => 'yayati-sharmishtha',
						'name'      => 'Emperor Yayati + Princess Sharmishtha',
						'title'     => 'Daughter of Asura King Vrishaparvan',
						'house'     => 'Chandravamsha',
						'relation'  => 'Parents of Druhyu, Anu, and youngest son Emperor Puru',
						'story_ids' => array( 789, 802, 603 ),
					),
					array(
						'id'        => 'emperor-puru',
						'name'      => 'Emperor Puru',
						'title'     => 'Heir of Bharatavarsha & Founder of the Pauravas',
						'house'     => 'Paurava Dynasty',
						'relation'  => 'Bore Yayati’s old age for 1,000 years; crowned Emperor at Pratishthana',
						'story_ids' => array( 802, 603, 823 ),
					),
				),
			),
			array(
				'gen_label' => 'Gen 6–8 · Shakuntala, Dushmanta & Emperor Bharata',
				'nodes'     => array(
					array(
						'id'        => 'vishwamitra-menaka',
						'name'      => 'Rishi Vishwamitra + Apsara Menaka',
						'title'     => 'Parents of Shakuntala on the Malini River',
						'house'     => 'Kaushika-Celestial',
						'relation'  => 'Infant Shakuntala was sheltered by birds and raised by Sage Kanva',
						'story_ids' => array( 712 ),
					),
					array(
						'id'        => 'dushmanta-shakuntala',
						'name'      => 'King Dushmanta + Queen Shakuntala',
						'title'     => 'Paurava Monarch & Heroine of Satya (Truth)',
						'house'     => 'Paurava Dynasty',
						'relation'  => 'Wedded at Kanva Ashrama; united by celestial voice at the royal court',
						'story_ids' => array( 712, 606, 773 ),
					),
					array(
						'id'        => 'emperor-bharata',
						'name'      => 'Chakravartin Emperor Bharata (Sarvadamana)',
						'title'     => 'Founder of Bharatavarsha · Adopted Bhumanyu',
						'house'     => 'Bharata Dynasty',
						'relation'  => 'Valued merit over bloodline; adopted Bhumanyu via Sage Bharadwaja',
						'story_ids' => array( 606, 773, 823 ),
					),
				),
			),
			array(
				'gen_label' => 'Gen 9–12 · Hastinapura, King Kuru, Shantanu & Ved Vyasa',
				'nodes'     => array(
					array(
						'id'        => 'hasti-samvarana-kuru',
						'name'      => 'Bhumanyu → King Hasti → Samvarana & Tapati → King Kuru',
						'title'     => 'Founders of Hastinapura & Kurukshetra',
						'house'     => 'Kuru Dynasty',
						'relation'  => 'King Hasti built Hastinapura; King Kuru sanctified Samanta Panchaka (Kurukshetra)',
						'story_ids' => array( 823, 61 ),
					),
					array(
						'id'        => 'vyasa-satyavati',
						'name'      => 'King Uparichara Vasu → Satyavati + Rishi Parashara → Maharishi Ved Vyasa',
						'title'     => 'Author & Grandfather of the Mahabharata',
						'house'     => 'Chedi-Vasishtha-Kuru',
						'relation'  => 'Born on a Yamuna island; fathered Dhritarashtra & Pandu; dictated the Epic to Lord Ganesha',
						'story_ids' => array( 582, 35, 537 ),
					),
					array(
						'id'        => 'shantanu-pandu',
						'name'      => 'King Shantanu (Bhishma, Chitrangada, Vichitravirya) → Dhritarashtra & Pandu',
						'title'     => 'The Divided Throne of Hastinapura',
						'house'     => 'Kuru Dynasty',
						'relation'  => 'Fathers of the 100 Kauravas and the 5 Pandavas',
						'story_ids' => array( 823, 582, 537 ),
					),
				),
			),
			array(
				'gen_label' => 'Gen 13–16 · The Pandavas, Abhimanyu, Parikshit & Emperor Janamejaya',
				'nodes'     => array(
					array(
						'id'        => 'pandavas-draupadi',
						'name'      => 'The Five Pandavas (Yudhisthira, Bhima, Arjuna, Nakula, Sahadeva) & Draupadi',
						'title'     => 'Rulers of Indraprastha & Victors of Kurukshetra',
						'house'     => 'Pandava-Kuru',
						'relation'  => 'Guided by Lord Krishna; Arjuna & Subhadra fathered Abhimanyu',
						'story_ids' => array( 61, 537 ),
					),
					array(
						'id'        => 'abhimanyu-parikshit',
						'name'      => 'Abhimanyu & Uttara → Emperor Parikshit',
						'title'     => 'Post-War Sovereign of Hastinapura',
						'house'     => 'Kuru Dynasty',
						'relation'  => 'Ruled 60 years; cursed by Sage Sringin and slain by Naga King Takshaka',
						'story_ids' => array( 537, 414 ),
					),
					array(
						'id'        => 'emperor-janamejaya',
						'name'      => 'Emperor Janamejaya (with brothers Srutasena, Ugrasena & Bhimasena)',
						'title'     => 'Conqueror of Takshashila · Patron of the First Mahabharata Recitation',
						'house'     => 'Kuru Dynasty',
						'relation'  => 'Performed the Sarpa Satra to avenge Parikshit; heard Vaisampayana recite Vyasa’s Epic',
						'story_ids' => array( 823, 79, 131, 453, 501, 5 ),
					),
				),
			),
		),
	),
);

$home_url       = home_url( '/' );
$atlas_url      = ais_get_explorer_page_url();
$game_page      = function_exists( 'ais_get_kojd_game_page_url' ) ? ais_get_kojd_game_page_url() : home_url( '/kingdoms-of-jambudvipa/' );
$game_url       = defined( 'AIS_KOJD_GAME_URL' ) ? AIS_KOJD_GAME_URL : 'https://kojd.ancientindianstories.com/';
$game_cover_url = 'https://kojd.ancientindianstories.com/images/og-cover.jpg';
$logo_url       = function_exists( 'ais_get_official_logo_url' ) ? ais_get_official_logo_url() : home_url( '/wp-content/uploads/2022/11/cropped-20221119_145455_0000-1.jpg' );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo esc_html( get_bloginfo( 'name' ) ); ?> — The Bharatavarsha Legendarium Project</title>
	<meta name="description" content="Explore Ancient Indian Epics from the Mahabharata, Ramayana, Vedas, and Puranas by Genealogy (Vamshavali), Sacred Geography Map of Bharatavarsha, and play Kingdoms of Jambudvipa free in your browser.">
	<link rel="canonical" href="<?php echo esc_url( $is_atlas_page ? $atlas_url : $home_url ); ?>">
	<link rel="icon" type="image/jpeg" href="<?php echo esc_url( $logo_url ); ?>">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link rel="preconnect" href="https://kojd.ancientindianstories.com">
	<link href="<?php echo esc_url( defined( 'AIS_GOOGLE_FONTS_URL' ) ? AIS_GOOGLE_FONTS_URL : 'https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap' ); ?>" rel="stylesheet">
	<link rel="preload" as="image" href="<?php echo esc_url( $game_cover_url ); ?>" fetchpriority="high">
	<style id="ais-lotr-critical-css">
		/* ==========================================================================
		   THE BHARATAVARSHA PROJECT (INSPIRED BY LOTRPROJECT.COM)
		   Zero-CLS, Mobile-First Cartographic & Genealogical Design System
		   ========================================================================== */
		/* Metric-matched fallback faces to minimize layout shift while web fonts load */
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
			--bp-bg-obsidian: #140b07;
			--bp-bg-mahogany: #22120b;
			--bp-bg-parchment: #faf4e8;
			--bp-bg-sand: #f1e5ce;
			--bp-bg-card: #fffdf9;
			--bp-gold: #c89128;
			--bp-gold-bright: #eab84b;
			--bp-gold-light: #f6d889;
			--bp-gold-pale: #f9efd8;
			--bp-crimson: #8f2416;
			--bp-crimson-bright: #b83220;
			--bp-teal: #14494d;
			--bp-teal-pale: #e6f2f2;
			--bp-text-dark: #1f110a;
			--bp-text-muted: #563a26;
			--bp-text-light: #fbf5e9;
			--bp-border-light: #dcc69e;
			--bp-border-gold: rgba(200, 145, 40, 0.48);
			/* Aligned with kojd.ancientindianstories.com: Cinzel (600, 700, 800) & Plus Jakarta Sans (400, 500, 600, 700) */
			--bp-font-display: 'Cinzel', 'Cinzel Fallback', Georgia, serif;
			--bp-font-serif: 'Plus Jakarta Sans', 'Plus Jakarta Sans Fallback', system-ui, -apple-system, sans-serif;
			--bp-font-sans: 'Plus Jakarta Sans', 'Plus Jakarta Sans Fallback', system-ui, -apple-system, sans-serif;
		}

		h1, h2, h3, .font-regal {
			font-family: var(--bp-font-display);
		}

		*, *::before, *::after {
			box-sizing: border-box;
		}

		html, body {
			margin: 0 !important;
			margin-top: 0 !important;
			padding: 0 !important;
			padding-top: 0 !important;
			background-color: var(--bp-bg-parchment) !important;
			color: var(--bp-text-dark) !important;
			font-family: var(--bp-font-sans) !important;
			line-height: 1.5;
			-webkit-font-smoothing: antialiased;
			overflow-x: hidden;
		}

		/* Hide any stray legacy theme wrappers, WP admin bar, or top banners if injected */
		#wrapper, #header, #subheader, #page, #footer, #wpadminbar, .ais-header-ribbon, .site-header {
			display: none !important;
			height: 0 !important;
			margin: 0 !important;
			padding: 0 !important;
		}

		/* Ensure the first visible element is always .bp-masthead at the very top */
		body.bp-lotr-portal > *:not(.bp-masthead):not(.bp-hero-banner):not(.bp-main):not(.bp-footer):not(script):not(style):not(link) {
			display: none !important;
		}

		/* 1. STICKY LOTRPROJECT-STYLE MASTHEAD & MODULE NAVIGATION */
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

		.bp-footer-logo-img {
			width: 64px;
			height: 44px;
			aspect-ratio: 500 / 345;
			object-fit: contain;
			display: block;
			flex-shrink: 0;
			border: none !important;
			background: transparent !important;
		}

		.bp-brand-text {
			display: flex;
			flex-direction: column;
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

		.bp-brand-sub {
			font-size: 11px;
			color: #d6c3a5;
			letter-spacing: 0.04em;
			display: block;
		}

		/* Clean Frameless Editorial Underline Navigation (Zero Boxes) */
		.bp-module-nav {
			display: flex;
			align-items: center;
			gap: 24px;
			padding: 0;
			background: transparent;
			border: none;
			border-radius: 0;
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
			border-radius: 0;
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
			background: transparent;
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
			background: transparent;
			border: none;
			color: var(--bp-gold-light) !important;
			font-weight: 600;
			box-shadow: none;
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
			padding: 0;
			margin-left: 1px;
			background: transparent;
			color: rgba(246, 216, 137, 0.6);
			font-weight: 600;
			font-variant-numeric: tabular-nums;
			transition: color 0.18s ease;
		}

		.bp-nav-tab.is-active .bp-nav-badge {
			background: transparent;
			color: rgba(246, 216, 137, 0.85);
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
			font-weight: 500;
		}

		.bp-nav-link-secondary:hover {
			color: var(--bp-gold-light) !important;
		}

		/* 2. FRAMELESS EDITORIAL HERO BANNER — KINGDOMS OF JAMBUDVIPA PROMO (ZERO BOXES) */
		.bp-hero-banner {
			background:
				radial-gradient(ellipse 52% 85% at 74% 50%, rgba(200, 145, 40, 0.12) 0%, transparent 70%),
				#000000 !important;
			border-bottom: 1px solid rgba(200, 145, 40, 0.32);
			color: var(--bp-text-light);
			padding: 36px 20px 38px;
		}

		.bp-container {
			max-width: 1360px;
			margin: 0 auto;
		}

		.bp-hero-grid {
			display: grid;
			grid-template-columns: 1.12fr 0.96fr;
			gap: 40px;
			align-items: center;
		}

		.bp-eyebrow {
			display: inline-flex;
			align-items: center;
			gap: 10px;
			font-size: 11px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.16em;
			color: var(--bp-gold-bright);
			background: transparent;
			border: none;
			padding: 0;
			border-radius: 0;
			margin-bottom: 12px;
		}

		.bp-eyebrow::before {
			content: '';
			width: 24px;
			height: 1px;
			background: linear-gradient(90deg, transparent 0%, var(--bp-gold-light) 100%);
			flex-shrink: 0;
		}

		.bp-hero-live-dot {
			width: 7px;
			height: 7px;
			border-radius: 50%;
			background: #10b981;
			box-shadow: 0 0 8px rgba(16, 185, 129, 0.8);
			flex-shrink: 0;
		}

		.bp-hero-title {
			font-family: var(--bp-font-display);
			font-size: clamp(26px, 3.4vw, 42px);
			font-weight: 800;
			line-height: 1.14;
			letter-spacing: 0.02em;
			color: #fffdf8;
			margin: 0 0 12px 0;
		}

		.bp-hero-title span {
			color: var(--bp-gold-light);
		}

		.bp-hero-desc {
			font-family: var(--bp-font-sans);
			font-size: clamp(14px, 1.45vw, 15.5px);
			font-weight: 400;
			line-height: 1.68;
			color: #cfc3af;
			margin: 0 0 22px 0;
			max-width: 610px;
		}

		.bp-hero-desc em {
			color: #f2e4ca;
			padding-right: 0.1em;
		}

		.bp-hero-actions {
			display: flex;
			align-items: center;
			flex-wrap: wrap;
			gap: 18px 26px;
			margin-bottom: 22px;
		}

		.bp-hero-launch-btn {
			position: relative;
			overflow: hidden;
			display: inline-flex;
			align-items: center;
			gap: 12px;
			padding: 7px 22px 7px 8px;
			border-radius: 999px;
			background: linear-gradient(135deg, #f6d884 0%, #d89b2b 58%, #b37416 100%);
			color: #140b07 !important;
			text-decoration: none !important;
			box-shadow:
				inset 0 1px 0 rgba(255, 252, 235, 0.62),
				0 0 0 1px rgba(246, 216, 137, 0.35),
				0 10px 28px -6px rgba(208, 148, 38, 0.48);
			transition: transform 0.22s cubic-bezier(0.2, 0.8, 0.2, 1), box-shadow 0.22s ease, filter 0.22s ease;
		}

		.bp-hero-launch-btn::before {
			content: '';
			position: absolute;
			top: 0;
			left: -120%;
			width: 60%;
			height: 100%;
			background: linear-gradient(110deg, transparent 0%, rgba(255, 252, 235, 0.42) 50%, transparent 100%);
			transition: left 0.55s cubic-bezier(0.2, 0.8, 0.2, 1);
			pointer-events: none;
		}

		.bp-hero-launch-btn:hover {
			transform: translateY(-2px);
			filter: brightness(1.05);
			box-shadow:
				inset 0 1px 0 rgba(255, 252, 235, 0.75),
				0 0 0 1px rgba(246, 216, 137, 0.65),
				0 14px 36px -4px rgba(216, 155, 43, 0.62);
		}

		.bp-hero-launch-btn:hover::before {
			left: 145%;
		}

		.bp-hero-launch-orb {
			width: 34px;
			height: 34px;
			border-radius: 50%;
			background: #140b07;
			color: var(--bp-gold-light);
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
			box-shadow: inset 0 1px 2px rgba(246, 216, 137, 0.28), 0 2px 6px rgba(0, 0, 0, 0.35);
			transition: transform 0.22s cubic-bezier(0.2, 0.8, 0.2, 1);
		}

		.bp-hero-launch-orb svg {
			width: 13px;
			height: 13px;
			margin-left: 2px;
		}

		.bp-hero-launch-btn:hover .bp-hero-launch-orb {
			transform: scale(1.07);
		}

		.bp-hero-launch-text {
			display: inline-flex;
			align-items: center;
			gap: 10px;
		}

		.bp-hero-launch-primary {
			font-family: var(--bp-font-display);
			font-size: 14px;
			font-weight: 800;
			letter-spacing: 0.055em;
			text-transform: uppercase;
			color: #140b07;
			line-height: 1;
		}

		.bp-hero-launch-sep {
			width: 1px;
			height: 14px;
			background: rgba(20, 11, 7, 0.28);
			flex-shrink: 0;
		}

		.bp-hero-launch-sub {
			font-family: var(--bp-font-sans);
			font-size: 12px;
			font-weight: 600;
			letter-spacing: 0.015em;
			color: rgba(20, 11, 7, 0.82);
			line-height: 1;
		}

		.bp-hero-more-link {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			background: transparent;
			color: var(--bp-gold-light) !important;
			font-size: 13.5px;
			font-weight: 600;
			letter-spacing: 0.025em;
			padding: 4px 0 5px;
			border: none;
			border-bottom: 1px solid rgba(246, 216, 137, 0.45);
			text-decoration: none !important;
			transition: color 0.18s ease, border-color 0.18s ease;
		}

		.bp-hero-more-link svg {
			width: 15px;
			height: 15px;
			transition: transform 0.18s ease;
		}

		.bp-hero-more-link:hover {
			color: #ffffff !important;
			border-bottom-color: var(--bp-gold-light);
		}

		.bp-hero-more-link:hover svg {
			transform: translateX(4px);
		}

		.bp-hero-meta-strip {
			display: flex;
			align-items: center;
			flex-wrap: wrap;
			gap: 10px 16px;
			font-size: 12px;
			font-weight: 500;
			color: #9e9079;
			letter-spacing: 0.02em;
		}

		.bp-hero-meta-strip strong {
			color: var(--bp-gold-light);
			font-weight: 600;
		}

		.bp-hero-meta-dot {
			width: 3px;
			height: 3px;
			border-radius: 50%;
			background: rgba(200, 145, 40, 0.5);
			flex-shrink: 0;
		}

		/* Frameless Game Artwork Showcase (Right Column — LCP Element with Fixed Aspect Ratio) */
		.bp-game-showcase {
			display: flex;
			flex-direction: column;
			gap: 10px;
			border-left: 1px solid rgba(200, 145, 40, 0.22);
			padding-left: 36px;
		}

		.bp-game-artwork-link {
			position: relative;
			display: block;
			width: 100%;
			aspect-ratio: 1200 / 630;
			border-radius: 12px;
			overflow: hidden;
			background: #0d121f;
			box-shadow: 0 20px 48px rgba(0, 0, 0, 0.78), 0 0 0 1px rgba(200, 145, 40, 0.2);
		}

		.bp-game-artwork-link img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			display: block;
			transition: transform 0.4s cubic-bezier(0.2, 0.8, 0.2, 1);
		}

		.bp-game-artwork-link:hover img {
			transform: scale(1.03);
		}

		.bp-game-era-caption {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			font-size: 11.5px;
			color: #a69984;
			letter-spacing: 0.02em;
		}

		.bp-game-era-caption strong {
			color: var(--bp-gold-light);
			font-weight: 600;
		}

		/* 3. MAIN WORKSPACE PANELS (TABS) */
		.bp-main {
			max-width: 1360px;
			margin: 0 auto;
			padding: 22px 16px 56px;
			min-height: 70vh;
		}

		.bp-panel {
			display: none;
		}

		.bp-panel.is-active {
			display: block;
		}

		/* ==========================================================================
		   PANEL 1: CHRONICLES & STORY ARCHIVE (FRAMELESS EDITORIAL TOOLBAR & GALLERY)
		   ========================================================================== */
		.bp-toolbar {
			background: transparent;
			border: none;
			border-bottom: 1px solid rgba(139, 98, 48, 0.22);
			border-radius: 0;
			padding: 4px 0 14px;
			margin-bottom: 24px;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 16px 24px;
			flex-wrap: wrap;
			box-shadow: none;
		}

		.bp-sort-group {
			display: flex;
			align-items: center;
			gap: 22px;
			flex-wrap: wrap;
		}

		.bp-filter-btn {
			position: relative;
			appearance: none;
			background: transparent;
			border: none;
			color: #6b523c !important;
			font-family: var(--bp-font-sans);
			font-size: 13.5px;
			font-weight: 500;
			letter-spacing: 0.01em;
			padding: 8px 0;
			border-radius: 0;
			cursor: pointer;
			text-decoration: none !important;
			display: inline-flex;
			align-items: center;
			gap: 7px;
			min-height: 36px;
			transition: color 0.18s ease;
		}

		.bp-filter-btn svg {
			width: 15px;
			height: 15px;
			flex-shrink: 0;
			opacity: 0.65;
			transition: opacity 0.18s ease;
		}

		.bp-filter-btn::after {
			content: '';
			position: absolute;
			left: 0;
			right: 0;
			bottom: 0;
			height: 2px;
			background: var(--bp-crimson);
			border-radius: 2px;
			transform: scaleX(0);
			opacity: 0;
			transition: transform 0.2s cubic-bezier(0.2, 0.8, 0.2, 1), opacity 0.2s ease;
		}

		.bp-filter-btn:hover {
			color: var(--bp-text-dark) !important;
		}

		.bp-filter-btn:hover svg {
			opacity: 1;
		}

		.bp-filter-btn.is-active {
			background: transparent;
			border: none;
			color: var(--bp-text-dark) !important;
			font-weight: 700;
		}

		.bp-filter-btn.is-active svg {
			opacity: 1;
			color: var(--bp-crimson);
		}

		.bp-filter-btn.is-active::after {
			transform: scaleX(1);
			opacity: 1;
		}

		.bp-toolbar-sep {
			width: 1px;
			height: 18px;
			background: rgba(139, 98, 48, 0.24);
			flex-shrink: 0;
		}

		.bp-era-select-wrap {
			position: relative;
			display: inline-flex;
			align-items: center;
		}

		.bp-era-select {
			appearance: none;
			-webkit-appearance: none;
			background: transparent;
			border: none;
			border-bottom: 1px solid rgba(139, 98, 48, 0.3);
			border-radius: 0;
			color: var(--bp-text-dark);
			font-family: var(--bp-font-sans);
			font-size: 13px;
			font-weight: 600;
			padding: 7px 26px 7px 2px;
			cursor: pointer;
			min-height: 36px;
			transition: border-color 0.18s ease, color 0.18s ease;
		}

		.bp-era-select:hover,
		.bp-era-select:focus {
			outline: none;
			border-bottom-color: var(--bp-crimson);
		}

		.bp-era-chevron {
			position: absolute;
			right: 4px;
			width: 14px;
			height: 14px;
			color: #7c6044;
			pointer-events: none;
		}

		.bp-toolbar-right {
			display: flex;
			align-items: center;
			gap: 18px;
			flex: 0 1 auto;
		}

		.bp-results-count {
			font-size: 12px;
			font-weight: 600;
			color: #7d6247;
			white-space: nowrap;
			font-variant-numeric: tabular-nums;
		}

		.bp-search-box {
			position: relative;
			width: 280px;
			max-width: 100%;
		}

		.bp-search-input {
			width: 100%;
			padding: 7px 10px 7px 30px;
			border-radius: 0;
			border: none;
			border-bottom: 1px solid rgba(139, 98, 48, 0.32);
			background: transparent;
			color: var(--bp-text-dark);
			font-family: var(--bp-font-sans);
			font-size: 13.5px;
			min-height: 36px;
			transition: border-color 0.18s ease;
		}

		.bp-search-input::placeholder {
			color: #8c7258;
		}

		.bp-search-input:focus {
			outline: none;
			border-bottom-color: var(--bp-crimson);
		}

		.bp-search-icon {
			position: absolute;
			left: 4px;
			top: 50%;
			transform: translateY(-50%);
			width: 15px;
			height: 15px;
			color: #85694e;
			pointer-events: none;
		}

		.bp-empty-state {
			display: none;
			text-align: center;
			padding: 52px 20px;
			color: var(--bp-text-muted);
		}

		.bp-empty-state.is-visible {
			display: block;
		}

		.bp-empty-reset {
			appearance: none;
			background: transparent;
			border: none;
			border-bottom: 1px solid var(--bp-crimson);
			color: var(--bp-crimson);
			font-family: var(--bp-font-sans);
			font-size: 13px;
			font-weight: 700;
			padding: 2px 0;
			margin-top: 10px;
			cursor: pointer;
		}

		/* Zero-CLS Story Grid (Deterministic 4-Column Desktop, 3-Column Laptop, 2-Column Tablet, 1-Column Mobile) */
		.bp-stories-grid {
			display: grid;
			grid-template-columns: repeat(4, minmax(0, 1fr));
			gap: 20px;
		}

		.bp-story-card {
			background: var(--bp-bg-card);
			border: 1px solid rgba(168, 134, 84, 0.22);
			border-radius: 12px;
			overflow: hidden;
			display: flex;
			flex-direction: column;
			box-shadow: 0 2px 12px rgba(31, 17, 10, 0.04);
			transition: transform 0.24s cubic-bezier(0.2, 0.8, 0.2, 1), box-shadow 0.24s ease, border-color 0.24s ease;
		}

		.bp-story-card:hover {
			transform: translateY(-4px);
			border-color: rgba(200, 145, 40, 0.48);
			box-shadow: 0 18px 36px -10px rgba(31, 17, 10, 0.14);
		}

		.bp-story-card:nth-child(n+5) {
			content-visibility: auto;
			contain-intrinsic-size: auto 360px;
		}

		.bp-card-thumb {
			position: relative;
			width: 100%;
			aspect-ratio: 16 / 9;
			background: radial-gradient(circle at 50% 45%, #3a1d11 0%, #140a06 100%);
			overflow: hidden;
			display: block;
		}

		.bp-card-thumb img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			display: block;
			transition: transform 0.45s cubic-bezier(0.2, 0.8, 0.2, 1);
		}

		.bp-story-card:hover .bp-card-thumb img {
			transform: scale(1.045);
		}

		.bp-card-art-fallback {
			width: 100%;
			height: 100%;
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			padding: 16px;
			text-align: center;
			background:
				radial-gradient(circle at 50% 50%, rgba(200, 145, 40, 0.22) 0%, transparent 65%),
				linear-gradient(135deg, #1d0e08 0%, #2d160d 50%, #120905 100%);
			color: var(--bp-gold-light);
		}

		.bp-card-art-fallback-emblem {
			font-size: 32px;
			line-height: 1;
			margin-bottom: 6px;
			opacity: 0.85;
		}

		.bp-card-art-fallback-loc {
			font-family: var(--bp-font-display);
			font-size: 13px;
			font-weight: 700;
			letter-spacing: 0.05em;
			color: #f6e3ba;
			max-width: 90%;
		}

		.bp-card-badges {
			position: absolute;
			top: 10px;
			left: 10px;
			right: 10px;
			display: flex;
			justify-content: space-between;
			align-items: center;
			gap: 8px;
			pointer-events: none;
		}

		.bp-badge-seq {
			background: rgba(14, 9, 6, 0.72);
			-webkit-backdrop-filter: blur(8px);
			backdrop-filter: blur(8px);
			color: var(--bp-gold-light);
			border: 1px solid rgba(246, 216, 137, 0.28);
			font-size: 11px;
			font-weight: 700;
			letter-spacing: 0.04em;
			font-variant-numeric: tabular-nums;
			padding: 3px 9px;
			border-radius: 999px;
		}

		.bp-badge-nar {
			background: rgba(14, 9, 6, 0.62);
			-webkit-backdrop-filter: blur(8px);
			backdrop-filter: blur(8px);
			color: rgba(251, 245, 233, 0.88);
			border: 1px solid rgba(255, 255, 255, 0.14);
			font-size: 10.5px;
			font-weight: 600;
			letter-spacing: 0.03em;
			font-variant-numeric: tabular-nums;
			padding: 3px 9px;
			border-radius: 999px;
		}

		.bp-card-body {
			padding: 15px 16px 14px;
			display: flex;
			flex-direction: column;
			flex: 1;
		}

		.bp-card-parva {
			font-size: 10px;
			font-weight: 700;
			color: var(--bp-crimson);
			text-transform: uppercase;
			letter-spacing: 0.08em;
			margin-bottom: 5px;
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
		}

		.bp-card-title {
			font-family: var(--bp-font-display);
			font-size: 15.5px;
			font-weight: 700;
			line-height: 1.35;
			margin: 0 0 7px 0;
		}

		.bp-card-title a {
			color: var(--bp-text-dark) !important;
			text-decoration: none !important;
			transition: color 0.18s ease;
		}

		.bp-card-title a:hover {
			color: var(--bp-crimson) !important;
		}

		.bp-card-location {
			display: flex;
			align-items: center;
			gap: 5px;
			font-size: 12px;
			font-weight: 500;
			color: #7c6044;
			margin-bottom: 10px;
			white-space: nowrap;
			overflow: hidden;
			text-overflow: ellipsis;
		}

		.bp-card-location svg {
			width: 13px;
			height: 13px;
			flex-shrink: 0;
			color: var(--bp-gold);
		}

		.bp-card-location span {
			overflow: hidden;
			text-overflow: ellipsis;
		}

		.bp-card-summary {
			font-family: var(--bp-font-sans);
			font-size: 13px;
			font-weight: 400;
			line-height: 1.6;
			color: #4a3728;
			margin: 0 0 14px 0;
			flex: 1;
			display: -webkit-box;
			-webkit-line-clamp: 3;
			-webkit-box-orient: vertical;
			overflow: hidden;
		}

		.bp-card-footer {
			padding-top: 12px;
			border-top: 1px solid rgba(168, 134, 84, 0.18);
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			font-size: 12px;
		}

		.bp-card-chars {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			color: #7a5e44;
			font-weight: 500;
			overflow: hidden;
			max-width: 72%;
		}

		.bp-card-chars svg {
			width: 13px;
			height: 13px;
			flex-shrink: 0;
			opacity: 0.7;
		}

		.bp-card-chars span {
			overflow: hidden;
			text-overflow: ellipsis;
			white-space: nowrap;
		}

		.bp-card-read {
			display: inline-flex;
			align-items: center;
			gap: 4px;
			color: var(--bp-crimson) !important;
			font-weight: 700;
			font-size: 12.5px;
			text-decoration: none !important;
			white-space: nowrap;
			transition: color 0.18s ease;
		}

		.bp-card-read svg {
			width: 13px;
			height: 13px;
			transition: transform 0.18s ease;
		}

		.bp-story-card:hover .bp-card-read svg {
			transform: translateX(3px);
		}

		/* ==========================================================================
		   PANEL 2: GENEALOGICAL FAMILY TREE (VAMSHAVALI — LOTRPROJECT CORE FEATURE)
		   ========================================================================== */
		.bp-tree-intro {
			background: linear-gradient(135deg, #1b0e09 0%, #2c170f 100%);
			border: 2px solid var(--bp-gold);
			border-radius: 14px;
			padding: 18px 22px;
			color: var(--bp-text-light);
			margin-bottom: 20px;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 16px;
			flex-wrap: wrap;
		}

		.bp-tree-branch {
			background: var(--bp-bg-card);
			border: 1px solid var(--bp-border-light);
			border-top: 4px solid var(--bp-gold);
			border-radius: 14px;
			padding: 20px;
			margin-bottom: 24px;
			box-shadow: 0 6px 20px rgba(31, 17, 10, 0.06);
		}

		.bp-branch-header {
			border-bottom: 1px solid var(--bp-border-light);
			padding-bottom: 12px;
			margin-bottom: 18px;
		}

		.bp-branch-title {
			font-family: var(--bp-font-display);
			font-size: 21px;
			font-weight: 700;
			color: var(--bp-text-dark);
			margin: 0 0 4px 0;
		}

		.bp-branch-sub {
			font-size: 13.5px;
			color: var(--bp-text-muted);
			margin: 0;
		}

		.bp-gen-row {
			position: relative;
			padding-left: 18px;
			border-left: 3px solid var(--bp-gold);
			margin-bottom: 18px;
		}

		.bp-gen-row:last-child {
			margin-bottom: 0;
		}

		.bp-gen-label {
			font-size: 11px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.08em;
			color: var(--bp-crimson);
			margin-bottom: 8px;
			display: flex;
			align-items: center;
			gap: 6px;
		}

		.bp-gen-nodes {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
			gap: 12px;
		}

		.bp-tree-node {
			background: linear-gradient(180deg, #fffdf9 0%, #f8efe0 100%);
			border: 1.5px solid #d4b888;
			border-radius: 10px;
			padding: 12px 14px;
			display: flex;
			flex-direction: column;
			justify-content: space-between;
		}

		.bp-node-house {
			font-size: 10.5px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.06em;
			color: var(--bp-teal);
			margin-bottom: 3px;
		}

		.bp-node-name {
			font-family: var(--bp-font-display);
			font-size: 16px;
			font-weight: 700;
			color: var(--bp-text-dark);
			margin: 0 0 3px 0;
			line-height: 1.25;
		}

		.bp-node-title {
			font-size: 12px;
			font-weight: 700;
			color: var(--bp-crimson);
			margin-bottom: 6px;
		}

		.bp-node-rel {
			font-size: 12.5px;
			color: #462f1d;
			margin: 0 0 10px 0;
			line-height: 1.45;
		}

		.bp-node-stories {
			display: flex;
			flex-wrap: wrap;
			gap: 5px;
			padding-top: 8px;
			border-top: 1px dashed #d8c39e;
		}

		.bp-node-story-link {
			font-size: 11px;
			font-weight: 700;
			background: var(--bp-bg-obsidian);
			color: var(--bp-gold-light) !important;
			padding: 3px 8px;
			border-radius: 5px;
			text-decoration: none !important;
			display: inline-flex;
			align-items: center;
			gap: 4px;
		}

		.bp-node-story-link:hover {
			background: var(--bp-crimson);
			color: #ffffff !important;
		}

		/* ==========================================================================
		   PANEL 4: TIMELINE & ACTION-VS-NARRATION MATRIX
		   ========================================================================== */
		.bp-matrix-card {
			background: #180d08;
			border: 2px solid var(--bp-gold);
			border-radius: 14px;
			padding: 18px 20px;
			color: var(--bp-text-light);
			margin-bottom: 22px;
		}

		.bp-matrix-grid {
			display: grid;
			grid-template-columns: repeat(8, 1fr);
			gap: 8px;
			margin-top: 14px;
		}

		.bp-matrix-cell {
			background: rgba(255, 255, 255, 0.05);
			border: 1px solid rgba(200, 145, 40, 0.35);
			border-radius: 8px;
			padding: 8px;
			text-decoration: none !important;
			color: var(--bp-text-light) !important;
			display: flex;
			flex-direction: column;
			justify-content: space-between;
			min-height: 76px;
		}

		.bp-matrix-cell:hover {
			background: rgba(200, 145, 40, 0.22);
			border-color: var(--bp-gold-light);
		}

		/* ==========================================================================
		   PANEL 5: EPIC STATISTICS & ANALYTICS (FRAMELESS EDITORIAL DATA JOURNALISM)
		   ========================================================================== */
		.bp-stats-header {
			display: flex;
			align-items: flex-end;
			justify-content: space-between;
			gap: 24px 36px;
			flex-wrap: wrap;
			padding-bottom: 24px;
			margin-bottom: 30px;
			border-bottom: 1px solid rgba(139, 98, 48, 0.22);
		}

		.bp-stats-header-copy {
			max-width: 560px;
		}

		.bp-stats-kicker {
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

		.bp-stats-kicker::before {
			content: '';
			width: 22px;
			height: 1px;
			background: var(--bp-crimson);
			opacity: 0.65;
		}

		.bp-stats-title {
			font-family: var(--bp-font-display);
			font-size: clamp(22px, 2.8vw, 31px);
			font-weight: 800;
			color: var(--bp-text-dark);
			margin: 0 0 8px 0;
			line-height: 1.18;
		}

		.bp-stats-lead {
			margin: 0;
			font-size: 14.5px;
			color: var(--bp-text-muted);
			line-height: 1.6;
		}

		.bp-stats-kpis {
			display: grid;
			grid-template-columns: repeat(4, auto);
			gap: 0;
			align-items: center;
		}

		.bp-kpi-item {
			padding: 2px 22px;
			border-left: 1px solid rgba(139, 98, 48, 0.22);
		}

		.bp-kpi-item:first-child {
			border-left: none;
			padding-left: 0;
		}

		.bp-kpi-item:last-child {
			padding-right: 0;
		}

		.bp-kpi-val {
			font-family: var(--bp-font-display);
			font-size: 28px;
			font-weight: 800;
			color: var(--bp-text-dark);
			line-height: 1.05;
			font-variant-numeric: tabular-nums;
		}

		.bp-kpi-lbl {
			font-size: 11px;
			font-weight: 600;
			text-transform: uppercase;
			letter-spacing: 0.08em;
			color: #7c6044;
			margin-top: 4px;
			white-space: nowrap;
		}

		.bp-stats-grid {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 36px 44px;
			align-items: start;
		}

		.bp-stats-col {
			display: flex;
			flex-direction: column;
			gap: 36px;
		}

		.bp-stat-section {
			background: transparent;
			border: none;
			padding: 0;
			box-shadow: none;
		}

		.bp-stat-section-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			padding-bottom: 12px;
			margin-bottom: 18px;
			border-bottom: 1px solid rgba(139, 98, 48, 0.2);
		}

		.bp-stat-section-title {
			display: inline-flex;
			align-items: center;
			gap: 9px;
			font-family: var(--bp-font-display);
			font-size: 17px;
			font-weight: 700;
			color: var(--bp-text-dark);
			margin: 0;
		}

		.bp-stat-section-title svg {
			width: 17px;
			height: 17px;
			color: var(--bp-crimson);
			flex-shrink: 0;
		}

		.bp-stat-section-hint {
			font-size: 11.5px;
			color: #826649;
			font-weight: 500;
		}

		.bp-stat-bar-row {
			margin-bottom: 14px;
		}

		.bp-stat-bar-row:last-child {
			margin-bottom: 0;
		}

		.bp-stat-era-btn {
			width: 100%;
			appearance: none;
			background: transparent;
			border: none;
			padding: 8px 10px;
			margin: 0 -10px 6px;
			border-radius: 8px;
			text-align: left;
			cursor: pointer;
			display: block;
			transition: background 0.18s ease;
		}

		.bp-stat-era-btn:hover {
			background: rgba(200, 145, 40, 0.09);
		}

		.bp-stat-era-btn:last-child {
			margin-bottom: 0;
		}

		.bp-stat-bar-head {
			display: flex;
			align-items: baseline;
			justify-content: space-between;
			gap: 12px;
			font-size: 13px;
			font-weight: 600;
			color: var(--bp-text-dark);
			margin-bottom: 6px;
		}

		.bp-stat-bar-name {
			display: inline-flex;
			align-items: center;
			gap: 8px;
		}

		.bp-stat-dot {
			width: 8px;
			height: 8px;
			border-radius: 50%;
			flex-shrink: 0;
		}

		.bp-stat-bar-val {
			font-size: 12px;
			font-weight: 600;
			color: #6b523c;
			white-space: nowrap;
			font-variant-numeric: tabular-nums;
			display: inline-flex;
			align-items: center;
			gap: 5px;
		}

		.bp-stat-bar-val strong {
			color: var(--bp-text-dark);
		}

		.bp-stat-era-arrow {
			width: 13px;
			height: 13px;
			color: var(--bp-crimson);
			opacity: 0;
			transform: translateX(-3px);
			transition: opacity 0.18s ease, transform 0.18s ease;
		}

		.bp-stat-era-btn:hover .bp-stat-era-arrow {
			opacity: 1;
			transform: translateX(0);
		}

		.bp-stat-bar-track {
			height: 7px;
			background: rgba(139, 98, 48, 0.13);
			border-radius: 999px;
			overflow: hidden;
		}

		.bp-stat-bar-fill {
			height: 100%;
			border-radius: 999px;
		}

		/* Sacred Geography Donut + Legend */
		.bp-realm-split {
			display: flex;
			align-items: center;
			gap: 26px;
			flex-wrap: wrap;
		}

		.bp-donut-wrap {
			position: relative;
			width: 118px;
			height: 118px;
			flex-shrink: 0;
		}

		.bp-donut-svg {
			width: 118px;
			height: 118px;
			transform: rotate(-90deg);
		}

		.bp-donut-center {
			position: absolute;
			inset: 0;
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			text-align: center;
		}

		.bp-donut-num {
			font-family: var(--bp-font-display);
			font-size: 24px;
			font-weight: 800;
			color: var(--bp-text-dark);
			line-height: 1;
		}

		.bp-donut-sub {
			font-size: 10px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.08em;
			color: #7c6044;
			margin-top: 3px;
		}

		.bp-realm-legend {
			flex: 1 1 240px;
			display: flex;
			flex-direction: column;
			gap: 12px;
		}

		.bp-realm-row {
			display: flex;
			align-items: flex-start;
			justify-content: space-between;
			gap: 12px;
		}

		.bp-realm-label {
			display: flex;
			align-items: flex-start;
			gap: 9px;
			font-size: 13px;
			font-weight: 600;
			color: var(--bp-text-dark);
			line-height: 1.4;
		}

		.bp-realm-label .bp-stat-dot {
			margin-top: 5px;
		}

		.bp-realm-meta {
			font-size: 12px;
			font-weight: 700;
			color: #6b523c;
			white-space: nowrap;
			font-variant-numeric: tabular-nums;
		}

		.bp-realm-journey-bar {
			margin-top: 4px;
			padding-top: 12px;
			border-top: 1px dashed rgba(139, 98, 48, 0.25);
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 12px;
			flex-wrap: wrap;
			font-size: 12.5px;
			color: var(--bp-text-muted);
		}

		.bp-realm-map-link {
			appearance: none;
			background: transparent;
			border: none;
			border-bottom: 1px solid rgba(143, 36, 22, 0.45);
			color: var(--bp-crimson);
			font-family: var(--bp-font-sans);
			font-size: 12.5px;
			font-weight: 700;
			padding: 0 0 2px;
			cursor: pointer;
			display: inline-flex;
			align-items: center;
			gap: 5px;
		}

		.bp-realm-map-link:hover {
			border-bottom-color: var(--bp-crimson);
		}

		/* Key Geographical Hubs — Frameless 5-Column Editorial Index */
		.bp-hubs-section {
			margin-top: 44px;
			padding-top: 28px;
			border-top: 1px solid rgba(139, 98, 48, 0.22);
		}

		.bp-hubs-grid {
			display: grid;
			grid-template-columns: repeat(5, minmax(0, 1fr));
			gap: 24px;
		}

		.bp-hub-item {
			display: flex;
			flex-direction: column;
			justify-content: space-between;
			gap: 10px;
			padding-left: 16px;
			border-left: 1px solid rgba(139, 98, 48, 0.22);
		}

		.bp-hub-item:first-child {
			padding-left: 0;
			border-left: none;
		}

		.bp-hub-num {
			font-family: var(--bp-font-display);
			font-size: 11.5px;
			font-weight: 800;
			letter-spacing: 0.14em;
			color: var(--bp-gold);
			margin-bottom: 4px;
		}

		.bp-hub-name {
			font-family: var(--bp-font-display);
			font-size: 15px;
			font-weight: 700;
			color: var(--bp-text-dark);
			margin: 0 0 2px;
			line-height: 1.3;
		}

		.bp-hub-region {
			font-size: 11.5px;
			font-weight: 600;
			color: var(--bp-crimson);
			margin-bottom: 6px;
		}

		.bp-hub-desc {
			font-size: 12.5px;
			color: #543e2d;
			margin: 0;
			line-height: 1.55;
		}

		.bp-hub-links {
			display: flex;
			flex-wrap: wrap;
			gap: 8px;
			padding-top: 4px;
		}

		.bp-hub-seq-link {
			font-size: 11.5px;
			font-weight: 700;
			color: var(--bp-text-dark) !important;
			text-decoration: none !important;
			border-bottom: 1px solid rgba(200, 145, 40, 0.55);
			padding-bottom: 1px;
			font-variant-numeric: tabular-nums;
			transition: color 0.16s ease, border-color 0.16s ease;
		}

		.bp-hub-seq-link:hover {
			color: var(--bp-crimson) !important;
			border-bottom-color: var(--bp-crimson);
		}

		/* Footer */
		.bp-footer {
			background: #000000;
			border-top: 3px double var(--bp-gold);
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

		.bp-footer a {
			color: var(--bp-gold-light) !important;
			text-decoration: none;
		}

		/* RESPONSIVE BREAKPOINTS (ZERO-CLS MOBILE & TABLET) */
		@media (max-width: 1180px) {
			.bp-stories-grid {
				grid-template-columns: repeat(3, minmax(0, 1fr));
			}
			.bp-hubs-grid {
				grid-template-columns: repeat(3, minmax(0, 1fr));
			}
		}

		@media (max-width: 1080px) {
			.bp-hero-grid {
				grid-template-columns: 1fr;
				gap: 26px;
			}
			.bp-game-showcase {
				border-left: none;
				border-top: 1px solid rgba(200, 145, 40, 0.22);
				padding-left: 0;
				padding-top: 24px;
			}
			.bp-stories-grid {
				grid-template-columns: repeat(2, minmax(0, 1fr));
			}
			.bp-stats-grid {
				grid-template-columns: 1fr;
				gap: 32px;
			}
			.bp-hubs-grid {
				grid-template-columns: repeat(2, minmax(0, 1fr));
			}
			.bp-hub-item,
			.bp-hub-item:first-child {
				padding-left: 0;
				border-left: none;
				padding-top: 14px;
				border-top: 1px solid rgba(139, 98, 48, 0.18);
			}
			.bp-matrix-grid {
				grid-template-columns: repeat(4, 1fr);
			}
		}

		@media (max-width: 767px) {
			.bp-masthead-inner {
				flex-direction: column;
				align-items: stretch;
				gap: 8px;
				padding: 10px 12px;
			}
			.bp-brand-sub {
				display: none;
			}
			.bp-module-nav {
				width: 100%;
				gap: 18px;
				padding: 0 2px;
			}
			.bp-nav-tab {
				font-size: 13px;
				padding: 8px 0;
				min-height: 38px;
			}
			.bp-hero-banner {
				padding: 24px 14px 28px;
			}
			.bp-game-showcase {
				padding-top: 20px;
			}
			.bp-stories-grid {
				grid-template-columns: 1fr;
			}
			.bp-stats-grid,
			.bp-hubs-grid {
				grid-template-columns: 1fr;
			}
			.bp-stats-kpis {
				grid-template-columns: repeat(2, minmax(0, 1fr));
				width: 100%;
				gap: 14px 0;
			}
			.bp-kpi-item:nth-child(odd) {
				border-left: none;
				padding-left: 0;
			}
			.bp-matrix-grid {
				grid-template-columns: repeat(2, 1fr);
			}
			.bp-toolbar-right {
				width: 100%;
				justify-content: space-between;
			}
			.bp-search-box {
				flex: 1 1 auto;
				width: auto;
			}
			.bp-toolbar-sep {
				display: none;
			}
		}
	</style>
</head>
<body class="bp-lotr-portal">

	<!-- 1. STICKY LOTRPROJECT-STYLE MASTHEAD & SINGLE UNIFIED NAVIGATION BAR -->
	<header class="bp-masthead" role="banner">
		<div class="bp-masthead-inner">
			<a href="<?php echo esc_url( $home_url ); ?>" class="bp-brand">
				<span class="bp-brand-text">
					<span class="bp-brand-title">Ancient Indian Stories</span>
				</span>
			</a>

			<nav class="bp-module-nav" role="tablist" aria-label="Bharatavarsha Project Modules">
				<button type="button" role="tab" aria-selected="<?php echo 'chronicles' === $active_tab ? 'true' : 'false'; ?>" class="bp-nav-tab <?php echo 'chronicles' === $active_tab ? 'is-active' : ''; ?>" data-bp-tab="chronicles">
					<svg class="bp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
					<span>Chronicles</span>
					<span class="bp-nav-badge"><?php echo intval( $total_count ); ?></span>
				</button>
				<button type="button" role="tab" aria-selected="<?php echo 'tree' === $active_tab ? 'true' : 'false'; ?>" class="bp-nav-tab <?php echo 'tree' === $active_tab ? 'is-active' : ''; ?>" data-bp-tab="tree">
					<svg class="bp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="3" width="6" height="4" rx="1"/><rect x="2" y="17" width="6" height="4" rx="1"/><rect x="16" y="17" width="6" height="4" rx="1"/><path d="M12 7v5"/><path d="M5 17v-3a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v3"/></svg>
					<span>Family Tree</span>
				</button>
				<button type="button" role="tab" aria-selected="<?php echo 'map' === $active_tab ? 'true' : 'false'; ?>" class="bp-nav-tab <?php echo 'map' === $active_tab ? 'is-active' : ''; ?>" data-bp-tab="map">
					<svg class="bp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21"/><line x1="9" y1="3" x2="9" y2="18"/><line x1="15" y1="6" x2="15" y2="21"/></svg>
					<span>Map &amp; Timeline</span>
				</button>
				<button type="button" role="tab" aria-selected="<?php echo 'stats' === $active_tab ? 'true' : 'false'; ?>" class="bp-nav-tab <?php echo 'stats' === $active_tab ? 'is-active' : ''; ?>" data-bp-tab="stats">
					<svg class="bp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
					<span>Statistics</span>
				</button>
				<a href="<?php echo esc_url( $game_page ); ?>" class="bp-nav-tab">
					<svg class="bp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 4l3 12h14l3-12-6 7-4-7-4 7-6-7z"/><path d="M5 20h14"/></svg>
					<span>Game</span>
				</a>
				<span class="bp-nav-divider" aria-hidden="true"></span>
				<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="bp-nav-tab bp-nav-link-secondary">
					<svg class="bp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
					<span>About</span>
				</a>
			</nav>
		</div>
	</header>

	<!-- 2. HERO BANNER: KINGDOMS OF JAMBUDVIPA FREE-TO-PLAY GAME PROMO -->
	<section class="bp-hero-banner" aria-label="Kingdoms of Jambudvipa">
		<div class="bp-container">
			<div class="bp-hero-grid">
				<div>
					<h1 class="bp-hero-title">
						Kingdoms of <span>Jambudvipa</span>
					</h1>
					<p class="bp-hero-desc">
						Command ancient Indian empires across <strong>78 historic provinces</strong> spanning Bharatavarsha, Persia, Suvarnabhumi, and Nusantara. Forge Mega-Alliances, deploy covert spies, build naval armadas, summon legendary heroes, and compete in real-time <strong>60-day campaigns</strong> across <em>Mahabharata</em>, <em>Maurya</em>, <em>Gupta</em>, and <em>Mughal</em> eras.
					</p>
					<div class="bp-hero-actions">
						<a href="<?php echo esc_url( $game_url ); ?>" target="_blank" rel="noopener noreferrer" class="bp-hero-launch-btn">
							<span class="bp-hero-launch-orb" aria-hidden="true">
								<svg viewBox="0 0 24 24" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4"/></svg>
							</span>
							<span class="bp-hero-launch-text">
								<span class="bp-hero-launch-primary">Launch Game</span>
								<span class="bp-hero-launch-sep" aria-hidden="true"></span>
								<span class="bp-hero-launch-sub">Free to Play</span>
							</span>
						</a>
						<a href="<?php echo esc_url( $game_page ); ?>" class="bp-hero-more-link">
							<span>Know More</span>
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
						</a>
					</div>
					<div class="bp-hero-meta-strip">
						<span><strong>78</strong> Historic Provinces</span>
						<span class="bp-hero-meta-dot" aria-hidden="true"></span>
						<span><strong>4</strong> Playable Historical Eras</span>
						<span class="bp-hero-meta-dot" aria-hidden="true"></span>
						<span><strong>1x &amp; 4x</strong> Speed Servers</span>
						<span class="bp-hero-meta-dot" aria-hidden="true"></span>
						<span><strong>Zero</strong> Downloads</span>
					</div>
				</div>

				<div class="bp-game-showcase">
					<a href="<?php echo esc_url( $game_url ); ?>" target="_blank" rel="noopener noreferrer" class="bp-game-artwork-link" aria-label="Launch Kingdoms of Jambudvipa — Free to Play">
						<img
							src="<?php echo esc_url( $game_cover_url ); ?>"
							width="1200"
							height="630"
							alt="Kingdoms of Jambudvipa — Historical Grand Strategy Game"
							loading="eager"
							fetchpriority="high"
							decoding="async"
						>
					</a>
					<div class="bp-game-era-caption">
						<span><strong>4 Eras:</strong> Age of Itihasa &middot; Chakravartins &middot; Suvarna Yuga &middot; Citadels &amp; Fire</span>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- 3. MAIN INTERACTIVE WORKSPACE -->
	<main id="bp-main-content" class="bp-main" role="main">

		<!-- ===================================================================
		     TAB 1: CHRONICLES & STORY ARCHIVE (UNIFIED SINGLE FILTER BAR)
		     =================================================================== -->
		<section id="bp-panel-chronicles" class="bp-panel <?php echo 'chronicles' === $active_tab ? 'is-active' : ''; ?>" aria-label="Sacred Chronicles Story Archive">
			<div class="bp-toolbar">
				<div class="bp-sort-group" role="group" aria-label="Sort and filter stories">
					<button type="button" class="bp-filter-btn is-active" data-bp-sort="action">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
						<span>Action Order (1 &rarr; <?php echo intval( $total_count ); ?>)</span>
					</button>
					<button type="button" class="bp-filter-btn" data-bp-sort="narration">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
						<span>Textual Order (Adi Parva)</span>
					</button>
					<span class="bp-toolbar-sep" aria-hidden="true"></span>
					<div class="bp-era-select-wrap">
						<select id="bp-era-select" class="bp-era-select" aria-label="Filter by Cosmic Era">
							<option value="all">All 5 Cosmic Eras (<?php echo intval( $total_count ); ?>)</option>
							<?php foreach ( $era_meta as $e_slug => $e_info ) : ?>
								<option value="<?php echo esc_attr( $e_slug ); ?>">
									<?php echo esc_html( $e_info['short'] ); ?> (<?php echo intval( $e_info['count'] ); ?>)
								</option>
							<?php endforeach; ?>
						</select>
						<svg class="bp-era-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
					</div>
				</div>

				<div class="bp-toolbar-right">
					<span id="bp-results-count" class="bp-results-count"><?php echo intval( $total_count ); ?> chronicles</span>
					<div class="bp-search-box">
						<svg class="bp-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
						<input type="search" id="bp-archive-search" class="bp-search-input" placeholder="Search king, sage, location..." aria-label="Search stories by character, location, or title">
					</div>
				</div>
			</div>

			<div id="bp-stories-grid" class="bp-stories-grid">
				<?php foreach ( $display_stories as $idx => $story ) :
					$img_src = ! empty( $story['thumbnail'] ) ? $story['thumbnail'] : '';
					$srcset  = ! empty( $story['srcset'] ) ? $story['srcset'] : '';
				?>
					<article
						class="bp-story-card"
						data-action-seq="<?php echo intval( $story['action_seq'] ); ?>"
						data-narration-seq="<?php echo intval( $story['narration_seq'] ); ?>"
						data-era="<?php echo esc_attr( $story['era_slug'] ); ?>"
						data-search="<?php echo esc_attr( strtolower( $story['title'] . ' ' . $story['ancient_location'] . ' ' . $story['modern_location'] . ' ' . $story['characters'] . ' ' . $story['parva'] ) ); ?>"
					>
						<a href="<?php echo esc_url( $story['permalink'] ); ?>" class="bp-card-thumb" aria-label="<?php echo esc_attr( $story['title'] ); ?>">
							<?php if ( $img_src ) : ?>
								<img
									src="<?php echo esc_url( $img_src ); ?>"
									<?php echo $srcset ? 'srcset="' . esc_attr( $srcset ) . '" sizes="(max-width: 767px) 280px, 300px"' : ''; ?>
									width="520"
									height="292"
									alt="<?php echo esc_attr( $story['title'] ); ?>"
									loading="lazy"
									decoding="async"
								>
							<?php else : ?>
								<div class="bp-card-art-fallback">
									<span class="bp-card-art-fallback-emblem" aria-hidden="true">☸</span>
									<span class="bp-card-art-fallback-loc"><?php echo esc_html( $story['ancient_location'] ); ?></span>
								</div>
							<?php endif; ?>
							<div class="bp-card-badges">
								<span class="bp-badge-seq">#<?php echo intval( $story['action_seq'] ); ?></span>
								<span class="bp-badge-nar">Nar #<?php echo intval( $story['narration_seq'] ); ?></span>
							</div>
						</a>
						<div class="bp-card-body">
							<div class="bp-card-parva"><?php echo esc_html( $story['parva'] ); ?></div>
							<h2 class="bp-card-title">
								<a href="<?php echo esc_url( $story['permalink'] ); ?>"><?php echo esc_html( $story['title'] ); ?></a>
							</h2>
							<div class="bp-card-location" title="<?php echo esc_attr( $story['ancient_location'] ); ?>">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
								<span><?php echo esc_html( $story['ancient_location'] ); ?></span>
							</div>
							<p class="bp-card-summary">
								<?php echo esc_html( $story['sequence_summary'] ); ?>
							</p>
							<div class="bp-card-footer">
								<span class="bp-card-chars" title="<?php echo esc_attr( $story['characters'] ); ?>">
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
									<span><?php echo esc_html( $story['characters'] ); ?></span>
								</span>
								<a href="<?php echo esc_url( $story['permalink'] ); ?>" class="bp-card-read">
									<span>Read</span>
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
								</a>
							</div>
						</div>
					</article>
				<?php endforeach; ?>
			</div>

			<div id="bp-empty-state" class="bp-empty-state" role="status">
				<p style="margin:0;font-size:15px;">No chronicles match your current filter or search.</p>
				<button type="button" id="bp-empty-reset" class="bp-empty-reset">Reset filters</button>
			</div>
		</section>

		<!-- ===================================================================
		     TAB 2: GENEALOGICAL FAMILY TREE (VAMSHAVALI — LOTRPROJECT STYLE)
		     =================================================================== -->
		<section id="bp-panel-tree" class="bp-panel <?php echo 'tree' === $active_tab ? 'is-active' : ''; ?>" aria-label="Kuru and Lunar Dynasty Family Tree">
			<div class="bp-tree-intro">
				<div>
					<div class="bp-eyebrow">🌳 Interactive Vamshavali (Genealogy of the Epics)</div>
					<h2 style="font-family:var(--bp-font-display);font-size:26px;margin:0 0 6px 0;color:#fffdf9;">
						The Grand Family Tree of Bharatavarsha
					</h2>
					<p style="margin:0;color:#e6d7be;font-size:14.5px;max-width:820px;">
						Just as <em>LOTRProject</em> maps the Houses of Finwë, Elros, and Durin across Middle-earth, this genealogical chart traces the three great interconnected lineages of the <em>Mahabharata</em>: the <strong>Cosmic &amp; Kashyapa Houses</strong>, the <strong>Bhargava &amp; Angirasa Rishis</strong>, and the <strong>Lunar-Paurava-Bharata-Kuru Royal Dynasty</strong>. Click any chronicle badge on a node to read that character’s story.
					</p>
				</div>
			</div>

			<?php foreach ( $genealogy_branches as $branch ) : ?>
				<div class="bp-tree-branch" style="border-top-color: <?php echo esc_attr( $branch['house_color'] ); ?>;">
					<div class="bp-branch-header">
						<h3 class="bp-branch-title"><?php echo esc_html( $branch['branch_title'] ); ?></h3>
						<p class="bp-branch-sub"><?php echo esc_html( $branch['branch_sub'] ); ?></p>
					</div>

					<?php foreach ( $branch['generations'] as $gen ) : ?>
						<div class="bp-gen-row">
							<div class="bp-gen-label">☸ <?php echo esc_html( $gen['gen_label'] ); ?></div>
							<div class="bp-gen-nodes">
								<?php foreach ( $gen['nodes'] as $node ) : ?>
									<div class="bp-tree-node">
										<div>
											<div class="bp-node-house"><?php echo esc_html( $node['house'] ); ?></div>
											<h4 class="bp-node-name"><?php echo esc_html( $node['name'] ); ?></h4>
											<div class="bp-node-title"><?php echo esc_html( $node['title'] ); ?></div>
											<p class="bp-node-rel"><?php echo esc_html( $node['relation'] ); ?></p>
										</div>
										<div class="bp-node-stories">
											<?php foreach ( $node['story_ids'] as $sid ) :
												if ( isset( $story_by_id[ $sid ] ) ) :
													$st_link = $story_by_id[ $sid ];
											?>
												<a href="<?php echo esc_url( $st_link['permalink'] ); ?>" class="bp-node-story-link" title="<?php echo esc_attr( $st_link['title'] ); ?>">
													⚡ #<?php echo intval( $st_link['action_seq'] ); ?>: <?php echo esc_html( wp_trim_words( $st_link['title'], 5, '…' ) ); ?>
												</a>
											<?php
												endif;
											endforeach; ?>
										</div>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
		</section>

		<!-- ===================================================================
		     TAB 3: INTERACTIVE GEOSPATIAL MAP OF BHARATAVARSHA + TIMELINE EXPLORER
		     =================================================================== -->
		<section id="bp-panel-map" class="bp-panel <?php echo 'map' === $active_tab ? 'is-active' : ''; ?>" aria-label="Interactive Map and Sequence Timeline of Bharatavarsha">
			<?php echo ais_render_timelocation_explorer_html( 'split' ); ?>
		</section>

		<!-- ===================================================================
		     TAB 4: EPIC STATISTICS & LORE BREAKDOWN (FRAMELESS EDITORIAL ANALYTICS)
		     =================================================================== -->
		<?php
		$story_by_action_seq = array();
		foreach ( $all_stories as $st_item ) {
			$story_by_action_seq[ intval( $st_item['action_seq'] ) ] = $st_item;
		}
		$terrestrial_pct = $total_count > 0 ? round( ( $terrestrial_count / $total_count ) * 100 ) : 0;
		$celestial_pct   = max( 0, 100 - $terrestrial_pct );
		$donut_circ      = 2 * M_PI * 46; // r = 46 -> ~289.03
		$terrestrial_len = round( $donut_circ * ( $terrestrial_pct / 100 ), 2 );
		$celestial_len   = round( $donut_circ - $terrestrial_len, 2 );

		$geo_hubs = array(
			array(
				'num'    => '01',
				'name'   => 'Naimisharanya Forest',
				'region' => 'Uttar Pradesh',
				'desc'   => 'Conclave of Kulapati Shaunaka and Ugrasrava Sauti’s opening frame recitation.',
				'seqs'   => array( 1, 13, 31, 32 ),
			),
			array(
				'num'    => '02',
				'name'   => 'Pratishthana / Prayagraj',
				'region' => 'Ganga–Yamuna Sangam',
				'desc'   => 'Early capital of the Lunar Emperors Pururavas, Nahusha, Yayati, and Puru.',
				'seqs'   => array( 10, 11, 12 ),
			),
			array(
				'num'    => '03',
				'name'   => 'Kanvashrama on the Malini',
				'region' => 'Uttarakhand',
				'desc'   => 'Forest hermitage marking the youth of Shakuntala and birth of Emperor Bharata.',
				'seqs'   => array( 14, 15, 16 ),
			),
			array(
				'num'    => '04',
				'name'   => 'Hastinapura & Kurukshetra',
				'region' => 'UP & Haryana',
				'desc'   => 'Imperial seat of the Kurus, Pandavas, Parikshit, and Emperor Janamejaya.',
				'seqs'   => array( 17, 19, 20, 23, 25 ),
			),
			array(
				'num'    => '05',
				'name'   => 'Takshashila',
				'region' => 'Northwestern Bharatavarsha',
				'desc'   => 'Arena of Emperor Janamejaya’s Sarpa Satra and Sage Astika’s intervention.',
				'seqs'   => array( 26, 29, 30 ),
			),
		);
		?>
		<section id="bp-panel-stats" class="bp-panel <?php echo 'stats' === $active_tab ? 'is-active' : ''; ?>" aria-label="Bharatavarsha Epic Statistics">
			<div class="bp-stats-header">
				<div class="bp-stats-header-copy">
					<div class="bp-stats-kicker">Quantitative Lore &amp; Corpus Breakdown</div>
					<h2 class="bp-stats-title">Statistics of the Bharatavarsha Chronicles</h2>
					<p class="bp-stats-lead">
						A structured breakdown of all <?php echo intval( $total_count ); ?> chronicles across Cosmic Eras, Mahabharata Sub-Parvas, Sacred Geography, and key epic centres.
					</p>
				</div>

				<div class="bp-stats-kpis" aria-label="Corpus Summary Metrics">
					<div class="bp-kpi-item">
						<div class="bp-kpi-val"><?php echo intval( $total_count ); ?></div>
						<div class="bp-kpi-lbl">Chronicles</div>
					</div>
					<div class="bp-kpi-item">
						<div class="bp-kpi-val"><?php echo intval( count( $era_meta ) ); ?></div>
						<div class="bp-kpi-lbl">Cosmic Eras</div>
					</div>
					<div class="bp-kpi-item">
						<div class="bp-kpi-val"><?php echo intval( count( $parva_counts ) ); ?></div>
						<div class="bp-kpi-lbl">Sub-Parvas</div>
					</div>
					<div class="bp-kpi-item">
						<div class="bp-kpi-val"><?php echo intval( $journey_count ); ?></div>
						<div class="bp-kpi-lbl">Quest Arcs</div>
					</div>
				</div>
			</div>

			<div class="bp-stats-grid">
				<!-- LEFT COLUMN: 5 NARRATIVE ERAS + SACRED GEOGRAPHY DONUT -->
				<div class="bp-stats-col">
					<div class="bp-stat-section">
						<div class="bp-stat-section-head">
							<h3 class="bp-stat-section-title">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
								<span>Distribution Across the 5 Narrative Eras</span>
							</h3>
							<span class="bp-stat-section-hint">Click to filter</span>
						</div>

						<?php foreach ( $era_meta as $e_slug => $e_info ) :
							$pct       = $total_count > 0 ? round( ( $e_info['count'] / $total_count ) * 100 ) : 0;
							$cnt_label = 1 === intval( $e_info['count'] ) ? 'story' : 'stories';
						?>
							<button type="button" class="bp-stat-era-btn" data-bp-jump-era="<?php echo esc_attr( $e_slug ); ?>">
								<div class="bp-stat-bar-head">
									<span class="bp-stat-bar-name">
										<span class="bp-stat-dot" style="background:<?php echo esc_attr( $e_info['color'] ); ?>;"></span>
										<span><?php echo esc_html( $e_info['full'] ); ?></span>
									</span>
									<span class="bp-stat-bar-val">
										<strong><?php echo intval( $e_info['count'] ); ?></strong> <?php echo esc_html( $cnt_label ); ?> &middot; <?php echo intval( $pct ); ?>%
										<svg class="bp-stat-era-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
									</span>
								</div>
								<div class="bp-stat-bar-track">
									<div class="bp-stat-bar-fill" style="width:<?php echo intval( $pct ); ?>%;background:<?php echo esc_attr( $e_info['color'] ); ?>;"></div>
								</div>
							</button>
						<?php endforeach; ?>
					</div>

					<div class="bp-stat-section">
						<div class="bp-stat-section-head">
							<h3 class="bp-stat-section-title">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
								<span>Sacred Geography &amp; Realm Classification</span>
							</h3>
						</div>

						<div class="bp-realm-split">
							<div class="bp-donut-wrap" aria-hidden="true">
								<svg class="bp-donut-svg" viewBox="0 0 118 118">
									<circle cx="59" cy="59" r="46" fill="none" stroke="rgba(139, 98, 48, 0.14)" stroke-width="12" />
									<circle cx="59" cy="59" r="46" fill="none" stroke="#c89128" stroke-width="12" stroke-dasharray="<?php echo esc_attr( $terrestrial_len . ' ' . $donut_circ ); ?>" stroke-linecap="butt" />
									<circle cx="59" cy="59" r="46" fill="none" stroke="#8f2416" stroke-width="12" stroke-dasharray="<?php echo esc_attr( $celestial_len . ' ' . $donut_circ ); ?>" stroke-dashoffset="<?php echo esc_attr( -$terrestrial_len ); ?>" stroke-linecap="butt" />
								</svg>
								<div class="bp-donut-center">
									<span class="bp-donut-num"><?php echo intval( $terrestrial_pct ); ?>%</span>
									<span class="bp-donut-sub">Terrestrial</span>
								</div>
							</div>

							<div class="bp-realm-legend">
								<div class="bp-realm-row">
									<span class="bp-realm-label">
										<span class="bp-stat-dot" style="background:var(--bp-gold);"></span>
										<span>Terrestrial Kingdoms, River Tirthas &amp; Forest Ashramas</span>
									</span>
									<span class="bp-realm-meta"><?php echo intval( $terrestrial_count ); ?> (<?php echo intval( $terrestrial_pct ); ?>%)</span>
								</div>
								<div class="bp-realm-row">
									<span class="bp-realm-label">
										<span class="bp-stat-dot" style="background:var(--bp-crimson);"></span>
										<span>Celestial Realms, Cosmic Ocean &amp; Nagaloka Portals</span>
									</span>
									<span class="bp-realm-meta"><?php echo intval( $celestial_count ); ?> (<?php echo intval( $celestial_pct ); ?>%)</span>
								</div>
								<div class="bp-realm-journey-bar">
									<span><strong><?php echo intval( $journey_count ); ?></strong> multi-waypoint pilgrimage &amp; quest journeys mapped</span>
									<button type="button" class="bp-realm-map-link" data-bp-jump-tab="map">
										Explore on Map &rarr;
									</button>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- RIGHT COLUMN: MAHABHARATA SUB-PARVA BREAKDOWN -->
				<div class="bp-stats-col">
					<div class="bp-stat-section">
						<div class="bp-stat-section-head">
							<h3 class="bp-stat-section-title">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
								<span>Distribution by Mahabharata Sub-Parva</span>
							</h3>
							<span class="bp-stat-section-hint"><?php echo intval( count( $parva_counts ) ); ?> sections</span>
						</div>

						<?php foreach ( $parva_counts as $p_name => $p_cnt ) :
							$pct       = $total_count > 0 ? round( ( $p_cnt / $total_count ) * 100 ) : 0;
							$cnt_label = 1 === intval( $p_cnt ) ? 'story' : 'stories';
						?>
							<div class="bp-stat-bar-row">
								<div class="bp-stat-bar-head">
									<span><?php echo esc_html( $p_name ); ?></span>
									<span class="bp-stat-bar-val"><strong><?php echo intval( $p_cnt ); ?></strong> <?php echo esc_html( $cnt_label ); ?> &middot; <?php echo intval( $pct ); ?>%</span>
								</div>
								<div class="bp-stat-bar-track">
									<div class="bp-stat-bar-fill" style="width:<?php echo intval( $pct ); ?>%;background:var(--bp-teal);"></div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>

			<!-- FULL-WIDTH EDITORIAL INDEX: KEY GEOGRAPHICAL HUBS -->
			<div class="bp-hubs-section">
				<div class="bp-stat-section-head">
					<h3 class="bp-stat-section-title">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
						<span>Key Geographical Hubs of Bharatavarsha</span>
					</h3>
					<span class="bp-stat-section-hint">Click any chronicle # to read</span>
				</div>

				<div class="bp-hubs-grid">
					<?php foreach ( $geo_hubs as $hub ) : ?>
						<article class="bp-hub-item">
							<div>
								<div class="bp-hub-num"><?php echo esc_html( $hub['num'] ); ?></div>
								<h4 class="bp-hub-name"><?php echo esc_html( $hub['name'] ); ?></h4>
								<div class="bp-hub-region"><?php echo esc_html( $hub['region'] ); ?></div>
								<p class="bp-hub-desc"><?php echo esc_html( $hub['desc'] ); ?></p>
							</div>
							<div class="bp-hub-links">
								<?php foreach ( $hub['seqs'] as $seq_num ) :
									if ( isset( $story_by_action_seq[ $seq_num ] ) ) :
										$hub_st = $story_by_action_seq[ $seq_num ];
								?>
									<a href="<?php echo esc_url( $hub_st['permalink'] ); ?>" class="bp-hub-seq-link" title="<?php echo esc_attr( $hub_st['title'] ); ?>">
										#<?php echo intval( $seq_num ); ?>
									</a>
								<?php endif; endforeach; ?>
							</div>
						</article>
					<?php endforeach; ?>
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
				<a href="<?php echo esc_url( $game_page ); ?>">Kingdoms of Jambudvipa (Game)</a>
				<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About</a>
				<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a>
				<a href="<?php echo esc_url( home_url( '/terms-of-service/' ) ); ?>">Terms of Service</a>
			</div>
		</div>
	</footer>

	<!-- Lightweight Zero-Dependency Interactive Controller (Loads Leaflet On-Demand Only When Map Tab Opens) -->
	<script>
	(function() {
		'use strict';

		var tabButtons = document.querySelectorAll('[data-bp-tab]');
		var panels = {
			chronicles: document.getElementById('bp-panel-chronicles'),
			tree: document.getElementById('bp-panel-tree'),
			map: document.getElementById('bp-panel-map'),
			stats: document.getElementById('bp-panel-stats')
		};

		var mapAssetsLoaded = false;
		function ensureMapAssetsLoaded() {
			if (mapAssetsLoaded) return;
			mapAssetsLoaded = true;

			// Load full explorer stylesheet & Leaflet CSS/JS on demand
			var fullCss = document.createElement('link');
			fullCss.rel = 'stylesheet';
			fullCss.href = <?php echo wp_json_encode( AIS_TIMELOCATION_URL . 'assets/css/ais-timelocation.css?ver=' . AIS_TIMELOCATION_VERSION ); ?>;
			document.head.appendChild(fullCss);

			var leafletCss = document.createElement('link');
			leafletCss.rel = 'stylesheet';
			leafletCss.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
			document.head.appendChild(leafletCss);

			window.AIS_TIMELOCATION_DATA = <?php echo wp_json_encode( array(
				'homeUrl'     => $home_url,
				'explorerUrl' => $atlas_url,
				'stories'     => $all_stories,
			) ); ?>;

			var leafletJs = document.createElement('script');
			leafletJs.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
			leafletJs.onload = function() {
				var appJs = document.createElement('script');
				appJs.src = <?php echo wp_json_encode( AIS_TIMELOCATION_URL . 'assets/js/ais-timelocation.js?ver=' . AIS_TIMELOCATION_VERSION ); ?>;
				document.body.appendChild(appJs);
			};
			document.body.appendChild(leafletJs);
		}

		function activateTab(tabName) {
			if (!panels[tabName]) return;
			Object.keys(panels).forEach(function(k) {
				if (panels[k]) {
					panels[k].classList.toggle('is-active', k === tabName);
				}
			});
			tabButtons.forEach(function(btn) {
				var isCurrent = btn.getAttribute('data-bp-tab') === tabName;
				btn.classList.toggle('is-active', isCurrent);
				btn.setAttribute('aria-selected', isCurrent ? 'true' : 'false');
			});
			if (tabName === 'map') {
				ensureMapAssetsLoaded();
			}
		}

		tabButtons.forEach(function(btn) {
			btn.addEventListener('click', function() {
				var target = btn.getAttribute('data-bp-tab');
				activateTab(target);
			});
		});

		// If initial tab is map, load map assets after window load so LCP/CLS are unaffected
		if (<?php echo wp_json_encode( 'map' === $active_tab ); ?>) {
			window.addEventListener('load', function() {
				setTimeout(ensureMapAssetsLoaded, 120);
			});
		}

		// Client-side instant sort & era/search filter for the 32 Chronicles
		var grid = document.getElementById('bp-stories-grid');
		var cards = grid ? Array.prototype.slice.call(grid.querySelectorAll('.bp-story-card')) : [];
		var activeEra = 'all';
		var eraSelect = document.getElementById('bp-era-select');
		var searchInput = document.getElementById('bp-archive-search');
		var resultsCount = document.getElementById('bp-results-count');
		var emptyState = document.getElementById('bp-empty-state');
		var emptyReset = document.getElementById('bp-empty-reset');

		function applyArchiveFilters() {
			var q = searchInput ? (searchInput.value || '').trim().toLowerCase() : '';
			var visible = 0;
			cards.forEach(function(card) {
				var matchEra = (activeEra === 'all') || (card.getAttribute('data-era') === activeEra);
				var matchSearch = !q || (card.getAttribute('data-search') || '').indexOf(q) !== -1;
				var show = matchEra && matchSearch;
				card.style.display = show ? '' : 'none';
				if (show) visible++;
			});
			if (resultsCount) {
				resultsCount.textContent = visible + (visible === 1 ? ' chronicle' : ' chronicles');
			}
			if (emptyState) {
				emptyState.classList.toggle('is-visible', visible === 0);
			}
		}

		if (emptyReset) {
			emptyReset.addEventListener('click', function() {
				activeEra = 'all';
				if (eraSelect) eraSelect.value = 'all';
				if (searchInput) searchInput.value = '';
				applyArchiveFilters();
			});
		}

		document.querySelectorAll('[data-bp-sort]').forEach(function(btn) {
			btn.addEventListener('click', function() {
				var mode = btn.getAttribute('data-bp-sort');
				document.querySelectorAll('[data-bp-sort]').forEach(function(b) {
					b.classList.toggle('is-active', b === btn);
				});
				cards.sort(function(a, b) {
					var attr = (mode === 'narration') ? 'data-narration-seq' : 'data-action-seq';
					return (parseInt(a.getAttribute(attr), 10) || 999) - (parseInt(b.getAttribute(attr), 10) || 999);
				});
				cards.forEach(function(c) { grid.appendChild(c); });
			});
		});

		if (eraSelect) {
			eraSelect.addEventListener('change', function() {
				activeEra = eraSelect.value || 'all';
				applyArchiveFilters();
			});
		}

		if (searchInput) {
			searchInput.addEventListener('input', applyArchiveFilters);
		}

		// Interactive Statistics shortcuts: click any Era row to filter Chronicles, or jump to Map
		document.querySelectorAll('[data-bp-jump-era]').forEach(function(btn) {
			btn.addEventListener('click', function() {
				var era = btn.getAttribute('data-bp-jump-era') || 'all';
				activeEra = era;
				if (eraSelect) eraSelect.value = era;
				if (searchInput) searchInput.value = '';
				applyArchiveFilters();
				activateTab('chronicles');
				var mainEl = document.getElementById('bp-main-content');
				if (mainEl) mainEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
			});
		});

		document.querySelectorAll('[data-bp-jump-tab]').forEach(function(btn) {
			btn.addEventListener('click', function() {
				var target = btn.getAttribute('data-bp-jump-tab');
				if (target) {
					activateTab(target);
					var mainEl = document.getElementById('bp-main-content');
					if (mainEl) mainEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
				}
			});
		});
	})();
	</script>
</body>
</html>
