@extends('layouts.app')

@section('title', 'Dashboard Risiko Negara')
@section('page_title', 'Analisis Risiko Negara & Geopolitik')

@section('content')
<!-- Custom Map Marker styling -->
<style>
    .country-marker {
        display: flex;
        align-items: center;
        justify-content: center;
        background: #18181b;
        border: 1px solid #3f3f46;
        border-radius: 0.5rem;
        padding: 2px 6px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.5);
        color: #ffffff;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        gap: 4px;
        transition: all 0.2s;
    }
    .country-marker:hover {
        border-color: #f59e0b;
        transform: scale(1.05);
    }
    
    .border-critical {
        border-left: 3px solid #ef4444 !important;
    }
    .border-warning {
        border-left: 3px solid #f59e0b !important;
    }
    .border-info {
        border-left: 3px solid #0ea5e9 !important;
    }

    .badge-critical {
        background-color: rgba(239, 68, 68, 0.15);
        color: #f87171;
    }
    .badge-warning {
        background-color: rgba(245, 158, 11, 0.15);
        color: #fbbf24;
    }
    .badge-info {
        background-color: rgba(14, 165, 233, 0.15);
        color: #38bdf8;
    }

    /* Custom premium dark scrollbars */
    ::-webkit-scrollbar {
        width: 5px;
        height: 5px;
    }
    ::-webkit-scrollbar-track {
        background: #09090b;
    }
    ::-webkit-scrollbar-thumb {
        background: #27272a;
        border-radius: 3px;
    }
    ::-webkit-scrollbar-thumb:hover {
        background: #3f3f46;
    }
</style>

