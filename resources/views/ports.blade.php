@extends('layouts.app')

@section('title', 'Pemantauan Pelabuhan')
@section('page_title', 'Pemantauan Pelabuhan & Lokasi Hub Logistik Global')

@section('content')
<style>
    .port-item {
        background: #09090b;
        border: 1px solid #27272a;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
    }
    .port-item:hover {
        border-color: #3f3f46;
        transform: translateY(-1px);
    }
    .port-item.active-port {
        border-color: #f59e0b;
        background: rgba(245, 158, 11, 0.03);
        box-shadow: 0 0 15px rgba(245, 158, 11, 0.05);
    }

    /* Custom Leaflet Pulsing Circle CSS */
    .pulse-marker-info {
        background: #10b981;
        border-radius: 50%;
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.8);
        animation: pulse-emerald 2s infinite;
    }
    .pulse-marker-warning {
        background: #f59e0b;
        border-radius: 50%;
        box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.8);
        animation: pulse-amber 2s infinite;
    }
    .pulse-marker-critical {
        background: #ef4444;
        border-radius: 50%;
        box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.8);
        animation: pulse-red 2s infinite;
    }

    @keyframes pulse-emerald {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.5); }
        70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }
    @keyframes pulse-amber {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.5); }
        70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(245, 158, 11, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
    }
    @keyframes pulse-red {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.5); }
        70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(239, 68, 68, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
    }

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

