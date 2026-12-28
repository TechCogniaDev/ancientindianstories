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

// Determine default active tab from clean canonical route (with legacy ?tab= fallback)
$is_tree_page  = function_exists( 'ais_is_family_tree_page' ) && ais_is_family_tree_page();
$is_atlas_page = ais_is_explorer_page();
$is_stats_page = function_exists( 'ais_is_statistics_page' ) && ais_is_statistics_page();

if ( $is_tree_page ) {
	$default_tab = 'tree';
} elseif ( $is_atlas_page ) {
	$default_tab = 'map';
} elseif ( $is_stats_page ) {
	$default_tab = 'stats';
} else {
	$default_tab = 'chronicles';
}

$active_tab = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : $default_tab;
if ( 'timeline' === $active_tab ) {
	$active_tab = 'map';
}
if ( ! in_array( $active_tab, array( 'chronicles', 'tree', 'map', 'stats' ), true ) ) {
	$active_tab = $default_tab;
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
$tree_url       = function_exists( 'ais_get_family_tree_page_url' ) ? ais_get_family_tree_page_url() : home_url( '/family-tree/' );
$atlas_url      = ais_get_explorer_page_url();
$stats_url      = function_exists( 'ais_get_statistics_page_url' ) ? ais_get_statistics_page_url() : home_url( '/statistics/' );
$game_page      = function_exists( 'ais_get_kojd_game_page_url' ) ? ais_get_kojd_game_page_url() : home_url( '/kingdoms-of-jambudvipa/' );
$about_url      = function_exists( 'ais_get_about_page_url' ) ? ais_get_about_page_url() : home_url( '/about/' );
$game_url       = defined( 'AIS_KOJD_GAME_URL' ) ? AIS_KOJD_GAME_URL : 'https://kojd.ancientindianstories.com/';
$game_cover_url = 'https://kojd.ancientindianstories.com/images/og-cover.jpg';
$logo_url       = function_exists( 'ais_get_official_logo_url' ) ? ais_get_official_logo_url() : home_url( '/wp-content/uploads/2022/11/cropped-20221119_145455_0000-1.jpg' );
$site_name      = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Ancient Indian Stories';

// Build unique per-section SEO metadata & JSON-LD structured data
$chronicles_itemlist = array();
$item_pos            = 1;
foreach ( $all_stories as $st ) {
	$chronicles_itemlist[] = array(
		'@type'    => 'ListItem',
		'position' => $item_pos++,
		'name'     => $st['title'],
		'url'      => $st['permalink'],
	);
}

$section_seo_map = array(
	'chronicles' => array(
		'title'         => $site_name . ' — The Bharatavarsha Legendarium Project',
		'description'   => 'Explore ' . intval( $total_count ) . ' interconnected Ancient Indian Stories from the Mahabharata, Ramayana, Vedas, and Puranas by Chronological Sequence of Action, Genealogy Mind Map, and Sacred Geography of Bharatavarsha.',
		'canonical'     => $home_url,
		'keywords'      => 'Ancient Indian Stories, Mahabharata, Adi Parva, Ramayana, Puranas, Vedas, Bharatavarsha, Indian Mythology, Chronological Mahabharata, Kingdoms of Jambudvipa',
		'json_ld_graph' => array(
			array(
				'@type'       => 'CollectionPage',
				'@id'         => $home_url . '#webpage',
				'url'         => $home_url,
				'name'        => $site_name . ' — Chronicles of Bharatavarsha',
				'description' => 'Chronological archive of ' . intval( $total_count ) . ' interconnected Ancient Indian epics and stories from the Mahabharata Adi Parva, Vedas, and Puranas.',
				'isPartOf'    => array( '@id' => $home_url . '#website' ),
				'inLanguage'  => 'en-US',
				'mainEntity'  => array(
					'@type'           => 'ItemList',
					'name'            => 'Chronological Sequence of Ancient Indian Chronicles',
					'numberOfItems'   => intval( $total_count ),
					'itemListOrder'   => 'https://schema.org/ItemListOrderAscending',
					'itemListElement' => $chronicles_itemlist,
				),
			),
		),
	),
	'tree'       => array(
		'title'         => 'Vamshavali Family Tree Mind Map of Ancient Indian Epics | ' . $site_name,
		'description'   => 'Explore the interactive 18-generation Vamshavali genealogy mind map tracing Cosmic & Kashyapa lineages, Bhargava & Angirasa Rishis, and the Lunar–Paurava–Bharata–Kuru royal dynasty of the Mahabharata.',
		'canonical'     => $tree_url,
		'keywords'      => 'Mahabharata Family Tree, Vamshavali, Kuru Dynasty Genealogy, Chandravamsha, Lunar Dynasty, Kashyapa Lineage, Bhargava Rishis, Bharata Family Tree, Ancient Indian Genealogy',
		'json_ld_graph' => array(
			array(
				'@type'       => 'CollectionPage',
				'@id'         => $tree_url . '#webpage',
				'url'         => $tree_url,
				'name'        => 'Vamshavali — Interactive Family Tree Mind Map of Bharatavarsha',
				'description' => 'Interactive pan-and-zoom genealogical mind map connecting 28 legendary ancestors, sages, and kings across 18 generations of Ancient Indian epics.',
				'isPartOf'    => array( '@id' => $home_url . '#website' ),
				'inLanguage'  => 'en-US',
			),
			function_exists( 'ais_seo_breadcrumb_node' ) ? ais_seo_breadcrumb_node(
				$tree_url,
				array(
					array( 'name' => 'Home', 'url' => $home_url ),
					array( 'name' => 'Family Tree (Vamshavali)', 'url' => $tree_url ),
				)
			) : array(),
		),
	),
	'map'        => array(
		'title'         => 'Interactive Map & Chronological Timeline of Bharatavarsha | ' . $site_name,
		'description'   => 'Navigate ancient Bharatavarsha on an interactive shaded terrain SVG map and chronological timeline spanning ' . intval( $total_count ) . ' Mahabharata episodes across Hastinapura, Kurukshetra, Naimisharanya, Takshashila, and Pratishthana.',
		'canonical'     => $atlas_url,
		'keywords'      => 'Map of Bharatavarsha, Mahabharata Sacred Geography, Ancient Indian Kingdoms Map, Hastinapura, Kurukshetra, Naimisharanya, Takshashila, Pratishthana, Chronological Sequence of Action',
		'json_ld_graph' => array(
			array(
				'@type'       => 'CollectionPage',
				'@id'         => $atlas_url . '#webpage',
				'url'         => $atlas_url,
				'name'        => 'Interactive Map & Narrative Sequence Timeline of Bharatavarsha',
				'description' => 'Geospatial SVG atlas and chronological sequence timeline mapping ' . intval( $total_count ) . ' episodes across terrestrial kingdoms, river tirthas, and celestial realms.',
				'isPartOf'    => array( '@id' => $home_url . '#website' ),
				'inLanguage'  => 'en-US',
			),
			function_exists( 'ais_seo_breadcrumb_node' ) ? ais_seo_breadcrumb_node(
				$atlas_url,
				array(
					array( 'name' => 'Home', 'url' => $home_url ),
					array( 'name' => 'Map & Timeline of Bharatavarsha', 'url' => $atlas_url ),
				)
			) : array(),
		),
	),
	'stats'      => array(
		'title'         => 'Statistics & Quantitative Lore Breakdown of Bharatavarsha | ' . $site_name,
		'description'   => 'Quantitative breakdown of ' . intval( $total_count ) . ' Ancient Indian chronicles across 5 Cosmic Eras, Adi Parva sub-parvas, sacred geography hubs, multi-stop pilgrimage journeys, and royal dynasties.',
		'canonical'     => $stats_url,
		'keywords'      => 'Mahabharata Statistics, Adi Parva Breakdown, Ancient Indian Lore Analytics, Bharatavarsha Corpus Data, Cosmic Eras Distribution',
		'json_ld_graph' => array(
			array(
				'@type'       => 'Dataset',
				'@id'         => $stats_url . '#dataset',
				'url'         => $stats_url,
				'name'        => 'Bharatavarsha Chronicles Quantitative Lore Dataset',
				'description' => 'Structured chronological, textual, and geospatial breakdown of ' . intval( $total_count ) . ' Ancient Indian epic chronicles across 5 narrative eras and terrestrial/celestial realms.',
				'creator'     => array( '@id' => $home_url . '#organization' ),
				'inLanguage'  => 'en-US',
				'isAccessibleForFree' => true,
			),
			function_exists( 'ais_seo_breadcrumb_node' ) ? ais_seo_breadcrumb_node(
				$stats_url,
				array(
					array( 'name' => 'Home', 'url' => $home_url ),
					array( 'name' => 'Statistics', 'url' => $stats_url ),
				)
			) : array(),
		),
	),
);

$current_seo = isset( $section_seo_map[ $active_tab ] ) ? $section_seo_map[ $active_tab ] : $section_seo_map['chronicles'];
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
if ( function_exists( 'ais_render_seo_head_tags' ) ) {
	ais_render_seo_head_tags( array(
		'title'         => $current_seo['title'],
		'description'   => $current_seo['description'],
		'canonical'     => $current_seo['canonical'],
		'keywords'      => $current_seo['keywords'],
		'og_type'       => 'website',
		'image'         => $game_cover_url,
		'image_alt'     => $current_seo['title'],
		'json_ld_graph' => array_values( array_filter( $current_seo['json_ld_graph'] ) ),
	) );
} else {
	echo "\t<title>" . esc_html( $current_seo['title'] ) . "</title>\n";
	echo "\t<meta name=\"description\" content=\"" . esc_attr( $current_seo['description'] ) . "\">\n";
	echo "\t<link rel=\"canonical\" href=\"" . esc_url( $current_seo['canonical'] ) . "\">\n";
}
?>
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
		   PANEL 2: INTERACTIVE VAMSHAVALI MIND MAP & RIGHT-SIDE INSPECTOR (ZERO BOXES)
		   ========================================================================== */
		.bp-mindmap-controls {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px 22px;
			flex-wrap: wrap;
			padding: 4px 0 14px;
			margin-bottom: 24px;
			border-bottom: 1px solid rgba(139, 98, 48, 0.22);
		}

		.bp-mindmap-tabs {
			display: flex;
			align-items: center;
			gap: 20px;
			flex-wrap: wrap;
		}

		.bp-mindmap-workspace {
			display: block;
		}

		.bp-mindmap-stage {
			position: relative;
			width: 100%;
			height: 680px;
			border-radius: 14px;
			overflow: hidden;
			background-color: #090d16;
			background-image:
				radial-gradient(circle at 38% 45%, rgba(200, 145, 40, 0.11) 0%, transparent 55%),
				radial-gradient(rgba(246, 216, 137, 0.08) 1px, transparent 1px);
			background-size: 100% 100%, 26px 26px;
			box-shadow: 0 22px 50px -16px rgba(6, 11, 20, 0.55);
		}

		.bp-mindmap-stage:fullscreen,
		.bp-mindmap-stage:-webkit-full-screen,
		.bp-mindmap-stage.is-fullscreen {
			position: fixed !important;
			inset: 0 !important;
			width: 100vw !important;
			height: 100vh !important;
			border-radius: 0 !important;
			z-index: 99999 !important;
		}

		.bp-mm-tools-left {
			position: absolute;
			top: 14px;
			left: 14px;
			z-index: 6;
			display: inline-flex;
			align-items: center;
			gap: 12px;
			padding: 7px 14px;
			border-radius: 999px;
			background: rgba(6, 11, 20, 0.82);
			border: 1px solid rgba(251, 191, 36, 0.24);
			-webkit-backdrop-filter: blur(10px);
			backdrop-filter: blur(10px);
			flex-wrap: wrap;
			max-width: calc(100% - 28px);
		}

		.bp-mm-tools-left .bp-map-tool-btn {
			display: inline-flex;
			align-items: center;
			gap: 5px;
		}

		.bp-mm-tools-left svg {
			width: 13px;
			height: 13px;
		}

		.bp-mindmap-svg {
			width: 100%;
			height: 100%;
			display: block;
			user-select: none;
			cursor: grab;
			touch-action: none;
		}

		.bp-mindmap-svg.is-dragging {
			cursor: grabbing;
		}

		.bp-mm-hint {
			position: absolute;
			left: 16px;
			bottom: 12px;
			z-index: 4;
			font-size: 11px;
			color: rgba(226, 216, 198, 0.58);
			pointer-events: none;
		}

		.bp-mm-edge {
			fill: none;
			stroke-linecap: round;
			transition: opacity 0.25s ease, stroke-width 0.25s ease;
		}

		.bp-mm-node {
			cursor: pointer;
			transition: opacity 0.25s ease;
		}

		.bp-mm-node:focus {
			outline: none;
		}

		.bp-mm-node-bg {
			transition: fill 0.2s ease, stroke 0.2s ease, stroke-width 0.2s ease;
		}

		.bp-mm-node:hover .bp-mm-node-bg {
			fill: #1b2438;
			stroke: #fde68a;
		}

		.bp-mm-node.is-active .bp-mm-node-bg {
			fill: #24190c;
			stroke: #f6d889;
			stroke-width: 2.2;
		}

		.bp-mm-node.is-dimmed {
			opacity: 0.34;
		}

		.bp-mm-node-pulse {
			fill: none;
			stroke: #f6d889;
			stroke-width: 1.8;
			opacity: 0;
			transform-box: fill-box;
			transform-origin: center;
		}

		.bp-mm-node.is-active .bp-mm-node-pulse {
			opacity: 0.75;
			animation: bpPinPulse 2.2s ease-out infinite;
		}

		/* Integrated Frosted Dark Side Panel Inside the Mind Map Stage */
		.bp-mm-inspector {
			position: absolute;
			top: 0;
			right: 0;
			bottom: 0;
			width: 375px;
			max-width: 92%;
			z-index: 8;
			padding: 20px 22px 26px;
			background: rgba(9, 13, 22, 0.9);
			-webkit-backdrop-filter: blur(18px);
			backdrop-filter: blur(18px);
			border-left: 1px solid rgba(246, 216, 137, 0.22);
			color: #e6dfd1;
			overflow-y: auto;
			scrollbar-width: thin;
			scrollbar-color: rgba(246, 216, 137, 0.28) transparent;
			transform: translateX(0);
			transition: transform 0.26s cubic-bezier(0.2, 0.8, 0.2, 1), opacity 0.22s ease;
			box-shadow: -18px 0 42px rgba(0, 0, 0, 0.55);
		}

		.bp-mm-inspector.is-collapsed {
			transform: translateX(102%);
			opacity: 0;
			pointer-events: none;
		}

		.bp-mm-insp-top {
			display: flex;
			align-items: flex-start;
			justify-content: space-between;
			gap: 10px;
			margin-bottom: 6px;
		}

		.bp-mm-insp-close {
			appearance: none;
			background: transparent;
			border: none;
			color: #a6b2c7;
			cursor: pointer;
			padding: 4px;
			margin: -4px -4px 0 0;
			border-radius: 6px;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			flex-shrink: 0;
			transition: color 0.16s ease, background 0.16s ease;
		}

		.bp-mm-insp-close:hover {
			color: #fffdf8;
			background: rgba(255, 255, 255, 0.08);
		}

		.bp-mm-insp-kicker {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			font-size: 10.5px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.1em;
			color: var(--bp-gold-bright);
		}

		.bp-mm-insp-name {
			font-family: var(--bp-font-display);
			font-size: 20px;
			font-weight: 800;
			color: #fffdf8;
			margin: 0 0 4px;
			line-height: 1.24;
		}

		.bp-mm-insp-title {
			font-size: 13px;
			font-weight: 600;
			color: var(--bp-gold-light);
			margin-bottom: 10px;
		}

		.bp-mm-insp-bio {
			font-size: 13.5px;
			color: #cbd5e1;
			line-height: 1.62;
			margin: 0 0 18px;
		}

		.bp-mm-insp-group {
			padding-top: 14px;
			margin-top: 14px;
			border-top: 1px solid rgba(246, 216, 137, 0.16);
		}

		.bp-mm-insp-label {
			font-size: 10px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.12em;
			color: #94a3b8;
			margin-bottom: 9px;
		}

		.bp-mm-rel-list {
			display: flex;
			flex-wrap: wrap;
			gap: 8px 14px;
		}

		.bp-mm-rel-btn {
			appearance: none;
			background: transparent;
			border: none;
			border-bottom: 1px solid rgba(246, 216, 137, 0.35);
			padding: 2px 0;
			color: #f1e6d2;
			font-family: var(--bp-font-sans);
			font-size: 12.5px;
			font-weight: 600;
			cursor: pointer;
			display: inline-flex;
			align-items: center;
			gap: 6px;
			transition: color 0.16s ease, border-color 0.16s ease;
		}

		.bp-mm-rel-btn:hover {
			color: var(--bp-gold-light);
			border-bottom-color: var(--bp-gold-light);
		}

		.bp-mm-story-item {
			display: block;
			padding: 11px 0;
			border-bottom: 1px solid rgba(246, 216, 137, 0.12);
			text-decoration: none !important;
			color: inherit;
			transition: padding-left 0.18s ease;
		}

		.bp-mm-story-item:last-child {
			border-bottom: none;
		}

		.bp-mm-story-item:hover {
			padding-left: 4px;
		}

		.bp-mm-story-meta {
			font-size: 10px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.08em;
			color: var(--bp-gold-bright);
			margin-bottom: 3px;
		}

		.bp-mm-story-title {
			font-family: var(--bp-font-display);
			font-size: 14px;
			font-weight: 700;
			color: #fffdf8;
			line-height: 1.32;
			margin-bottom: 3px;
			transition: color 0.16s ease;
		}

		.bp-mm-story-item:hover .bp-mm-story-title {
			color: var(--bp-gold-light);
		}

		.bp-mm-story-loc {
			font-size: 11.5px;
			color: #94a3b8;
			margin-bottom: 5px;
		}

		.bp-mm-story-cta {
			font-size: 12px;
			font-weight: 700;
			color: var(--bp-gold-light);
		}

		.bp-mm-legend {
			display: flex;
			align-items: center;
			flex-wrap: wrap;
			gap: 10px 18px;
			padding-top: 12px;
			font-size: 11.5px;
			color: #6b523c;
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

		/* ==========================================================================
		   PANEL 3: INTERACTIVE SVG CARTOGRAPHIC MAP & TIMELINE (FRAMELESS — ZERO BOXES)
		   ========================================================================== */
		.bp-atlas-controls {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px 22px;
			flex-wrap: wrap;
			padding: 4px 0 14px;
			margin-bottom: 24px;
			border-bottom: 1px solid rgba(139, 98, 48, 0.22);
		}

		.bp-atlas-controls-left,
		.bp-atlas-controls-right {
			display: flex;
			align-items: center;
			gap: 18px;
			flex-wrap: wrap;
		}

		.bp-play-controls {
			display: inline-flex;
			align-items: center;
			gap: 14px;
		}

		.bp-play-link {
			appearance: none;
			background: transparent;
			border: none;
			color: #5e442c;
			font-family: var(--bp-font-sans);
			font-size: 12.5px;
			font-weight: 700;
			padding: 6px 0;
			cursor: pointer;
			display: inline-flex;
			align-items: center;
			gap: 5px;
			transition: color 0.16s ease;
		}

		.bp-play-link:hover {
			color: var(--bp-crimson);
		}

		.bp-play-link--primary {
			color: var(--bp-crimson);
			border-bottom: 1.5px solid rgba(143, 36, 22, 0.45);
		}

		.bp-play-link--primary.is-playing {
			color: var(--bp-teal);
			border-bottom-color: var(--bp-teal);
		}

		.bp-play-link svg {
			width: 14px;
			height: 14px;
		}

		.bp-atlas-workspace {
			position: relative;
		}

		/* Full-Width KOJD-Style Interactive Cartographic SVG Map Stage */
		.bp-svg-map-col {
			position: relative;
		}

		.bp-svg-map-stage {
			position: relative;
			width: 100%;
			height: 680px;
			border-radius: 14px;
			overflow: hidden;
			background-color: #060b14;
			background-image: radial-gradient(circle at 42% 45%, rgba(14, 116, 144, 0.16), rgba(6, 11, 20, 0.96) 72%);
			box-shadow: 0 22px 50px -16px rgba(6, 11, 20, 0.55);
		}

		.bp-svg-map-stage:fullscreen,
		.bp-svg-map-stage:-webkit-full-screen,
		.bp-svg-map-stage.is-fullscreen {
			position: fixed !important;
			inset: 0 !important;
			width: 100vw !important;
			height: 100vh !important;
			border-radius: 0 !important;
			z-index: 99999 !important;
		}

		.bp-svg-map-tools {
			position: absolute;
			top: 14px;
			left: 14px;
			z-index: 6;
			display: inline-flex;
			align-items: center;
			gap: 11px;
			padding: 7px 14px;
			border-radius: 999px;
			background: rgba(6, 11, 20, 0.82);
			border: 1px solid rgba(251, 191, 36, 0.24);
			-webkit-backdrop-filter: blur(10px);
			backdrop-filter: blur(10px);
			flex-wrap: wrap;
			max-width: calc(100% - 28px);
		}

		.bp-svg-map-tools .bp-map-tool-btn {
			display: inline-flex;
			align-items: center;
			gap: 5px;
		}

		.bp-svg-map-tools svg {
			width: 13px;
			height: 13px;
		}

		.bp-map-tool-sep {
			width: 1px;
			height: 12px;
			background: rgba(251, 191, 36, 0.25);
		}

		.bp-map-tool-btn {
			appearance: none;
			background: transparent;
			border: none;
			color: #cbd5e1;
			font-family: var(--bp-font-sans);
			font-size: 11.5px;
			font-weight: 600;
			padding: 2px 0;
			cursor: pointer;
			transition: color 0.15s ease;
		}

		.bp-map-tool-btn:hover,
		.bp-map-tool-btn.is-active {
			color: #fde68a;
		}

		.bp-bharat-svg {
			width: 100%;
			height: 100%;
			display: block;
			user-select: none;
			cursor: grab;
			touch-action: none;
		}

		.bp-bharat-svg.is-dragging {
			cursor: grabbing;
		}

		.bp-svg-pin {
			cursor: pointer;
			transition: opacity 0.2s ease;
		}

		.bp-svg-pin:focus {
			outline: none;
		}

		.bp-svg-pin-ring {
			fill: none;
			stroke-width: 2.2;
			opacity: 0;
			transform-box: fill-box;
			transform-origin: center;
		}

		.bp-svg-pin.is-active .bp-svg-pin-ring {
			opacity: 0.9;
			animation: bpPinPulse 2s ease-out infinite;
		}

		@keyframes bpPinPulse {
			0% { transform: scale(1); opacity: 0.95; }
			100% { transform: scale(2.35); opacity: 0; }
		}

		.bp-svg-journey-line {
			fill: none;
			stroke: #fbbf24;
			stroke-width: 2.4;
			stroke-dasharray: 6 4;
			stroke-linecap: round;
			opacity: 0.92;
			filter: drop-shadow(0 0 4px rgba(251, 191, 36, 0.65));
		}

		.bp-svg-tooltip {
			position: absolute;
			z-index: 9;
			pointer-events: none;
			opacity: 0;
			transform: translate(-50%, -118%);
			background: rgba(9, 13, 22, 0.94);
			border: 1px solid rgba(251, 191, 36, 0.32);
			color: #fef3c7;
			padding: 9px 13px;
			border-radius: 9px;
			font-size: 12px;
			line-height: 1.38;
			max-width: 260px;
			box-shadow: 0 14px 32px rgba(0, 0, 0, 0.6);
			transition: opacity 0.14s ease;
		}

		.bp-svg-tooltip.is-visible {
			opacity: 1;
		}

		.bp-svg-tooltip-seq {
			font-size: 10px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.08em;
			color: var(--bp-gold-light);
			margin-bottom: 2px;
		}

		.bp-svg-tooltip-title {
			font-family: var(--bp-font-display);
			font-size: 12.5px;
			font-weight: 700;
			color: #fffdf8;
			margin-bottom: 2px;
		}

		.bp-svg-tooltip-loc {
			font-size: 11px;
			color: #d3c3a8;
		}

		.bp-svg-legend {
			display: flex;
			align-items: center;
			flex-wrap: wrap;
			gap: 10px 16px;
			padding: 12px 2px 0;
			font-size: 11.5px;
			color: #6b523c;
		}

		.bp-svg-legend-item {
			display: inline-flex;
			align-items: center;
			gap: 6px;
		}

		/* Integrated Right-Docked Frosted Dark Side Panel Inside the SVG Map Stage */
		.bp-map-sidepanel {
			position: absolute;
			top: 0;
			right: 0;
			bottom: 0;
			width: 392px;
			max-width: 92%;
			z-index: 8;
			display: flex;
			flex-direction: column;
			background: rgba(9, 13, 22, 0.9);
			-webkit-backdrop-filter: blur(18px);
			backdrop-filter: blur(18px);
			border-left: 1px solid rgba(246, 216, 137, 0.22);
			color: #e6dfd1;
			transform: translateX(0);
			transition: transform 0.26s cubic-bezier(0.2, 0.8, 0.2, 1), opacity 0.22s ease;
			box-shadow: -18px 0 42px rgba(0, 0, 0, 0.55);
		}

		.bp-map-sidepanel.is-collapsed {
			transform: translateX(102%);
			opacity: 0;
			pointer-events: none;
		}

		.bp-map-sidepanel-header {
			flex-shrink: 0;
			padding: 16px 18px 12px;
			border-bottom: 1px solid rgba(246, 216, 137, 0.16);
		}

		.bp-timeline-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			margin-bottom: 11px;
		}

		.bp-timeline-head-left {
			display: flex;
			align-items: baseline;
			gap: 10px;
			min-width: 0;
		}

		.bp-timeline-title {
			font-family: var(--bp-font-display);
			font-size: 14.5px;
			font-weight: 700;
			color: #fffdf8;
			margin: 0;
			letter-spacing: 0.02em;
		}

		.bp-map-sidepanel .bp-results-count {
			font-size: 11px;
			font-weight: 600;
			color: #94a3b8;
			white-space: nowrap;
		}

		/* Play Sequence Controls Docked Inside the Map Side Panel */
		.bp-map-playbar {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			padding-top: 8px;
			border-top: 1px solid rgba(246, 216, 137, 0.12);
		}

		.bp-map-playbar-actions {
			display: inline-flex;
			align-items: center;
			gap: 12px;
		}

		.bp-map-sidepanel .bp-play-link {
			color: #cbd5e1;
			font-size: 12px;
			padding: 4px 0;
		}

		.bp-map-sidepanel .bp-play-link:hover {
			color: var(--bp-gold-light);
		}

		.bp-map-sidepanel .bp-play-link--primary {
			color: var(--bp-gold-light);
			border-bottom: 1.5px solid rgba(246, 216, 137, 0.6);
		}

		.bp-map-sidepanel .bp-play-link--primary.is-playing {
			color: #34d399;
			border-bottom-color: #34d399;
		}

		.bp-map-step-badge {
			font-size: 11px;
			font-weight: 700;
			color: #94a3b8;
			font-variant-numeric: tabular-nums;
			letter-spacing: 0.04em;
		}

		/* Selected Chronicle Spotlight Inside the Map Side Panel */
		.bp-atlas-spotlight {
			flex-shrink: 0;
			padding: 14px 18px 14px;
			border-bottom: 1px solid rgba(246, 216, 137, 0.18);
			background: rgba(246, 216, 137, 0.045);
		}

		.bp-atlas-spot-meta {
			font-size: 10px;
			font-weight: 700;
			text-transform: uppercase;
			letter-spacing: 0.09em;
			color: var(--bp-gold-bright);
			margin-bottom: 4px;
		}

		.bp-atlas-spot-title {
			font-family: var(--bp-font-display);
			font-size: 15.5px;
			font-weight: 700;
			color: #fffdf8;
			margin: 0 0 6px;
			line-height: 1.28;
		}

		.bp-atlas-spot-loc {
			display: flex;
			align-items: center;
			flex-wrap: wrap;
			gap: 3px 8px;
			font-size: 11.5px;
			color: #a6b2c7;
			margin-bottom: 8px;
			line-height: 1.4;
		}

		.bp-atlas-spot-loc strong {
			color: #e2d8c6;
		}

		.bp-atlas-spot-summary {
			font-size: 12.5px;
			color: #cbd5e1;
			margin: 0 0 10px;
			line-height: 1.55;
			display: -webkit-box;
			-webkit-line-clamp: 3;
			-webkit-box-orient: vertical;
			overflow: hidden;
		}

		.bp-atlas-spot-link {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			color: var(--bp-gold-light) !important;
			font-size: 12px;
			font-weight: 700;
			text-decoration: none !important;
			border-bottom: 1px solid rgba(246, 216, 137, 0.48);
			padding-bottom: 2px;
			transition: color 0.16s ease, border-color 0.16s ease;
		}

		.bp-atlas-spot-link:hover {
			color: #ffffff !important;
			border-bottom-color: #ffffff;
		}

		/* Scrollable Narrative Sequence Timeline Inside the Map Side Panel */
		.bp-timeline-list {
			flex: 1 1 auto;
			overflow-y: auto;
			padding: 4px 10px 18px 8px;
			scrollbar-width: thin;
			scrollbar-color: rgba(246, 216, 137, 0.28) transparent;
		}

		.bp-tl-row {
			width: 100%;
			appearance: none;
			background: transparent;
			border: none;
			border-bottom: 1px solid rgba(246, 216, 137, 0.1);
			border-left: 2.5px solid transparent;
			padding: 10px 8px 10px 10px;
			text-align: left;
			cursor: pointer;
			display: grid;
			grid-template-columns: 30px 1fr;
			gap: 8px;
			align-items: start;
			transition: background 0.16s ease, border-left-color 0.16s ease;
		}

		.bp-tl-row:hover {
			background: rgba(246, 216, 137, 0.08);
		}

		.bp-tl-row.is-active {
			background: rgba(246, 216, 137, 0.14);
			border-left-color: var(--bp-gold-bright);
		}

		.bp-tl-num {
			font-family: var(--bp-font-display);
			font-size: 12px;
			font-weight: 800;
			color: var(--bp-gold-bright);
			font-variant-numeric: tabular-nums;
			line-height: 1.32;
		}

		.bp-tl-row-title {
			font-family: var(--bp-font-display);
			font-size: 12.5px;
			font-weight: 700;
			color: #f8f3e8;
			line-height: 1.32;
			margin-bottom: 3px;
		}

		.bp-tl-row.is-active .bp-tl-row-title {
			color: var(--bp-gold-light);
		}

		.bp-tl-row-meta {
			display: flex;
			align-items: center;
			gap: 6px;
			font-size: 11px;
			color: #94a3b8;
			line-height: 1.32;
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
				gap: 28px;
			}
			.bp-mindmap-stage,
			.bp-svg-map-stage {
				height: 580px;
			}
			.bp-mm-inspector,
			.bp-map-sidepanel {
				width: 340px;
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
			transition: color 0.16s ease, opacity 0.16s ease;
		}

		.bp-menu-toggle:hover {
			color: #fffdf8;
		}

		.bp-menu-toggle svg {
			width: 22px;
			height: 22px;
		}

		.bp-menu-toggle .bp-icon-close {
			display: none;
		}

		.bp-menu-toggle.is-open .bp-icon-bars {
			display: none;
		}

		.bp-menu-toggle.is-open .bp-icon-close {
			display: block;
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
			.bp-brand-title {
				font-size: 16.5px;
			}
			.bp-brand-sub {
				display: none;
			}
			.bp-menu-toggle {
				display: inline-flex;
			}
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
			.bp-module-nav.is-open {
				display: flex;
			}
			.bp-nav-tab {
				width: 100%;
				justify-content: flex-start;
				font-size: 14.5px;
				padding: 13px 6px;
				min-height: 44px;
				border-bottom: 1px solid rgba(246, 216, 137, 0.09);
			}
			.bp-nav-tab:last-child {
				border-bottom: none;
			}
			.bp-nav-tab::after {
				display: none;
			}
			.bp-nav-tab.is-active {
				padding-left: 12px;
				border-left: 2.5px solid #f6d889;
			}
			.bp-nav-divider {
				display: none;
			}
		}

		@media (max-width: 767px) {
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
			.bp-toolbar .bp-sort-group {
				display: none;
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

			<button type="button" id="bp-menu-toggle" class="bp-menu-toggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="bp-mobile-nav">
				<svg class="bp-icon-bars" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
				<svg class="bp-icon-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
			</button>

			<nav id="bp-mobile-nav" class="bp-module-nav" aria-label="Bharatavarsha Project Modules">
				<a href="<?php echo esc_url( $home_url ); ?>" <?php echo 'chronicles' === $active_tab ? 'aria-current="page"' : ''; ?> class="bp-nav-tab <?php echo 'chronicles' === $active_tab ? 'is-active' : ''; ?>" data-bp-tab="chronicles">
					<svg class="bp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
					<span>Chronicles</span>
					<span class="bp-nav-badge"><?php echo intval( $total_count ); ?></span>
				</a>
				<a href="<?php echo esc_url( $tree_url ); ?>" <?php echo 'tree' === $active_tab ? 'aria-current="page"' : ''; ?> class="bp-nav-tab <?php echo 'tree' === $active_tab ? 'is-active' : ''; ?>" data-bp-tab="tree">
					<svg class="bp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="3" width="6" height="4" rx="1"/><rect x="2" y="17" width="6" height="4" rx="1"/><rect x="16" y="17" width="6" height="4" rx="1"/><path d="M12 7v5"/><path d="M5 17v-3a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v3"/></svg>
					<span>Family Tree</span>
				</a>
				<a href="<?php echo esc_url( $atlas_url ); ?>" <?php echo 'map' === $active_tab ? 'aria-current="page"' : ''; ?> class="bp-nav-tab <?php echo 'map' === $active_tab ? 'is-active' : ''; ?>" data-bp-tab="map">
					<svg class="bp-nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21"/><line x1="9" y1="3" x2="9" y2="18"/><line x1="15" y1="6" x2="15" y2="21"/></svg>
					<span>Map &amp; Timeline</span>
				</a>
				<a href="<?php echo esc_url( $stats_url ); ?>" <?php echo 'stats' === $active_tab ? 'aria-current="page"' : ''; ?> class="bp-nav-tab <?php echo 'stats' === $active_tab ? 'is-active' : ''; ?>" data-bp-tab="stats">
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
		     TAB 2: INTERACTIVE VAMSHAVALI MIND MAP & RIGHT-SIDE INDIVIDUAL INSPECTOR
		     =================================================================== -->
		<?php
		$mindmap_layout = array(
			'narayana-brahma'      => array( 'x' => 680,  'y' => 520, 'short' => 'Narayana & Brahma',     'parents' => array(),                                      'links' => array() ),
			'daksha'               => array( 'x' => 465,  'y' => 400, 'short' => 'Daksha Prajapati',      'parents' => array( 'narayana-brahma' ),                   'links' => array( 'kashyapa' ) ),
			'kashyapa'             => array( 'x' => 465,  'y' => 260, 'short' => 'Maharishi Kashyapa',    'parents' => array( 'narayana-brahma' ),                   'links' => array( 'daksha' ) ),
			'aditi-devas'          => array( 'x' => 220,  'y' => 120, 'short' => 'Aditi · 12 Adityas',    'parents' => array( 'kashyapa', 'daksha' ),                'links' => array( 'manu-ila' ) ),
			'diti-danu-asuras'     => array( 'x' => 210,  'y' => 240, 'short' => 'Diti & Danu · Asuras',  'parents' => array( 'kashyapa', 'daksha' ),                'links' => array( 'yayati-sharmishtha' ) ),
			'vinata-garuda'        => array( 'x' => 210,  'y' => 360, 'short' => 'Vinata · Garuda',       'parents' => array( 'kashyapa', 'daksha' ),                'links' => array() ),
			'kadru-nagas'          => array( 'x' => 215,  'y' => 490, 'short' => 'Kadru · Nagas',         'parents' => array( 'kashyapa', 'daksha' ),                'links' => array( 'abhimanyu-parikshit' ) ),
			'jaratkaru-couple'     => array( 'x' => 135,  'y' => 630, 'short' => 'Rishi & Naga Jaratkaru','parents' => array( 'kadru-nagas' ),                       'links' => array() ),
			'astika'               => array( 'x' => 155,  'y' => 775, 'short' => 'Sage Astika',           'parents' => array( 'jaratkaru-couple' ),                  'links' => array( 'emperor-janamejaya' ) ),
			'bhrigu-puloma'        => array( 'x' => 495,  'y' => 675, 'short' => 'Bhrigu & Puloma',       'parents' => array( 'narayana-brahma' ),                   'links' => array() ),
			'shukracharya'         => array( 'x' => 455,  'y' => 815, 'short' => 'Kavya Shukracharya',    'parents' => array( 'bhrigu-puloma' ),                     'links' => array( 'yayati-devayani' ) ),
			'brihaspati-kacha'     => array( 'x' => 695,  'y' => 745, 'short' => 'Brihaspati · Kacha',    'parents' => array( 'narayana-brahma' ),                   'links' => array( 'shukracharya' ) ),
			'chyavana-ruru'        => array( 'x' => 345,  'y' => 955, 'short' => 'Chyavana · Ruru',       'parents' => array( 'bhrigu-puloma' ),                     'links' => array() ),
			'dhaumya-utanka'       => array( 'x' => 625,  'y' => 955, 'short' => 'Dhaumya · Utanka',      'parents' => array( 'brihaspati-kacha' ),                  'links' => array( 'emperor-janamejaya' ) ),
			'manu-ila'             => array( 'x' => 915,  'y' => 390, 'short' => 'Manu · Ila & Budha',    'parents' => array( 'narayana-brahma' ),                   'links' => array( 'aditi-devas' ) ),
			'pururavas-nahusha'    => array( 'x' => 1110, 'y' => 275, 'short' => 'Pururavas · Nahusha',   'parents' => array( 'manu-ila' ),                          'links' => array() ),
			'yayati-devayani'      => array( 'x' => 1105, 'y' => 445, 'short' => 'Yayati + Devayani',     'parents' => array( 'pururavas-nahusha' ),                 'links' => array( 'shukracharya' ) ),
			'yayati-sharmishtha'   => array( 'x' => 1320, 'y' => 345, 'short' => 'Yayati + Sharmishtha',  'parents' => array( 'pururavas-nahusha' ),                 'links' => array( 'diti-danu-asuras' ) ),
			'emperor-puru'         => array( 'x' => 1335, 'y' => 505, 'short' => 'Emperor Puru',          'parents' => array( 'yayati-sharmishtha' ),                'links' => array() ),
			'vishwamitra-menaka'   => array( 'x' => 1545, 'y' => 335, 'short' => 'Vishwamitra + Menaka',  'parents' => array( 'narayana-brahma' ),                   'links' => array() ),
			'dushmanta-shakuntala' => array( 'x' => 1545, 'y' => 505, 'short' => 'Dushmanta + Shakuntala','parents' => array( 'emperor-puru', 'vishwamitra-menaka' ),'links' => array() ),
			'emperor-bharata'      => array( 'x' => 1545, 'y' => 660, 'short' => 'Emperor Bharata',       'parents' => array( 'dushmanta-shakuntala' ),              'links' => array() ),
			'hasti-samvarana-kuru' => array( 'x' => 1335, 'y' => 720, 'short' => 'Hasti · King Kuru',     'parents' => array( 'emperor-bharata' ),                   'links' => array() ),
			'vyasa-satyavati'      => array( 'x' => 1120, 'y' => 675, 'short' => 'Satyavati · Ved Vyasa', 'parents' => array( 'hasti-samvarana-kuru' ),              'links' => array() ),
			'shantanu-pandu'       => array( 'x' => 1335, 'y' => 865, 'short' => 'Shantanu · Pandu',      'parents' => array( 'hasti-samvarana-kuru', 'vyasa-satyavati' ), 'links' => array() ),
			'pandavas-draupadi'    => array( 'x' => 1120, 'y' => 880, 'short' => 'Pandavas & Draupadi',   'parents' => array( 'shantanu-pandu' ),                    'links' => array() ),
			'abhimanyu-parikshit'  => array( 'x' => 915,  'y' => 940, 'short' => 'Abhimanyu · Parikshit', 'parents' => array( 'pandavas-draupadi' ),                 'links' => array( 'kadru-nagas' ) ),
			'emperor-janamejaya'   => array( 'x' => 915,  'y' => 1065,'short' => 'Emperor Janamejaya',    'parents' => array( 'abhimanyu-parikshit' ),               'links' => array( 'astika', 'dhaumya-utanka' ) ),
		);

		$mindmap_nodes = array();
		foreach ( $genealogy_branches as $br ) {
			foreach ( $br['generations'] as $gen ) {
				foreach ( $gen['nodes'] as $nd ) {
					$nid    = $nd['id'];
					$pos    = isset( $mindmap_layout[ $nid ] ) ? $mindmap_layout[ $nid ] : array( 'x' => 900, 'y' => 520, 'short' => $nd['name'], 'parents' => array(), 'links' => array() );
					$linked = array();
					foreach ( $nd['story_ids'] as $sid ) {
						if ( isset( $story_by_id[ $sid ] ) ) {
							$st_obj   = $story_by_id[ $sid ];
							$linked[] = array(
								'id'        => intval( $st_obj['id'] ),
								'action'    => intval( $st_obj['action_seq'] ),
								'parva'     => $st_obj['parva'],
								'location'  => $st_obj['ancient_location'],
								'title'     => $st_obj['title'],
								'permalink' => $st_obj['permalink'],
							);
						}
					}
					$mindmap_nodes[] = array(
						'id'          => $nid,
						'shortName'   => $pos['short'],
						'name'        => $nd['name'],
						'title'       => $nd['title'],
						'house'       => $nd['house'],
						'relation'    => $nd['relation'],
						'genLabel'    => $gen['gen_label'],
						'branchId'    => $br['branch_id'],
						'branchTitle' => $br['branch_title'],
						'color'       => $br['house_color'],
						'x'           => $pos['x'],
						'y'           => $pos['y'],
						'parents'     => $pos['parents'],
						'links'       => $pos['links'],
						'stories'     => $linked,
					);
				}
			}
		}
		?>
		<section id="bp-panel-tree" class="bp-panel <?php echo 'tree' === $active_tab ? 'is-active' : ''; ?>" aria-label="Interactive Vamshavali Mind Map">
			<div class="bp-stats-header">
				<div class="bp-stats-header-copy">
					<div class="bp-stats-kicker">Interactive Vamshavali · Genealogy Mind Map</div>
					<h2 class="bp-stats-title">The Grand Family Tree of Bharatavarsha</h2>
					<p class="bp-stats-lead">
						Navigate freely across the interconnected lineages of the <em>Mahabharata</em>—drag to explore, zoom in or out, and click any individual node to inspect their lineage, jump to relatives, and read their associated chronicles.
					</p>
				</div>

				<div class="bp-stats-kpis" aria-label="Vamshavali Metrics">
					<div class="bp-kpi-item">
						<div class="bp-kpi-val"><?php echo intval( count( $mindmap_nodes ) ); ?></div>
						<div class="bp-kpi-lbl">Key Figures</div>
					</div>
					<div class="bp-kpi-item">
						<div class="bp-kpi-val">3</div>
						<div class="bp-kpi-lbl">Great Houses</div>
					</div>
					<div class="bp-kpi-item">
						<div class="bp-kpi-val">18</div>
						<div class="bp-kpi-lbl">Generations</div>
					</div>
					<div class="bp-kpi-item">
						<div class="bp-kpi-val"><?php echo intval( $total_count ); ?></div>
						<div class="bp-kpi-lbl">Chronicles</div>
					</div>
				</div>
			</div>

			<!-- Frameless Mind Map Controls -->
			<div class="bp-mindmap-controls">
				<div class="bp-mindmap-tabs" role="group" aria-label="Focus lineage branch">
					<button type="button" class="bp-filter-btn is-active" data-bp-mm-branch="all">All Lineages</button>
					<button type="button" class="bp-filter-btn" data-bp-mm-branch="cosmic-kashyapa">Cosmic &amp; Kashyapa</button>
					<button type="button" class="bp-filter-btn" data-bp-mm-branch="bhargava-angiras">Bhargava &amp; Angirasa</button>
					<button type="button" class="bp-filter-btn" data-bp-mm-branch="lunar-paurava-kuru">Lunar–Kuru Dynasty</button>
				</div>

				<div class="bp-search-box" style="width:260px;">
					<svg class="bp-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
					<input type="search" id="bp-mm-search" class="bp-search-input" placeholder="Find king, sage, or house..." aria-label="Search individual in family tree">
				</div>
			</div>

			<!-- Full-Width Mind Map Canvas with Integrated Right-Side Inspector Panel & Full Screen Support -->
			<div class="bp-mindmap-workspace">
				<div id="bp-mindmap-stage" class="bp-mindmap-stage">
					<div class="bp-mm-tools-left" role="group" aria-label="Mind map controls">
						<button type="button" class="bp-map-tool-btn" data-bp-mm-action="center">Center</button>
						<button type="button" class="bp-map-tool-btn" data-bp-mm-action="fit">Fit All</button>
						<span class="bp-map-tool-sep" aria-hidden="true"></span>
						<button type="button" class="bp-map-tool-btn" data-bp-mm-zoom="in" aria-label="Zoom in">+</button>
						<button type="button" class="bp-map-tool-btn" data-bp-mm-zoom="out" aria-label="Zoom out">&minus;</button>
						<span class="bp-map-tool-sep" aria-hidden="true"></span>
						<button type="button" id="bp-mm-toggle-panel" class="bp-map-tool-btn is-active" aria-expanded="true">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="15" y1="3" x2="15" y2="21"/></svg>
							<span>Details</span>
						</button>
						<span class="bp-map-tool-sep" aria-hidden="true"></span>
						<button type="button" id="bp-mm-fullscreen" class="bp-map-tool-btn" aria-label="Toggle full screen">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>
							<span>Full Screen</span>
						</button>
					</div>

					<svg id="bp-mindmap-svg" class="bp-mindmap-svg" viewBox="80 60 1560 1050" role="img" aria-label="Interactive Mind Map of Bharatavarsha Lineages">
						<g id="bp-mm-edges"></g>
						<g id="bp-mm-nodes"></g>
					</svg>

					<!-- Integrated Right-Docked Frosted Side Panel Inside Mind Map -->
					<aside id="bp-mm-inspector" class="bp-mm-inspector" aria-live="polite" aria-label="Selected Individual Details"></aside>

					<div class="bp-mm-hint">Drag to pan &middot; Scroll to zoom &middot; Click any node to inspect &amp; navigate</div>
				</div>

				<div class="bp-mm-legend" aria-label="Lineage color legend">
					<span class="bp-svg-legend-item"><span class="bp-stat-dot" style="background:#eab84b;"></span><span>Cosmic &amp; Kashyapa</span></span>
					<span class="bp-svg-legend-item"><span class="bp-stat-dot" style="background:#d97745;"></span><span>Bhargava &amp; Angirasa Rishis</span></span>
					<span class="bp-svg-legend-item"><span class="bp-stat-dot" style="background:#e0523c;"></span><span>Lunar–Paurava–Kuru Dynasty</span></span>
					<span class="bp-svg-legend-item"><span style="width:16px;height:0;border-top:1.5px dashed #b79557;display:inline-block;"></span><span>Cross-Lineage Union / Destiny</span></span>
				</div>

				<!-- Screen-reader & Search Crawler Semantic Index of the Vamshavali Mind Map -->
				<div class="bp-sr-only" style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;" aria-label="Vamshavali Lineage Directory">
					<?php foreach ( $genealogy_branches as $br ) : ?>
						<h3><?php echo esc_html( $br['branch_title'] ); ?></h3>
						<p><?php echo esc_html( $br['branch_sub'] ); ?></p>
						<ul>
							<?php foreach ( $br['generations'] as $gen ) : ?>
								<?php foreach ( $gen['nodes'] as $nd ) : ?>
									<li>
										<strong><?php echo esc_html( $nd['name'] ); ?></strong> (<?php echo esc_html( $nd['title'] ); ?>) — <?php echo esc_html( $nd['relation'] ); ?>
										<?php if ( ! empty( $nd['story_ids'] ) ) : ?>
											<?php foreach ( $nd['story_ids'] as $sid ) : ?>
												<?php if ( isset( $story_by_id[ $sid ] ) ) : ?>
													<a href="<?php echo esc_url( $story_by_id[ $sid ]['permalink'] ); ?>"><?php echo esc_html( $story_by_id[ $sid ]['title'] ); ?></a>
												<?php endif; ?>
											<?php endforeach; ?>
										<?php endif; ?>
									</li>
								<?php endforeach; ?>
							<?php endforeach; ?>
						</ul>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<!-- ===================================================================
		     TAB 3: INTERACTIVE SVG MAP OF BHARATAVARSHA + FRAMELESS TIMELINE
		     =================================================================== -->
		<section id="bp-panel-map" class="bp-panel <?php echo 'map' === $active_tab ? 'is-active' : ''; ?>" aria-label="Interactive SVG Map and Sequence Timeline of Bharatavarsha">
			<div class="bp-stats-header">
				<div class="bp-stats-header-copy">
					<div class="bp-stats-kicker">Sacred Geography &amp; Narrative Sequence Atlas</div>
					<h2 class="bp-stats-title">Interactive Map &amp; Timeline of Bharatavarsha</h2>
					<p class="bp-stats-lead">
						Explore every episode plotted onto an antique cartographic map of Bharatavarsha—from Himalayan hermitages and Takshashila to Kurukshetra, Hastinapura, Naimisharanya, and Pratishthana. Click any pin or timeline entry to trace its journey.
					</p>
				</div>

				<div class="bp-stats-kpis" aria-label="Atlas Metrics">
					<div class="bp-kpi-item">
						<div class="bp-kpi-val"><?php echo intval( $total_count ); ?></div>
						<div class="bp-kpi-lbl">Mapped Stories</div>
					</div>
					<div class="bp-kpi-item">
						<div class="bp-kpi-val"><?php echo intval( count( $era_meta ) ); ?></div>
						<div class="bp-kpi-lbl">Cosmic Eras</div>
					</div>
					<div class="bp-kpi-item">
						<div class="bp-kpi-val">22+</div>
						<div class="bp-kpi-lbl">Ancient Sites</div>
					</div>
					<div class="bp-kpi-item">
						<div class="bp-kpi-val"><?php echo intval( $journey_count ); ?></div>
						<div class="bp-kpi-lbl">Journey Arcs</div>
					</div>
				</div>
			</div>

			<!-- Frameless Control Strip -->
			<div class="bp-atlas-controls">
				<div class="bp-atlas-controls-left">
					<button type="button" class="bp-filter-btn is-active" data-bp-map-sort="action">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
						<span>Action Order</span>
					</button>
					<button type="button" class="bp-filter-btn" data-bp-map-sort="narration">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
						<span>Textual Order</span>
					</button>
					<span class="bp-toolbar-sep" aria-hidden="true"></span>
					<div class="bp-era-select-wrap">
						<select id="bp-map-era-select" class="bp-era-select" aria-label="Filter map by Cosmic Era">
							<option value="all">All 5 Eras (<?php echo intval( $total_count ); ?>)</option>
							<?php foreach ( $era_meta as $e_slug => $e_info ) : ?>
								<option value="<?php echo esc_attr( $e_slug ); ?>">
									<?php echo esc_html( $e_info['short'] ); ?> (<?php echo intval( $e_info['count'] ); ?>)
								</option>
							<?php endforeach; ?>
						</select>
						<svg class="bp-era-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
					</div>
					<div class="bp-era-select-wrap">
						<select id="bp-map-realm-select" class="bp-era-select" aria-label="Filter map by Realm">
							<option value="all">All Realms</option>
							<option value="terrestrial">Terrestrial Sites</option>
							<option value="celestial">Celestial Anchors</option>
						</select>
						<svg class="bp-era-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
					</div>
				</div>

				<div class="bp-atlas-controls-right">
					<div class="bp-search-box" style="width:240px;">
						<svg class="bp-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
						<input type="search" id="bp-map-search" class="bp-search-input" placeholder="Filter place or hero..." aria-label="Filter map stories">
					</div>
				</div>
			</div>

			<!-- Full-Width Expandable KOJD-Style SVG Map Stage with Integrated Right Side Panel & Play Sequence -->
			<?php $kojd_geo = function_exists( 'ais_get_kojd_map_geometry' ) ? ais_get_kojd_map_geometry() : array( 'width' => 1000, 'height' => 840, 'unifiedRealmPath' => '', 'backgroundLandPath' => '' ); ?>
			<div class="bp-atlas-workspace">
				<div class="bp-svg-map-col">
					<div id="bp-svg-map-stage" class="bp-svg-map-stage">
						<div class="bp-svg-map-tools" role="group" aria-label="Map style, zoom, side panel, and full screen controls">
							<button type="button" class="bp-map-tool-btn is-active" data-bp-map-style="terrain">Terrain</button>
							<button type="button" class="bp-map-tool-btn" data-bp-map-style="night">Night Atlas</button>
							<span class="bp-map-tool-sep" aria-hidden="true"></span>
							<button type="button" class="bp-map-tool-btn is-active" data-bp-map-view="aryavarta">Aryavarta</button>
							<button type="button" class="bp-map-tool-btn" data-bp-map-view="full">Full Map</button>
							<span class="bp-map-tool-sep" aria-hidden="true"></span>
							<button type="button" class="bp-map-tool-btn" data-bp-map-zoom="in" aria-label="Zoom in">+</button>
							<button type="button" class="bp-map-tool-btn" data-bp-map-zoom="out" aria-label="Zoom out">&minus;</button>
							<span class="bp-map-tool-sep" aria-hidden="true"></span>
							<button type="button" id="bp-map-toggle-panel" class="bp-map-tool-btn is-active" aria-expanded="true" aria-controls="bp-map-sidepanel">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="15" y1="3" x2="15" y2="21"/></svg>
								<span>Timeline</span>
							</button>
							<button type="button" id="bp-map-fullscreen" class="bp-map-tool-btn" aria-label="Toggle full screen">
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>
								<span>Full Screen</span>
							</button>
						</div>

						<div id="bp-svg-tooltip" class="bp-svg-tooltip" role="tooltip" aria-hidden="true"></div>

						<!-- KOJD-Matched High-Resolution Natural Earth 50m Mercator SVG Map of Bharatavarsha (1000 x 840) -->
						<svg id="bp-bharat-svg" class="bp-bharat-svg" viewBox="165 30 780 510" preserveAspectRatio="xMidYMid meet" role="img" aria-label="Interactive Terrain Map of Bharatavarsha with Story Pins">
							<defs>
								<clipPath id="bp-kojd-realm-clip">
									<path d="<?php echo esc_attr( $kojd_geo['unifiedRealmPath'] ); ?>" />
								</clipPath>
								<g id="bp-kojd-river-label-defs"></g>
							</defs>

							<!-- Subtle KOJD Cartographic Graticule -->
							<g stroke="rgba(148, 163, 184, 0.08)" stroke-width="0.9" fill="none">
								<line x1="0" y1="140" x2="1000" y2="140" />
								<line x1="0" y1="280" x2="1000" y2="280" />
								<line x1="0" y1="420" x2="1000" y2="420" />
								<line x1="0" y1="560" x2="1000" y2="560" />
								<line x1="0" y1="700" x2="1000" y2="700" />
								<line x1="166" y1="0" x2="166" y2="840" />
								<line x1="333" y1="0" x2="333" y2="840" />
								<line x1="500" y1="0" x2="500" y2="840" />
								<line x1="666" y1="0" x2="666" y2="840" />
								<line x1="833" y1="0" x2="833" y2="840" />
							</g>

							<!-- Night Atlas Fallback Vector Base (Visible in Night Atlas Mode or Before Terrain Canvas Ready) -->
							<g id="bp-kojd-night-layer">
								<path d="<?php echo esc_attr( $kojd_geo['backgroundLandPath'] ); ?>" fill="#0d1526" stroke="#1e293b" stroke-width="0.85" />
								<path d="<?php echo esc_attr( $kojd_geo['unifiedRealmPath'] ); ?>" fill="#1b2436" stroke="rgba(251, 191, 36, 0.38)" stroke-width="1.1" />
							</g>

							<!-- KOJD Shaded Procedural Terrain Relief Image (Rendered Client-Side via Offscreen Canvas) -->
							<image id="bp-kojd-terrain-img" x="0" y="0" width="1000" height="840" preserveAspectRatio="none" style="pointer-events:none;" />

							<!-- KOJD Tapered Glowing Rivers (Clipped Inside Bharatavarsha Coastline) -->
							<g id="bp-kojd-rivers" clip-path="url(#bp-kojd-realm-clip)" style="pointer-events:none;"></g>

							<!-- Subtle Golden Realm Outline -->
							<path d="<?php echo esc_attr( $kojd_geo['unifiedRealmPath'] ); ?>" fill="none" stroke="rgba(251, 191, 36, 0.34)" stroke-width="1.05" style="pointer-events:none;" />

							<!-- KOJD Physical Map Labels & Curved River Names -->
							<g id="bp-kojd-labels" style="pointer-events:none;"></g>

							<!-- Dynamic Journey Arcs & Story Pins Layers -->
							<g id="bp-svg-journeys"></g>
							<g id="bp-svg-pins"></g>
						</svg>

						<!-- Integrated Right-Docked Frosted Side Panel Inside the Map (Play Sequence + Active Chronicle + Narrative Timeline) -->
						<aside id="bp-map-sidepanel" class="bp-map-sidepanel" aria-label="Narrative Sequence Timeline and Playback">
							<div class="bp-map-sidepanel-header">
								<div class="bp-timeline-head">
									<div class="bp-timeline-head-left">
										<h3 class="bp-timeline-title">Narrative Sequence</h3>
										<span id="bp-map-count" class="bp-results-count"><?php echo intval( $total_count ); ?> stories</span>
									</div>
									<button type="button" id="bp-map-panel-close" class="bp-mm-insp-close" aria-label="Collapse side panel" title="Hide side panel">
										<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
									</button>
								</div>

								<div class="bp-map-playbar" aria-label="Sequence playback">
									<div class="bp-map-playbar-actions">
										<button type="button" id="bp-map-prev" class="bp-play-link">
											<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
											<span>Prev</span>
										</button>
										<button type="button" id="bp-map-play" class="bp-play-link bp-play-link--primary">
											<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="6 4 20 12 6 20 6 4"/></svg>
											<span>Play Sequence</span>
										</button>
										<button type="button" id="bp-map-next" class="bp-play-link">
											<span>Next</span>
											<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
										</button>
									</div>
									<span id="bp-map-step-badge" class="bp-map-step-badge">1 / <?php echo intval( $total_count ); ?></span>
								</div>
							</div>

							<!-- Active Story Spotlight Inside Side Panel -->
							<div id="bp-atlas-spotlight" class="bp-atlas-spotlight" aria-live="polite"></div>

							<!-- Scrollable Narrative Sequence Timeline -->
							<div id="bp-atlas-timeline-list" class="bp-timeline-list" role="listbox" aria-label="Stories in sequence"></div>
						</aside>

						<div class="bp-mm-hint">Drag to pan &middot; Scroll to zoom &middot; Click any pin to inspect &amp; trace journey</div>
					</div>

					<!-- Era Color Legend -->
					<div class="bp-svg-legend" aria-label="Era pin color legend">
						<?php foreach ( $era_meta as $e_info ) : ?>
							<span class="bp-svg-legend-item">
								<span class="bp-stat-dot" style="background:<?php echo esc_attr( $e_info['color'] ); ?>;"></span>
								<span><?php echo esc_html( $e_info['short'] ); ?></span>
							</span>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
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

	<!-- Lightweight Zero-Dependency Interactive Controller (Native SVG Atlas + Instant Filters) -->
	<script>
	(function() {
		'use strict';

		var ALL_STORIES = <?php echo wp_json_encode( $all_stories ); ?>;
		var ERA_COLORS = {
			'era-1-cosmic-dawn': '#c89128',
			'era-2-lunar-ancestors': '#a83223',
			'era-3-rise-of-kurus': '#1e5e63',
			'era-4-sarpa-satra': '#7a3e24',
			'era-5-naimisharanya-frame': '#5b2c56'
		};

		var tabButtons = document.querySelectorAll('[data-bp-tab]');
		var panels = {
			chronicles: document.getElementById('bp-panel-chronicles'),
			tree: document.getElementById('bp-panel-tree'),
			map: document.getElementById('bp-panel-map'),
			stats: document.getElementById('bp-panel-stats')
		};

		/* ======================================================================
		   KOJD-MATCHED SHADED TERRAIN SVG MAP OF BHARATAVARSHA + TIMELINE ENGINE
		   ====================================================================== */
		var KOJD_GEO = <?php echo wp_json_encode( array(
			'width'              => $kojd_geo['width'],
			'height'             => $kojd_geo['height'],
			'lonMin'             => isset( $kojd_geo['lonMin'] ) ? $kojd_geo['lonMin'] : 62.0,
			'lonMax'             => isset( $kojd_geo['lonMax'] ) ? $kojd_geo['lonMax'] : 97.0,
			'latMin'             => isset( $kojd_geo['latMin'] ) ? $kojd_geo['latMin'] : 5.0,
			'latMax'             => isset( $kojd_geo['latMax'] ) ? $kojd_geo['latMax'] : 38.0,
			'unifiedRealmPath'   => $kojd_geo['unifiedRealmPath'],
			'backgroundLandPath' => $kojd_geo['backgroundLandPath'],
		) ); ?>;

		var KOJD_RIVERS = [
			{ id: 'indus', name: 'Indus (Sindhu)', showLabel: true, startW: 0.9, endW: 3.1, coords: [[81.2,31.3],[78.6,33.8],[76.4,35.1],[74.5,35.8],[72.9,34.4],[72.2,33.7],[71.4,32.5],[70.9,30.8],[70.4,29.1],[68.9,27.6],[68.3,26.2],[68.2,24.9],[67.5,23.9]] },
			{ id: 'jhelum', name: 'Jhelum', isTrib: true, startW: 0.55, endW: 1.4, coords: [[75.1,34.1],[73.8,34],[73.5,32.9],[72.3,31.3],[71.9,30.6]] },
			{ id: 'chenab', name: 'Chenab', isTrib: true, startW: 0.55, endW: 1.6, coords: [[77,32.8],[75.4,33],[74.1,32.4],[72.8,31.2],[71.4,29.9],[70.6,29.2]] },
			{ id: 'sutlej', name: 'Sutlej', isTrib: true, startW: 0.55, endW: 1.55, coords: [[78.8,31.7],[77.2,31.4],[75.6,31],[73.9,30.6],[72.3,29.9],[71.1,29.4]] },
			{ id: 'kabul', name: 'Kabul', isTrib: true, startW: 0.5, endW: 1.25, coords: [[68.7,34.5],[69.6,34.6],[70.6,34.4],[71.7,34],[72.2,33.8]] },
			{ id: 'ganga', name: 'Ganga', showLabel: true, startW: 0.95, endW: 3.3, coords: [[78.9,30.9],[78.2,29.9],[78.3,28.9],[79.4,27.6],[80.4,26.5],[81.8,25.4],[83.1,25.3],[84.9,25.6],[86.6,25.3],[87.9,24.8],[88.6,24.1],[89.7,23.6],[90.5,22.8],[90.8,22.1]] },
			{ id: 'hooghly', name: 'Hooghly', isTrib: true, startW: 1.2, endW: 2.1, coords: [[88,24.6],[88.3,23.5],[88.35,22.5],[88.1,21.7]] },
			{ id: 'yamuna', name: 'Yamuna', showLabel: true, isTrib: true, startW: 0.6, endW: 1.85, coords: [[78.4,30.9],[77.5,30.2],[77.2,28.7],[77.8,27.4],[79.1,26.7],[80.6,25.9],[81.8,25.4]] },
			{ id: 'chambal', name: 'Chambal', isTrib: true, startW: 0.5, endW: 1.3, coords: [[75.6,22.7],[75.8,24.4],[76.3,25.5],[77.7,26.6],[79.2,26.5]] },
			{ id: 'ghaghara', name: 'Ghaghara', isTrib: true, startW: 0.55, endW: 1.55, coords: [[81.1,29.7],[81.4,28.2],[82.4,26.8],[83.7,26.2],[84.7,25.8]] },
			{ id: 'brahmaputra', name: 'Brahmaputra', showLabel: true, startW: 0.95, endW: 3.0, coords: [[95.8,28.1],[94.6,27.5],[93.2,26.7],[91.7,26.2],[90.2,26],[89.8,25.1],[89.7,24.1],[89.8,23.6]] },
			{ id: 'narmada', name: 'Narmada', showLabel: true, startW: 0.6, endW: 1.95, coords: [[81.7,22.7],[80,23.1],[78.2,22.8],[76.4,22.3],[74.6,22],[72.8,21.6]] },
			{ id: 'tapi', name: 'Tapi', isTrib: true, startW: 0.45, endW: 1.35, coords: [[78.2,21.8],[76.4,21.1],[74.4,21.3],[72.7,21.1]] },
			{ id: 'mahanadi', name: 'Mahanadi', startW: 0.6, endW: 1.9, coords: [[81.8,20.4],[82.6,21.7],[84,21.4],[85.2,20.5],[86.5,20.3]] },
			{ id: 'godavari', name: 'Godavari', showLabel: true, startW: 0.65, endW: 2.45, coords: [[73.7,19.9],[75.4,19.4],[77.4,19],[79.2,18.8],[80.6,17.9],[81.7,17],[82.3,16.6]] },
			{ id: 'krishna', name: 'Krishna', showLabel: true, startW: 0.6, endW: 2.25, coords: [[73.8,17.8],[75.4,16.5],[77.2,16.2],[79,16.2],[80.5,16.5],[81,15.8]] },
			{ id: 'kaveri', name: 'Kaveri', showLabel: true, startW: 0.6, endW: 1.85, coords: [[75.5,12.4],[76.7,12.3],[77.7,11.7],[78.7,10.9],[79.8,11.1]] }
		];

		var KOJD_MOUNTAINS = [
			{ w: 1.0, px: 34, snow: true, coords: [[74.2,35.3],[76.3,34.1],[78.2,32],[80.6,30.2],[83.4,28.9],[86.5,28],[89.4,27.8],[92.8,28],[95.8,28.6]] },
			{ w: 1.0, px: 28, snow: true, coords: [[72.2,36.7],[74.8,36.2],[76.8,35.6],[78.6,34.7]] },
			{ w: 0.92, px: 30, snow: true, coords: [[64.5,34.4],[66.8,34.7],[68.9,35.3],[71.1,35.9],[72.8,36.4]] },
			{ w: 0.65, px: 20, snow: false, coords: [[70.2,33.4],[69.7,31.3],[67.8,29.3],[67.1,26.8]] },
			{ w: 0.45, px: 16, snow: false, coords: [[73.2,24.4],[74.5,25.8],[76,27.2],[76.8,28]] },
			{ w: 0.62, px: 17, snow: false, coords: [[73.5,20.3],[73.8,17.8],[74.6,15],[75.8,12.4],[77,9.8]] },
			{ w: 0.44, px: 17, snow: false, coords: [[75.5,21.6],[78.5,22.3],[81.8,22.2],[83.5,19.6],[81.2,17.4],[79.1,14.5]] }
		];

		var KOJD_DESERTS = [
			{ lon: 71.6, lat: 26.9, rx: 56, ry: 44, s: 1.0 },
			{ lon: 70.5, lat: 28.4, rx: 42, ry: 32, s: 0.85 },
			{ lon: 64.5, lat: 29.2, rx: 62, ry: 40, s: 0.95 },
			{ lon: 65.8, lat: 27.4, rx: 48, ry: 32, s: 0.9 }
		];

		var KOJD_JUNGLES = [
			{ lon: 75.5, lat: 12.2, rx: 28, ry: 52, s: 0.9 },
			{ lon: 73.8, lat: 17.5, rx: 20, ry: 40, s: 0.78 },
			{ lon: 80.8, lat: 20.9, rx: 54, ry: 38, s: 0.88 },
			{ lon: 93.2, lat: 25.8, rx: 52, ry: 40, s: 0.95 },
			{ lon: 89.2, lat: 22.1, rx: 30, ry: 20, s: 0.82 },
			{ lon: 80.7, lat: 7.4, rx: 22, ry: 22, s: 0.88 }
		];

		var KOJD_LABELS = [
			{ text: 'H I M A L A Y A S', lon: 84.5, lat: 29.4, kind: 'mountain', rot: 16, size: 11 },
			{ text: 'H I N D U  K U S H', lon: 68.4, lat: 35.6, kind: 'mountain', rot: -15, size: 9.5 },
			{ text: 'T H A R  D E S E R T', lon: 71.5, lat: 26.8, kind: 'desert', rot: 0, size: 8.5 },
			{ text: 'W E S T E R N  G H A T S', lon: 73.6, lat: 15.6, kind: 'mountain', rot: 72, size: 8 },
			{ text: 'D E C C A N  P L A T E A U', lon: 77.6, lat: 17.6, kind: 'plain', rot: 0, size: 8.5 },
			{ text: 'A R A B I A N  S E A', lon: 67.2, lat: 15.5, kind: 'sea', rot: 0, size: 11 },
			{ text: 'B A Y  O F  B E N G A L', lon: 88.2, lat: 15.0, kind: 'sea', rot: 0, size: 11 }
		];

		var svgEl = document.getElementById('bp-bharat-svg');
		var pinsLayer = document.getElementById('bp-svg-pins');
		var journeysLayer = document.getElementById('bp-svg-journeys');
		var riversLayer = document.getElementById('bp-kojd-rivers');
		var riverLabelDefs = document.getElementById('bp-kojd-river-label-defs');
		var labelsLayer = document.getElementById('bp-kojd-labels');
		var terrainImgEl = document.getElementById('bp-kojd-terrain-img');
		var nightLayerEl = document.getElementById('bp-kojd-night-layer');
		var tooltipEl = document.getElementById('bp-svg-tooltip');
		var stageEl = document.getElementById('bp-svg-map-stage');
		var spotlightEl = document.getElementById('bp-atlas-spotlight');
		var timelineListEl = document.getElementById('bp-atlas-timeline-list');
		var mapCountEl = document.getElementById('bp-map-count');
		var mapEraSelect = document.getElementById('bp-map-era-select');
		var mapRealmSelect = document.getElementById('bp-map-realm-select');
		var mapSearchInput = document.getElementById('bp-map-search');
		var mapPlayBtn = document.getElementById('bp-map-play');
		var mapPrevBtn = document.getElementById('bp-map-prev');
		var mapNextBtn = document.getElementById('bp-map-next');
		var mapSidePanelEl = document.getElementById('bp-map-sidepanel');
		var mapTogglePanelBtn = document.getElementById('bp-map-toggle-panel');
		var mapPanelCloseBtn = document.getElementById('bp-map-panel-close');
		var mapFullscreenBtn = document.getElementById('bp-map-fullscreen');
		var mapStepBadgeEl = document.getElementById('bp-map-step-badge');

		var mapState = {
			inited: false,
			terrainBuilt: false,
			styleMode: 'terrain',
			sortMode: 'action',
			era: 'all',
			realm: 'all',
			query: '',
			filtered: [],
			activeId: null,
			playTimer: null,
			panelOpen: true,
			isFullscreen: false,
			viewBox: [165, 30, 780, 510],
			dragging: false,
			dragMoved: false,
			dragStart: null
		};

		function setMapPanelOpen(open) {
			mapState.panelOpen = !!open;
			if (mapSidePanelEl) {
				mapSidePanelEl.classList.toggle('is-collapsed', !mapState.panelOpen);
			}
			if (mapTogglePanelBtn) {
				mapTogglePanelBtn.classList.toggle('is-active', mapState.panelOpen);
				mapTogglePanelBtn.setAttribute('aria-expanded', mapState.panelOpen ? 'true' : 'false');
			}
		}

		function syncMapFullscreenUi() {
			var fsEl = document.fullscreenElement || document.webkitFullscreenElement;
			var active = (fsEl === stageEl) || (stageEl && stageEl.classList.contains('is-fullscreen'));
			mapState.isFullscreen = active;
			if (mapFullscreenBtn) {
				mapFullscreenBtn.classList.toggle('is-active', active);
				var sp = mapFullscreenBtn.querySelector('span');
				if (sp) sp.textContent = active ? 'Exit Full Screen' : 'Full Screen';
			}
		}

		function toggleMapFullscreen() {
			if (!stageEl) return;
			var fsEl = document.fullscreenElement || document.webkitFullscreenElement;
			if (fsEl === stageEl) {
				if (document.exitFullscreen) document.exitFullscreen();
				else if (document.webkitExitFullscreen) document.webkitExitFullscreen();
				stageEl.classList.remove('is-fullscreen');
				syncMapFullscreenUi();
				return;
			}
			if (stageEl.classList.contains('is-fullscreen')) {
				stageEl.classList.remove('is-fullscreen');
				syncMapFullscreenUi();
				return;
			}
			if (stageEl.requestFullscreen) {
				stageEl.requestFullscreen().catch(function() {
					stageEl.classList.add('is-fullscreen');
					syncMapFullscreenUi();
				});
			} else if (stageEl.webkitRequestFullscreen) {
				stageEl.webkitRequestFullscreen();
			} else {
				stageEl.classList.add('is-fullscreen');
				syncMapFullscreenUi();
			}
		}

		var SVG_NS = 'http://www.w3.org/2000/svg';

		function mercY(lat) {
			var rad = (Math.max(-85, Math.min(85, lat)) * Math.PI) / 180;
			return Math.log(Math.tan(Math.PI / 4 + rad / 2));
		}
		var MERC_TOP = mercY(KOJD_GEO.latMax);
		var MERC_BOT = mercY(KOJD_GEO.latMin);

		function projectCoord(lat, lng) {
			var x = ((Number(lng) - KOJD_GEO.lonMin) / (KOJD_GEO.lonMax - KOJD_GEO.lonMin)) * KOJD_GEO.width;
			var y = ((MERC_TOP - mercY(Number(lat))) / (MERC_TOP - MERC_BOT)) * KOJD_GEO.height;
			return { x: x, y: y };
		}

		function smoothBezierPath(pts) {
			if (pts.length < 2) return '';
			if (pts.length === 2) return 'M ' + pts[0][0].toFixed(1) + ' ' + pts[0][1].toFixed(1) + ' L ' + pts[1][0].toFixed(1) + ' ' + pts[1][1].toFixed(1);
			var d = 'M ' + pts[0][0].toFixed(1) + ' ' + pts[0][1].toFixed(1);
			for (var i = 0; i < pts.length - 1; i++) {
				var p0 = pts[Math.max(0, i - 1)], p1 = pts[i], p2 = pts[i + 1], p3 = pts[Math.min(pts.length - 1, i + 2)];
				var c1x = p1[0] + (p2[0] - p0[0]) / 6, c1y = p1[1] + (p2[1] - p0[1]) / 6;
				var c2x = p2[0] - (p3[0] - p1[0]) / 6, c2y = p2[1] - (p3[1] - p1[1]) / 6;
				d += ' C ' + c1x.toFixed(1) + ' ' + c1y.toFixed(1) + ', ' + c2x.toFixed(1) + ' ' + c2y.toFixed(1) + ', ' + p2[0].toFixed(1) + ' ' + p2[1].toFixed(1);
			}
			return d;
		}

		function canvasCurve(ctx, pts) {
			if (pts.length < 2) return;
			ctx.beginPath();
			ctx.moveTo(pts[0][0], pts[0][1]);
			for (var i = 0; i < pts.length - 1; i++) {
				var p0 = pts[Math.max(0, i - 1)], p1 = pts[i], p2 = pts[i + 1], p3 = pts[Math.min(pts.length - 1, i + 2)];
				ctx.bezierCurveTo(
					p1[0] + (p2[0] - p0[0]) / 6, p1[1] + (p2[1] - p0[1]) / 6,
					p2[0] - (p3[0] - p1[0]) / 6, p2[1] - (p3[1] - p1[1]) / 6,
					p2[0], p2[1]
				);
			}
			ctx.stroke();
		}

		function lerp(a, b, t) { return a + (b - a) * t; }
		function clamp01(v) { return v < 0 ? 0 : (v > 1 ? 1 : v); }
		function hash2(x, y) {
			var s = Math.sin(x * 127.1 + y * 311.7) * 43758.5453123;
			return s - Math.floor(s);
		}
		function vNoise(x, y) {
			var ix = Math.floor(x), iy = Math.floor(y);
			var fx = x - ix, fy = y - iy;
			var ux = fx * fx * (3 - 2 * fx), uy = fy * fy * (3 - 2 * fy);
			var a = hash2(ix, iy), b = hash2(ix + 1, iy), c = hash2(ix, iy + 1), d = hash2(ix + 1, iy + 1);
			return lerp(lerp(a, b, ux), lerp(c, d, ux), uy);
		}
		function fbm(x, y, oct) {
			var sum = 0, amp = 0.5, freq = 1;
			for (var i = 0; i < oct; i++) { sum += vNoise(x * freq, y * freq) * amp; freq *= 2.05; amp *= 0.5; }
			return sum;
		}
		function ridgeNoise(x, y, oct) {
			var sum = 0, amp = 0.5, freq = 1;
			for (var i = 0; i < oct; i++) {
				var n = 1 - Math.abs(vNoise(x * freq, y * freq) * 2 - 1);
				sum += n * n * amp;
				freq *= 2.1;
				amp *= 0.5;
			}
			return Math.min(1.2, sum);
		}

		function buildKojdTerrainDataUrl() {
			if (typeof Path2D === 'undefined') return '';
			try {
				var scale = 0.56;
				var W = KOJD_GEO.width, H = KOJD_GEO.height;
				var cw = Math.round(W * scale), ch = Math.round(H * scale);
				var mkCanvas = function() { var c = document.createElement('canvas'); c.width = cw; c.height = ch; return c; };

				var realmP = new Path2D(KOJD_GEO.unifiedRealmPath);
				var bgP = new Path2D(KOJD_GEO.backgroundLandPath);

				// 1. Coastal distance glow buffer
				var coastCtx = mkCanvas().getContext('2d', { willReadFrequently: true });
				coastCtx.save();
				coastCtx.scale(scale, scale);
				coastCtx.filter = 'blur(15px)';
				coastCtx.fillStyle = '#ffffff';
				coastCtx.fill(realmP);
				coastCtx.fill(bgP);
				coastCtx.filter = 'blur(4px)';
				coastCtx.fill(realmP);
				coastCtx.restore();
				var coastData = coastCtx.getImageData(0, 0, cw, ch).data;

				// 2. Mask buffer (Red = Bharatavarsha realm, Blue = neighbor land)
				var maskCtx = mkCanvas().getContext('2d', { willReadFrequently: true });
				maskCtx.save();
				maskCtx.scale(scale, scale);
				maskCtx.fillStyle = '#0000ff';
				maskCtx.fill(bgP);
				maskCtx.fillStyle = '#ff0000';
				maskCtx.fill(realmP);
				maskCtx.restore();
				var maskData = maskCtx.getImageData(0, 0, cw, ch).data;

				// 3. Biome buffers: A (R=mountain, G=snow, B=jungle), B (R=desert, G=river valley)
				var bioA = mkCanvas().getContext('2d', { willReadFrequently: true });
				var bioB = mkCanvas().getContext('2d', { willReadFrequently: true });
				bioA.fillStyle = '#000'; bioA.fillRect(0, 0, cw, ch); bioA.globalCompositeOperation = 'lighter';
				bioB.fillStyle = '#000'; bioB.fillRect(0, 0, cw, ch); bioB.globalCompositeOperation = 'lighter';

				var radSpot = function(ctx, cx, cy, rx, ry, col) {
					ctx.save();
					ctx.translate(cx * scale, cy * scale);
					ctx.scale(rx * scale, ry * scale);
					var g = ctx.createRadialGradient(0, 0, 0, 0, 0, 1);
					g.addColorStop(0, col);
					g.addColorStop(1, 'rgba(0,0,0,0)');
					ctx.fillStyle = g;
					ctx.beginPath();
					ctx.arc(0, 0, 1, 0, Math.PI * 2);
					ctx.fill();
					ctx.restore();
				};

				bioA.save(); bioA.scale(scale, scale); bioA.lineCap = 'round'; bioA.lineJoin = 'round';
				KOJD_MOUNTAINS.forEach(function(m) {
					var pts = m.coords.map(function(c) { var p = projectCoord(c[1], c[0]); return [p.x, p.y]; });
					bioA.filter = 'blur(11px)';
					bioA.strokeStyle = 'rgba(' + Math.round(165 * m.w) + ', 0, 0, 0.85)';
					bioA.lineWidth = m.px * 1.4;
					canvasCurve(bioA, pts);
					bioA.filter = 'blur(4px)';
					bioA.strokeStyle = 'rgba(' + Math.round(235 * m.w) + ', ' + (m.snow ? Math.round(215 * m.w) : 0) + ', 0, 0.95)';
					bioA.lineWidth = m.px * 0.55;
					canvasCurve(bioA, pts);
				});
				bioA.restore();

				KOJD_JUNGLES.forEach(function(j) {
					var p = projectCoord(j.lat, j.lon);
					radSpot(bioA, p.x, p.y, j.rx, j.ry, 'rgba(0, 0, ' + Math.round(210 * j.s) + ', 0.92)');
				});
				KOJD_DESERTS.forEach(function(d) {
					var p = projectCoord(d.lat, d.lon);
					radSpot(bioB, p.x, p.y, d.rx, d.ry, 'rgba(' + Math.round(235 * d.s) + ', 0, 0, 0.95)');
				});

				bioB.save(); bioB.scale(scale, scale); bioB.lineCap = 'round'; bioB.lineJoin = 'round';
				KOJD_RIVERS.forEach(function(r) {
					var pts = r.coords.map(function(c) { var p = projectCoord(c[1], c[0]); return [p.x, p.y]; });
					bioB.filter = 'blur(6px)';
					bioB.strokeStyle = r.isTrib ? 'rgba(0, 145, 0, 0.65)' : 'rgba(0, 215, 0, 0.85)';
					bioB.lineWidth = r.isTrib ? 7 : 13;
					canvasCurve(bioB, pts);
				});
				bioB.restore();

				var dA = bioA.getImageData(0, 0, cw, ch).data;
				var dB = bioB.getImageData(0, 0, cw, ch).data;

				// 4. Elevation & hillshade lighting matching KOJD
				var elev = new Float32Array(cw * ch);
				for (var y = 0; y < ch; y++) {
					var gy = y / scale, row = y * cw;
					for (var x = 0; x < cw; x++) {
						var idx = row + x, p4 = idx * 4;
						var inRealm = maskData[p4] > 100, inBg = maskData[p4 + 2] > 100;
						if (!inRealm && !inBg) { elev[idx] = -1; continue; }
						var gx = x / scale;
						var mnt = dA[p4] / 255, jng = dA[p4 + 2] / 255, des = dB[p4] / 255, val = dB[p4 + 1] / 255;
						var base = fbm(gx * 0.014, gy * 0.014, 2) * 0.14 + 0.16;
						var mH = mnt > 0.02 ? Math.pow(mnt, 1.15) * (0.48 + ridgeNoise(gx * 0.03 + 11.4, gy * 0.03 + 3.7, 3) * 0.85) : 0;
						var dH = des > 0.08 ? des * (1 - mnt * 0.7) * 0.12 : 0;
						var jH = jng > 0.08 ? jng * 0.06 : 0;
						elev[idx] = Math.max(0.02, base + mH + dH + jH - val * 0.13);
					}
				}

				var outCanvas = mkCanvas();
				var outCtx = outCanvas.getContext('2d');
				var img = outCtx.createImageData(cw, ch);
				var out = img.data;

				for (var yy = 0; yy < ch; yy++) {
					var gyy = yy / scale, r0 = yy * cw, rUp = Math.max(0, yy - 1) * cw, rDn = Math.min(ch - 1, yy + 1) * cw;
					for (var xx = 0; xx < cw; xx++) {
						var k = r0 + xx, o4 = k * 4;
						var isR = maskData[o4] > 100, isB = maskData[o4 + 2] > 100;
						if (!isR && !isB) {
							// KOJD deep oceanic teal coastal shelf gradient
							var cg = coastData[o4] / 255;
							var rC, gC, bC;
							if (cg > 0.45) {
								var t1 = (cg - 0.45) / 0.55;
								rC = lerp(22, 56, t1); gC = lerp(78, 148, t1); bC = lerp(110, 166, t1);
							} else {
								var t2 = cg / 0.45;
								rC = lerp(7, 22, t2); gC = lerp(22, 78, t2); bC = lerp(42, 110, t2);
							}
							out[o4] = rC | 0; out[o4 + 1] = gC | 0; out[o4 + 2] = bC | 0; out[o4 + 3] = 255;
							continue;
						}

						var xl = Math.max(0, xx - 1), xr = Math.min(cw - 1, xx + 1);
						var eC = elev[k];
						var eL = elev[r0 + xl] >= 0 ? elev[r0 + xl] : eC;
						var eR = elev[r0 + xr] >= 0 ? elev[r0 + xr] : eC;
						var eU = elev[rUp + xx] >= 0 ? elev[rUp + xx] : eC;
						var eD = elev[rDn + xx] >= 0 ? elev[rDn + xx] : eC;
						var gxS = (eR - eL) * 8.2, gyS = (eD - eU) * 8.2;
						var invL = 1 / Math.sqrt(gxS * gxS + gyS * gyS + 1);
						var dot = (-gxS * -0.62 + -gyS * -0.62 + 0.48) * invL;
						var shade = 0.56 + Math.max(0, dot + 0.14) * 0.86;

						if (!isR && isB) {
							// Surrounding Eurasia in muted KOJD slate
							var bm = dA[o4] / 255;
							out[o4] = (lerp(24, 46, bm) * shade) | 0;
							out[o4 + 1] = (lerp(32, 50, bm) * shade) | 0;
							out[o4 + 2] = (lerp(42, 58, bm) * shade) | 0;
							out[o4 + 3] = 255;
							continue;
						}

						var gxx = xx / scale;
						var mn = dA[o4] / 255, sn = dA[o4 + 1] / 255, jg = dA[o4 + 2] / 255;
						var ds = dB[o4] / 255, vl = dB[o4 + 1] / 255;
						var n0 = fbm(gxx * 0.045, gyy * 0.045, 2) - 0.5;

						// Base sunlit alluvial plains
						var R = 104 + n0 * 24, G = 126 + n0 * 22, B = 70 + n0 * 14;
						if (ds > 0.04) {
							var td = clamp01(Math.pow(ds, 0.85) * (1 - vl * 0.65));
							R = lerp(R, 198 + n0 * 16, td); G = lerp(G, 158 + n0 * 14, td); B = lerp(B, 102 + n0 * 10, td);
						}
						if (jg > 0.04) {
							var tj = clamp01(Math.pow(jg, 0.82) * (1 - ds * 0.65));
							R = lerp(R, 42 + n0 * 14, tj); G = lerp(G, 88 + n0 * 18, tj); B = lerp(B, 48 + n0 * 10, tj);
						}
						if (vl > 0.05) {
							var tv = clamp01(vl * 0.82);
							R = lerp(R, 62 + n0 * 12, tv); G = lerp(G, 112 + n0 * 16, tv); B = lerp(B, 58 + n0 * 10, tv);
						}
						if (eC > 0.34 || mn > 0.18) {
							var tm = clamp01((eC - 0.32) * 1.95) * clamp01(mn * 1.45);
							R = lerp(R, 128 + n0 * 16, tm * 0.88); G = lerp(G, 116 + n0 * 14, tm * 0.88); B = lerp(B, 98 + n0 * 10, tm * 0.88);
							if (sn > 0.12 && eC > 0.54) {
								var ts = clamp01((eC - 0.54) * 2.8 * sn);
								R = lerp(R, dot > 0.08 ? 242 : 190, ts * 0.94);
								G = lerp(G, dot > 0.08 ? 246 : 208, ts * 0.94);
								B = lerp(B, dot > 0.08 ? 252 : 228, ts * 0.94);
							}
						}
						var shDark = Math.max(0, 0.85 - shade);
						out[o4] = Math.max(0, Math.min(255, R * shade - shDark * 10)) | 0;
						out[o4 + 1] = Math.max(0, Math.min(255, G * shade - shDark * 4)) | 0;
						out[o4 + 2] = Math.max(0, Math.min(255, B * shade + shDark * 16)) | 0;
						out[o4 + 3] = 255;
					}
				}
				outCtx.putImageData(img, 0, 0);
				outCtx.save();
				outCtx.scale(scale, scale);
				outCtx.strokeStyle = 'rgba(22, 62, 78, 0.55)';
				outCtx.lineWidth = 1.1;
				outCtx.stroke(realmP);
				outCtx.restore();
				return outCanvas.toDataURL('image/png');
			} catch (e) {
				return '';
			}
		}

		function buildKojdRiversAndLabels() {
			if (!riversLayer || !labelsLayer || !riverLabelDefs) return;
			riversLayer.innerHTML = '';
			riverLabelDefs.innerHTML = '';
			labelsLayer.innerHTML = '';

			KOJD_RIVERS.forEach(function(r) {
				var pts = r.coords.map(function(c) { var p = projectCoord(c[1], c[0]); return [p.x, p.y]; });
				var fullD = smoothBezierPath(pts);

				// Dark river-bed casing
				var casing = document.createElementNS(SVG_NS, 'path');
				casing.setAttribute('d', fullD);
				casing.setAttribute('fill', 'none');
				casing.setAttribute('stroke', 'rgba(7, 34, 48, 0.52)');
				casing.setAttribute('stroke-width', String((r.endW + 1.3).toFixed(2)));
				casing.setAttribute('stroke-linecap', 'round');
				casing.setAttribute('stroke-linejoin', 'round');
				riversLayer.appendChild(casing);

				// Tapered river segments + water specular highlight
				var segs = pts.length - 1;
				for (var i = 0; i < segs; i++) {
					var p0 = pts[Math.max(0, i - 1)], p1 = pts[i], p2 = pts[i + 1], p3 = pts[Math.min(segs, i + 2)];
					var segD = 'M ' + p1[0].toFixed(1) + ' ' + p1[1].toFixed(1) + ' C ' +
						(p1[0] + (p2[0] - p0[0]) / 6).toFixed(1) + ' ' + (p1[1] + (p2[1] - p0[1]) / 6).toFixed(1) + ', ' +
						(p2[0] - (p3[0] - p1[0]) / 6).toFixed(1) + ' ' + (p2[1] - (p3[1] - p1[1]) / 6).toFixed(1) + ', ' +
						p2[0].toFixed(1) + ' ' + p2[1].toFixed(1);
					var w = r.startW + (r.endW - r.startW) * Math.pow((i + 0.5) / segs, 1.2);

					var water = document.createElementNS(SVG_NS, 'path');
					water.setAttribute('d', segD);
					water.setAttribute('fill', 'none');
					water.setAttribute('stroke', r.isTrib ? '#2f8fb5' : '#2b88b8');
					water.setAttribute('stroke-width', w.toFixed(2));
					water.setAttribute('stroke-linecap', 'round');
					riversLayer.appendChild(water);

					if (!r.isTrib) {
						var hi = document.createElementNS(SVG_NS, 'path');
						hi.setAttribute('d', segD);
						hi.setAttribute('fill', 'none');
						hi.setAttribute('stroke', 'rgba(165, 230, 250, 0.52)');
						hi.setAttribute('stroke-width', (w * 0.36).toFixed(2));
						hi.setAttribute('stroke-linecap', 'round');
						riversLayer.appendChild(hi);
					}
				}

				if (r.showLabel) {
					var defPath = document.createElementNS(SVG_NS, 'path');
					defPath.setAttribute('id', 'bp-rv-lbl-' + r.id);
					var lblPts = pts[0][0] > pts[pts.length - 1][0] ? pts.slice().reverse() : pts;
					defPath.setAttribute('d', smoothBezierPath(lblPts));
					riverLabelDefs.appendChild(defPath);

					var txt = document.createElementNS(SVG_NS, 'text');
					txt.setAttribute('fill', '#d6f2ff');
					txt.setAttribute('font-size', r.isTrib ? '7.2' : '8.4');
					txt.setAttribute('font-style', 'italic');
					txt.setAttribute('font-weight', '600');
					txt.setAttribute('letter-spacing', '0.1em');
					txt.setAttribute('opacity', '0.88');
					txt.setAttribute('style', 'text-shadow: 0 1px 2.5px rgba(5, 22, 34, 0.95);');
					var tp = document.createElementNS(SVG_NS, 'textPath');
					tp.setAttribute('href', '#bp-rv-lbl-' + r.id);
					tp.setAttribute('startOffset', '50%');
					tp.setAttribute('text-anchor', 'middle');
					tp.textContent = r.name;
					txt.appendChild(tp);
					labelsLayer.appendChild(txt);
				}
			});

			KOJD_LABELS.forEach(function(lbl) {
				var p = projectCoord(lbl.lat, lbl.lon);
				var el = document.createElementNS(SVG_NS, 'text');
				el.setAttribute('x', p.x.toFixed(1));
				el.setAttribute('y', p.y.toFixed(1));
				el.setAttribute('text-anchor', 'middle');
				el.setAttribute('dominant-baseline', 'central');
				if (lbl.rot) el.setAttribute('transform', 'rotate(' + lbl.rot + ' ' + p.x.toFixed(1) + ' ' + p.y.toFixed(1) + ')');
				var col = lbl.kind === 'sea' ? 'rgba(147, 213, 240, 0.45)' : lbl.kind === 'mountain' ? 'rgba(241, 245, 249, 0.78)' : lbl.kind === 'desert' ? 'rgba(254, 243, 199, 0.76)' : 'rgba(226, 232, 240, 0.65)';
				el.setAttribute('fill', col);
				el.setAttribute('font-size', String(lbl.size));
				el.setAttribute('font-family', 'Cinzel, Georgia, serif');
				el.setAttribute('font-style', lbl.kind === 'sea' ? 'italic' : 'normal');
				el.setAttribute('font-weight', lbl.kind === 'mountain' ? '700' : '600');
				el.setAttribute('letter-spacing', lbl.kind === 'sea' ? '0.2em' : '0.12em');
				el.setAttribute('style', 'text-shadow: 0 1px 3px rgba(0, 0, 0, 0.92);');
				el.textContent = lbl.text;
				labelsLayer.appendChild(el);
			});
		}

		function applyMapStyleMode(mode) {
			mapState.styleMode = mode;
			if (terrainImgEl) {
				terrainImgEl.style.display = (mode === 'terrain') ? '' : 'none';
			}
			if (nightLayerEl) {
				nightLayerEl.style.display = (mode === 'terrain') ? 'none' : '';
			}
			if (riversLayer) {
				riversLayer.style.opacity = (mode === 'terrain') ? '1' : '0.68';
			}
		}

		function escHtml(str) {
			return String(str || '').replace(/[&<>"']/g, function(m) {
				return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[m];
			});
		}

		function setSvgViewBox(vb) {
			mapState.viewBox = vb;
			if (svgEl) {
				svgEl.setAttribute('viewBox', vb.map(function(n) { return Math.round(n); }).join(' '));
			}
		}

		function getSeqNum(story) {
			return mapState.sortMode === 'narration' ? (parseInt(story.narration_seq, 10) || 999) : (parseInt(story.action_seq, 10) || 999);
		}

		function computeFilteredMapStories() {
			var q = (mapState.query || '').trim().toLowerCase();
			var list = ALL_STORIES.filter(function(s) {
				if (mapState.era !== 'all' && s.era_slug !== mapState.era) return false;
				if (mapState.realm !== 'all' && s.location_type !== mapState.realm) return false;
				if (q) {
					var hay = (s.title + ' ' + s.ancient_location + ' ' + s.modern_location + ' ' + s.characters + ' ' + s.parva).toLowerCase();
					if (hay.indexOf(q) === -1) return false;
				}
				return true;
			});
			list.sort(function(a, b) {
				return getSeqNum(a) - getSeqNum(b);
			});
			mapState.filtered = list;
		}

		function computeDeconflictedCoords(stories) {
			var placed = [];
			return stories.map(function(s) {
				var base = projectCoord(s.lat, s.lng);
				var x = base.x;
				var y = base.y;
				var attempt = 0;
				while (attempt < 14) {
					var collides = false;
					for (var i = 0; i < placed.length; i++) {
						var dx = placed[i].x - x;
						var dy = placed[i].y - y;
						if (dx * dx + dy * dy < 380) { // ~19.5px min separation
							collides = true;
							break;
						}
					}
					if (!collides) break;
					attempt++;
					var angle = attempt * 2.39996;
					var radius = 13 + Math.floor(attempt / 5) * 10;
					x = base.x + Math.cos(angle) * radius;
					y = base.y + Math.sin(angle) * radius;
				}
				placed.push({ x: x, y: y });
				return { story: s, x: x, y: y, baseX: base.x, baseY: base.y };
			});
		}

		function renderActiveJourney(story) {
			if (!journeysLayer) return;
			journeysLayer.innerHTML = '';
			if (!story || !story.waypoints || story.waypoints.length < 2) return;

			var pts = story.waypoints.map(function(wp) {
				var p = projectCoord(wp.lat, wp.lng);
				return p.x.toFixed(1) + ',' + p.y.toFixed(1);
			});

			var poly = document.createElementNS(SVG_NS, 'polyline');
			poly.setAttribute('points', pts.join(' '));
			poly.setAttribute('class', 'bp-svg-journey-line');
			journeysLayer.appendChild(poly);

			story.waypoints.forEach(function(wp) {
				var p = projectCoord(wp.lat, wp.lng);
				var dot = document.createElementNS(SVG_NS, 'circle');
				dot.setAttribute('cx', p.x.toFixed(1));
				dot.setAttribute('cy', p.y.toFixed(1));
				dot.setAttribute('r', '4.2');
				dot.setAttribute('fill', '#fef08a');
				dot.setAttribute('stroke', '#0f172a');
				dot.setAttribute('stroke-width', '1.6');
				journeysLayer.appendChild(dot);
			});
		}

		function renderSpotlight(story) {
			if (!spotlightEl) return;
			if (!story) {
				spotlightEl.innerHTML = '<p style="color:#94a3b8;font-size:12.5px;margin:0;">No chronicles match your current map filter.</p>';
				return;
			}
			var seqLabel = 'Action #' + story.action_seq + ' · Nar #' + story.narration_seq + ' · ' + story.parva;
			spotlightEl.innerHTML =
				'<div class="bp-atlas-spot-meta">' + escHtml(seqLabel) + '</div>' +
				'<h3 class="bp-atlas-spot-title">' + escHtml(story.title) + '</h3>' +
				'<div class="bp-atlas-spot-loc">' +
					'<span><strong>Site:</strong> ' + escHtml(story.ancient_location) + '</span>' +
					'<span>&middot;</span>' +
					'<span>' + escHtml(story.modern_location) + '</span>' +
				'</div>' +
				'<p class="bp-atlas-spot-summary">' + escHtml(story.sequence_summary) + '</p>' +
				'<a href="' + escHtml(story.permalink) + '" class="bp-atlas-spot-link">Read Full Chronicle &rarr;</a>';
		}

		function showTooltip(story, clientX, clientY) {
			if (!tooltipEl || !stageEl) return;
			var rect = stageEl.getBoundingClientRect();
			tooltipEl.innerHTML =
				'<div class="bp-svg-tooltip-seq">Action #' + story.action_seq + ' &middot; Nar #' + story.narration_seq + '</div>' +
				'<div class="bp-svg-tooltip-title">' + escHtml(story.title) + '</div>' +
				'<div class="bp-svg-tooltip-loc">' + escHtml(story.ancient_location) + '</div>';
			tooltipEl.style.left = Math.max(130, Math.min(rect.width - 130, clientX - rect.left)) + 'px';
			tooltipEl.style.top = Math.max(76, clientY - rect.top) + 'px';
			tooltipEl.classList.add('is-visible');
		}

		function hideTooltip() {
			if (tooltipEl) tooltipEl.classList.remove('is-visible');
		}

		function selectMapStory(storyId, scrollRow) {
			mapState.activeId = storyId;
			var activeStory = null;
			var activeIdx = -1;
			for (var i = 0; i < mapState.filtered.length; i++) {
				if (mapState.filtered[i].id === storyId) {
					activeStory = mapState.filtered[i];
					activeIdx = i;
					break;
				}
			}
			if (mapStepBadgeEl) {
				mapStepBadgeEl.textContent = mapState.filtered.length ? ((activeIdx + 1) + ' / ' + mapState.filtered.length) : '0 / 0';
			}
			if (pinsLayer) {
				pinsLayer.querySelectorAll('.bp-svg-pin').forEach(function(g) {
					var isAct = parseInt(g.getAttribute('data-story-id'), 10) === storyId;
					g.classList.toggle('is-active', isAct);
					if (isAct && g.parentNode) {
						g.parentNode.appendChild(g);
					}
				});
			}
			if (timelineListEl) {
				timelineListEl.querySelectorAll('.bp-tl-row').forEach(function(row) {
					var isAct = parseInt(row.getAttribute('data-story-id'), 10) === storyId;
					row.classList.toggle('is-active', isAct);
					row.setAttribute('aria-selected', isAct ? 'true' : 'false');
					if (isAct && scrollRow) {
						row.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
					}
				});
			}
			renderActiveJourney(activeStory);
			renderSpotlight(activeStory);
		}

		function renderSvgAtlas() {
			computeFilteredMapStories();
			var items = computeDeconflictedCoords(mapState.filtered);

			if (mapCountEl) {
				var n = items.length;
				mapCountEl.textContent = n + (n === 1 ? ' story' : ' stories');
			}

			var found = items.some(function(it) { return it.story.id === mapState.activeId; });
			if (!found) {
				mapState.activeId = items.length ? items[0].story.id : null;
			}

			if (pinsLayer) {
				pinsLayer.innerHTML = '';
				items.forEach(function(it) {
					var s = it.story;
					var color = ERA_COLORS[s.era_slug] || '#c89128';
					var g = document.createElementNS(SVG_NS, 'g');
					g.setAttribute('class', 'bp-svg-pin' + (s.id === mapState.activeId ? ' is-active' : ''));
					g.setAttribute('data-story-id', String(s.id));
					g.setAttribute('tabindex', '0');
					g.setAttribute('role', 'button');
					g.setAttribute('aria-label', '#' + getSeqNum(s) + ' ' + s.title + ' — ' + s.ancient_location);

					if (Math.abs(it.x - it.baseX) > 2 || Math.abs(it.y - it.baseY) > 2) {
						var stem = document.createElementNS(SVG_NS, 'line');
						stem.setAttribute('x1', it.baseX.toFixed(1));
						stem.setAttribute('y1', it.baseY.toFixed(1));
						stem.setAttribute('x2', it.x.toFixed(1));
						stem.setAttribute('y2', it.y.toFixed(1));
						stem.setAttribute('stroke', '#fde68a');
						stem.setAttribute('stroke-width', '1');
						stem.setAttribute('stroke-opacity', '0.6');
						g.appendChild(stem);
					}

					var ring = document.createElementNS(SVG_NS, 'circle');
					ring.setAttribute('class', 'bp-svg-pin-ring');
					ring.setAttribute('cx', it.x.toFixed(1));
					ring.setAttribute('cy', it.y.toFixed(1));
					ring.setAttribute('r', '10.5');
					ring.setAttribute('stroke', '#fde68a');
					g.appendChild(ring);

					var circle = document.createElementNS(SVG_NS, 'circle');
					circle.setAttribute('cx', it.x.toFixed(1));
					circle.setAttribute('cy', it.y.toFixed(1));
					circle.setAttribute('r', '10');
					circle.setAttribute('fill', color);
					circle.setAttribute('stroke', '#fef3c7');
					circle.setAttribute('stroke-width', '1.9');
					circle.setAttribute('style', 'filter: drop-shadow(0 2px 4px rgba(0,0,0,0.65));');
					g.appendChild(circle);

					var label = document.createElementNS(SVG_NS, 'text');
					label.setAttribute('x', it.x.toFixed(1));
					label.setAttribute('y', (it.y + 3.4).toFixed(1));
					label.setAttribute('text-anchor', 'middle');
					label.setAttribute('fill', '#ffffff');
					label.setAttribute('font-family', 'Plus Jakarta Sans, sans-serif');
					label.setAttribute('font-size', '9');
					label.setAttribute('font-weight', '700');
					label.textContent = String(getSeqNum(s));
					g.appendChild(label);

					g.addEventListener('click', function(ev) {
						if (mapState.dragMoved) return;
						ev.stopPropagation();
						stopMapPlayback();
						setMapPanelOpen(true);
						selectMapStory(s.id, true);
					});
					g.addEventListener('keydown', function(ev) {
						if (ev.key === 'Enter' || ev.key === ' ') {
							ev.preventDefault();
							stopMapPlayback();
							setMapPanelOpen(true);
							selectMapStory(s.id, true);
						}
					});
					g.addEventListener('mouseenter', function(ev) { showTooltip(s, ev.clientX, ev.clientY); });
					g.addEventListener('mousemove', function(ev) { showTooltip(s, ev.clientX, ev.clientY); });
					g.addEventListener('mouseleave', hideTooltip);

					pinsLayer.appendChild(g);
				});
			}

			if (timelineListEl) {
				if (!items.length) {
					timelineListEl.innerHTML = '<p style="color:#7c6044;font-size:13px;padding:18px 4px;">No chronicles match your filters.</p>';
				} else {
					timelineListEl.innerHTML = items.map(function(it) {
						var s = it.story;
						var color = ERA_COLORS[s.era_slug] || '#c89128';
						var num = getSeqNum(s);
						var numStr = num < 10 ? ('0' + num) : String(num);
						return '<button type="button" role="option" aria-selected="' + (s.id === mapState.activeId ? 'true' : 'false') + '" class="bp-tl-row' + (s.id === mapState.activeId ? ' is-active' : '') + '" data-story-id="' + s.id + '">' +
							'<span class="bp-tl-num">#' + numStr + '</span>' +
							'<span>' +
								'<div class="bp-tl-row-title">' + escHtml(s.title) + '</div>' +
								'<div class="bp-tl-row-meta">' +
									'<span class="bp-stat-dot" style="background:' + color + ';"></span>' +
									'<span>' + escHtml(s.ancient_location) + '</span>' +
								'</div>' +
							'</span>' +
						'</button>';
					}).join('');

					timelineListEl.querySelectorAll('.bp-tl-row').forEach(function(row) {
						row.addEventListener('click', function() {
							stopMapPlayback();
							selectMapStory(parseInt(row.getAttribute('data-story-id'), 10), false);
						});
					});
				}
			}

			if (mapState.activeId) {
				selectMapStory(mapState.activeId, false);
			} else {
				renderActiveJourney(null);
				renderSpotlight(null);
			}
		}

		function stepMapStory(delta) {
			if (!mapState.filtered.length) return;
			var idx = 0;
			for (var i = 0; i < mapState.filtered.length; i++) {
				if (mapState.filtered[i].id === mapState.activeId) { idx = i; break; }
			}
			var nextIdx = (idx + delta + mapState.filtered.length) % mapState.filtered.length;
			selectMapStory(mapState.filtered[nextIdx].id, true);
		}

		function stopMapPlayback() {
			if (mapState.playTimer) {
				clearInterval(mapState.playTimer);
				mapState.playTimer = null;
			}
			if (mapPlayBtn) {
				mapPlayBtn.classList.remove('is-playing');
				var sp = mapPlayBtn.querySelector('span');
				if (sp) sp.textContent = 'Play Sequence';
			}
		}

		function initSvgAtlasOnce() {
			if (mapState.inited) return;
			mapState.inited = true;

			buildKojdRiversAndLabels();
			if (!mapState.terrainBuilt && terrainImgEl) {
				mapState.terrainBuilt = true;
				var url = buildKojdTerrainDataUrl();
				if (url) {
					terrainImgEl.setAttribute('href', url);
					applyMapStyleMode('terrain');
				} else {
					applyMapStyleMode('night');
				}
			}

			// Drag-pan & wheel-zoom on SVG map (just like KOJD)
			if (svgEl) {
				svgEl.addEventListener('wheel', function(ev) {
					ev.preventDefault();
					var vb = mapState.viewBox.slice();
					var factor = ev.deltaY > 0 ? 1.14 : 0.88;
					var newW = Math.max(260, Math.min(KOJD_GEO.width, vb[2] * factor));
					var newH = Math.max(220, Math.min(KOJD_GEO.height, vb[3] * factor));
					var rect = svgEl.getBoundingClientRect();
					var rx = (ev.clientX - rect.left) / Math.max(1, rect.width);
					var ry = (ev.clientY - rect.top) / Math.max(1, rect.height);
					var nx = Math.max(0, Math.min(KOJD_GEO.width - newW, vb[0] + (vb[2] - newW) * rx));
					var ny = Math.max(0, Math.min(KOJD_GEO.height - newH, vb[1] + (vb[3] - newH) * ry));
					setSvgViewBox([nx, ny, newW, newH]);
				}, { passive: false });

				svgEl.addEventListener('pointerdown', function(ev) {
					if (ev.button !== 0) return;
					mapState.dragging = true;
					mapState.dragMoved = false;
					mapState.dragStart = { x: ev.clientX, y: ev.clientY, vb: mapState.viewBox.slice() };
					svgEl.classList.add('is-dragging');
				});

				window.addEventListener('pointermove', function(ev) {
					if (!mapState.dragging || !mapState.dragStart || !svgEl) return;
					var dxPx = ev.clientX - mapState.dragStart.x;
					var dyPx = ev.clientY - mapState.dragStart.y;
					if (Math.abs(dxPx) > 4 || Math.abs(dyPx) > 4) mapState.dragMoved = true;
					var rect = svgEl.getBoundingClientRect();
					var vb = mapState.dragStart.vb;
					var dx = (dxPx / Math.max(1, rect.width)) * vb[2];
					var dy = (dyPx / Math.max(1, rect.height)) * vb[3];
					var nx = Math.max(0, Math.min(KOJD_GEO.width - vb[2], vb[0] - dx));
					var ny = Math.max(0, Math.min(KOJD_GEO.height - vb[3], vb[1] - dy));
					setSvgViewBox([nx, ny, vb[2], vb[3]]);
				});

				window.addEventListener('pointerup', function() {
					if (!mapState.dragging) return;
					mapState.dragging = false;
					if (svgEl) svgEl.classList.remove('is-dragging');
					setTimeout(function() { mapState.dragMoved = false; }, 30);
				});
			}

			document.querySelectorAll('[data-bp-map-style]').forEach(function(btn) {
				btn.addEventListener('click', function() {
					var m = btn.getAttribute('data-bp-map-style') || 'terrain';
					document.querySelectorAll('[data-bp-map-style]').forEach(function(b) {
						b.classList.toggle('is-active', b === btn);
					});
					applyMapStyleMode(m);
				});
			});

			document.querySelectorAll('[data-bp-map-sort]').forEach(function(btn) {
				btn.addEventListener('click', function() {
					mapState.sortMode = btn.getAttribute('data-bp-map-sort') || 'action';
					document.querySelectorAll('[data-bp-map-sort]').forEach(function(b) {
						b.classList.toggle('is-active', b === btn);
					});
					renderSvgAtlas();
				});
			});

			if (mapEraSelect) {
				mapEraSelect.addEventListener('change', function() {
					stopMapPlayback();
					mapState.era = mapEraSelect.value || 'all';
					renderSvgAtlas();
				});
			}

			if (mapRealmSelect) {
				mapRealmSelect.addEventListener('change', function() {
					stopMapPlayback();
					mapState.realm = mapRealmSelect.value || 'all';
					renderSvgAtlas();
				});
			}

			if (mapSearchInput) {
				mapSearchInput.addEventListener('input', function() {
					stopMapPlayback();
					mapState.query = mapSearchInput.value || '';
					renderSvgAtlas();
				});
			}

			if (mapPrevBtn) mapPrevBtn.addEventListener('click', function() { stopMapPlayback(); stepMapStory(-1); });
			if (mapNextBtn) mapNextBtn.addEventListener('click', function() { stopMapPlayback(); stepMapStory(1); });
			if (mapPlayBtn) {
				mapPlayBtn.addEventListener('click', function() {
					if (mapState.playTimer) {
						stopMapPlayback();
					} else {
						mapPlayBtn.classList.add('is-playing');
						var sp = mapPlayBtn.querySelector('span');
						if (sp) sp.textContent = 'Pause';
						stepMapStory(1);
						mapState.playTimer = setInterval(function() { stepMapStory(1); }, 2600);
					}
				});
			}

			if (mapTogglePanelBtn) {
				mapTogglePanelBtn.addEventListener('click', function() {
					setMapPanelOpen(!mapState.panelOpen);
				});
			}
			if (mapPanelCloseBtn) {
				mapPanelCloseBtn.addEventListener('click', function() {
					setMapPanelOpen(false);
				});
			}
			if (mapFullscreenBtn) {
				mapFullscreenBtn.addEventListener('click', toggleMapFullscreen);
			}
			document.addEventListener('fullscreenchange', syncMapFullscreenUi);
			document.addEventListener('webkitfullscreenchange', syncMapFullscreenUi);
			document.addEventListener('keydown', function(ev) {
				if (ev.key === 'Escape' && stageEl && stageEl.classList.contains('is-fullscreen')) {
					stageEl.classList.remove('is-fullscreen');
					syncMapFullscreenUi();
				}
			});

			document.querySelectorAll('[data-bp-map-view]').forEach(function(btn) {
				btn.addEventListener('click', function() {
					var v = btn.getAttribute('data-bp-map-view');
					document.querySelectorAll('[data-bp-map-view]').forEach(function(b) {
						b.classList.toggle('is-active', b === btn);
					});
					if (v === 'full') {
						setSvgViewBox([0, 0, KOJD_GEO.width, KOJD_GEO.height]);
					} else {
						setSvgViewBox([165, 30, 780, 510]);
					}
				});
			});

			document.querySelectorAll('[data-bp-map-zoom]').forEach(function(btn) {
				btn.addEventListener('click', function() {
					var dir = btn.getAttribute('data-bp-map-zoom');
					var vb = mapState.viewBox.slice();
					var factor = dir === 'in' ? 0.8 : 1.25;
					var newW = Math.max(260, Math.min(KOJD_GEO.width, vb[2] * factor));
					var newH = Math.max(220, Math.min(KOJD_GEO.height, vb[3] * factor));
					var cx = vb[0] + vb[2] / 2;
					var cy = vb[1] + vb[3] / 2;
					var nx = Math.max(0, Math.min(KOJD_GEO.width - newW, cx - newW / 2));
					var ny = Math.max(0, Math.min(KOJD_GEO.height - newH, cy - newH / 2));
					setSvgViewBox([nx, ny, newW, newH]);
				});
			});

			// Support deep-linking from article pages (?story=<id>)
			try {
				var urlParams = new URLSearchParams(window.location.search);
				var deepStoryId = parseInt(urlParams.get('story') || '', 10);
				if (deepStoryId > 0) {
					mapState.activeId = deepStoryId;
				}
			} catch (err) {}

			renderSvgAtlas();
		}

		/* ======================================================================
		   INTERACTIVE VAMSHAVALI MIND MAP ENGINE (PAN, ZOOM, FOCUS & INSPECTOR)
		   ====================================================================== */
		var MM_NODES = <?php echo wp_json_encode( $mindmap_nodes ); ?>;
		var MM_BRANCH_COLORS = {
			'cosmic-kashyapa': '#eab84b',
			'bhargava-angiras': '#d97745',
			'lunar-paurava-kuru': '#e0523c'
		};
		var mmNodeById = {};
		var mmChildrenById = {};
		MM_NODES.forEach(function(n) {
			mmNodeById[n.id] = n;
			mmChildrenById[n.id] = [];
		});
		MM_NODES.forEach(function(n) {
			(n.parents || []).forEach(function(pid) {
				if (mmChildrenById[pid]) mmChildrenById[pid].push(n.id);
			});
		});

		var mmStage = document.getElementById('bp-mindmap-stage');
		var mmSvg = document.getElementById('bp-mindmap-svg');
		var mmEdgesG = document.getElementById('bp-mm-edges');
		var mmNodesG = document.getElementById('bp-mm-nodes');
		var mmInspector = document.getElementById('bp-mm-inspector');
		var mmTogglePanelBtn = document.getElementById('bp-mm-toggle-panel');
		var mmFullscreenBtn = document.getElementById('bp-mm-fullscreen');
		var mmSearch = document.getElementById('bp-mm-search');

		var mmState = {
			inited: false,
			activeId: 'narayana-brahma',
			branchFilter: 'all',
			panelOpen: true,
			isFullscreen: false,
			vb: [80, 60, 1560, 1050],
			animFrame: null,
			dragging: false,
			dragMoved: false,
			dragStart: null
		};

		function setMmPanelOpen(open) {
			mmState.panelOpen = !!open;
			if (mmInspector) {
				mmInspector.classList.toggle('is-collapsed', !mmState.panelOpen);
			}
			if (mmTogglePanelBtn) {
				mmTogglePanelBtn.classList.toggle('is-active', mmState.panelOpen);
				mmTogglePanelBtn.setAttribute('aria-expanded', mmState.panelOpen ? 'true' : 'false');
			}
		}

		function syncFullscreenUi() {
			var fsEl = document.fullscreenElement || document.webkitFullscreenElement;
			var active = (fsEl === mmStage) || (mmStage && mmStage.classList.contains('is-fullscreen'));
			mmState.isFullscreen = active;
			if (mmFullscreenBtn) {
				mmFullscreenBtn.classList.toggle('is-active', active);
				var sp = mmFullscreenBtn.querySelector('span');
				if (sp) sp.textContent = active ? 'Exit Full Screen' : 'Full Screen';
			}
		}

		function toggleMmFullscreen() {
			if (!mmStage) return;
			var fsEl = document.fullscreenElement || document.webkitFullscreenElement;
			if (fsEl === mmStage) {
				if (document.exitFullscreen) document.exitFullscreen();
				else if (document.webkitExitFullscreen) document.webkitExitFullscreen();
				mmStage.classList.remove('is-fullscreen');
				syncFullscreenUi();
				return;
			}
			if (mmStage.classList.contains('is-fullscreen')) {
				mmStage.classList.remove('is-fullscreen');
				syncFullscreenUi();
				return;
			}
			if (mmStage.requestFullscreen) {
				mmStage.requestFullscreen().catch(function() {
					mmStage.classList.add('is-fullscreen');
					syncFullscreenUi();
				});
			} else if (mmStage.webkitRequestFullscreen) {
				mmStage.webkitRequestFullscreen();
			} else {
				mmStage.classList.add('is-fullscreen');
				syncFullscreenUi();
			}
		}

		function setMmViewBox(vb) {
			mmState.vb = vb;
			if (mmSvg) {
				mmSvg.setAttribute('viewBox', vb.map(function(n) { return n.toFixed(1); }).join(' '));
			}
		}

		function animateMmViewBox(targetVb, durationMs) {
			if (mmState.animFrame) cancelAnimationFrame(mmState.animFrame);
			var startVb = mmState.vb.slice();
			var startTime = performance.now();
			var dur = durationMs || 380;
			function tick(now) {
				var t = Math.min(1, (now - startTime) / dur);
				var ease = 1 - Math.pow(1 - t, 3);
				setMmViewBox([
					startVb[0] + (targetVb[0] - startVb[0]) * ease,
					startVb[1] + (targetVb[1] - startVb[1]) * ease,
					startVb[2] + (targetVb[2] - startVb[2]) * ease,
					startVb[3] + (targetVb[3] - startVb[3]) * ease
				]);
				if (t < 1) {
					mmState.animFrame = requestAnimationFrame(tick);
				} else {
					mmState.animFrame = null;
				}
			}
			mmState.animFrame = requestAnimationFrame(tick);
		}

		function focusMmNode(nodeId, zoomW) {
			var nd = mmNodeById[nodeId];
			if (!nd) return;
			var w = zoomW || Math.min(mmState.vb[2], 1020);
			var h = w * (1050 / 1560);
			// Offset slightly right when the right-docked side panel is open so node sits centered in visible canvas
			var panelOffset = (mmState.panelOpen && mmStage && mmStage.clientWidth > 760) ? (w * 0.14) : 0;
			var nx = Math.max(-160, Math.min(1880 - w, nd.x - w / 2 + panelOffset));
			var ny = Math.max(-80, Math.min(1200 - h, nd.y - h / 2));
			animateMmViewBox([nx, ny, w, h], 420);
		}

		function getConnectedSet(nodeId) {
			var set = {};
			if (!nodeId || !mmNodeById[nodeId]) return set;
			set[nodeId] = true;
			var nd = mmNodeById[nodeId];
			(nd.parents || []).forEach(function(p) { set[p] = true; });
			(mmChildrenById[nodeId] || []).forEach(function(c) { set[c] = true; });
			(nd.links || []).forEach(function(l) { set[l] = true; });
			MM_NODES.forEach(function(other) {
				if ((other.links || []).indexOf(nodeId) !== -1) set[other.id] = true;
			});
			return set;
		}

		function renderMmInspector(nodeId) {
			if (!mmInspector) return;
			var nd = mmNodeById[nodeId];
			if (!nd) return;
			var col = MM_BRANCH_COLORS[nd.branchId] || '#eab84b';

			// Build clickable predecessor & descendant/connected lists
			var parentIds = (nd.parents || []).filter(function(id) { return !!mmNodeById[id]; });
			var childIds = (mmChildrenById[nodeId] || []).filter(function(id) { return !!mmNodeById[id]; });
			var crossIds = [];
			(nd.links || []).forEach(function(id) {
				if (mmNodeById[id] && crossIds.indexOf(id) === -1 && parentIds.indexOf(id) === -1 && childIds.indexOf(id) === -1) crossIds.push(id);
			});
			MM_NODES.forEach(function(other) {
				if ((other.links || []).indexOf(nodeId) !== -1 && crossIds.indexOf(other.id) === -1 && parentIds.indexOf(other.id) === -1 && childIds.indexOf(other.id) === -1) {
					crossIds.push(other.id);
				}
			});

			var mkRelBtns = function(ids) {
				return ids.map(function(id) {
					var rel = mmNodeById[id];
					var rCol = MM_BRANCH_COLORS[rel.branchId] || '#eab84b';
					return '<button type="button" class="bp-mm-rel-btn" data-bp-mm-goto="' + escHtml(rel.id) + '">' +
						'<span class="bp-stat-dot" style="background:' + rCol + ';"></span>' +
						'<span>' + escHtml(rel.shortName) + '</span>' +
					'</button>';
				}).join('');
			};

			var storiesHtml = '';
			if (nd.stories && nd.stories.length) {
				storiesHtml = nd.stories.map(function(st) {
					return '<a href="' + escHtml(st.permalink) + '" class="bp-mm-story-item">' +
						'<div class="bp-mm-story-meta">Action #' + st.action + ' &middot; ' + escHtml(st.parva) + '</div>' +
						'<div class="bp-mm-story-title">' + escHtml(st.title) + '</div>' +
						'<div class="bp-mm-story-loc">' + escHtml(st.location) + '</div>' +
						'<span class="bp-mm-story-cta">Read Chronicle &rarr;</span>' +
					'</a>';
				}).join('');
			} else {
				storiesHtml = '<p style="font-size:13px;color:#7c6044;margin:0;">Explore connected nodes to discover chronicles from this house.</p>';
			}

			var html =
				'<div class="bp-mm-insp-top">' +
					'<div class="bp-mm-insp-kicker">' +
						'<span class="bp-stat-dot" style="background:' + col + ';"></span>' +
						'<span>' + escHtml(nd.house) + ' &middot; ' + escHtml(nd.genLabel) + '</span>' +
					'</div>' +
					'<button type="button" class="bp-mm-insp-close" id="bp-mm-close-panel" aria-label="Close side panel" title="Close details panel">' +
						'<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>' +
					'</button>' +
				'</div>' +
				'<h3 class="bp-mm-insp-name">' + escHtml(nd.name) + '</h3>' +
				'<div class="bp-mm-insp-title">' + escHtml(nd.title) + '</div>' +
				'<p class="bp-mm-insp-bio">' + escHtml(nd.relation) + '</p>';

			if (parentIds.length) {
				html += '<div class="bp-mm-insp-group"><div class="bp-mm-insp-label">Lineage Origin / Parents</div><div class="bp-mm-rel-list">' + mkRelBtns(parentIds) + '</div></div>';
			}
			if (childIds.length) {
				html += '<div class="bp-mm-insp-group"><div class="bp-mm-insp-label">Descendants / Next Generation</div><div class="bp-mm-rel-list">' + mkRelBtns(childIds) + '</div></div>';
			}
			if (crossIds.length) {
				html += '<div class="bp-mm-insp-group"><div class="bp-mm-insp-label">Cross-Lineage Unions &amp; Destiny Links</div><div class="bp-mm-rel-list">' + mkRelBtns(crossIds) + '</div></div>';
			}

			html += '<div class="bp-mm-insp-group">' +
				'<div class="bp-mm-insp-label">Associated Chronicles (' + (nd.stories ? nd.stories.length : 0) + ')</div>' +
				storiesHtml +
			'</div>';

			mmInspector.innerHTML = html;

			var closeBtn = document.getElementById('bp-mm-close-panel');
			if (closeBtn) {
				closeBtn.addEventListener('click', function() {
					setMmPanelOpen(false);
				});
			}

			mmInspector.querySelectorAll('[data-bp-mm-goto]').forEach(function(btn) {
				btn.addEventListener('click', function() {
					var tid = btn.getAttribute('data-bp-mm-goto');
					selectMmNode(tid, true);
				});
			});
		}

		function selectMmNode(nodeId, shouldFocus) {
			if (!mmNodeById[nodeId]) return;
			mmState.activeId = nodeId;
			if (shouldFocus) {
				setMmPanelOpen(true);
			}
			var connected = getConnectedSet(nodeId);

			if (mmNodesG) {
				mmNodesG.querySelectorAll('.bp-mm-node').forEach(function(g) {
					var id = g.getAttribute('data-mm-id');
					var isAct = id === nodeId;
					var isConn = !!connected[id];
					var matchesBranch = (mmState.branchFilter === 'all') || (mmNodeById[id].branchId === mmState.branchFilter) || id === 'narayana-brahma';
					g.classList.toggle('is-active', isAct);
					g.classList.toggle('is-dimmed', !(isConn && matchesBranch) && !isAct);
					if (isAct && g.parentNode) g.parentNode.appendChild(g);
				});
			}

			if (mmEdgesG) {
				mmEdgesG.querySelectorAll('.bp-mm-edge').forEach(function(path) {
					var from = path.getAttribute('data-from');
					var to = path.getAttribute('data-to');
					var isTouch = (from === nodeId || to === nodeId);
					var isCross = path.getAttribute('data-cross') === '1';
					path.setAttribute('stroke-opacity', isTouch ? '0.95' : (isCross ? '0.18' : '0.24'));
					path.setAttribute('stroke-width', isTouch ? '2.8' : (isCross ? '1.3' : '1.7'));
					if (isTouch) {
						path.setAttribute('stroke', '#f6d889');
					} else {
						path.setAttribute('stroke', path.getAttribute('data-base-color') || '#8c6c3f');
					}
				});
			}

			renderMmInspector(nodeId);
			if (shouldFocus) {
				focusMmNode(nodeId);
			}
		}

		function buildMindMapGraph() {
			if (!mmEdgesG || !mmNodesG) return;
			mmEdgesG.innerHTML = '';
			mmNodesG.innerHTML = '';

			var addCurve = function(a, b, color, isCross) {
				var dx = b.x - a.x;
				var dy = b.y - a.y;
				var cx1 = a.x + dx * 0.45;
				var cy1 = a.y + (Math.abs(dx) < 80 ? dy * 0.35 : 0);
				var cx2 = b.x - dx * 0.45;
				var cy2 = b.y - (Math.abs(dx) < 80 ? dy * 0.35 : 0);
				var d = 'M ' + a.x + ' ' + a.y + ' C ' + cx1.toFixed(1) + ' ' + cy1.toFixed(1) + ', ' + cx2.toFixed(1) + ' ' + cy2.toFixed(1) + ', ' + b.x + ' ' + b.y;
				var p = document.createElementNS(SVG_NS, 'path');
				p.setAttribute('class', 'bp-mm-edge');
				p.setAttribute('d', d);
				p.setAttribute('data-from', a.id);
				p.setAttribute('data-to', b.id);
				p.setAttribute('data-cross', isCross ? '1' : '0');
				p.setAttribute('data-base-color', color);
				p.setAttribute('stroke', color);
				p.setAttribute('stroke-width', isCross ? '1.3' : '1.8');
				p.setAttribute('stroke-opacity', isCross ? '0.28' : '0.42');
				if (isCross) p.setAttribute('stroke-dasharray', '5 5');
				mmEdgesG.appendChild(p);
			};

			var drawnCross = {};
			MM_NODES.forEach(function(nd) {
				var col = MM_BRANCH_COLORS[nd.branchId] || '#eab84b';
				(nd.parents || []).forEach(function(pid) {
					if (mmNodeById[pid]) addCurve(mmNodeById[pid], nd, col, false);
				});
				(nd.links || []).forEach(function(lid) {
					if (!mmNodeById[lid]) return;
					var key = [nd.id, lid].sort().join('|');
					if (drawnCross[key]) return;
					drawnCross[key] = true;
					addCurve(nd, mmNodeById[lid], '#c89128', true);
				});
			});

			MM_NODES.forEach(function(nd) {
				var isRoot = nd.id === 'narayana-brahma';
				var col = MM_BRANCH_COLORS[nd.branchId] || '#eab84b';
				var w = isRoot ? 210 : Math.max(156, Math.min(206, nd.shortName.length * 7.6 + 56));
				var h = isRoot ? 56 : 48;
				var rx = h / 2;

				var g = document.createElementNS(SVG_NS, 'g');
				g.setAttribute('class', 'bp-mm-node');
				g.setAttribute('data-mm-id', nd.id);
				g.setAttribute('transform', 'translate(' + nd.x + ',' + nd.y + ')');
				g.setAttribute('tabindex', '0');
				g.setAttribute('role', 'button');
				g.setAttribute('aria-label', nd.name + ' — ' + nd.house);

				var pulse = document.createElementNS(SVG_NS, 'rect');
				pulse.setAttribute('class', 'bp-mm-node-pulse');
				pulse.setAttribute('x', (-w / 2 - 4).toFixed(1));
				pulse.setAttribute('y', (-h / 2 - 4).toFixed(1));
				pulse.setAttribute('width', (w + 8).toFixed(1));
				pulse.setAttribute('height', (h + 8).toFixed(1));
				pulse.setAttribute('rx', (rx + 4).toFixed(1));
				g.appendChild(pulse);

				var bg = document.createElementNS(SVG_NS, 'rect');
				bg.setAttribute('class', 'bp-mm-node-bg');
				bg.setAttribute('x', (-w / 2).toFixed(1));
				bg.setAttribute('y', (-h / 2).toFixed(1));
				bg.setAttribute('width', w.toFixed(1));
				bg.setAttribute('height', h.toFixed(1));
				bg.setAttribute('rx', rx.toFixed(1));
				bg.setAttribute('fill', isRoot ? '#1d1409' : '#111827');
				bg.setAttribute('stroke', col);
				bg.setAttribute('stroke-width', isRoot ? '2' : '1.3');
				bg.setAttribute('stroke-opacity', isRoot ? '0.95' : '0.68');
				g.appendChild(bg);

				var dot = document.createElementNS(SVG_NS, 'circle');
				dot.setAttribute('cx', (-w / 2 + 18).toFixed(1));
				dot.setAttribute('cy', '0');
				dot.setAttribute('r', isRoot ? '5.5' : '4.2');
				dot.setAttribute('fill', col);
				g.appendChild(dot);

				var nameTxt = document.createElementNS(SVG_NS, 'text');
				nameTxt.setAttribute('x', (-w / 2 + 30).toFixed(1));
				nameTxt.setAttribute('y', '-2');
				nameTxt.setAttribute('fill', '#fffdf8');
				nameTxt.setAttribute('font-family', 'Cinzel, Georgia, serif');
				nameTxt.setAttribute('font-size', isRoot ? '12' : '10.8');
				nameTxt.setAttribute('font-weight', '700');
				nameTxt.textContent = nd.shortName;
				g.appendChild(nameTxt);

				var subTxt = document.createElementNS(SVG_NS, 'text');
				subTxt.setAttribute('x', (-w / 2 + 30).toFixed(1));
				subTxt.setAttribute('y', '13');
				subTxt.setAttribute('fill', '#a9b4c7');
				subTxt.setAttribute('font-family', 'Plus Jakarta Sans, sans-serif');
				subTxt.setAttribute('font-size', '9');
				subTxt.setAttribute('font-weight', '500');
				var stCnt = nd.stories ? nd.stories.length : 0;
				subTxt.textContent = nd.house + (stCnt ? (' · ' + stCnt + (stCnt === 1 ? ' story' : ' stories')) : '');
				g.appendChild(subTxt);

				g.addEventListener('click', function(ev) {
					if (mmState.dragMoved) return;
					ev.stopPropagation();
					selectMmNode(nd.id, true);
				});
				g.addEventListener('keydown', function(ev) {
					if (ev.key === 'Enter' || ev.key === ' ') {
						ev.preventDefault();
						selectMmNode(nd.id, true);
					}
				});

				mmNodesG.appendChild(g);
			});
		}

		function initMindMapOnce() {
			if (mmState.inited) return;
			mmState.inited = true;

			buildMindMapGraph();
			selectMmNode(mmState.activeId, false);

			if (mmSvg) {
				mmSvg.addEventListener('wheel', function(ev) {
					ev.preventDefault();
					var vb = mmState.vb.slice();
					var factor = ev.deltaY > 0 ? 1.14 : 0.88;
					var newW = Math.max(460, Math.min(2000, vb[2] * factor));
					var newH = newW * (1050 / 1560);
					var rect = mmSvg.getBoundingClientRect();
					var rx = (ev.clientX - rect.left) / Math.max(1, rect.width);
					var ry = (ev.clientY - rect.top) / Math.max(1, rect.height);
					setMmViewBox([
						vb[0] + (vb[2] - newW) * rx,
						vb[1] + (vb[3] - newH) * ry,
						newW,
						newH
					]);
				}, { passive: false });

				mmSvg.addEventListener('pointerdown', function(ev) {
					if (ev.button !== 0) return;
					if (mmState.animFrame) { cancelAnimationFrame(mmState.animFrame); mmState.animFrame = null; }
					mmState.dragging = true;
					mmState.dragMoved = false;
					mmState.dragStart = { x: ev.clientX, y: ev.clientY, vb: mmState.vb.slice() };
					mmSvg.classList.add('is-dragging');
				});

				window.addEventListener('pointermove', function(ev) {
					if (!mmState.dragging || !mmState.dragStart || !mmSvg) return;
					var dxPx = ev.clientX - mmState.dragStart.x;
					var dyPx = ev.clientY - mmState.dragStart.y;
					if (Math.abs(dxPx) > 4 || Math.abs(dyPx) > 4) mmState.dragMoved = true;
					var rect = mmSvg.getBoundingClientRect();
					var vb = mmState.dragStart.vb;
					var dx = (dxPx / Math.max(1, rect.width)) * vb[2];
					var dy = (dyPx / Math.max(1, rect.height)) * vb[3];
					setMmViewBox([vb[0] - dx, vb[1] - dy, vb[2], vb[3]]);
				});

				window.addEventListener('pointerup', function() {
					if (!mmState.dragging) return;
					mmState.dragging = false;
					if (mmSvg) mmSvg.classList.remove('is-dragging');
					setTimeout(function() { mmState.dragMoved = false; }, 30);
				});
			}

			document.querySelectorAll('[data-bp-mm-branch]').forEach(function(btn) {
				btn.addEventListener('click', function() {
					var br = btn.getAttribute('data-bp-mm-branch') || 'all';
					mmState.branchFilter = br;
					document.querySelectorAll('[data-bp-mm-branch]').forEach(function(b) {
						b.classList.toggle('is-active', b === btn);
					});
					if (br === 'all') {
						selectMmNode('narayana-brahma', false);
						animateMmViewBox([80, 60, 1560, 1050], 420);
					} else if (br === 'cosmic-kashyapa') {
						selectMmNode('kashyapa', false);
						animateMmViewBox([10, 40, 820, 790], 420);
					} else if (br === 'bhargava-angiras') {
						selectMmNode('bhrigu-puloma', false);
						animateMmViewBox([200, 480, 740, 560], 420);
					} else if (br === 'lunar-paurava-kuru') {
						selectMmNode('emperor-bharata', false);
						animateMmViewBox([760, 210, 960, 910], 420);
					}
				});
			});

			document.querySelectorAll('[data-bp-mm-action]').forEach(function(btn) {
				btn.addEventListener('click', function() {
					var act = btn.getAttribute('data-bp-mm-action');
					if (act === 'fit') {
						animateMmViewBox([80, 60, 1560, 1050], 380);
					} else {
						focusMmNode(mmState.activeId, 860);
					}
				});
			});

			document.querySelectorAll('[data-bp-mm-zoom]').forEach(function(btn) {
				btn.addEventListener('click', function() {
					var dir = btn.getAttribute('data-bp-mm-zoom');
					var vb = mmState.vb.slice();
					var factor = dir === 'in' ? 0.78 : 1.25;
					var newW = Math.max(460, Math.min(2000, vb[2] * factor));
					var newH = newW * (1050 / 1560);
					var cx = vb[0] + vb[2] / 2;
					var cy = vb[1] + vb[3] / 2;
					animateMmViewBox([cx - newW / 2, cy - newH / 2, newW, newH], 220);
				});
			});

			if (mmTogglePanelBtn) {
				mmTogglePanelBtn.addEventListener('click', function() {
					setMmPanelOpen(!mmState.panelOpen);
				});
			}

			if (mmFullscreenBtn) {
				mmFullscreenBtn.addEventListener('click', toggleMmFullscreen);
			}

			document.addEventListener('fullscreenchange', syncFullscreenUi);
			document.addEventListener('webkitfullscreenchange', syncFullscreenUi);
			window.addEventListener('keydown', function(ev) {
				if (ev.key === 'Escape' && mmStage && mmStage.classList.contains('is-fullscreen')) {
					mmStage.classList.remove('is-fullscreen');
					syncFullscreenUi();
				}
			});

			if (mmSearch) {
				mmSearch.addEventListener('input', function() {
					var q = (mmSearch.value || '').trim().toLowerCase();
					if (!q) return;
					for (var i = 0; i < MM_NODES.length; i++) {
						var nd = MM_NODES[i];
						var hay = (nd.name + ' ' + nd.title + ' ' + nd.house + ' ' + nd.relation).toLowerCase();
						if (hay.indexOf(q) !== -1) {
							selectMmNode(nd.id, true);
							break;
						}
					}
				});
			}
		}

		var TAB_SEO_META = {
			chronicles: {
				url: <?php echo wp_json_encode( $home_url ); ?>,
				title: <?php echo wp_json_encode( $section_seo_map['chronicles']['title'] ); ?>,
				description: <?php echo wp_json_encode( $section_seo_map['chronicles']['description'] ); ?>
			},
			tree: {
				url: <?php echo wp_json_encode( $tree_url ); ?>,
				title: <?php echo wp_json_encode( $section_seo_map['tree']['title'] ); ?>,
				description: <?php echo wp_json_encode( $section_seo_map['tree']['description'] ); ?>
			},
			map: {
				url: <?php echo wp_json_encode( $atlas_url ); ?>,
				title: <?php echo wp_json_encode( $section_seo_map['map']['title'] ); ?>,
				description: <?php echo wp_json_encode( $section_seo_map['map']['description'] ); ?>
			},
			stats: {
				url: <?php echo wp_json_encode( $stats_url ); ?>,
				title: <?php echo wp_json_encode( $section_seo_map['stats']['title'] ); ?>,
				description: <?php echo wp_json_encode( $section_seo_map['stats']['description'] ); ?>
			}
		};

		function updateHeadSeoForTab(tabName, pushHistory) {
			var meta = TAB_SEO_META[tabName];
			if (!meta) return;
			if (meta.title) {
				document.title = meta.title;
			}
			var descEl = document.querySelector('meta[name="description"]');
			if (descEl && meta.description) {
				descEl.setAttribute('content', meta.description);
			}
			var canonEl = document.querySelector('link[rel="canonical"]');
			if (canonEl && meta.url) {
				canonEl.setAttribute('href', meta.url);
			}
			if (pushHistory && window.history && typeof window.history.pushState === 'function' && meta.url) {
				try {
					if (window.location.href !== meta.url) {
						window.history.pushState({ bpTab: tabName }, meta.title, meta.url);
					}
				} catch (err) {}
			}
		}

		function activateTab(tabName, pushHistory) {
			if (!panels[tabName]) return;
			Object.keys(panels).forEach(function(k) {
				if (panels[k]) {
					panels[k].classList.toggle('is-active', k === tabName);
				}
			});
			tabButtons.forEach(function(btn) {
				var isCurrent = btn.getAttribute('data-bp-tab') === tabName;
				btn.classList.toggle('is-active', isCurrent);
				if (isCurrent) {
					btn.setAttribute('aria-current', 'page');
				} else {
					btn.removeAttribute('aria-current');
				}
			});
			updateHeadSeoForTab(tabName, !!pushHistory);
			if (tabName === 'map') {
				initSvgAtlasOnce();
			} else {
				stopMapPlayback();
			}
			if (tabName === 'tree') {
				initMindMapOnce();
			}
		}

		// Mobile Hamburger Menu Drawer Controller
		var menuToggleBtn = document.getElementById('bp-menu-toggle');
		var mobileNavEl = document.getElementById('bp-mobile-nav');
		function closeMobileMenu() {
			if (!menuToggleBtn || !mobileNavEl) return;
			menuToggleBtn.classList.remove('is-open');
			menuToggleBtn.setAttribute('aria-expanded', 'false');
			mobileNavEl.classList.remove('is-open');
		}
		if (menuToggleBtn && mobileNavEl) {
			menuToggleBtn.addEventListener('click', function(ev) {
				ev.stopPropagation();
				var opening = !mobileNavEl.classList.contains('is-open');
				menuToggleBtn.classList.toggle('is-open', opening);
				menuToggleBtn.setAttribute('aria-expanded', opening ? 'true' : 'false');
				mobileNavEl.classList.toggle('is-open', opening);
			});
			mobileNavEl.querySelectorAll('a').forEach(function(link) {
				link.addEventListener('click', closeMobileMenu);
			});
			document.addEventListener('click', function(ev) {
				if (mobileNavEl.classList.contains('is-open') && !mobileNavEl.contains(ev.target) && !menuToggleBtn.contains(ev.target)) {
					closeMobileMenu();
				}
			});
			document.addEventListener('keydown', function(ev) {
				if (ev.key === 'Escape') closeMobileMenu();
			});
		}

		tabButtons.forEach(function(btn) {
			btn.addEventListener('click', function(e) {
				// Preserve native browser behavior for middle-click, ctrl/cmd-click, or shift-click
				if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || (typeof e.button === 'number' && e.button !== 0)) {
					return;
				}
				e.preventDefault();
				var target = btn.getAttribute('data-bp-tab');
				activateTab(target, true);
			});
		});

		window.addEventListener('popstate', function(e) {
			if (e.state && e.state.bpTab) {
				activateTab(e.state.bpTab, false);
				return;
			}
			var p = (window.location.pathname || '/').replace(/\/+$/, '');
			if (p.indexOf('/family-tree') !== -1) {
				activateTab('tree', false);
			} else if (p.indexOf('/statistics') !== -1) {
				activateTab('stats', false);
			} else if (p.indexOf('/explore-ancient-indian-stories') !== -1) {
				activateTab('map', false);
			} else {
				activateTab('chronicles', false);
			}
		});

		if (<?php echo wp_json_encode( 'map' === $active_tab ); ?>) {
			initSvgAtlasOnce();
		}
		if (<?php echo wp_json_encode( 'tree' === $active_tab ); ?>) {
			initMindMapOnce();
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
				activateTab('chronicles', true);
				var mainEl = document.getElementById('bp-main-content');
				if (mainEl) mainEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
			});
		});

		document.querySelectorAll('[data-bp-jump-tab]').forEach(function(btn) {
			btn.addEventListener('click', function() {
				var target = btn.getAttribute('data-bp-jump-tab');
				if (target) {
					activateTab(target, true);
					var mainEl = document.getElementById('bp-main-content');
					if (mainEl) mainEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
				}
			});
		});
	})();
	</script>
</body>
</html>
