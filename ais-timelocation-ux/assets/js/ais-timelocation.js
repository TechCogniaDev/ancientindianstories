/**
 * Ancient Indian Stories — Interactive Timelocation Atlas & Sequence Engine
 * Synchronizes the Bharatavarsha Geospatial Map (Leaflet.js) with the
 * Narrative Action / Textual Sequence Timeline.
 */
(function () {
	'use strict';

	const ERA_COLORS = {
		'era-1-cosmic-dawn': '#D49B27',
		'era-2-lunar-ancestors': '#B83B2A',
		'era-3-rise-of-kurus': '#1E5E63',
		'era-4-sarpa-satra': '#7A3E26',
		'era-5-naimisharanya-frame': '#4A2545'
	};

	function getEraColor(eraSlug) {
		return ERA_COLORS[eraSlug] || '#D49B27';
	}

	function escapeHtml(str) {
		if (!str) return '';
		return String(str)
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;');
	}

	/* ==========================================================================
	   1. READING PROGRESS BAR (SINGLE ARTICLES)
	   ========================================================================== */
	function initReadingProgressBar() {
		const bar = document.getElementById('ais-reading-progress-bar');
		if (!bar) return;

		window.addEventListener('scroll', function () {
			const scrollTop = window.scrollY || document.documentElement.scrollTop;
			const docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
			if (docHeight <= 0) return;
			const pct = Math.min(100, Math.max(0, (scrollTop / docHeight) * 100));
			bar.style.width = pct.toFixed(1) + '%';
		}, { passive: true });
	}

	/* ==========================================================================
	   2. HOMEPAGE / SHORTCODE HERO TIMELOCATION EXPLORER
	   ========================================================================== */
	function initHeroExplorer() {
		const root = document.getElementById('ais-timelocation-explorer');
		if (!root || !window.AIS_TIMELOCATION_DATA || !Array.isArray(window.AIS_TIMELOCATION_DATA.stories)) {
			return;
		}

		const allStories = window.AIS_TIMELOCATION_DATA.stories.slice();
		if (!allStories.length) return;

		// State
		let sequenceMode = 'action'; // 'action' | 'narration'
		let activeEra = 'all';
		let activeRealm = 'all'; // 'all' | 'terrestrial' | 'celestial'
		let searchQuery = '';
		let activeView = 'split'; // 'split' | 'map' | 'timeline'
		let activeStoryId = null;
		let playTimer = null;

		// DOM Elements
		const workspaceEl = root.querySelector('.ais-explorer-workspace');
		const timelineListEl = document.getElementById('ais-timeline-list');
		const scrubberTrackEl = document.getElementById('ais-scrubber-track');
		const spotlightMetaEl = document.getElementById('ais-spotlight-meta');
		const spotlightTitleEl = document.getElementById('ais-spotlight-title');
		const spotlightLocEl = document.getElementById('ais-spotlight-loc');
		const spotlightCtaEl = document.getElementById('ais-spotlight-cta');
		const playBtn = document.getElementById('ais-play-btn');
		const prevBtn = document.getElementById('ais-prev-step-btn');
		const nextBtn = document.getElementById('ais-next-step-btn');
		const searchInput = document.getElementById('ais-story-search');
		const visibleCountEl = document.getElementById('ais-visible-count');

		// Initialize Leaflet Map
		let map = null;
		let markersLayer = null;
		let sequenceTrailLine = null;
		let waypointsLayer = null;
		const markerById = {};

		if (typeof L !== 'undefined' && document.getElementById('ais-bharatavarsha-map')) {
			map = L.map('ais-bharatavarsha-map', {
				center: [28.2, 78.2],
				zoom: 5,
				minZoom: 4,
				maxZoom: 12,
				scrollWheelZoom: false
			});

			L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
				attribution: '&copy; OpenStreetMap contributors &copy; CARTO | Ancient Indian Stories Atlas',
				subdomains: 'abcd',
				maxZoom: 19
			}).addTo(map);

			sequenceTrailLine = L.polyline([], {
				color: '#e5b35c',
				weight: 2.5,
				opacity: 0.65,
				dashArray: '6, 8'
			}).addTo(map);

			waypointsLayer = L.layerGroup().addTo(map);
			markersLayer = L.layerGroup().addTo(map);
		}

		function getSeqValue(story) {
			return sequenceMode === 'narration'
				? (parseInt(story.narration_seq, 10) || 999)
				: (parseInt(story.action_seq, 10) || 999);
		}

		function getFilteredAndSortedStories() {
			return allStories
				.filter(function (s) {
					if (activeEra !== 'all' && s.era_slug !== activeEra) return false;
					if (activeRealm !== 'all' && s.location_type !== activeRealm) return false;
					if (searchQuery) {
						const hay = (
							s.title + ' ' +
							s.ancient_location + ' ' +
							s.modern_location + ' ' +
							s.characters + ' ' +
							s.parva + ' ' +
							s.sequence_summary
						).toLowerCase();
						if (hay.indexOf(searchQuery) === -1) return false;
					}
					return true;
				})
				.sort(function (a, b) {
					return getSeqValue(a) - getSeqValue(b);
				});
		}

		function createMarkerIcon(story, isSelected) {
			const seqNum = getSeqValue(story);
			const color = getEraColor(story.era_slug);
			const celestialClass = story.location_type === 'celestial' ? ' is-celestial' : '';
			const activeClass = isSelected ? ' is-active' : '';
			return L.divIcon({
				className: 'ais-map-marker',
				html:
					'<div class="ais-marker-pin' + celestialClass + activeClass + '" style="background:' + color + ';">' +
					'<span class="ais-marker-num">' + seqNum + '</span>' +
					'</div>',
				iconSize: [32, 32],
				iconAnchor: [16, 32],
				popupAnchor: [0, -30]
			});
		}

		function renderWaypointsForStory(story) {
			if (!map || !waypointsLayer) return;
			waypointsLayer.clearLayers();
			if (!story || !Array.isArray(story.waypoints) || story.waypoints.length < 2) return;

			const latlngs = story.waypoints.map(function (wp) {
				return [parseFloat(wp.lat), parseFloat(wp.lng)];
			});

			L.polyline(latlngs, {
				color: '#D4AF37',
				weight: 3.5,
				opacity: 0.92,
				dashArray: '5, 6'
			}).addTo(waypointsLayer);

			story.waypoints.forEach(function (wp, idx) {
				L.circleMarker([parseFloat(wp.lat), parseFloat(wp.lng)], {
					radius: 6,
					fillColor: '#D4AF37',
					color: '#160F0A',
					weight: 2,
					fillOpacity: 0.95
				})
					.bindTooltip('Stop ' + (idx + 1) + ': ' + wp.label, {
						direction: 'top',
						offset: [0, -6]
					})
					.addTo(waypointsLayer);
			});
		}

		function selectStory(storyId, options) {
			const opts = options || {};
			const filtered = getFilteredAndSortedStories();
			const target = filtered.find(function (s) { return s.id === storyId; }) || filtered[0];
			if (!target) return;

			activeStoryId = target.id;
			const seqNum = getSeqValue(target);
			const modeBadge = sequenceMode === 'narration'
				? 'Textual Narration #' + seqNum
				: 'Action Sequence #' + seqNum;

			// Update Spotlight Bar
			if (spotlightMetaEl) {
				spotlightMetaEl.innerHTML =
					'<span>' + escapeHtml(modeBadge) + '</span> &bull; ' +
					'<span>' + escapeHtml(target.era_label) + '</span> &bull; ' +
					'<span>' + escapeHtml(target.parva) + '</span>';
			}
			if (spotlightTitleEl) {
				spotlightTitleEl.textContent = target.title;
			}
			if (spotlightLocEl) {
				spotlightLocEl.innerHTML =
					'📍 <strong>' + escapeHtml(target.ancient_location) + '</strong> ' +
					'<span style="opacity:0.8">(' + escapeHtml(target.modern_location) + ')</span>';
			}
			if (spotlightCtaEl) {
				spotlightCtaEl.href = target.permalink;
			}

			// Highlight Scrubber Node
			if (scrubberTrackEl) {
				const nodes = scrubberTrackEl.querySelectorAll('.ais-scrubber-node');
				nodes.forEach(function (n) {
					const isMatch = parseInt(n.getAttribute('data-id'), 10) === target.id;
					n.classList.toggle('is-active', isMatch);
					if (isMatch && opts.scrollScrubber !== false) {
						n.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
					}
				});
			}

			// Highlight Timeline Card
			if (timelineListEl) {
				const cards = timelineListEl.querySelectorAll('.ais-timeline-card');
				cards.forEach(function (c) {
					const isMatch = parseInt(c.getAttribute('data-id'), 10) === target.id;
					c.classList.toggle('is-active', isMatch);
					if (isMatch && opts.scrollTimeline !== false) {
						c.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
					}
				});
			}

			// Update Map Markers & FlyTo
			if (map) {
				filtered.forEach(function (s) {
					const m = markerById[s.id];
					if (m) {
						m.setIcon(createMarkerIcon(s, s.id === target.id));
						m.setZIndexOffset(s.id === target.id ? 1000 : 0);
					}
				});
				renderWaypointsForStory(target);

				if (opts.flyMap !== false && target.lat && target.lng) {
					map.flyTo([target.lat, target.lng], Math.max(map.getZoom(), 6), {
						duration: 0.85
					});
				}
			}
		}

		function renderAll(preserveSelection) {
			const stories = getFilteredAndSortedStories();
			if (visibleCountEl) {
				visibleCountEl.textContent = stories.length + ' Stories in Sequence';
			}

			// 1. Render Scrubber Nodes
			if (scrubberTrackEl) {
				scrubberTrackEl.innerHTML = stories.map(function (s) {
					const seqNum = getSeqValue(s);
					const color = getEraColor(s.era_slug);
					return (
						'<button type="button" class="ais-scrubber-node" data-id="' + s.id + '" ' +
						'style="border-color:' + color + '" ' +
						'title="#' + seqNum + ': ' + escapeHtml(s.title) + ' (' + escapeHtml(s.ancient_location) + ')">' +
						seqNum +
						'</button>'
					);
				}).join('');

				scrubberTrackEl.querySelectorAll('.ais-scrubber-node').forEach(function (btn) {
					btn.addEventListener('click', function () {
						stopPlayback();
						selectStory(parseInt(btn.getAttribute('data-id'), 10), {
							flyMap: true,
							scrollTimeline: true,
							scrollScrubber: true
						});
					});
				});
			}

			// 2. Render Timeline Cards
			if (timelineListEl) {
				if (!stories.length) {
					timelineListEl.innerHTML =
						'<div style="padding:24px;color:#cfc5b4;text-align:center;">No stories match your current filter. Try clearing the search or selecting "All Eras".</div>';
				} else {
					timelineListEl.innerHTML = stories.map(function (s) {
						const seqNum = getSeqValue(s);
						const otherSeq = sequenceMode === 'narration'
							? 'Action #' + s.action_seq
							: 'Text Narration #' + s.narration_seq;
						const color = getEraColor(s.era_slug);
						return (
							'<div class="ais-timeline-card" data-id="' + s.id + '" data-seq-display="' + seqNum + '">' +
								'<div class="ais-tl-card-header">' +
									'<span class="ais-tl-seq-badge" style="border-color:' + color + '">' +
										(sequenceMode === 'narration' ? 'Narration #' : 'Action #') + seqNum +
										' &middot; <small style="opacity:0.85">' + otherSeq + '</small>' +
									'</span>' +
									'<span class="ais-tl-parva-badge">' + escapeHtml(s.parva) + '</span>' +
								'</div>' +
								'<h4 class="ais-tl-card-title">' + escapeHtml(s.title) + '</h4>' +
								'<div class="ais-tl-loc-row">' +
									'<span>📍 ' + escapeHtml(s.ancient_location) + '</span>' +
									'<span style="opacity:0.75;font-weight:400;">&rarr; ' + escapeHtml(s.modern_location) + '</span>' +
								'</div>' +
								'<p class="ais-tl-summary">' + escapeHtml(s.sequence_summary) + '</p>' +
								'<div class="ais-tl-footer">' +
									'<span class="ais-tl-chars" title="' + escapeHtml(s.characters) + '">👥 ' + escapeHtml(s.characters) + '</span>' +
									'<a href="' + escapeHtml(s.permalink) + '" class="ais-tl-read-link" onclick="event.stopPropagation();">Read Story &rarr;</a>' +
								'</div>' +
							'</div>'
						);
					}).join('');

					timelineListEl.querySelectorAll('.ais-timeline-card').forEach(function (card) {
						card.addEventListener('click', function () {
							stopPlayback();
							selectStory(parseInt(card.getAttribute('data-id'), 10), {
								flyMap: true,
								scrollTimeline: false,
								scrollScrubber: true
							});
						});
					});
				}
			}

			// 3. Render Map Markers & Sequence Polyline
			if (map && markersLayer && sequenceTrailLine) {
				markersLayer.clearLayers();
				Object.keys(markerById).forEach(function (k) { delete markerById[k]; });

				const trailCoords = [];
				stories.forEach(function (s, idx) {
					if (!s.lat || !s.lng) return;
					// Slight deterministic offset if multiple stories share exact coordinates so all pins remain clickable
					const jitterLat = s.lat + ((idx % 3) - 1) * 0.012;
					const jitterLng = s.lng + (((idx >> 1) % 3) - 1) * 0.012;
					trailCoords.push([jitterLat, jitterLng]);

					const marker = L.marker([jitterLat, jitterLng], {
						icon: createMarkerIcon(s, false)
					});

					const seqNum = getSeqValue(s);
					const popupHtml =
						'<div style="min-width:220px;max-width:270px;font-family:\'Plus Jakarta Sans\',system-ui,-apple-system,sans-serif;">' +
							'<div style="font-size:11px;font-weight:700;color:#b45309;text-transform:uppercase;margin-bottom:3px;">' +
								(sequenceMode === 'narration' ? 'Narration Step #' : 'Action Step #') + seqNum + ' &bull; ' + escapeHtml(s.parva) +
							'</div>' +
							'<div style="font-family:\'Cinzel\',Georgia,serif;font-size:14.5px;font-weight:700;color:#1f1a17;margin-bottom:5px;line-height:1.3;">' +
								escapeHtml(s.title) +
							'</div>' +
							'<div style="font-size:12px;color:#5e544a;margin-bottom:6px;">' +
								'<strong>Ancient Site:</strong> ' + escapeHtml(s.ancient_location) + '<br>' +
								'<strong>Modern Area:</strong> ' + escapeHtml(s.modern_location) +
							'</div>' +
							'<div style="font-size:12px;color:#374151;margin-bottom:8px;line-height:1.4;">' +
								escapeHtml(s.sequence_summary) +
							'</div>' +
							'<a href="' + escapeHtml(s.permalink) + '" style="display:inline-block;padding:5px 11px;background:#c88a2b;color:#fff;text-decoration:none;border-radius:6px;font-size:12px;font-weight:700;">Read Full Story &rarr;</a>' +
						'</div>';

					marker.bindPopup(popupHtml);
					marker.on('click', function () {
						stopPlayback();
						selectStory(s.id, {
							flyMap: false,
							scrollTimeline: true,
							scrollScrubber: true
						});
					});

					marker.addTo(markersLayer);
					markerById[s.id] = marker;
				});

				sequenceTrailLine.setLatLngs(trailCoords);
			}

			// Select initial or preserved story
			if (stories.length) {
				const keep = preserveSelection && stories.some(function (s) { return s.id === activeStoryId; });
				selectStory(keep ? activeStoryId : stories[0].id, {
					flyMap: false,
					scrollTimeline: false,
					scrollScrubber: false
				});
			}
		}

		function stepSequence(delta) {
			const stories = getFilteredAndSortedStories();
			if (!stories.length) return;
			const idx = stories.findIndex(function (s) { return s.id === activeStoryId; });
			const nextIdx = (idx + delta + stories.length) % stories.length;
			selectStory(stories[nextIdx].id, {
				flyMap: true,
				scrollTimeline: true,
				scrollScrubber: true
			});
		}

		function stopPlayback() {
			if (playTimer) {
				clearInterval(playTimer);
				playTimer = null;
			}
			if (playBtn) {
				playBtn.classList.remove('is-playing');
				playBtn.innerHTML = '&#9654; Play Sequence';
			}
		}

		function togglePlayback() {
			if (playTimer) {
				stopPlayback();
				return;
			}
			if (playBtn) {
				playBtn.classList.add('is-playing');
				playBtn.innerHTML = '&#10074;&#10074; Pause Journey';
			}
			stepSequence(1);
			playTimer = setInterval(function () {
				stepSequence(1);
			}, 3600);
		}

		// Bind Sequence Mode Toggle Buttons
		root.querySelectorAll('.ais-seq-mode-btn').forEach(function (btn) {
			btn.addEventListener('click', function () {
				stopPlayback();
				sequenceMode = btn.getAttribute('data-seq-mode') || 'action';
				root.querySelectorAll('.ais-seq-mode-btn').forEach(function (b) {
					b.classList.toggle('is-active', b === btn);
				});
				renderAll(false);
			});
		});

		// Bind Era Filter Pills
		root.querySelectorAll('.ais-era-pill').forEach(function (pill) {
			pill.addEventListener('click', function () {
				stopPlayback();
				activeEra = pill.getAttribute('data-era') || 'all';
				root.querySelectorAll('.ais-era-pill').forEach(function (p) {
					p.classList.toggle('is-active', p === pill);
				});
				renderAll(false);
				if (map) {
					const stories = getFilteredAndSortedStories();
					if (stories.length > 1) {
						const bounds = L.latLngBounds(stories.map(function (s) { return [s.lat, s.lng]; }));
						map.fitBounds(bounds, { padding: [36, 36], maxZoom: 7 });
					}
				}
			});
		});

		// Bind Map Realm Quick Filters & Fit Bounds
		root.querySelectorAll('[data-realm-filter]').forEach(function (chip) {
			chip.addEventListener('click', function () {
				stopPlayback();
				activeRealm = chip.getAttribute('data-realm-filter') || 'all';
				root.querySelectorAll('[data-realm-filter]').forEach(function (c) {
					c.classList.toggle('is-active', c === chip);
				});
				renderAll(true);
			});
		});

		const fitBoundsBtn = document.getElementById('ais-map-fit-btn');
		if (fitBoundsBtn && map) {
			fitBoundsBtn.addEventListener('click', function () {
				const stories = getFilteredAndSortedStories();
				if (stories.length) {
					const bounds = L.latLngBounds(stories.map(function (s) { return [s.lat, s.lng]; }));
					map.fitBounds(bounds, { padding: [36, 36], maxZoom: 7 });
				}
			});
		}

		// Bind View Mode Switcher (Split / Map / Timeline)
		root.querySelectorAll('.ais-view-tab').forEach(function (tab) {
			tab.addEventListener('click', function () {
				activeView = tab.getAttribute('data-view-mode') || 'split';
				root.querySelectorAll('.ais-view-tab').forEach(function (t) {
					t.classList.toggle('is-active', t === tab);
				});
				if (workspaceEl) {
					workspaceEl.setAttribute('data-view', activeView);
				}
				if (map) {
					setTimeout(function () {
						map.invalidateSize();
					}, 150);
				}
			});
		});

		// Bind Search Input
		if (searchInput) {
			searchInput.addEventListener('input', function () {
				searchQuery = (searchInput.value || '').trim().toLowerCase();
				renderAll(true);
			});
		}

		// Bind Playback Controls
		if (playBtn) playBtn.addEventListener('click', togglePlayback);
		if (prevBtn) prevBtn.addEventListener('click', function () { stopPlayback(); stepSequence(-1); });
		if (nextBtn) nextBtn.addEventListener('click', function () { stopPlayback(); stepSequence(1); });

		// Initial Render
		renderAll(false);
	}

	/* ==========================================================================
	   3. IN-ARTICLE SINGLE STORY MINI-MAP
	   ========================================================================== */
	function initSingleStoryMiniMap() {
		const mapEl = document.getElementById('ais-single-story-minimap');
		if (!mapEl || typeof L === 'undefined') return;

		const lat = parseFloat(mapEl.getAttribute('data-lat'));
		const lng = parseFloat(mapEl.getAttribute('data-lng'));
		const title = mapEl.getAttribute('data-title') || '';
		const ancientLoc = mapEl.getAttribute('data-ancient') || '';
		const modernLoc = mapEl.getAttribute('data-modern') || '';
		const seqNum = mapEl.getAttribute('data-seq') || '1';
		let waypoints = [];
		try {
			waypoints = JSON.parse(mapEl.getAttribute('data-waypoints') || '[]');
		} catch (e) {
			waypoints = [];
		}

		if (isNaN(lat) || isNaN(lng)) return;

		const miniMap = L.map('ais-single-story-minimap', {
			center: [lat, lng],
			zoom: 6,
			scrollWheelZoom: false
		});

		L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
			attribution: '&copy; OpenStreetMap &copy; CARTO',
			subdomains: 'abcd',
			maxZoom: 18
		}).addTo(miniMap);

		const pinIcon = L.divIcon({
			className: 'ais-map-marker',
			html:
				'<div class="ais-marker-pin is-active" style="background:#C59B27;">' +
				'<span class="ais-marker-num">' + escapeHtml(seqNum) + '</span>' +
				'</div>',
			iconSize: [32, 32],
			iconAnchor: [16, 32],
			popupAnchor: [0, -30]
		});

		L.marker([lat, lng], { icon: pinIcon })
			.addTo(miniMap)
			.bindPopup(
				'<strong>' + escapeHtml(ancientLoc) + '</strong><br>' +
				'<span style="font-size:12px;color:#4E2E18;">' + escapeHtml(modernLoc) + '</span>'
			)
			.openPopup();

		if (Array.isArray(waypoints) && waypoints.length > 1) {
			const coords = waypoints.map(function (w) { return [parseFloat(w.lat), parseFloat(w.lng)]; });
			L.polyline(coords, {
				color: '#C59B27',
				weight: 3,
				dashArray: '5, 6'
			}).addTo(miniMap);

			waypoints.forEach(function (w, i) {
				L.circleMarker([parseFloat(w.lat), parseFloat(w.lng)], {
					radius: 5,
					fillColor: '#C59B27',
					color: '#160F0A',
					weight: 2,
					fillOpacity: 0.9
				})
					.bindTooltip((i + 1) + '. ' + w.label)
					.addTo(miniMap);
			});

			miniMap.fitBounds(L.latLngBounds(coords), { padding: [28, 28], maxZoom: 7 });
		}
	}

	/* ==========================================================================
	   4. SINGLE-LINE HEADER BAR, MAGAZINE FEED CARDS & FEATURED MOSAIC
	   ========================================================================== */
	function initRoyalMastheadAndCards() {
		// Unify Site Title, Navigation Menu, and Search onto a single horizontal row
		const headerTopPad = document.querySelector('#header-top > .container > .pad');
		const navHeader = document.getElementById('wrap-nav-header');
		const searchBox = headerTopPad ? headerTopPad.querySelector('.search-trap-focus') : null;
		const headerSticky = document.getElementById('header-sticky');

		if (headerTopPad && navHeader && !headerTopPad.contains(navHeader)) {
			if (searchBox) {
				headerTopPad.insertBefore(navHeader, searchBox);
			} else {
				headerTopPad.appendChild(navHeader);
			}
			if (headerSticky) {
				headerSticky.style.display = 'none';
			}
		}

		if (!window.AIS_TIMELOCATION_DATA || !Array.isArray(window.AIS_TIMELOCATION_DATA.stories)) {
			return;
		}
		const storyMap = {};
		window.AIS_TIMELOCATION_DATA.stories.forEach(function (s) {
			storyMap[s.id] = s;
		});

		// Enhance Magazine List & Grid Cards
		document.querySelectorAll('article.post-list, article.post-grid').forEach(function (articleEl) {
			const idAttr = articleEl.getAttribute('id') || '';
			const match = idAttr.match(/^post-(\d+)$/);
			if (!match) return;
			const postId = parseInt(match[1], 10);
			const story = storyMap[postId];
			if (!story) return;

			if (articleEl.querySelector('.ais-card-timelocation-strip')) return;

			const titleEl = articleEl.querySelector('.post-title');
			if (!titleEl) return;

			const strip = document.createElement('div');
			strip.className = 'ais-card-timelocation-strip';
			strip.innerHTML =
				'<span class="ais-card-chip ais-card-chip--seq">⚡ Action #' + story.action_seq + ' &middot; 📜 Narration #' + story.narration_seq + '</span>' +
				'<span class="ais-card-chip ais-card-chip--loc">📍 ' + escapeHtml(story.ancient_location) + '</span>' +
				'<span class="ais-card-chip ais-card-chip--era">' + escapeHtml(story.parva) + '</span>';

			titleEl.insertAdjacentElement('afterend', strip);
		});

		// Enhance Featured Hero Mosaic Cards (#subheader .featured-posts article)
		document.querySelectorAll('#subheader article').forEach(function (featEl) {
			const idAttr = featEl.getAttribute('id') || '';
			const match = idAttr.match(/^post-(\d+)$/);
			if (!match) return;
			const postId = parseInt(match[1], 10);
			const story = storyMap[postId];
			if (!story) return;

			if (featEl.querySelector('.ais-featured-badge')) return;
			const titleEl = featEl.querySelector('.post-title');
			if (!titleEl) return;

			const badge = document.createElement('div');
			badge.className = 'ais-featured-badge';
			badge.innerHTML =
				'<span>⚡ Action #' + story.action_seq + '</span> &bull; <span>📍 ' + escapeHtml(story.ancient_location) + '</span>';
			titleEl.insertAdjacentElement('beforebegin', badge);
		});
	}

	document.addEventListener('DOMContentLoaded', function () {
		initReadingProgressBar();
		initHeroExplorer();
		initSingleStoryMiniMap();
		initRoyalMastheadAndCards();
	});
})();