<div class="flex-1 flex flex-col lg:flex-row min-h-0 overflow-hidden relative">
    
    <!-- Left Section: Search list & Stats summary -->
    <div class="w-full lg:w-96 bg-zinc-950 border-r border-zinc-800 flex flex-col shrink-0 z-20 h-auto overflow-hidden">
        
        <!-- Stats widget -->
        <div class="p-5 border-b border-zinc-800 space-y-3.5 shrink-0">
            <h3 class="text-xs font-bold text-zinc-200 uppercase tracking-wider flex items-center gap-1.5">
                <i data-lucide="anchor" class="w-4 h-4 text-amber-500"></i>
                Status Pelabuhan Logistik
            </h3>
            
            <!-- Grid summary -->
            <div class="grid grid-cols-3 gap-2">
                <div class="bg-zinc-900/40 border border-zinc-800 p-2.5 rounded-xl text-center">
                    <span class="text-[9px] text-zinc-500 uppercase font-bold tracking-wider block">Kritis</span>
                    <span class="text-base font-extrabold text-red-500 block mt-0.5">1</span>
                </div>
                <div class="bg-zinc-900/40 border border-zinc-800 p-2.5 rounded-xl text-center">
                    <span class="text-[9px] text-zinc-500 uppercase font-bold tracking-wider block">Padat</span>
                    <span class="text-base font-extrabold text-amber-500 block mt-0.5">3</span>
                </div>
                <div class="bg-zinc-900/40 border border-zinc-800 p-2.5 rounded-xl text-center">
                    <span class="text-[9px] text-zinc-500 uppercase font-bold tracking-wider block">Aman</span>
                    <span class="text-base font-extrabold text-emerald-500 block mt-0.5">2</span>
                </div>
            </div>

            <!-- Search input -->
            <div class="relative mt-2">
                <input type="text" id="port-search" oninput="filterPorts()" placeholder="Cari pelabuhan, kode, negara..." 
                       class="w-full bg-zinc-900 border border-zinc-800 rounded-xl py-2 pl-9 pr-4 text-xs text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-amber-500 transition-colors">
                <i data-lucide="search" class="w-3.5 h-3.5 text-zinc-500 absolute left-3 top-2.5"></i>
            </div>
        </div>

        <!-- Scrollable Ports List -->
        <div class="flex-1 overflow-y-auto p-4 space-y-3" id="ports-list-container">
            @foreach($ports as $p)
            <div onclick="selectPort('{{ $p['code'] }}')" 
                 id="port-item-{{ $p['code'] }}" 
                 class="port-item p-4 rounded-xl space-y-3">
                
                <div class="flex items-start justify-between">
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="text-base" id="flag-{{ $p['code'] }}"></span>
                            <span class="text-xs font-bold text-zinc-200 block truncate max-w-[150px]">{{ $p['name'] }}</span>
                        </div>
                        <span class="text-[10px] text-zinc-500 block font-mono mt-0.5">{{ $p['code'] }} • {{ $p['country_name'] }}</span>
                    </div>
                    
                    @php
                        $badgeClass = 'bg-emerald-950/20 text-emerald-400 border-emerald-900/30';
                        if ($p['severity'] === 'warning') {
                            $badgeClass = 'bg-amber-950/20 text-amber-400 border-amber-900/30';
                        } elseif ($p['severity'] === 'critical') {
                            $badgeClass = 'bg-red-950/20 text-red-400 border-red-900/30';
                        }
                    @endphp
                    <span class="px-2 py-0.5 rounded text-[9px] font-extrabold border {{ $badgeClass }}">
                        {{ $p['status'] }}
                    </span>
                </div>

                <div class="flex justify-between items-center text-[10px] text-zinc-400 pt-1 border-t border-zinc-900">
                    <span class="flex items-center gap-1"><i data-lucide="clock" class="w-3 h-3 text-zinc-500"></i> Antrean: <strong>{{ $p['waiting_time'] }} Hari</strong></span>
                    <span class="flex items-center gap-1"><i data-lucide="ship" class="w-3 h-3 text-zinc-500"></i> Kapal: <strong>{{ $p['waiting_ships'] }}</strong></span>
                </div>

            </div>
            @endforeach
        </div>

    </div>

    <!-- Right Section: Map (Top/Center) + Active Detail Panel (Bottom) -->
    <div class="flex-1 flex flex-col min-h-0 min-w-0">
        
        <!-- Leaflet Map Container -->
        <div class="flex-1 relative bg-zinc-950" id="ports-map" style="min-height: 250px;">
            <!-- Floating Map Legend -->
            <div class="absolute bottom-4 left-4 bg-zinc-950/90 border border-zinc-800 p-3 rounded-xl z-[500] pointer-events-none backdrop-blur-sm">
                <span class="text-[9px] font-bold text-zinc-500 uppercase tracking-wider block mb-2 font-sans">Legenda Kemacetan</span>
                <div class="space-y-1.5 font-sans">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.5)]"></span>
                        <span class="text-[10px] font-medium text-zinc-300">Aman (&lt; 2 Hari Antrean)</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-amber-500 shadow-[0_0_8px_rgba(245,158,11,0.5)]"></span>
                        <span class="text-[10px] font-medium text-zinc-300">Padat (2 - 4 Hari Antrean)</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-red-500 shadow-[0_0_8px_rgba(239,68,68,0.5)]"></span>
                        <span class="text-[10px] font-medium text-zinc-300">Kritis (&gt; 4 Hari Antrean)</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Selected Port Details panel -->
        <div class="bg-zinc-950 border-t border-zinc-800 p-5 space-y-5 shrink-0 z-10">
            <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-3">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xl" id="detail-flag"></span>
                        <h3 class="text-base font-black text-zinc-100" id="detail-name">Pilih Pelabuhan</h3>
                        <span class="text-xs text-zinc-400 font-mono" id="detail-code"></span>
                        <button onclick="openInfraModal()" id="infra-btn" class="hidden flex items-center gap-1 text-[9px] bg-zinc-900 border border-zinc-800 text-zinc-400 hover:text-zinc-200 hover:bg-zinc-800/80 px-2 py-0.5 rounded transition font-bold"><i data-lucide="info" class="w-3 h-3"></i> Detail Infra</button>
                    </div>
                    <p class="text-xs text-zinc-500 mt-0.5" id="detail-meta"></p>
                </div>
                
                <!-- Quick link to country risk -->
                <div id="detail-action-container" class="hidden">
                    <a href="#" id="detail-action-link" class="flex items-center gap-1 text-xs text-amber-500 hover:text-amber-400 font-bold transition">
                        Lihat Analisis Risiko Geopolitik <i data-lucide="chevron-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>

            <!-- Details grid & Sparkline -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4" id="detail-data-container">
                
                <!-- Metrics -->
                <div class="grid grid-cols-3 gap-3 md:col-span-2">
                    <div class="bg-zinc-900/40 border border-zinc-800 p-4 rounded-xl">
                        <span class="text-[9px] text-zinc-500 uppercase font-bold tracking-wider block">Waktu Tunggu Rata-rata</span>
                        <span class="text-xl font-extrabold text-zinc-200 block mt-1" id="val-waiting-time">-</span>
                        <span class="text-[10px] text-zinc-500 block mt-0.5">Waktu sandar dermaga</span>
                    </div>
                    <div class="bg-zinc-900/40 border border-zinc-800 p-4 rounded-xl">
                        <span class="text-[9px] text-zinc-500 uppercase font-bold tracking-wider block">Kapal Dalam Antrean</span>
                        <span class="text-xl font-extrabold text-zinc-200 block mt-1" id="val-waiting-ships">-</span>
                        <span class="text-[10px] text-zinc-500 block mt-0.5">Kapal berlabuh menunggu</span>
                    </div>
                    <div class="bg-zinc-900/40 border border-zinc-800 p-4 rounded-xl">
                        <span class="text-[9px] text-zinc-500 uppercase font-bold tracking-wider block">Kapasitas Operasional</span>
                        <span class="text-xl font-extrabold text-zinc-200 block mt-1" id="val-operating-capacity">-</span>
                        <span class="text-[10px] text-zinc-500 block mt-0.5">Utilisasi container yard</span>
                    </div>
                </div>

                <!-- Sparkline & Shipping Lines -->
                <div class="bg-zinc-900/40 border border-zinc-800 p-4 rounded-xl flex flex-col justify-between h-auto">
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-[9px] text-zinc-500 uppercase font-bold tracking-wider">Tren Dwelling Time (7 Hari)</span>
                            <span class="text-[10px] text-zinc-400 font-bold" id="val-trend-latest">-</span>
                        </div>
                        <div class="h-10 w-full mb-3" id="detail-sparkline">
                            <!-- SVG Sparkline inserted here -->
                        </div>
                    </div>
                    <div>
                        <span class="text-[9px] text-zinc-500 uppercase font-bold tracking-wider block mb-1.5">Aliansi Pelayaran Aktif</span>
                        <div class="flex flex-wrap gap-1.5" id="val-shipping-lines">
                            <!-- Shipping lines badges -->
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>

