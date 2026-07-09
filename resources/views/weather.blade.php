@extends('layouts.app')

@section('title', 'Peta Cuaca Dunia')
@section('page_title', 'Peta Cuaca Dunia & Gangguan Logistik')

@section('content')
<!-- CSS for Custom Map Pulsing Markers -->
<style>
    .marker-container {
        position: relative;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .marker-pulse {
        position: absolute;
        width: 100%;
        height: 100%;
        border-radius: 50%;
        animation: marker-pulse-anim 2s infinite;
        opacity: 0;
    }
    .marker-dot {
        position: relative;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        border: 2px solid #ffffff;
        box-shadow: 0 0 10px rgba(0,0,0,0.5);
    }
    
    /* Severity Colors */
    .severity-critical .marker-pulse {
        background-color: rgba(239, 68, 68, 0.4);
    }
    .severity-critical .marker-dot {
        background-color: rgb(239, 68, 68);
    }
    
    .severity-warning .marker-pulse {
        background-color: rgba(245, 158, 11, 0.4);
    }
    .severity-warning .marker-dot {
        background-color: rgb(245, 158, 11);
    }
    
    .severity-info .marker-pulse {
        background-color: rgba(14, 165, 233, 0.4);
    }
    .severity-info .marker-dot {
        background-color: rgb(14, 165, 233);
    }

    @keyframes marker-pulse-anim {
        0% {
            transform: scale(0.4);
            opacity: 0.9;
        }
        100% {
            transform: scale(2.2);
            opacity: 0;
        }
    }
    
    /* Dark Theme for Leaflet Layer Control */
    .leaflet-control-layers {
        background-color: #09090b !important;
        border: 1px solid #27272a !important;
        border-radius: 0.75rem !important;
        padding: 0.75rem !important;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5) !important;
        font-family: inherit;
    }
    .leaflet-control-layers-list label {
        margin-bottom: 0.25rem;
    }
    .leaflet-control-layers-selector {
        margin-top: 0.125rem !important;
        margin-right: 0.375rem !important;
        accent-color: #f59e0b;
    }
</style>