<!-- Full-screen split layout -->
<div class="flex-1 flex flex-col lg:flex-row min-h-0 overflow-hidden relative">
    
    <!-- Left Section: Map (Top) + Table (Bottom) -->
    <div class="flex-1 flex flex-col min-h-0 min-w-0">
        <!-- Map Canvas (3/5 height on desktop) -->
        <div class="h-[45vh] lg:h-[55%] relative border-b border-zinc-800 shrink-0">
            <div id="map" class="absolute inset-0 z-10"></div>
            
            <!-- Map Legend Overlay -->
            <div class="absolute bottom-4 left-4 z-20 bg-zinc-950/80 backdrop-blur-md border border-zinc-800 p-3.5 rounded-xl shadow-2xl pointer-events-auto text-xs max-w-xs">
                <h4 class="font-bold text-zinc-300 mb-2 uppercase tracking-wider">Tingkat Ketegangan</h4>
                <div class="space-y-1.5 text-zinc-400">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-red-500"></span>
                        <span>Konflik Tinggi / Krisis (Skor > 70)</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                        <span>Tegangan Menengah (Skor 40 - 70)</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span>
                        <span>Sangat Stabil (Skor < 40)</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table Container (2/5 height on desktop) -->
        <div class="flex-1 overflow-y-auto bg-zinc-900/40 p-5 flex flex-col min-h-[30vh]">
            <div class="flex justify-between items-center mb-3">
                <h3 class="text-sm font-bold text-zinc-200 uppercase tracking-wider">Tabel Peringkat Risiko Negara</h3>
                <span class="text-xs text-zinc-500" id="table-count">Menampilkan 6 negara</span>
            </div>
            
            <div class="flex-1 overflow-x-auto min-w-full align-middle">
                <table class="min-w-full divide-y divide-zinc-800 border border-zinc-800 rounded-xl overflow-hidden">
                    <thead class="bg-zinc-950/60 text-zinc-400 text-[10px] font-bold uppercase tracking-wider text-left select-none">
                        <tr>
                            <th onclick="toggleSort('name')" class="px-4 py-3 cursor-pointer hover:text-white transition">
                                <div class="flex items-center gap-1">
                                    <span>Negara</span>
                                    <i id="sort-icon-name" data-lucide="chevrons-up-down" class="w-3.5 h-3.5 text-zinc-500"></i>
                                </div>
                            </th>
                            <th onclick="toggleSort('region')" class="px-4 py-3 cursor-pointer hover:text-white transition">
                                <div class="flex items-center gap-1">
                                    <span>Wilayah</span>
                                    <i id="sort-icon-region" data-lucide="chevrons-up-down" class="w-3.5 h-3.5 text-zinc-500"></i>
                                </div>
                            </th>
                            <th onclick="toggleSort('risk_score')" class="px-4 py-3 text-center cursor-pointer hover:text-white transition">
                                <div class="flex justify-center items-center gap-1">
                                    <span>Skor Risiko</span>
                                    <i id="sort-icon-risk_score" data-lucide="chevrons-up-down" class="w-3.5 h-3.5 text-zinc-500"></i>
                                </div>
                            </th>
                            <th class="px-4 py-3">Status Geopolitik</th>
                            <th onclick="toggleSort('gdp_growth')" class="px-4 py-3 text-center cursor-pointer hover:text-white transition">
                                <div class="flex justify-center items-center gap-1">
                                    <span>Pertumbuhan PDB</span>
                                    <i id="sort-icon-gdp_growth" data-lucide="chevrons-up-down" class="w-3.5 h-3.5 text-zinc-500"></i>
                                </div>
                            </th>
                            <th onclick="toggleSort('inflation_rate')" class="px-4 py-3 text-center cursor-pointer hover:text-white transition">
                                <div class="flex justify-center items-center gap-1">
                                    <span>Inflasi</span>
                                    <i id="sort-icon-inflation_rate" data-lucide="chevrons-up-down" class="w-3.5 h-3.5 text-zinc-500"></i>
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800/60 bg-zinc-950/20 text-xs text-zinc-300" id="countries-table-body">
                        <!-- Table rows populated dynamically -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Section: Sidebar Search & Country Profile details -->
    <div class="w-full lg:w-96 bg-zinc-950 border-t lg:border-t-0 lg:border-l border-zinc-800 flex flex-col shrink-0 z-20 h-[55vh] lg:h-auto overflow-hidden">
        
        <!-- Search, Filter & Controls -->
        <div class="p-4 border-b border-zinc-800 bg-zinc-950 flex flex-col gap-3 shrink-0">
            <div class="relative">
                <input type="text" id="search-input" 
                       placeholder="Cari negara atau wilayah..." 
                       class="w-full bg-zinc-900 border border-zinc-800 rounded-xl py-2 px-3 pl-10 text-sm text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-amber-500 transition-colors">
                <i data-lucide="search" class="w-4 h-4 text-zinc-500 absolute left-3 top-3"></i>
            </div>
            
            <div class="flex gap-2">
                <button onclick="filterSeverity('all')" id="filter-all" class="flex-1 py-1 px-2 rounded-lg text-xs font-semibold bg-zinc-800 text-zinc-200 border border-zinc-700 hover:border-zinc-500 transition">
                    Semua
                </button>
                <button onclick="filterSeverity('critical')" id="filter-critical" class="flex-1 py-1 px-2 rounded-lg text-xs font-semibold bg-red-950/20 text-red-400 border border-red-900/30 hover:border-red-800 transition">
                    Kritis
                </button>
                <button onclick="filterSeverity('warning')" id="filter-warning" class="flex-1 py-1 px-2 rounded-lg text-xs font-semibold bg-amber-950/20 text-amber-400 border border-amber-900/30 hover:border-amber-800 transition">
                    Waspada
                </button>
                <button onclick="filterSeverity('info')" id="filter-info" class="flex-1 py-1 px-2 rounded-lg text-xs font-semibold bg-sky-950/20 text-sky-400 border border-sky-900/30 hover:border-sky-800 transition">
                    Stabil
                </button>
            </div>
        </div>

        <!-- Selected Country Profile details panel -->
        <div class="flex-1 overflow-y-auto p-5" id="detail-panel">
            <div class="text-center text-zinc-500 text-xs py-16" id="empty-detail">
                <i data-lucide="globe" class="w-8 h-8 mx-auto mb-2.5 text-zinc-800"></i>
                Pilih salah satu negara dari peta atau tabel di samping untuk menganalisis profil risiko makroekonomi dan rantai pasok global.
            </div>

            <div class="hidden space-y-5" id="active-detail">
                <!-- Country Dropdown Selection -->
                <div>
                    <label for="detail-country-select" class="text-[9px] text-zinc-500 block uppercase font-bold tracking-wider mb-1">Pilih Negara</label>
                    <select id="detail-country-select" onchange="onCountryDropdownChange(this)" class="w-full bg-zinc-900 border border-zinc-800 rounded-xl py-2 px-3 text-xs text-zinc-100 focus:outline-none focus:border-amber-500 cursor-pointer">
                        @foreach($countries as $c)
                            <option value="{{ $c['id'] }}">{{ $c['name'] }} ({{ $c['code'] }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Profile Header -->
                <div class="flex items-start justify-between">
                    <div>
                        <div class="flex items-center gap-2">
                            <span id="detail-flag" class="text-2xl rounded"></span>
                            <h3 id="detail-name" class="text-lg font-extrabold text-zinc-100"></h3>
                        </div>
                        <p id="detail-region" class="text-xs text-zinc-500 mt-0.5 uppercase tracking-wider font-semibold"></p>
                    </div>
                    <div class="text-right">
                        <div class="text-xs text-zinc-400 font-semibold">Skor Risiko</div>
                        <div class="text-2xl font-black" id="detail-score"></div>
                    </div>
                </div>

                <!-- Geopolitical Status alert box -->
                <div class="p-3.5 rounded-xl border" id="detail-severity-box">
                    <div class="flex gap-2">
                        <i data-lucide="alert-octagon" class="w-4 h-4 shrink-0 mt-0.5"></i>
                        <div>
                            <div class="text-[10px] uppercase font-bold tracking-wider opacity-60">Status Geopolitik</div>
                            <div class="text-xs font-bold mt-0.5" id="detail-geo-status"></div>
                        </div>
                    </div>
                </div>

                <!-- Macro Economic Indicators Grid -->
                <div>
                    <h4 class="text-xs font-bold text-zinc-400 mb-2.5 uppercase tracking-wider">Indikator Ekonomi Makro</h4>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-zinc-900 border border-zinc-800 p-3 rounded-xl flex flex-col justify-between">
                            <div>
                                <span class="text-[10px] text-zinc-500 block uppercase font-bold tracking-wider">Pertumbuhan PDB</span>
                                <span id="detail-gdp" class="text-sm font-extrabold text-zinc-200"></span>
                            </div>
                            <div class="h-6 w-full mt-2" id="gdp-sparkline-container"></div>
                        </div>
                        <div class="bg-zinc-900 border border-zinc-800 p-3 rounded-xl flex flex-col justify-between">
                            <div>
                                <span class="text-[10px] text-zinc-500 block uppercase font-bold tracking-wider">Tingkat Inflasi</span>
                                <span id="detail-inflation" class="text-sm font-extrabold text-zinc-200"></span>
                            </div>
                            <div class="h-6 w-full mt-2" id="inflation-sparkline-container"></div>
                        </div>
                        <div class="bg-zinc-900 border border-zinc-800 p-3 rounded-xl col-span-2">
                            <span class="text-[10px] text-zinc-500 block uppercase font-bold tracking-wider">Mata Uang</span>
                            <span id="detail-currency" class="text-xs font-semibold text-zinc-300"></span>
                        </div>
                    </div>
                </div>

                <!-- Supply Chain / Logistics Risk Details -->
                <div>
                    <h4 class="text-xs font-bold text-zinc-400 mb-2 uppercase tracking-wider">Dampak Rantai Pasok</h4>
                    <div class="bg-zinc-900/60 border border-zinc-800 p-4 rounded-xl text-xs text-zinc-300 leading-relaxed shadow-inner">
                        <p class="font-bold text-zinc-400 mb-1.5 flex items-center gap-1.5 text-[11px] uppercase tracking-wider">
                            <i data-lucide="truck" class="w-3.5 h-3.5 text-amber-500"></i> Analisis Hambatan Logistik
                        </p>
                        <p id="detail-logistics" class="text-justify"></p>
                    </div>
                </div>

                <!-- Deep Analysis Button -->
                <div class="pt-2">
                    <button onclick="openDeepAnalysisModal()" class="w-full bg-gradient-to-r from-amber-500 to-rose-600 hover:from-amber-600 hover:to-rose-700 text-white py-2.5 px-4 rounded-xl text-xs font-bold transition flex items-center justify-center gap-2 shadow-lg shadow-rose-950/20 active:scale-95 duration-150 cursor-pointer">
                        <i data-lucide="file-text" class="w-4 h-4"></i>
                        <span>Analisis Mendalam Lengkap</span>
                    </button>
                </div>

            </div>
        </div>

    </div>

</div>

<!-- Deep Analysis Modal -->
<div id="deep-analysis-modal" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center p-4 md:p-6 transition-all duration-300 opacity-0 pointer-events-none">
    <div class="bg-zinc-950 border border-zinc-800 rounded-2xl w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden shadow-2xl transition-all duration-300 transform scale-95" id="modal-container">
        
        <!-- Modal Header -->
        <div class="p-5 border-b border-zinc-800 flex items-center justify-between bg-zinc-950/80">
            <div class="flex items-center gap-3">
                <span id="modal-flag" class="text-3xl rounded"></span>
                <div>
                    <h2 class="text-base font-extrabold text-zinc-100">
                        Profil Risiko Rantai Pasok - <span id="modal-country-name"></span>
                    </h2>
                    <p class="text-[10px] text-zinc-500 font-semibold uppercase tracking-widest mt-0.5">Laporan Mitigasi Geopolitik & Makroekonomi</p>
                </div>
            </div>
            <button onclick="closeDeepAnalysisModal()" class="text-zinc-400 hover:text-white bg-zinc-900 border border-zinc-800 w-8 h-8 rounded-lg flex items-center justify-center transition cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <!-- Modal Body (Scrollable) -->
        <div class="flex-1 overflow-y-auto p-6 space-y-6">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Left Column -->
                <div class="space-y-4">
                    <h3 class="text-xs font-bold text-amber-500 uppercase tracking-widest border-b border-zinc-800 pb-2 flex items-center gap-1.5">
                        <i data-lucide="info" class="w-4 h-4"></i> 1. Profil Stabilitas & Keuangan
                    </h3>
                    
                    <div class="bg-zinc-900/40 border border-zinc-800/80 p-4 rounded-xl space-y-3.5">
                        <div class="flex justify-between items-center border-b border-zinc-800/50 pb-2">
                            <span class="text-xs text-zinc-400">Peringkat Kredit (S&P/Fitch)</span>
                            <span id="modal-credit" class="text-xs font-extrabold text-zinc-200"></span>
                        </div>
                        <div class="flex justify-between items-center border-b border-zinc-800/50 pb-2">
                            <span class="text-xs text-zinc-400">Indeks Stabilitas Geopolitik</span>
                            <span id="modal-stability" class="text-xs font-extrabold text-zinc-200"></span>
                        </div>
                        <div class="flex justify-between items-center border-b border-zinc-800/50 pb-2">
                            <span class="text-xs text-zinc-400">Volatilitas Mata Uang</span>
                            <span id="modal-volatility" class="text-xs font-extrabold text-zinc-200"></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-zinc-400">Laju Inflasi Tahunan</span>
                            <span id="modal-inflation" class="text-xs font-extrabold text-zinc-200"></span>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-4">
                    <h3 class="text-xs font-bold text-rose-500 uppercase tracking-widest border-b border-zinc-800 pb-2 flex items-center gap-1.5">
                        <i data-lucide="anchor" class="w-4 h-4"></i> 2. Asesmen Logistik & Pelabuhan
                    </h3>
                    
                    <div class="bg-zinc-900/40 border border-zinc-800/80 p-4 rounded-xl space-y-4">
                        <div>
                            <span class="text-[10px] text-zinc-500 block uppercase font-bold tracking-wider">Pelabuhan Strategis Utama</span>
                            <div class="flex flex-wrap gap-1.5 mt-1.5" id="modal-ports-container"></div>
                        </div>

                        <div class="border-t border-zinc-800/60 pt-3">
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-zinc-400 font-semibold">Rata-rata Waktu Tunggu Kapal</span>
                                <span id="modal-waiting-time" class="text-xs font-extrabold text-amber-500"></span>
                            </div>
                        </div>

                        <div class="border-t border-zinc-800/60 pt-3">
                            <span class="text-[10px] text-zinc-500 block uppercase font-bold tracking-wider mb-1">Ketentuan Tarif & Bea</span>
                            <p id="modal-tariff-info" class="text-xs text-zinc-300 font-medium"></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Full Width Mitigation Recommendation -->
            <div class="bg-gradient-to-tr from-zinc-950 to-zinc-900 border border-zinc-800 p-5 rounded-2xl space-y-2.5">
                <h3 class="text-xs font-bold text-emerald-500 uppercase tracking-widest flex items-center gap-1.5">
                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                    Rekomendasi Rencana Mitigasi Rantai Pasok
                </h3>
                <p id="modal-mitigation" class="text-xs text-zinc-300 leading-relaxed text-justify"></p>
            </div>

        </div>
        
        <!-- Modal Footer -->
        <div class="p-4 border-t border-zinc-800 bg-zinc-950 flex justify-end shrink-0">
            <button onclick="closeDeepAnalysisModal()" class="bg-zinc-900 hover:bg-zinc-800 text-zinc-200 border border-zinc-800 py-2 px-5 rounded-xl text-xs font-semibold transition cursor-pointer">
                Tutup Dokumen
            </button>
        </div>

    </div>
</div>

@endsection

@section('scripts')
<script>
    // Raw PHP object injected into JS
    const countriesData = @json($countries);
    
    let map;
    let markers = [];
    let currentFilter = 'all';
    let currentSearch = '';
    let selectedCountryObject = null; // Store currently selected country object
    let currentSortColumn = 'risk_score'; // default sort column
    let currentSortDirection = 'desc'; // default sort direction
    
    // Emoji flag helper based on country code
    function getFlagEmoji(countryCode) {
        const codePoints = countryCode
            .toUpperCase()
            .split('')
            .map(char =>  127397 + char.charCodeAt(0));
        return String.fromCodePoint(...codePoints);
    }

    // Initialize Leaflet Map
    function initMap() {
        // Global focus
        map = L.map('map', {
            zoomControl: false,
            attributionControl: true
        }).setView([20, 15], 2.2);

        // Dark Premium Map Tiles
        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
            maxZoom: 20
        }).addTo(map);

        L.control.zoom({
            position: 'topright'
        }).addTo(map);

        // Add shaded circular overlay rings for geopolitical tension zones (Mesir - Middle East, Tiongkok - East Asia)
        // Red overlay for Middle East/Red Sea zone
        L.circle([27.0, 34.0], {
            color: '#ef4444',
            fillColor: '#ef4444',
            fillOpacity: 0.08,
            weight: 1,
            dashArray: '3, 6',
            radius: 1200000
        }).addTo(map);

        // Orange overlay for East Asia / Taiwan strait zone
        L.circle([24.0, 121.0], {
            color: '#f59e0b',
            fillColor: '#f59e0b',
            fillOpacity: 0.06,
            weight: 1,
            dashArray: '3, 6',
            radius: 1000000
        }).addTo(map);

        renderMapAndTable();
    }

    // Render Markers & Table Rows
    function renderMapAndTable() {
        // Clear map markers
        markers.forEach(m => map.removeLayer(m));
        markers = [];

        // Filter countries
        const filtered = countriesData.filter(c => {
            const matchesSeverity = currentFilter === 'all' || c.severity === currentFilter;
            const matchesSearch = c.name.toLowerCase().includes(currentSearch.toLowerCase()) || 
                                  c.region.toLowerCase().includes(currentSearch.toLowerCase()) ||
                                  c.geopolitical_status.toLowerCase().includes(currentSearch.toLowerCase());
            return matchesSeverity && matchesSearch;
        });

        // Sort countries
        filtered.sort((a, b) => {
            let valA = a[currentSortColumn];
            let valB = b[currentSortColumn];

            // Parse percentages for GDP and inflation sorting
            if (currentSortColumn === 'gdp_growth' || currentSortColumn === 'inflation_rate') {
                valA = parseFloat(valA.replace('%', ''));
                valB = parseFloat(valB.replace('%', ''));
            }

            if (typeof valA === 'string') {
                return currentSortDirection === 'asc' 
                    ? valA.localeCompare(valB) 
                    : valB.localeCompare(valA);
            } else {
                return currentSortDirection === 'asc' 
                    ? valA - valB 
                    : valB - valA;
            }
        });

        // Update count text
        document.getElementById('table-count').textContent = `Menampilkan ${filtered.length} negara`;

        // Render markers
        filtered.forEach(c => {
            const flag = getFlagEmoji(c.code);
            const severityColor = c.severity === 'critical' ? 'text-red-500' : (c.severity === 'warning' ? 'text-amber-500' : 'text-sky-400');
            
            // Custom HTML Label Marker
            const customIcon = L.divIcon({
                html: `
                    <div class="country-marker">
                        <span>${flag}</span>
                        <span>${c.code}</span>
                        <span class="${severityColor}">${c.risk_score}</span>
                    </div>
                `,
                className: '',
                iconSize: [60, 26],
                iconAnchor: [30, 13]
            });

            const marker = L.marker([c.lat, c.lng], { icon: customIcon }).addTo(map);
            
            const popupContent = `
                <div class="p-1">
                    <div class="flex items-center gap-1.5 mb-1">
                        <span class="w-2.5 h-2.5 rounded-full ${c.severity === 'critical' ? 'bg-red-500' : (c.severity === 'warning' ? 'bg-amber-500' : 'bg-sky-500')} animate-pulse"></span>
                        <span class="text-[10px] font-bold text-zinc-400 uppercase">${c.region}</span>
                    </div>
                    <h3 class="text-xs font-bold text-white">${flag} ${c.name}</h3>
                    <p class="text-[9px] text-zinc-400 mt-1">${c.geopolitical_status}</p>
                    <div class="flex items-center justify-between border-t border-zinc-800 pt-2 mt-2">
                        <span class="text-[9px] text-zinc-400 font-semibold">Skor: ${c.risk_score}/100</span>
                        <span class="text-[9px] font-bold text-zinc-200">PDB: ${c.gdp_growth}</span>
                    </div>
                </div>
            `;

            marker.bindPopup(popupContent, { closeButton: false, offset: [0, -5] });
            
            marker.on('click', () => {
                selectCountry(c);
            });

            markers.push(marker);
        });

        // Render Table Rows
        const tbody = document.getElementById('countries-table-body');
        tbody.innerHTML = '';

        if (filtered.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-zinc-500">
                        Tidak ada data negara ditemukan.
                    </td>
                </tr>
            `;
            return;
        }

        filtered.forEach(c => {
            const flag = getFlagEmoji(c.code);
            const tr = document.createElement('tr');
            tr.id = `row-${c.id}`;
            tr.className = `hover:bg-zinc-800/40 cursor-pointer transition-colors border-l-3 border-transparent ${c.id === 1 ? 'border-transparent' : ''}`;
            
            // Add custom border indicator based on severity
            if (c.severity === 'critical') {
                tr.classList.add('border-critical');
            } else if (c.severity === 'warning') {
                tr.classList.add('border-warning');
            } else {
                tr.classList.add('border-info');
            }

            const badgeColor = c.severity === 'critical' ? 'badge-critical' : (c.severity === 'warning' ? 'badge-warning' : 'badge-info');

            tr.innerHTML = `
                <td class="px-4 py-3 font-semibold text-white flex items-center gap-2">${flag} ${c.name}</td>
                <td class="px-4 py-3 text-zinc-400">${c.region}</td>
                <td class="px-4 py-3 text-center">
                    <span class="px-2 py-0.5 rounded text-[10px] font-extrabold ${badgeColor}">${c.risk_score}</span>
                </td>
                <td class="px-4 py-3 text-zinc-300 font-medium truncate max-w-[200px]">${c.geopolitical_status}</td>
                <td class="px-4 py-3 text-center font-bold ${c.gdp_growth.startsWith('-') ? 'text-red-400' : 'text-emerald-400'}">${c.gdp_growth}</td>
                <td class="px-4 py-3 text-center text-zinc-300">${c.inflation_rate}</td>
            `;

            tr.addEventListener('click', () => {
                // Focus camera on map
                map.flyTo([c.lat, c.lng], 4.5);
                
                // Open popup
                const idx = filtered.findIndex(item => item.id === c.id);
                if (idx !== -1 && markers[idx]) {
                    markers[idx].openPopup();
                }

                selectCountry(c);
            });

            tbody.appendChild(tr);
        });
    }

    // Select country and populate details sidebar
    function selectCountry(country) {
        // Highlight active row in table
        document.querySelectorAll('[id^="row-"]').forEach(r => {
            r.classList.remove('bg-zinc-800/80');
        });
        const activeRow = document.getElementById(`row-${country.id}`);
        if (activeRow) {
            activeRow.classList.add('bg-zinc-800/80');
        }

        // Show panel details
        document.getElementById('empty-detail').classList.add('hidden');
        document.getElementById('active-detail').classList.remove('hidden');

        // Flag and name
        document.getElementById('detail-flag').textContent = getFlagEmoji(country.code);
        document.getElementById('detail-name').textContent = country.name;
        document.getElementById('detail-region').textContent = country.region;
        
        // Score
        const scoreContainer = document.getElementById('detail-score');
        scoreContainer.textContent = country.risk_score;
        if (country.severity === 'critical') {
            scoreContainer.className = 'text-2xl font-black text-red-500';
        } else if (country.severity === 'warning') {
            scoreContainer.className = 'text-2xl font-black text-amber-500';
        } else {
            scoreContainer.className = 'text-2xl font-black text-sky-400';
        }

        // Geopolitical severity box
        const geoBox = document.getElementById('detail-severity-box');
        const geoStatusText = document.getElementById('detail-geo-status');
        geoStatusText.textContent = country.geopolitical_status;
        
        if (country.severity === 'critical') {
            geoBox.className = 'p-3.5 rounded-xl border border-red-500/20 bg-red-950/15 text-red-400';
        } else if (country.severity === 'warning') {
            geoBox.className = 'p-3.5 rounded-xl border border-amber-500/20 bg-amber-950/15 text-amber-400';
        } else {
            geoBox.className = 'p-3.5 rounded-xl border border-sky-500/20 bg-sky-950/15 text-sky-400';
        }

        // Indicators
        document.getElementById('detail-gdp').textContent = country.gdp_growth;
        document.getElementById('detail-gdp').className = `text-sm font-extrabold ${country.gdp_growth.startsWith('-') ? 'text-red-400' : 'text-emerald-400'}`;
        document.getElementById('detail-inflation').textContent = country.inflation_rate;
        document.getElementById('detail-currency').textContent = country.currency;
        document.getElementById('detail-logistics').textContent = country.logistics_risk;

        // Save selected country globally
        selectedCountryObject = country;

        // Update select dropdown value
        const dropdown = document.getElementById('detail-country-select');
        if (dropdown) {
            dropdown.value = country.id;
        }

        // Render Sparkline Charts
        const gdpColor = country.gdp_growth.startsWith('-') ? '#f87171' : '#34d399';
        const inflationColor = '#fbbf24'; // amber

        document.getElementById('gdp-sparkline-container').innerHTML = generateSparkline(
            country.gdp_history, 
            120, 
            24, 
            gdpColor, 
            `gdp-sparkline-grad-${country.id}`
        );
        document.getElementById('inflation-sparkline-container').innerHTML = generateSparkline(
            country.inflation_history, 
            120, 
            24, 
            inflationColor, 
            `inflation-sparkline-grad-${country.id}`
        );

        // Initialize icons
        lucide.createIcons();
    }

    function openDeepAnalysisModal() {
        if (!selectedCountryObject) return;

        // Populate modal fields
        document.getElementById('modal-flag').textContent = getFlagEmoji(selectedCountryObject.code);
        document.getElementById('modal-country-name').textContent = selectedCountryObject.name;
        document.getElementById('modal-credit').textContent = selectedCountryObject.credit_rating;
        document.getElementById('modal-stability').textContent = selectedCountryObject.stability_index;
        document.getElementById('modal-volatility').textContent = selectedCountryObject.currency_volatility;
        document.getElementById('modal-inflation').textContent = selectedCountryObject.inflation_rate;
        document.getElementById('modal-geo-desc').textContent = selectedCountryObject.geopolitical_status;
        document.getElementById('modal-waiting-time').textContent = selectedCountryObject.waiting_time;
        document.getElementById('modal-tariff-info').textContent = selectedCountryObject.tariff_info;
        document.getElementById('modal-mitigation').textContent = selectedCountryObject.mitigation_strategy;

        // Populate ports list
        const portsContainer = document.getElementById('modal-ports-container');
        portsContainer.innerHTML = '';
        selectedCountryObject.ports_list.forEach(port => {
            const span = document.createElement('span');
            span.className = 'px-2 py-0.5 rounded bg-zinc-800 text-zinc-300 border border-zinc-700 text-[10px] font-semibold';
            span.textContent = port;
            portsContainer.appendChild(span);
        });

        // Show Modal with transition
        const modal = document.getElementById('deep-analysis-modal');
        const container = document.getElementById('modal-container');
        
        modal.classList.remove('pointer-events-none', 'opacity-0');
        modal.classList.add('opacity-100');
        
        container.classList.remove('scale-95');
        container.classList.add('scale-100');

        lucide.createIcons();
    }

    function closeDeepAnalysisModal() {
        const modal = document.getElementById('deep-analysis-modal');
        const container = document.getElementById('modal-container');

        modal.classList.remove('opacity-100');
        modal.classList.add('opacity-0', 'pointer-events-none');

        container.classList.remove('scale-100');
        container.classList.add('scale-95');
    }

    // Handle country select dropdown change
    function onCountryDropdownChange(select) {
        const countryId = parseInt(select.value);
        const country = countriesData.find(c => c.id === countryId);
        if (country) {
            // Focus camera on map
            map.flyTo([country.lat, country.lng], 4.5);
            
            // Find marker index in the currently filtered list
            const filtered = countriesData.filter(c => {
                const matchesSeverity = currentFilter === 'all' || c.severity === currentFilter;
                const matchesSearch = c.name.toLowerCase().includes(currentSearch.toLowerCase()) || 
                                      c.region.toLowerCase().includes(currentSearch.toLowerCase()) ||
                                      c.geopolitical_status.toLowerCase().includes(currentSearch.toLowerCase());
                return matchesSeverity && matchesSearch;
            });
            
            const idx = filtered.findIndex(item => item.id === country.id);
            if (idx !== -1 && markers[idx]) {
                markers[idx].openPopup();
            }

            selectCountry(country);
        }
    }

    // Generate mini glowing SVG line sparkline charts
    function generateSparkline(data, width, height, strokeColor, fillGradientId) {
        if (!data || data.length === 0) return '';
        
        const min = Math.min(...data);
        const max = Math.max(...data);
        const range = max - min === 0 ? 1 : max - min;
        
        const points = data.map((val, index) => {
            const x = (index / (data.length - 1)) * width;
            const y = height - ((val - min) / range) * (height - 6) - 3; // buffer top/bottom
            return { x, y };
        });

        const pathData = points.map((p, i) => `${i === 0 ? 'M' : 'L'} ${p.x} ${p.y}`).join(' ');
        const fillPathData = `${pathData} L ${width} ${height} L 0 ${height} Z`;

        return `
            <svg width="100%" height="100%" viewBox="0 0 ${width} ${height}" preserveAspectRatio="none" class="overflow-visible">
                <defs>
                    <linearGradient id="${fillGradientId}" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="${strokeColor}" stop-opacity="0.25"/>
                        <stop offset="100%" stop-color="${strokeColor}" stop-opacity="0"/>
                    </linearGradient>
                </defs>
                <path d="${fillPathData}" fill="url(#${fillGradientId})" />
                <path d="${pathData}" fill="none" stroke="${strokeColor}" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        `;
    }

    // Toggle sorting column and direction
    function toggleSort(column) {
        if (currentSortColumn === column) {
            currentSortDirection = currentSortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            currentSortColumn = column;
            currentSortDirection = 'asc';
        }
        updateSortIcons();
        renderMapAndTable();
    }

    // Update Lucide sorting icons state
    function updateSortIcons() {
        const columns = ['name', 'region', 'risk_score', 'gdp_growth', 'inflation_rate'];
        columns.forEach(col => {
            const icon = document.getElementById(`sort-icon-${col}`);
            if (!icon) return;

            if (currentSortColumn === col) {
                if (currentSortDirection === 'asc') {
                    icon.setAttribute('data-lucide', 'chevron-up');
                    icon.classList.remove('text-zinc-500');
                    icon.classList.add('text-amber-500');
                } else {
                    icon.setAttribute('data-lucide', 'chevron-down');
                    icon.classList.remove('text-zinc-500');
                    icon.classList.add('text-amber-500');
                }
            } else {
                icon.setAttribute('data-lucide', 'chevrons-up-down');
                icon.classList.remove('text-amber-500');
                icon.classList.add('text-zinc-500');
            }
        });
        lucide.createIcons();
    }

    // Filter by risk levels
    function filterSeverity(severity) {
        currentFilter = severity;

        // Toggle button states
        ['all', 'critical', 'warning', 'info'].forEach(s => {
            const btn = document.getElementById(`filter-${s}`);
            if (s === severity) {
                btn.classList.add('border-zinc-400', 'bg-zinc-800');
            } else {
                btn.classList.remove('border-zinc-400', 'bg-zinc-800');
            }
        });

        renderMapAndTable();
    }

    // Live search input
    document.getElementById('search-input').addEventListener('input', (e) => {
        currentSearch = e.target.value;
        renderMapAndTable();
    });

    window.addEventListener('DOMContentLoaded', () => {
        initMap();
        updateSortIcons();

        // Pre-select country based on URL query parameter if present, otherwise default to highest risk (Egypt)
        const urlParams = new URLSearchParams(window.location.search);
        const countryParam = urlParams.get('country');
        
        let selectedCountry = countriesData.find(c => c.severity === 'critical'); // default (Egypt)
        if (countryParam) {
            const found = countriesData.find(c => c.code.toLowerCase() === countryParam.toLowerCase());
            if (found) {
                selectedCountry = found;
            }
        }

        if (selectedCountry) {
            selectCountry(selectedCountry);
            setTimeout(() => {
                map.flyTo([selectedCountry.lat, selectedCountry.lng], 4.5);
                
                // Find index of the selected country in the currently filtered/sorted array to open its marker popup
                const filtered = countriesData.filter(c => {
                    const matchesSeverity = currentFilter === 'all' || c.severity === currentFilter;
                    const matchesSearch = c.name.toLowerCase().includes(currentSearch.toLowerCase()) || 
                                          c.region.toLowerCase().includes(currentSearch.toLowerCase()) ||
                                          c.geopolitical_status.toLowerCase().includes(currentSearch.toLowerCase());
                    return matchesSeverity && matchesSearch;
                });
                
                filtered.sort((a, b) => {
                    let valA = a[currentSortColumn];
                    let valB = b[currentSortColumn];

                    if (currentSortColumn === 'gdp_growth' || currentSortColumn === 'inflation_rate') {
                        valA = parseFloat(valA.replace('%', ''));
                        valB = parseFloat(valB.replace('%', ''));
                    }

                    if (typeof valA === 'string') {
                        return currentSortDirection === 'asc' ? valA.localeCompare(valB) : valB.localeCompare(valA);
                    } else {
                        return currentSortDirection === 'asc' ? valA - valB : valB - valA;
                    }
                });

                const idx = filtered.findIndex(item => item.id === selectedCountry.id);
                if (idx !== -1 && markers[idx]) {
                    markers[idx].openPopup();
                }
            }, 600);
        }
    });
</script>
@endsection