</div>

<!-- Infrastructure Modal -->
<div id="infra-modal" class="fixed inset-0 bg-black/80 flex items-center justify-center hidden z-[1000] p-4 backdrop-blur-sm">
    <div class="bg-zinc-950 border border-zinc-800 w-full max-w-md rounded-2xl p-6 space-y-5 relative">
        <button onclick="closeInfraModal()" class="absolute right-4 top-4 text-zinc-500 hover:text-zinc-300">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>

        <div class="space-y-1">
            <div class="flex items-center gap-2">
                <span class="text-2xl" id="modal-flag"></span>
                <h3 class="text-base font-black text-zinc-100" id="modal-title">Shanghai Port</h3>
            </div>
            <p class="text-[10px] text-zinc-500 font-mono" id="modal-subtitle">CNSHA • Hub Logistik Utama</p>
        </div>

        <!-- Profil Umum / Administrasi Pelabuhan -->
        <div class="bg-zinc-900/30 border border-zinc-800 p-3.5 rounded-xl space-y-2 text-[10px] text-zinc-400 font-sans">
            <div>
                <span class="text-zinc-500 block uppercase font-bold tracking-wider text-[8px]">Otoritas / Pengelola</span>
                <strong class="text-zinc-300" id="modal-operator">-</strong>
            </div>
            <div class="grid grid-cols-2 gap-2 pt-1.5 border-t border-zinc-900">
                <div>
                    <span class="text-zinc-500 block uppercase font-bold tracking-wider text-[8px]">Volume Kargo Tahunan</span>
                    <strong class="text-zinc-300" id="modal-volume">-</strong>
                </div>
                <div>
                    <span class="text-zinc-500 block uppercase font-bold tracking-wider text-[8px]">Komoditas Utama</span>
                    <strong class="text-zinc-300" id="modal-commodity">-</strong>
                </div>
            </div>
        </div>

        <!-- Infrastructure Metrics Grid -->
        <div class="grid grid-cols-2 gap-3">
            <div class="bg-zinc-900/50 border border-zinc-800/80 p-3 rounded-xl">
                <span class="text-[8px] text-zinc-500 uppercase font-bold tracking-wider block font-sans">Jumlah Dermaga</span>
                <span class="text-sm font-extrabold text-zinc-200 block mt-1 font-mono" id="modal-berths">-</span>
            </div>
            <div class="bg-zinc-900/50 border border-zinc-800/80 p-3 rounded-xl">
                <span class="text-[8px] text-zinc-500 uppercase font-bold tracking-wider block font-sans">Kedalaman Draft Maks</span>
                <span class="text-sm font-extrabold text-zinc-200 block mt-1 font-mono" id="modal-draft">-</span>
            </div>
            <div class="bg-zinc-900/50 border border-zinc-800/80 p-3 rounded-xl">
                <span class="text-[8px] text-zinc-500 uppercase font-bold tracking-wider block font-sans">Luas Container Yard</span>
                <span class="text-sm font-extrabold text-zinc-200 block mt-1 font-mono" id="modal-area">-</span>
            </div>
            <div class="bg-zinc-900/50 border border-zinc-800/80 p-3 rounded-xl">
                <span class="text-[8px] text-zinc-500 uppercase font-bold tracking-wider block font-sans">Crane Raksasa (STS)</span>
                <span class="text-sm font-extrabold text-zinc-200 block mt-1 font-mono" id="modal-cranes">-</span>
            </div>
        </div>

        <!-- Delay Breakdown Bars -->
        <div class="space-y-3 pt-3 border-t border-zinc-900">
            <h4 class="text-[10px] font-bold text-zinc-400 uppercase tracking-wider font-sans">Rincian Durasi Hambatan Proses (Jam)</h4>
            
            <div class="space-y-2">
                <div>
                    <div class="flex justify-between text-[9px] text-zinc-400 mb-1 font-sans">
                        <span>Bongkar Muat (Loading/Unloading)</span>
                        <span class="font-bold text-zinc-200 font-mono" id="modal-loading-val">- jam</span>
                    </div>
                    <div class="w-full bg-zinc-900 h-1.5 rounded-full overflow-hidden">
                        <div class="bg-amber-500 h-full rounded-full transition-all duration-500" id="modal-loading-bar" style="width: 0%;"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-[9px] text-zinc-400 mb-1 font-sans">
                        <span>Pemeriksaan Bea Cukai (Customs)</span>
                        <span class="font-bold text-zinc-200 font-mono" id="modal-customs-val">- jam</span>
                    </div>
                    <div class="w-full bg-zinc-900 h-1.5 rounded-full overflow-hidden">
                        <div class="bg-amber-500 h-full rounded-full transition-all duration-500" id="modal-customs-bar" style="width: 0%;"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-[9px] text-zinc-400 mb-1 font-sans">
                        <span>Karantina & Sanitasi (Quarantine)</span>
                        <span class="font-bold text-zinc-200 font-mono" id="modal-quarantine-val">- jam</span>
                    </div>
                    <div class="w-full bg-zinc-900 h-1.5 rounded-full overflow-hidden">
                        <div class="bg-amber-500 h-full rounded-full transition-all duration-500" id="modal-quarantine-bar" style="width: 0%;"></div>
                    </div>
                </div>
            </div>
        </div>

        <button onclick="closeInfraModal()" class="w-full bg-zinc-900 hover:bg-zinc-800 text-zinc-300 text-xs font-bold py-2.5 rounded-xl border border-zinc-800 transition font-sans">
            Tutup Detail
        </button>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Raw PHP object injected into JS
    const portsData = @json($ports);

    let map = null;
    let markers = {};
    let activePortCode = null;
    let routeLines = [];

    // Country flags emoji helper
    function getFlagEmoji(countryCode) {
        if (countryCode === 'CN') return '🇨🇳';
        if (countryCode === 'NL') return '🇳🇱';
        if (countryCode === 'US') return '🇺🇸';
        if (countryCode === 'EG') return '🇪🇬';
        if (countryCode === 'SG') return '🇸🇬';
        if (countryCode === 'DE') return '🇩🇪';
        if (countryCode === 'JP') return '🇯🇵';
        if (countryCode === 'IN') return '🇮🇳';
        if (countryCode === 'GB') return '🇬🇧';
        return '🏳️';
    }

    // Sparkline SVG generator helper
    function generateSparkline(data, width, height, strokeColor, fillGradientId) {
        if (!data || data.length === 0) return '';
        
        const min = Math.min(...data);
        const max = Math.max(...data);
        const range = max - min === 0 ? 1 : max - min;
        
        const points = data.map((val, index) => {
            const x = (index / (data.length - 1)) * width;
            const y = height - ((val - min) / range) * (height - 4) - 2;
            return { x, y };
        });

        const pathData = points.map((p, i) => `${i === 0 ? 'M' : 'L'} ${p.x} ${p.y}`).join(' ');
        const fillPathData = `${pathData} L ${width} ${height} L 0 ${height} Z`;

        return `
            <svg width="100%" height="100%" viewBox="0 0 ${width} ${height}" preserveAspectRatio="none" class="overflow-visible">
                <defs>
                    <linearGradient id="${fillGradientId}" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="${strokeColor}" stop-opacity="0.2"/>
                        <stop offset="100%" stop-color="${strokeColor}" stop-opacity="0"/>
                    </linearGradient>
                </defs>
                <path d="${fillPathData}" fill="url(#${fillGradientId})" />
                <path d="${pathData}" fill="none" stroke="${strokeColor}" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        `;
    }

    // Filter ports in sidebar search list
    function filterPorts() {
        const query = document.getElementById('port-search').value.toLowerCase();
        
        portsData.forEach(p => {
            const item = document.getElementById(`port-item-${p.code}`);
            const nameMatch = p.name.toLowerCase().includes(query);
            const codeMatch = p.code.toLowerCase().includes(query);
            const countryMatch = p.country_name.toLowerCase().includes(query);
            
            const match = nameMatch || codeMatch || countryMatch;
            
            if (match) {
                item.style.display = 'block';
                if (markers[p.code] && map) {
                    if (!map.hasLayer(markers[p.code].marker)) {
                        map.addLayer(markers[p.code].marker);
                    }
                }
            } else {
                item.style.display = 'none';
                if (markers[p.code] && map) {
                    if (map.hasLayer(markers[p.code].marker)) {
                        map.removeLayer(markers[p.code].marker);
                    }
                }
            }
        });
    }

    // Initialize Leaflet Map
    function initMap() {
        map = L.map('ports-map', {
            center: [20, 10],
            zoom: 2,
            minZoom: 2,
            maxZoom: 10,
            zoomControl: false
        });

        // Add Leaflet zoom control at top-right
        L.control.zoom({ position: 'topright' }).addTo(map);

        // Add CartoDB Dark Matter tile layer
        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap contributors &copy; CARTO'
        }).addTo(map);

        // Add markers for all ports
        portsData.forEach(p => {
            let pulseClass = 'pulse-marker-info';
            let strokeColor = '#10b981';
            
            if (p.severity === 'warning') {
                pulseClass = 'pulse-marker-warning';
                strokeColor = '#f59e0b';
            } else if (p.severity === 'critical') {
                pulseClass = 'pulse-marker-critical';
                strokeColor = '#ef4444';
            }

            // Pulse icon using divIcon
            const pulseIcon = L.divIcon({
                className: pulseClass,
                iconSize: [12, 12],
                iconAnchor: [6, 6]
            });

            // Create marker
            const marker = L.marker([p.lat, p.lng], { icon: pulseIcon }).addTo(map);
            
            // Add permanent tooltip label on top of the marker
            marker.bindTooltip(p.name, {
                permanent: true,
                direction: 'top',
                offset: [0, -6],
                className: 'bg-zinc-950/90 text-zinc-300 border border-zinc-800 text-[8px] font-extrabold px-1.5 py-0.5 rounded shadow-lg pointer-events-none'
            });
            
            // Marker tooltip/popup
            marker.bindPopup(`
                <div class="text-zinc-900 font-sans p-1">
                    <div class="font-bold text-xs">${getFlagEmoji(p.country_code)} ${p.name}</div>
                    <div class="text-[10px] text-zinc-500 font-mono mt-0.5">${p.code}</div>
                    <div class="mt-1.5 flex gap-2">
                        <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-zinc-100 text-zinc-800">Antrean: ${p.waiting_time} hari</span>
                        <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-zinc-100 text-zinc-800">Status: ${p.status}</span>
                    </div>
                    <button onclick="selectPort('${p.code}')" class="w-full mt-2 text-center text-[10px] font-bold bg-amber-500 hover:bg-amber-600 text-zinc-950 py-1 rounded transition">
                        Buka Detail Operasional
                    </button>
                </div>
            `, { closeButton: false });

            markers[p.code] = { marker, lat: p.lat, lng: p.lng };
        });

        // Define major global shipping routes connecting the ports
        const routes = [
            {
                name: 'Rute Trans-Pasifik (Shanghai - Los Angeles)',
                ports: ['CNSHA', 'USLAX'],
                coords: [
                    [30.6256, 122.0667],
                    [35.0, 180.0],
                    [33.7431, -118.2673]
                ]
            },
            {
                name: 'Rute Shanghai - Singapura',
                ports: ['CNSHA', 'SGSIN'],
                coords: [
                    [30.6256, 122.0667],
                    [15.0, 115.0],
                    [1.2644, 103.8392]
                ]
            },
            {
                name: 'Rute Singapura - Port Said (Suez Canal)',
                ports: ['SGSIN', 'EGPSD'],
                coords: [
                    [1.2644, 103.8392],
                    [6.0, 80.0],
                    [12.0, 45.0],
                    [20.0, 38.0],
                    [31.2653, 32.3019]
                ]
            },
            {
                name: 'Rute Port Said - Rotterdam (Mediterania)',
                ports: ['EGPSD', 'NLRTM'],
                coords: [
                    [31.2653, 32.3019],
                    [35.0, 15.0],
                    [36.0, -5.0],
                    [45.0, -10.0],
                    [51.8850, 4.2867]
                ]
            },
            {
                name: 'Rute Rotterdam - Hamburg',
                ports: ['NLRTM', 'DEHAM'],
                coords: [
                    [51.8850, 4.2867],
                    [53.5244, 9.9472]
                ]
            }
        ];

        // Draw routes on map
        routeLines = [];
        routes.forEach(r => {
            const line = L.polyline(r.coords, {
                color: '#f59e0b',
                weight: 1.5,
                opacity: 0.35,
                dashArray: '4, 8'
            }).addTo(map);

            line.bindTooltip(r.name, { sticky: true, className: 'bg-zinc-950 text-zinc-300 border border-zinc-800 text-[9px] font-sans px-2 py-1 rounded shadow-lg' });

            // Bind click popup with route and ports info
            line.bindPopup(`
                <div class="text-zinc-900 font-sans p-1.5 space-y-1">
                    <div class="font-bold text-xs flex items-center gap-1.5">
                        <i data-lucide="navigation" class="w-3.5 h-3.5 text-amber-500"></i>
                        <span>${r.name}</span>
                    </div>
                    <div class="text-[10px] text-zinc-500 font-semibold pt-1 border-t border-zinc-100">Koneksi Jalur Utama</div>
                    <div class="text-[9px] text-zinc-400">Menghubungkan Hub: <strong>${r.ports.join(' &harr; ')}</strong></div>
                </div>
            `, { closeButton: false });

            line.on('popupopen', () => {
                lucide.createIcons();
            });

            routeLines.push({ line, ports: r.ports, name: r.name });
        });
    }

    // Select port, fly map camera, and update detail panel
    function selectPort(code) {
        activePortCode = code;
        const port = portsData.find(p => p.code === code);
        if (!port) return;

        // Highlight connected routes and dim others
        if (routeLines && routeLines.length > 0) {
            routeLines.forEach(rl => {
                if (rl.ports.includes(code)) {
                    rl.line.setStyle({
                        color: '#f59e0b',
                        weight: 2.5,
                        opacity: 0.85,
                        dashArray: null
                    });
                } else {
                    rl.line.setStyle({
                        color: '#3f3f46',
                        weight: 1,
                        opacity: 0.15,
                        dashArray: '2, 6'
                    });
                }
            });
        }

        // Toggle active list states
        portsData.forEach(p => {
            const item = document.getElementById(`port-item-${p.code}`);
            if (p.code === code) {
                item.classList.add('active-port');
            } else {
                item.classList.remove('active-port');
            }
        });

        // Fly camera to location on Leaflet map
        const target = markers[code];
        if (target && map) {
            map.flyTo([target.lat, target.lng], 5, { duration: 1.5 });
            target.marker.openPopup();
        }

        // Update detail panel text
        document.getElementById('detail-flag').textContent = getFlagEmoji(port.country_code);
        document.getElementById('detail-name').textContent = port.name;
        document.getElementById('detail-code').textContent = port.code;
        document.getElementById('detail-meta').textContent = `${port.country_name} • Koordinat: [${port.lat}, ${port.lng}]`;
        document.getElementById('infra-btn').classList.remove('hidden');
        
        // Highlight severity status
        let severityColor = 'text-emerald-400';
        if (port.severity === 'warning') severityColor = 'text-amber-500';
        if (port.severity === 'critical') severityColor = 'text-red-500';

        // Update values
        document.getElementById('val-waiting-time').innerHTML = `<span class="${severityColor}">${port.waiting_time} Hari</span>`;
        document.getElementById('val-waiting-ships').textContent = `${port.waiting_ships} Kapal`;
        document.getElementById('val-operating-capacity').textContent = `${port.operating_capacity}%`;

        // Render sparkline
        const sparklineColor = port.severity === 'critical' ? '#ef4444' : (port.severity === 'warning' ? '#f59e0b' : '#10b981');
        document.getElementById('detail-sparkline').innerHTML = generateSparkline(
            port.history,
            120,
            40,
            sparklineColor,
            `spark-grad-${port.code}`
        );
        document.getElementById('val-trend-latest').textContent = `${port.history[port.history.length - 1]} Hari`;

        // Load shipping lines
        const linesContainer = document.getElementById('val-shipping-lines');
        linesContainer.innerHTML = '';
        port.shipping_lines.forEach(line => {
            const badge = document.createElement('span');
            badge.className = 'px-2 py-0.5 rounded text-[9px] font-extrabold bg-zinc-900 text-zinc-300 border border-zinc-800';
            badge.textContent = line;
            linesContainer.appendChild(badge);
        });

        // Update quick link to country risk
        const actionContainer = document.getElementById('detail-action-container');
        const actionLink = document.getElementById('detail-action-link');
        actionLink.href = `/country-risk?country=${port.country_code}`;
        actionLink.innerHTML = `Lihat Analisis Risiko Geopolitik ${port.country_name} <i data-lucide="chevron-right" class="w-4 h-4 ml-1"></i>`;
        actionContainer.classList.remove('hidden');

        // Re-init lucide icons
        lucide.createIcons();
    }

    // Simulate real-time updates of port congestion
    function simulateRealTimeUpdates() {
        setInterval(() => {
            // Pick a random port
            const randomIndex = Math.floor(Math.random() * portsData.length);
            const port = portsData[randomIndex];

            // Fluctuate ships count (±1 to ±3)
            const shipsChange = Math.floor(Math.random() * 5) - 2; 
            port.waiting_ships = Math.max(5, port.waiting_ships + shipsChange);

            // Fluctuate capacity (±1% to ±3%)
            const capChange = Math.floor(Math.random() * 5) - 2;
            port.operating_capacity = Math.max(50, Math.min(100, port.operating_capacity + capChange));

            // Fluctuate waiting time proportionally
            port.waiting_time = Math.max(0.5, parseFloat((port.waiting_ships * 0.075 + (Math.random() * 0.4 - 0.2)).toFixed(1)));

            // Recalculate status and severity
            let status = 'Aman';
            let severity = 'info';
            let pulseClass = 'pulse-marker-info';
            let badgeClass = 'bg-emerald-950/20 text-emerald-400 border-emerald-900/30';
            let severityColor = 'text-emerald-400';

            if (port.waiting_time >= 4.0) {
                status = 'Kritis';
                severity = 'critical';
                pulseClass = 'pulse-marker-critical';
                badgeClass = 'bg-red-950/20 text-red-400 border-red-900/30';
                severityColor = 'text-red-500';
            } else if (port.waiting_time >= 2.0) {
                status = 'Padat';
                severity = 'warning';
                pulseClass = 'pulse-marker-warning';
                badgeClass = 'bg-amber-950/20 text-amber-400 border-amber-900/30';
                severityColor = 'text-amber-500';
            }

            port.status = status;
            port.severity = severity;

            // Push latest waiting time to history trend
            port.history.shift();
            port.history.push(port.waiting_time);

            // 1. Update Sidebar Card HTML
            const card = document.getElementById(`port-item-${port.code}`);
            if (card) {
                const badge = card.querySelector('.px-2.py-0.5.rounded');
                if (badge) {
                    badge.textContent = status;
                    badge.className = `px-2 py-0.5 rounded text-[9px] font-extrabold border ${badgeClass}`;
                }
                const textMetrics = card.querySelector('.border-t.border-zinc-900');
                if (textMetrics) {
                    textMetrics.innerHTML = `
                        <span class="flex items-center gap-1"><i data-lucide="clock" class="w-3 h-3 text-zinc-500"></i> Antrean: <strong>${port.waiting_time} Hari</strong></span>
                        <span class="flex items-center gap-1"><i data-lucide="ship" class="w-3 h-3 text-zinc-500"></i> Kapal: <strong>${port.waiting_ships}</strong></span>
                    `;
                }
            }

            // 2. Update Leaflet Marker class and Popup content
            const markerObj = markers[port.code];
            if (markerObj && map) {
                const newPulseIcon = L.divIcon({
                    className: pulseClass,
                    iconSize: [12, 12],
                    iconAnchor: [6, 6]
                });
                markerObj.marker.setIcon(newPulseIcon);

                markerObj.marker.setPopupContent(`
                    <div class="text-zinc-900 font-sans p-1">
                        <div class="font-bold text-xs">${getFlagEmoji(port.country_code)} ${port.name}</div>
                        <div class="text-[10px] text-zinc-500 font-mono mt-0.5">${port.code}</div>
                        <div class="mt-1.5 flex gap-2">
                            <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-zinc-100 text-zinc-800">Antrean: ${port.waiting_time} hari</span>
                            <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-zinc-100 text-zinc-800">Status: ${port.status}</span>
                        </div>
                        <button onclick="selectPort('${port.code}')" class="w-full mt-2 text-center text-[10px] font-bold bg-amber-500 hover:bg-amber-600 text-zinc-950 py-1 rounded transition">
                            Buka Detail Operasional
                        </button>
                    </div>
                `);
            }

            // 3. If currently selected port, update main detail panel
            if (activePortCode === port.code) {
                document.getElementById('val-waiting-time').innerHTML = `<span class="${severityColor}">${port.waiting_time} Hari</span>`;
                document.getElementById('val-waiting-ships').textContent = `${port.waiting_ships} Kapal`;
                document.getElementById('val-operating-capacity').textContent = `${port.operating_capacity}%`;

                const sparklineColor = port.severity === 'critical' ? '#ef4444' : (port.severity === 'warning' ? '#f59e0b' : '#10b981');
                document.getElementById('detail-sparkline').innerHTML = generateSparkline(
                    port.history,
                    120,
                    40,
                    sparklineColor,
                    `spark-grad-${port.code}`
                );
                document.getElementById('val-trend-latest').textContent = `${port.history[port.history.length - 1]} Hari`;
            }

            lucide.createIcons();
        }, 5000);
    }

    // Modal Operations
    function openInfraModal() {
        const port = portsData.find(p => p.code === activePortCode);
        if (!port) return;

        document.getElementById('modal-flag').textContent = getFlagEmoji(port.country_code);
        document.getElementById('modal-title').textContent = port.name;
        document.getElementById('modal-subtitle').textContent = `${port.code} • Hub Logistik ${port.country_name}`;

        document.getElementById('modal-operator').textContent = port.operator;
        document.getElementById('modal-volume').textContent = port.annual_volume;
        document.getElementById('modal-commodity').textContent = port.primary_commodity;

        document.getElementById('modal-berths').textContent = `${port.berths} Dermaga`;
        document.getElementById('modal-draft').textContent = `${port.max_draft} meter`;
        document.getElementById('modal-area').textContent = port.area;
        document.getElementById('modal-cranes').textContent = `${port.cranes} unit`;

        // Load delay details
        document.getElementById('modal-loading-val').textContent = `${port.loading_delay} jam`;
        document.getElementById('modal-customs-val').textContent = `${port.customs_delay} jam`;
        document.getElementById('modal-quarantine-val').textContent = `${port.quarantine_delay} jam`;

        const totalDelay = port.loading_delay + port.customs_delay + port.quarantine_delay;
        document.getElementById('modal-loading-bar').style.width = `${(port.loading_delay / totalDelay) * 100}%`;
        document.getElementById('modal-customs-bar').style.width = `${(port.customs_delay / totalDelay) * 100}%`;
        document.getElementById('modal-quarantine-bar').style.width = `${(port.quarantine_delay / totalDelay) * 100}%`;

        document.getElementById('infra-modal').classList.remove('hidden');
    }

    function closeInfraModal() {
        document.getElementById('infra-modal').classList.add('hidden');
    }

    // Run on DOM load
    window.addEventListener('DOMContentLoaded', () => {
        // Generate infrastructure mock data for portsData
        portsData.forEach(p => {
            if (p.code === 'CNSHA') {
                p.berths = 125; p.max_draft = 16.5; p.area = '320 ha'; p.cranes = 72;
                p.loading_delay = 24; p.customs_delay = 16; p.quarantine_delay = 8;
                p.operator = 'Shanghai International Port Group'; p.annual_volume = '47.3 Juta TEUs'; p.primary_commodity = 'Elektronik & Mesin';
            } else if (p.code === 'NLRTM') {
                p.berths = 90; p.max_draft = 16.0; p.area = '280 ha'; p.cranes = 54;
                p.loading_delay = 12; p.customs_delay = 6; p.quarantine_delay = 3;
                p.operator = 'Port of Rotterdam Authority'; p.annual_volume = '14.5 Juta TEUs'; p.primary_commodity = 'Minyak & Bahan Kimia';
            } else if (p.code === 'USLAX') {
                p.berths = 80; p.max_draft = 15.5; p.area = '250 ha'; p.cranes = 48;
                p.loading_delay = 18; p.customs_delay = 12; p.quarantine_delay = 6;
                p.operator = 'City of Los Angeles Harbor Dept'; p.annual_volume = '10.6 Juta TEUs'; p.primary_commodity = 'Suku Cadang & Pakaian';
            } else if (p.code === 'EGPSD') {
                p.berths = 45; p.max_draft = 14.5; p.area = '120 ha'; p.cranes = 28;
                p.loading_delay = 36; p.customs_delay = 24; p.quarantine_delay = 12;
                p.operator = 'Port Said Port Authority'; p.annual_volume = '3.2 Juta TEUs'; p.primary_commodity = 'Tekstil & Hasil Bumi';
            } else if (p.code === 'SGSIN') {
                p.berths = 110; p.max_draft = 16.0; p.area = '300 ha'; p.cranes = 65;
                p.loading_delay = 14; p.customs_delay = 8; p.quarantine_delay = 4;
                p.operator = 'Maritime and Port Authority (MPA)'; p.annual_volume = '37.3 Juta TEUs'; p.primary_commodity = 'Bahan Bakar & Kontainer';
            } else if (p.code === 'DEHAM') {
                p.berths = 65; p.max_draft = 15.0; p.area = '180 ha'; p.cranes = 38;
                p.loading_delay = 16; p.customs_delay = 10; p.quarantine_delay = 5;
                p.operator = 'Hamburg Port Authority (HPA)'; p.annual_volume = '8.7 Juta TEUs'; p.primary_commodity = 'Biji-bijian & Logam';
            } else {
                p.berths = 40; p.max_draft = 14.0; p.area = '100 ha'; p.cranes = 20;
                p.loading_delay = 15; p.customs_delay = 10; p.quarantine_delay = 5;
                p.operator = 'General Port Administration'; p.annual_volume = '2.0 Juta TEUs'; p.primary_commodity = 'Umum';
            }
        });
        // Render flags for list items
        portsData.forEach(p => {
            document.getElementById(`flag-${p.code}`).textContent = getFlagEmoji(p.country_code);
        });

        // Initialize Map
        initMap();

        // Check if query parameter coordinates or code is passed
        const urlParams = new URLSearchParams(window.location.search);
        const codeParam = urlParams.get('port');

        if (codeParam && markers[codeParam]) {
            selectPort(codeParam);
        } else {
            // Select first port (Shanghai) as default
            selectPort('CNSHA');
        }

        // Start simulation
        simulateRealTimeUpdates();
    });
</script>
@endsection