<!-- Full-screen split layout: Map on the left, Control sidebar on the right -->
<div class="flex-1 flex flex-col lg:flex-row min-h-0 overflow-hidden relative">
    
    <!-- Map Canvas -->
    <div class="flex-1 relative min-h-[50vh] lg:min-h-0">
        <div id="map" class="absolute inset-0 z-10"></div>
        
        <!-- Quick Stats Overlay on Map -->
        <div class="absolute top-4 left-4 z-20 pointer-events-none hidden sm:flex gap-3">
            <div class="bg-zinc-950/80 backdrop-blur-md border border-zinc-800 p-3 rounded-xl flex items-center gap-3 shadow-2xl">
                <div class="w-9 h-9 rounded-lg bg-red-950/30 border border-red-500/30 flex items-center justify-center text-red-500">
                    <i data-lucide="alert-triangle" class="w-5 h-5 animate-bounce"></i>
                </div>
                <div>
                    <div class="text-[10px] font-bold text-zinc-500 tracking-wider uppercase">Sinyal Kritis</div>
                    <div class="text-lg font-extrabold text-red-500" id="critical-count">2</div>
                </div>
            </div>

            <div class="bg-zinc-950/80 backdrop-blur-md border border-zinc-800 p-3 rounded-xl flex items-center gap-3 shadow-2xl">
                <div class="w-9 h-9 rounded-lg bg-amber-950/30 border border-amber-500/30 flex items-center justify-center text-amber-500">
                    <i data-lucide="cloud-lightning" class="w-5 h-5"></i>
                </div>
                <div>
                    <div class="text-[10px] font-bold text-zinc-500 tracking-wider uppercase">Peringatan Cuaca</div>
                    <div class="text-lg font-extrabold text-amber-500" id="warning-count">3</div>
                </div>
            </div>
        </div>

        <!-- Legend Overlay -->
        <div class="absolute bottom-6 left-6 z-20 bg-zinc-950/80 backdrop-blur-md border border-zinc-800 p-4 rounded-xl shadow-2xl pointer-events-auto max-w-xs">
            <h4 class="text-xs font-bold text-zinc-300 mb-2.5 uppercase tracking-wider">Legenda Risiko</h4>
            <div class="space-y-2 text-xs">
                <div class="flex items-center gap-2.5 text-zinc-400">
                    <span class="w-2.5 h-2.5 rounded-full bg-red-500"></span>
                    <span>Kritis (Aktivitas Terhenti/Tutup)</span>
                </div>
                <div class="flex items-center gap-2.5 text-zinc-400">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    <span>Waspada (Batas Operasional / Penundaan)</span>
                </div>
                <div class="flex items-center gap-2.5 text-zinc-400">
                    <span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span>
                    <span>Info (Normal / Peringatan Dini)</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Interactive Sidebar Panel -->
    <div class="w-full lg:w-96 bg-zinc-950 border-t lg:border-t-0 lg:border-l border-zinc-800 flex flex-col shrink-0 z-20 h-[50vh] lg:h-auto overflow-hidden">
        
        <!-- Search and Filter Header -->
        <div class="p-4 border-b border-zinc-800 bg-zinc-950 flex flex-col gap-3 shrink-0">
            <div class="relative">
                <input type="text" id="search-input" 
                       placeholder="Cari pelabuhan atau wilayah..." 
                       class="w-full bg-zinc-900 border border-zinc-800 rounded-xl py-2 px-3 pl-10 text-sm text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-amber-500 transition-colors">
                <i data-lucide="search" class="w-4 h-4 text-zinc-500 absolute left-3 top-3"></i>
            </div>
            
            <div class="flex gap-2">
                <button onclick="filterSeverity('all')" id="filter-all" class="flex-1 py-1 px-2.5 rounded-lg text-xs font-semibold bg-zinc-800 text-zinc-200 border border-zinc-700 hover:border-zinc-500 transition">
                    Semua
                </button>
                <button onclick="filterSeverity('critical')" id="filter-critical" class="flex-1 py-1 px-2.5 rounded-lg text-xs font-semibold bg-red-950/30 text-red-400 border border-red-900/30 hover:border-red-800 transition">
                    Kritis
                </button>
                <button onclick="filterSeverity('warning')" id="filter-warning" class="flex-1 py-1 px-2.5 rounded-lg text-xs font-semibold bg-amber-950/30 text-amber-400 border border-amber-900/30 hover:border-amber-800 transition">
                    Waspada
                </button>
            </div>
        </div>

        <!-- Scrollable List of Active Warnings -->
        <div class="flex-1 overflow-y-auto p-4 space-y-3" id="alerts-list">
            <!-- Dynamic Items will be rendered via JS -->
        </div>

        <!-- Collapsible Detail Mitigasi Panel (Hidden by default, shown on select) -->
        <div class="border-t border-zinc-800 bg-zinc-900/90 shrink-0 max-h-[60%] overflow-y-auto" id="detail-panel">
            <div class="p-5 text-center text-zinc-500 text-xs py-8" id="empty-detail">
                <i data-lucide="map-pin" class="w-6 h-6 mx-auto mb-2 text-zinc-700"></i>
                Pilih lokasi di peta atau daftar di atas untuk melihat analisis dampak risiko & prakiraan cuaca.
            </div>
            
            <div class="hidden p-5" id="active-detail">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <span id="detail-badge" class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider"></span>
                        <h3 id="detail-title" class="text-base font-bold text-zinc-100 mt-1"></h3>
                        <p id="detail-location" class="text-xs text-zinc-400 flex items-center gap-1 mt-0.5">
                            <i data-lucide="map-pin" class="w-3 h-3 text-zinc-500"></i>
                            <span></span>
                        </p>
                    </div>
                    <div class="text-right">
                        <div class="text-xl font-extrabold text-zinc-100" id="detail-temp"></div>
                        <div class="text-[10px] text-zinc-400" id="detail-status"></div>
                    </div>
                </div>

                <!-- Weather metrics grid -->
                <div class="grid grid-cols-3 gap-2.5 my-4">
                    <div class="bg-zinc-950 p-2.5 rounded-lg border border-zinc-800 text-center">
                        <i data-lucide="wind" class="w-4 h-4 mx-auto text-amber-500 mb-1"></i>
                        <span class="text-[10px] text-zinc-500 block uppercase font-semibold">Angin</span>
                        <span id="detail-wind" class="text-xs font-bold text-zinc-300"></span>
                    </div>
                    <div class="bg-zinc-950 p-2.5 rounded-lg border border-zinc-800 text-center">
                        <i data-lucide="droplets" class="w-4 h-4 mx-auto text-sky-400 mb-1"></i>
                        <span class="text-[10px] text-zinc-500 block uppercase font-semibold">Kelembapan</span>
                        <span id="detail-humidity" class="text-xs font-bold text-zinc-300"></span>
                    </div>
                    <div class="bg-zinc-950 p-2.5 rounded-lg border border-zinc-800 text-center">
                        <i data-lucide="activity" class="w-4 h-4 mx-auto text-rose-500 mb-1"></i>
                        <span class="text-[10px] text-zinc-500 block uppercase font-semibold">Status</span>
                        <span id="detail-operasional" class="text-[10px] font-bold"></span>
                    </div>
                </div>

                <!-- Description -->
                <div class="bg-zinc-950/40 border border-zinc-800/80 p-3 rounded-lg text-xs text-zinc-300 leading-relaxed mb-4">
                    <p class="font-semibold text-zinc-400 mb-1 flex items-center gap-1">
                        <i data-lucide="info" class="w-3.5 h-3.5 text-amber-500"></i> Analisis Dampak Logistik:
                    </p>
                    <span id="detail-description"></span>
                </div>

                <!-- 3-Day Forecast -->
                <div>
                    <h4 class="text-xs font-bold text-zinc-400 mb-2 uppercase tracking-wider">Prakiraan 3 Hari Ke Depan</h4>
                    <div class="space-y-2" id="detail-forecast">
                        <!-- Forecast items rendered dynamically -->
                    </div>
                </div>
                
                <!-- Country Risk Navigation Link -->
                <div class="mt-4 pt-3 border-t border-zinc-800">
                    <a href="{{ route('country-risk.index') }}" id="detail-country-risk-link" class="w-full bg-zinc-950 hover:bg-zinc-900 border border-zinc-800 text-zinc-300 hover:text-white py-2.5 px-3 rounded-lg text-xs font-bold transition flex items-center justify-center gap-2 cursor-pointer">
                        <i data-lucide="globe-2" class="w-4 h-4 text-amber-500"></i>
                        <span>Lihat Analisis Risiko Negara</span>
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection

@section('scripts')
<script>
    // Raw PHP object injected into JS
    const weatherAlerts = @json($weatherAlerts);
    
    let map;
    let markers = [];
    let currentFilter = 'all';
    let currentSearch = '';
    
    // Initialize Leaflet Map
    function initMap() {
        // Center of the world, zoom level 2 (fit global views)
        map = L.map('map', {
            zoomControl: false, // will put custom zoom or just standard placement
            attributionControl: true
        }).setView([20, 10], 2.5);

        // Dark Premium Map Tiles (CartoDB Dark Matter)
        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
            maxZoom: 20
        }).addTo(map);

        // Add standard zoom control at top right
        L.control.zoom({
            position: 'topright'
        }).addTo(map);

        // Overlay Layer Groups
        const typhoonGroup = L.layerGroup();
        const stormGroup = L.layerGroup();
        const rainGroup = L.layerGroup();
        const fogGroup = L.layerGroup();
        const dustGroup = L.layerGroup();

        // Add circles for overlays based on weather types
        weatherAlerts.forEach(alert => {
            let color, radius;
            let targetGroup;

            switch(alert.type) {
                case 'Typhoon':
                case 'Hurricane':
                    color = '#ef4444'; // red
                    radius = alert.type === 'Hurricane' ? 800000 : 600000;
                    targetGroup = typhoonGroup;
                    break;
                case 'Storm':
                    color = '#f59e0b'; // amber
                    radius = 450000;
                    targetGroup = stormGroup;
                    break;
                case 'Rain':
                    color = '#0ea5e9'; // sky
                    radius = 500000;
                    targetGroup = rainGroup;
                    break;
                case 'Fog':
                    color = '#9ca3af'; // gray
                    radius = 300000;
                    targetGroup = fogGroup;
                    break;
                case 'DustStorm':
                    color = '#eab308'; // yellow
                    radius = 350000;
                    targetGroup = dustGroup;
                    break;
                default:
                    color = '#3f3f46'; // zinc
                    radius = 200000;
                    targetGroup = rainGroup;
            }

            if (targetGroup) {
                L.circle([alert.lat, alert.lng], {
                    color: color,
                    fillColor: color,
                    fillOpacity: 0.12,
                    weight: 1.5,
                    dashArray: '5, 5',
                    radius: radius
                }).addTo(targetGroup);
            }
        });

        // Add overlays to map by default
        typhoonGroup.addTo(map);
        stormGroup.addTo(map);
        rainGroup.addTo(map);
        fogGroup.addTo(map);
        dustGroup.addTo(map);

        // Add Layer Control
        const overlayMaps = {
            '<span class="text-xs font-semibold text-zinc-300 flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-red-500"></span> Topan & Siklon</span>': typhoonGroup,
            '<span class="text-xs font-semibold text-zinc-300 flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Badai Angin</span>': stormGroup,
            '<span class="text-xs font-semibold text-zinc-300 flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span> Hujan Lebat</span>': rainGroup,
            '<span class="text-xs font-semibold text-zinc-300 flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-zinc-400"></span> Kabut Tebal</span>': fogGroup,
            '<span class="text-xs font-semibold text-zinc-300 flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-yellow-500"></span> Badai Pasir</span>': dustGroup
        };

        L.control.layers(null, overlayMaps, {
            position: 'topright',
            collapsed: false
        }).addTo(map);

        // Render markers
        renderMarkers();
    }

    // Get color theme helper based on severity
    function getSeverityClasses(severity) {
        switch(severity) {
            case 'critical':
                return {
                    badge: 'bg-red-500/10 border-red-500/30 text-red-400 border',
                    border: 'border-red-900/30',
                    dot: 'bg-red-500',
                    bg: 'bg-red-500/5 hover:bg-red-500/10',
                    text: 'text-red-500'
                };
            case 'warning':
                return {
                    badge: 'bg-amber-500/10 border-amber-500/30 text-amber-400 border',
                    border: 'border-amber-900/30',
                    dot: 'bg-amber-500',
                    bg: 'bg-amber-500/5 hover:bg-amber-500/10',
                    text: 'text-amber-500'
                };
            default:
                return {
                    badge: 'bg-sky-500/10 border-sky-500/30 text-sky-400 border',
                    border: 'border-sky-900/30',
                    dot: 'bg-sky-500',
                    bg: 'bg-sky-500/5 hover:bg-sky-500/10',
                    text: 'text-sky-400'
                };
        }
    }

    // Get condition Icon helper
    function getConditionIcon(condition) {
        const lower = condition.toLowerCase();
        if (lower.includes('badai') || lower.includes('storm') || lower.includes('hurricane') || lower.includes('typhoon')) {
            return 'cloud-lightning';
        }
        if (lower.includes('hujan') || lower.includes('rain')) {
            return 'cloud-rain';
        }
        if (lower.includes('kabut') || lower.includes('fog')) {
            return 'cloud-fog';
        }
        if (lower.includes('cerah') && lower.includes('awan')) {
            return 'cloud-sun';
        }
        if (lower.includes('cerah')) {
            return 'sun';
        }
        return 'cloud';
    }

    // Render Markers on Map
    function renderMarkers() {
        // Clear existing markers
        markers.forEach(m => map.removeLayer(m));
        markers = [];

        // Apply filters
        const filtered = weatherAlerts.filter(alert => {
            const matchesSeverity = currentFilter === 'all' || alert.severity === currentFilter;
            const matchesSearch = alert.location.toLowerCase().includes(currentSearch.toLowerCase()) || 
                                  alert.title.toLowerCase().includes(currentSearch.toLowerCase()) ||
                                  alert.type.toLowerCase().includes(currentSearch.toLowerCase());
            return matchesSeverity && matchesSearch;
        });

        // Add markers to map
        filtered.forEach(alert => {
            // Create a custom pulsing HTML icon
            const customIcon = L.divIcon({
                html: `
                    <div class="marker-container severity-${alert.severity}">
                        <div class="marker-pulse"></div>
                        <div class="marker-dot"></div>
                    </div>
                `,
                className: '', // Clear Leaflet default wrapper styles
                iconSize: [30, 30],
                iconAnchor: [15, 15]
            });

            const marker = L.marker([alert.lat, alert.lng], { icon: customIcon }).addTo(map);
            
            // Marker Pop-up content
            const severityColor = alert.severity === 'critical' ? 'text-red-500' : (alert.severity === 'warning' ? 'text-amber-500' : 'text-sky-400');
            const popupContent = `
                <div class="p-1">
                    <div class="flex items-center gap-1.5 mb-1">
                        <span class="w-2 h-2 rounded-full ${alert.severity === 'critical' ? 'bg-red-500' : (alert.severity === 'warning' ? 'bg-amber-500' : 'bg-sky-500')} animate-pulse"></span>
                        <span class="text-[10px] font-bold uppercase text-zinc-400">${alert.type}</span>
                    </div>
                    <h3 class="text-xs font-bold text-white mb-0.5">${alert.title}</h3>
                    <p class="text-[10px] text-zinc-400 mb-2">${alert.location}</p>
                    <div class="flex items-center justify-between border-t border-zinc-800 pt-2 mt-1">
                        <span class="text-[10px] text-zinc-300 font-semibold">${alert.temp}°C | ${alert.wind_speed} km/h</span>
                        <span class="text-[9px] font-semibold px-1.5 py-0.5 rounded bg-zinc-800 ${severityColor}">${alert.status}</span>
                    </div>
                </div>
            `;
            
            marker.bindPopup(popupContent, {
                closeButton: false,
                offset: [0, -5]
            });

            // Bind click behavior to open sidebar details
            marker.on('click', () => {
                selectAlert(alert);
            });

            markers.push(marker);
        });

        // Update list sidebar
        renderList(filtered);
    }

    // Render list cards in sidebar
    function renderList(filteredAlerts) {
        const container = document.getElementById('alerts-list');
        container.innerHTML = '';

        if (filteredAlerts.length === 0) {
            container.innerHTML = `
                <div class="text-center text-zinc-600 text-xs py-8">
                    <i data-lucide="search-code" class="w-6 h-6 mx-auto mb-2 text-zinc-800"></i>
                    Tidak ada peringatan cuaca ditemukan.
                </div>
            `;
            lucide.createIcons();
            return;
        }

        filteredAlerts.forEach(alert => {
            const classes = getSeverityClasses(alert.severity);
            const card = document.createElement('div');
            card.id = `card-${alert.id}`;
            card.className = `p-3.5 rounded-xl border border-zinc-800/80 bg-zinc-900/40 hover:bg-zinc-900/80 transition-all cursor-pointer flex flex-col gap-2 relative overflow-hidden group`;
            
            // Decorative severity strip
            card.innerHTML = `
                <div class="absolute top-0 left-0 bottom-0 w-1 ${alert.severity === 'critical' ? 'bg-red-500' : (alert.severity === 'warning' ? 'bg-amber-500' : 'bg-sky-500')}"></div>
                <div class="flex items-start justify-between">
                    <div>
                        <span class="text-[9px] px-1.5 py-0.5 rounded font-bold uppercase ${classes.badge}">${alert.type}</span>
                        <h4 class="text-xs font-bold text-zinc-100 mt-1.5 group-hover:text-amber-500 transition-colors">${alert.title}</h4>
                        <p class="text-[10px] text-zinc-400 mt-0.5 flex items-center gap-1">
                            <i data-lucide="map-pin" class="w-3 h-3 text-zinc-600"></i>
                            <span>${alert.location}</span>
                        </p>
                    </div>
                    <div class="text-right shrink-0">
                        <div class="text-sm font-black text-zinc-200">${alert.temp}°C</div>
                        <div class="text-[9px] text-zinc-500 mt-0.5">${alert.wind_speed} km/h</div>
                    </div>
                </div>
                <div class="flex items-center justify-between mt-1 pt-2 border-t border-zinc-800/50">
                    <span class="text-[10px] text-zinc-400 font-medium">Status Operasional</span>
                    <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-zinc-900 text-zinc-300 border border-zinc-800">${alert.status}</span>
                </div>
            `;

            card.addEventListener('click', () => {
                // Focus on map
                map.flyTo([alert.lat, alert.lng], 6);
                
                // Find matching Leaflet marker and trigger popup
                const markerIndex = weatherAlerts.findIndex(a => a.id === alert.id);
                if (markerIndex !== -1 && markers[markerIndex]) {
                    markers[markerIndex].openPopup();
                }

                selectAlert(alert);
            });

            container.appendChild(card);
        });

        // Initialize newly generated Lucide icons
        lucide.createIcons();
    }

    // Select Alert to show details panel
    function selectAlert(alert) {
        // Highlight card
        document.querySelectorAll('[id^="card-"]').forEach(c => {
            c.classList.remove('border-amber-500/60', 'bg-zinc-900/80');
        });
        const selectedCard = document.getElementById(`card-${alert.id}`);
        if (selectedCard) {
            selectedCard.classList.add('border-amber-500/60', 'bg-zinc-900/80');
        }

        // Show panel details
        document.getElementById('empty-detail').classList.add('hidden');
        const activeDetail = document.getElementById('active-detail');
        activeDetail.classList.remove('hidden');

        // Populate fields
        const classes = getSeverityClasses(alert.severity);
        const badge = document.getElementById('detail-badge');
        badge.className = `px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider ${classes.badge}`;
        badge.textContent = alert.type;

        document.getElementById('detail-title').textContent = alert.title;
        document.getElementById('detail-location').querySelector('span').textContent = alert.location;
        document.getElementById('detail-temp').textContent = `${alert.temp}°C`;
        document.getElementById('detail-status').textContent = alert.type;
        document.getElementById('detail-wind').textContent = `${alert.wind_speed} km/h`;
        document.getElementById('detail-humidity').textContent = `${alert.humidity}%`;
        
        // Operational status styling
        const statusBadge = document.getElementById('detail-operasional');
        statusBadge.textContent = alert.status;
        if (alert.severity === 'critical') {
            statusBadge.className = 'text-[10px] font-bold text-red-500';
        } else if (alert.severity === 'warning') {
            statusBadge.className = 'text-[10px] font-bold text-amber-500';
        } else {
            statusBadge.className = 'text-[10px] font-bold text-sky-400';
        }

        document.getElementById('detail-description').textContent = alert.description;

        // Render 3-day forecast
        const forecastContainer = document.getElementById('detail-forecast');
        forecastContainer.innerHTML = '';

        alert.forecast.forEach(f => {
            const iconName = getConditionIcon(f.condition);
            const row = document.createElement('div');
            row.className = 'flex items-center justify-between bg-zinc-950/70 border border-zinc-800 p-2.5 rounded-lg';
            row.innerHTML = `
                <div class="flex items-center gap-2">
                    <i data-lucide="${iconName}" class="w-4 h-4 text-zinc-400"></i>
                    <span class="text-xs font-semibold text-zinc-300">${f.day}</span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-xs text-zinc-400 font-medium">${f.condition}</span>
                    <span class="text-xs font-extrabold text-zinc-200 w-8 text-right">${f.temp}°C</span>
                </div>
            `;
            forecastContainer.appendChild(row);
        });

        // Update country risk link dynamically
        let countryQuery = '';
        if (alert.location.includes('Tiongkok')) countryQuery = 'CN';
        else if (alert.location.includes('Belanda')) countryQuery = 'NL';
        else if (alert.location.includes('Amerika Serikat')) countryQuery = 'US';
        else if (alert.location.includes('Mesir')) countryQuery = 'EG';
        else if (alert.location.includes('Singapura')) countryQuery = 'SG';
        else if (alert.location.includes('Jerman')) countryQuery = 'DE';

        const countryLink = document.getElementById('detail-country-risk-link');
        if (countryLink) {
            countryLink.href = `{{ route('country-risk.index') }}${countryQuery ? '?country=' + countryQuery : ''}`;
        }

        // Initialize icons
        lucide.createIcons();
    }

    // Filter by Severity
    function filterSeverity(severity) {
        currentFilter = severity;

        // Reset filter styles
        ['all', 'critical', 'warning'].forEach(s => {
            const btn = document.getElementById(`filter-${s}`);
            if (s === severity) {
                btn.classList.add('border-zinc-400', 'bg-zinc-800');
            } else {
                btn.classList.remove('border-zinc-400', 'bg-zinc-800');
            }
        });

        renderMarkers();
    }

    // Search bar filter
    document.getElementById('search-input').addEventListener('input', (e) => {
        currentSearch = e.target.value;
        renderMarkers();
    });

    // Handle pressing Enter to navigate to the first matched location
    document.getElementById('search-input').addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            const query = e.target.value.toLowerCase();
            const matched = weatherAlerts.find(alert => 
                alert.location.toLowerCase().includes(query) || 
                alert.title.toLowerCase().includes(query) ||
                alert.type.toLowerCase().includes(query)
            );
            if (matched) {
                // Focus on map
                map.flyTo([matched.lat, matched.lng], 6);
                
                // Find matching Leaflet marker and trigger popup
                const alertIdxInAll = weatherAlerts.findIndex(a => a.id === matched.id);
                
                // If markers are filtered, markers array matches filtered alerts.
                // To be safe, find the marker by calculating its index in filtered array
                const filtered = weatherAlerts.filter(alert => {
                    const matchesSeverity = currentFilter === 'all' || alert.severity === currentFilter;
                    const matchesSearch = alert.location.toLowerCase().includes(currentSearch.toLowerCase()) || 
                                          alert.title.toLowerCase().includes(currentSearch.toLowerCase()) ||
                                          alert.type.toLowerCase().includes(currentSearch.toLowerCase());
                    return matchesSeverity && matchesSearch;
                });
                
                const filteredIdx = filtered.findIndex(a => a.id === matched.id);
                if (filteredIdx !== -1 && markers[filteredIdx]) {
                    markers[filteredIdx].openPopup();
                }

                selectAlert(matched);
            }
        }
    });

    // Run on document load
    window.addEventListener('DOMContentLoaded', () => {
        initMap();
        
        // Count severity totals
        const criticalCount = weatherAlerts.filter(a => a.severity === 'critical').length;
        const warningCount = weatherAlerts.filter(a => a.severity === 'warning').length;
        
        document.getElementById('critical-count').textContent = criticalCount;
        document.getElementById('warning-count').textContent = warningCount;
        
        // Pre-select first critical alert to show details on page load
        const firstCritical = weatherAlerts.find(a => a.severity === 'critical');
        if (firstCritical) {
            selectAlert(firstCritical);
            // Wait slightly for map to initialize, then pan to the first critical alert
            setTimeout(() => {
                map.flyTo([firstCritical.lat, firstCritical.lng], 4.5);
                // Open popup
                const markerIndex = weatherAlerts.findIndex(a => a.id === firstCritical.id);
                if (markerIndex !== -1 && markers[markerIndex]) {
                    markers[markerIndex].openPopup();
                }
            }, 500);
        }
    });
</script>
@endsection
