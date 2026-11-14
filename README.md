# Ancient Indian Stories — The Bharatavarsha Legendarium Portal (`ais-timelocation-ux`)

An interactive WordPress plugin and portal experience for **[Ancient Indian Stories](https://ancientindianstories.com/)**, inspired by *LOTRProject.com*.

## Features

- **Chronicles Portal**: Explore 32 interconnected chronicles from the *Mahabharata*, *Ramayana*, *Vedas*, and *Puranas* sorted by either **Chronological Sequence of Action (1 → 32)** or **Textual Narration Order (Adi Parva)**, filterable across the **5 Cosmic Eras**.
- **Interactive Genealogy (`Vamshavali`)**: Traces the 18-generation lineage across the Cosmic & Kashyapa Houses, Bhargava & Angirasa Rishis, and the Lunar–Paurava–Bharata–Kuru Royal Dynasty, with direct links to every character's chronicle.
- **Interactive Sacred Geography Map of Bharatavarsha**: Leaflet-powered geospatial atlas mapping terrestrial kingdoms, river tirthas, forest ashramas, celestial realms, and multi-waypoint pilgrimage quests.
- **Epic Statistics & Lore Breakdown**: Quantitative visualization of stories across Cosmic Eras, Mahabharata Sub-Parvas, and Sacred Geography realms.
- **In-Article Timelocation Passport & Sequential Navigation**: Displays location, cosmic era, and chronological/textual reading sequence badges on individual story articles.
- **Core Web Vitals Engineered (`v2.5.0`)**:
  - `0.000` Cumulative Layout Shift (CLS)
  - Self-contained critical CSS & zero-dependency interactive controller (`0 ms` Total Blocking Time)
  - Transient-cached story payloads and same-origin responsive image delivery for fast FCP, LCP, and Speed Index

## Directory Structure

```text
ais-timelocation-ux/
├── ais-timelocation-ux.php          # Main plugin bootstrap, caching, REST/meta & asset management
├── assets/
│   ├── css/ais-timelocation.css     # Interactive Map & Timelocation Passport styles
│   └── js/ais-timelocation.js       # Leaflet geospatial map & timeline controller
└── includes/
    ├── story-seed-data.php          # Curated metadata, coordinates & waypoints for 32 chronicles
    └── template-lotr-portal.php     # Self-contained Bharatavarsha Legendarium Portal template
```
