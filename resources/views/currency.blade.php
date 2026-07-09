@extends('layouts.app')

@section('title', 'Dampak Mata Uang')
@section('page_title', 'Pemantauan Dampak Mata Uang & Risiko Fluktuasi')

@section('content')
<style>
    .currency-card {
        background: #09090b;
        border: 1px solid #27272a;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
    }
    .currency-card:hover {
        border-color: #3f3f46;
        transform: translateY(-2px);
    }
    .currency-card.active-card {
        border-color: #f59e0b;
        background: rgba(245, 158, 11, 0.03);
        box-shadow: 0 0 15px rgba(245, 158, 11, 0.05);
    }
    
    .text-positive {
        color: #34d399; /* emerald */
    }
    .text-negative {
        color: #f87171; /* red */
    }
    .bg-positive-glow {
        background-color: rgba(52, 211, 153, 0.1);
    }
    .bg-negative-glow {
        background-color: rgba(248, 113, 113, 0.1);
    }

    /* Custom premium scrollbar for lists */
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
    
    <!-- Left Section: Rate Cards (Top) + Interactive Chart (Bottom) -->
    <div class="flex-1 flex flex-col min-h-0 min-w-0 p-5 space-y-5 overflow-y-auto">
        
        <!-- Section Header -->
        <div class="flex justify-between items-center shrink-0">
            <h3 class="text-sm font-bold text-zinc-200 uppercase tracking-wider">Nilai Tukar Mata Uang Utama (Terhadap IDR)</h3>
            <span class="text-xs text-zinc-500">Klik kartu untuk melihat grafik tren & menghitung kalkulasi logistik</span>
        </div>

        <!-- Market Volatility & Risk Summary Widget -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 shrink-0 bg-zinc-950 border border-zinc-800 p-4 rounded-2xl">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-red-950/20 border border-red-500/20 flex items-center justify-center text-red-400">
                    <i data-lucide="trending-down" class="w-5 h-5"></i>
                </div>
                <div>
                    <span class="text-[10px] text-zinc-500 block uppercase font-bold tracking-wider">Depresiasi Tertinggi (24j)</span>
                    <span class="text-sm font-extrabold text-red-400 flex items-center gap-1">🇪🇬 EGP (-1.50%)</span>
                </div>
            </div>
            
            <div class="flex items-center gap-3 border-t md:border-t-0 md:border-l border-zinc-800/80 md:pl-4">
                <div class="w-10 h-10 rounded-xl bg-emerald-950/20 border border-emerald-500/20 flex items-center justify-center text-emerald-400">
                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                </div>
                <div>
                    <span class="text-[10px] text-zinc-500 block uppercase font-bold tracking-wider">Paling Stabil (30h)</span>
                    <span class="text-sm font-extrabold text-emerald-400 flex items-center gap-1">🇸🇬 SGD (Buffer 1.0%)</span>
                </div>
            </div>

            <div class="flex items-center gap-3 border-t md:border-t-0 md:border-l border-zinc-800/80 md:pl-4">
                <div class="w-10 h-10 rounded-xl bg-amber-950/20 border border-amber-500/20 flex items-center justify-center text-amber-500">
                    <i data-lucide="activity" class="w-5 h-5 animate-pulse"></i>
                </div>
                <div>
                    <span class="text-[10px] text-zinc-500 block uppercase font-bold tracking-wider">Indeks Risiko Nilai Tukar</span>
                    <span class="text-sm font-extrabold text-amber-500">45/100 (Tingkat Waspada)</span>
                </div>
            </div>
        </div>

        <!-- Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4 shrink-0">
            @foreach($currencies as $c)
            <div onclick="selectCurrency('{{ $c['code'] }}')" 
                 id="card-{{ $c['code'] }}" 
                 class="currency-card p-4 rounded-xl flex flex-col justify-between h-36">
                
                <!-- Card Header -->
                <div class="flex items-start justify-between">
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="text-lg" id="flag-{{ $c['code'] }}"></span>
                            <span class="text-xs font-bold text-zinc-400">{{ $c['code'] }}</span>
                        </div>
                        <span class="text-[10px] text-zinc-500 block truncate max-w-[100px]">{{ $c['name'] }}</span>
                    </div>
                    <span class="px-1.5 py-0.5 rounded text-[9px] font-extrabold {{ $c['change'] >= 0 ? 'bg-emerald-950/30 text-emerald-400' : 'bg-red-950/30 text-red-400' }}">
                        {{ $c['change'] >= 0 ? '+' : '' }}{{ number_format($c['change'], 2) }}%
                    </span>
                </div>

                <!-- Card Value -->
                <div class="my-2">
                    <span class="text-[10px] text-zinc-500 block uppercase font-bold tracking-wider">Nilai Kurs</span>
                    <span class="text-base font-extrabold text-zinc-200">Rp {{ number_format($c['rate'], 0, ',', '.') }}</span>
                </div>

                <!-- Mini Sparkline Area -->
                <div class="h-8 w-full" id="sparkline-{{ $c['code'] }}"></div>
            </div>
            @endforeach
        </div>

        <!-- Main Trend Chart Card -->
        <div class="bg-zinc-950 border border-zinc-800 rounded-2xl p-5 flex flex-col min-h-[300px] flex-1">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h3 class="text-sm font-bold text-zinc-200 uppercase tracking-wider flex items-center gap-1.5">
                        <i data-lucide="trending-up" class="w-4 h-4 text-amber-500"></i>
                        Grafik Pergerakan Nilai Tukar (30 Hari Terakhir)
                    </h3>
                    <p class="text-xs text-zinc-500 mt-0.5" id="chart-subtitle"></p>
                </div>
                <div class="flex bg-zinc-900 border border-zinc-800 rounded-lg p-0.5 text-xs font-semibold" id="chart-tabs">
                    @foreach($currencies as $c)
                    <button onclick="selectCurrency('{{ $c['code'] }}')" 
                            id="tab-{{ $c['code'] }}" 
                            class="px-2.5 py-1 rounded text-zinc-400 hover:text-white transition">
                        {{ $c['code'] }}
                    </button>
                    @endforeach
                </div>
            </div>

            <!-- SVG Chart Workspace -->
            <div class="flex-1 relative flex items-center justify-center bg-zinc-900/10 border border-zinc-800/40 rounded-xl p-4 overflow-hidden min-h-[200px]" id="chart-container">
                <!-- SVG path injected dynamically -->
            </div>
            <!-- Chart Tooltip -->
            <div id="chart-tooltip" class="absolute hidden bg-zinc-950/95 border border-zinc-800 text-[10px] font-semibold text-zinc-300 py-1.5 px-2.5 rounded-lg shadow-xl pointer-events-none z-30"></div>
        </div>

        <!-- Live Exchange Rate Table Card -->
        <div class="bg-zinc-950 border border-zinc-800 rounded-2xl p-5 shrink-0">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-sm font-bold text-zinc-200 uppercase tracking-wider flex items-center gap-1.5">
                    <i data-lucide="table" class="w-4 h-4 text-amber-500"></i>
                    Tabel Nilai Tukar Live & Batas Volatilitas
                </h3>
                <span class="text-xs text-zinc-500 font-medium">Diperbarui secara berkala</span>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-800 border border-zinc-800 rounded-xl overflow-hidden">
                    <thead class="bg-zinc-900/60 text-zinc-400 text-[10px] font-bold uppercase tracking-wider text-left">
                        <tr>
                            <th class="px-4 py-3">Mata Uang</th>
                            <th class="px-4 py-3 text-right">Nilai Kurs</th>
                            <th class="px-4 py-3 text-center">Perubahan (24j)</th>
                            <th class="px-4 py-3 text-center">Tertinggi (30h)</th>
                            <th class="px-4 py-3 text-center">Terendah (30h)</th>
                            <th class="px-4 py-3 text-center">Status Volatilitas</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-800/60 bg-zinc-950/20 text-xs text-zinc-300" id="currency-table-body">
                        <!-- Populated dynamically via JS -->
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Right Section: Logistics Impact Calculator -->
    <div class="w-full lg:w-96 bg-zinc-950 border-t lg:border-t-0 lg:border-l border-zinc-800 flex flex-col shrink-0 z-20 h-auto overflow-hidden">
        
        <!-- Calculator Header -->
        <div class="p-5 border-b border-zinc-800 bg-zinc-950 flex flex-col gap-1.5 shrink-0">
            <h3 class="text-sm font-bold text-zinc-200 uppercase tracking-wider flex items-center gap-1.5">
                <i data-lucide="calculator" class="w-4 h-4 text-amber-500"></i>
                Kalkulator Dampak Rantai Pasok
            </h3>
            <p class="text-xs text-zinc-500 leading-relaxed">
                Hitung estimasi pengeluaran riil Rupiah dan dapatkan buffer margin aman untuk melindungi biaya transit logistik Anda dari risiko fluktuasi kurs.
            </p>
        </div>

        <!-- Calculator Form -->
        <div class="flex-1 overflow-y-auto p-5 space-y-5">
            <!-- Form Input -->
            <div class="space-y-3.5">
                <div>
                    <label for="calc-currency" class="text-[10px] text-zinc-500 block uppercase font-bold tracking-wider mb-1.5">Mata Uang Asal (Origin)</label>
                    <select id="calc-currency" onchange="onCalculatorCurrencyChange(this)" class="w-full bg-zinc-900 border border-zinc-800 rounded-xl py-2 px-3 text-xs text-zinc-100 focus:outline-none focus:border-amber-500 cursor-pointer">
                        @foreach($currencies as $c)
                            <option value="{{ $c['code'] }}">{{ $c['code'] }} - {{ $c['name'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="calc-amount" class="text-[10px] text-zinc-500 block uppercase font-bold tracking-wider mb-1.5">Nominal Biaya Logistik (Dalam Valuta Asing)</label>
                    <div class="relative">
                        <input type="number" id="calc-amount" value="5000" oninput="calculateImpact()" 
                               class="w-full bg-zinc-900 border border-zinc-800 rounded-xl py-2 px-3 pl-10 text-sm text-zinc-100 placeholder-zinc-500 focus:outline-none focus:border-amber-500 transition-colors">
                        <span id="calc-symbol" class="absolute left-3.5 top-2.5 text-zinc-500 text-sm font-bold">$</span>
                    </div>
                </div>
            </div>

            <!-- Calculation Output -->
            <div class="space-y-4 pt-2 border-t border-zinc-850">
                <h4 class="text-xs font-bold text-zinc-400 uppercase tracking-wider">Hasil Analisis Biaya</h4>
                
                <!-- Metrics Card -->
                <div class="bg-zinc-900/50 border border-zinc-800 p-4 rounded-xl space-y-4">
                    
                    <div class="flex justify-between items-start">
                        <div>
                            <span class="text-[9px] text-zinc-500 block uppercase font-bold tracking-wider">Konversi Nilai Kurs</span>
                            <span id="out-base-idr" class="text-base font-extrabold text-zinc-200"></span>
                        </div>
                        <span class="px-2 py-0.5 rounded text-[9px] font-extrabold text-zinc-400 border border-zinc-800" id="out-current-rate"></span>
                    </div>

                    <div class="border-t border-zinc-800/80 pt-3 flex justify-between items-center">
                        <div>
                            <span class="text-[9px] text-zinc-500 block uppercase font-bold tracking-wider">Tingkat Volatilitas</span>
                            <span id="out-volatility-status" class="text-xs font-bold mt-0.5 block"></span>
                        </div>
                        <span id="out-buffer-percentage" class="px-2 py-0.5 rounded text-[9px] font-extrabold bg-amber-950/20 text-amber-400 border border-amber-900/30"></span>
                    </div>

                    <div class="border-t border-zinc-800/80 pt-3 flex justify-between items-center">
                        <div>
                            <span class="text-[9px] text-zinc-500 block uppercase font-bold tracking-wider">Rekomendasi Margin Cadangan (Buffer)</span>
                            <span class="text-xs text-zinc-400">Guna menutupi risiko fluktuasi selama transit</span>
                        </div>
                        <span id="out-buffer-amount" class="text-sm font-extrabold text-amber-500"></span>
                    </div>

                </div>

                <!-- Final Safe Estimated Cost -->
                <div class="bg-gradient-to-tr from-zinc-950 to-zinc-900 border border-zinc-800 p-4 rounded-xl space-y-1">
                    <span class="text-[9px] text-zinc-500 block uppercase font-bold tracking-wider">Total Estimasi Anggaran Aman</span>
                    <div id="out-total-safe-idr" class="text-lg font-black bg-gradient-to-r from-amber-500 to-rose-500 bg-clip-text text-transparent"></div>
                    <span class="text-[9px] text-zinc-500 block leading-tight mt-1">Disarankan mengunci anggaran logistik pada nominal ini untuk mencegah defisit saat pembayaran invoice tagihan (term of payment).</span>
                </div>

                <!-- Supply chain descriptive advice -->
                <div class="p-3.5 rounded-xl border border-zinc-800 bg-zinc-900/20 text-[11px] text-zinc-400 leading-relaxed shadow-inner">
                    <div class="font-bold text-zinc-300 mb-1 flex items-center gap-1">
                        <i data-lucide="lightbulb" class="w-3.5 h-3.5 text-amber-500"></i> Advis Rantai Pasok:
                    </div>
                    <p id="out-advice-text"></p>
                </div>

                <!-- Volatility Alerts & Threshold Settings Card -->
                <div class="bg-zinc-900/30 border border-zinc-800 p-4 rounded-xl space-y-3.5 mt-4">
                    <h3 class="text-xs font-bold text-zinc-200 uppercase tracking-wider flex items-center gap-1.5">
                        <i data-lucide="bell" class="w-4 h-4 text-amber-500"></i>
                        Notifikasi & Ambang Batas Risiko
                    </h3>
                    
                    <div class="space-y-3">
                        <!-- Slider input -->
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <label for="alert-threshold" class="text-[10px] text-zinc-500 uppercase font-bold tracking-wider">Ambang Batas Peringatan</label>
                                <span id="threshold-val" class="text-xs font-bold text-amber-500">1.0%</span>
                            </div>
                            <input type="range" id="alert-threshold" min="0.1" max="3.0" step="0.1" value="1.0" oninput="updateAlertThreshold(this)" 
                                   class="w-full h-1 bg-zinc-800 rounded-lg appearance-none cursor-pointer accent-amber-500">
                        </div>

                        <!-- Toggles -->
                        <div class="space-y-2 pt-1">
                            <label class="flex items-center gap-2 text-[10px] text-zinc-400 font-semibold cursor-pointer select-none">
                                <input type="checkbox" checked class="w-3.5 h-3.5 rounded border-zinc-800 bg-zinc-900 text-amber-500 accent-amber-500">
                                <span>Email Alerts (Kritis) Aktif</span>
                            </label>
                            <label class="flex items-center gap-2 text-[10px] text-zinc-400 font-semibold cursor-pointer select-none">
                                <input type="checkbox" checked class="w-3.5 h-3.5 rounded border-zinc-800 bg-zinc-900 text-amber-500 accent-amber-500">
                                <span>Notifikasi Bot Telegram Aktif</span>
                            </label>
                        </div>
                    </div>

                    <!-- List of triggered alerts -->
                    <div class="border-t border-zinc-800 pt-3 space-y-2">
                        <span class="text-[9px] text-zinc-500 uppercase font-bold tracking-wider block">Sinyal Peringatan Aktif (<span id="triggered-count">1</span>)</span>
                        <div class="space-y-2 max-h-40 overflow-y-auto" id="triggered-alerts-list">
                            <!-- Triggered alerts list will be dynamically populated in JS -->
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

</div>
@endsection

@section('scripts')
<script>
    // Raw PHP object injected into JS
    const currenciesData = @json($currencies);

    let activeCurrencyCode = 'USD';

    // Emoji flag helper based on country code
    function getFlagEmoji(countryCode) {
        if (countryCode === 'USD') return '🇺🇸';
        if (countryCode === 'EUR') return '🇪🇺';
        if (countryCode === 'CNY') return '🇨🇳';
        if (countryCode === 'SGD') return '🇸🇬';
        if (countryCode === 'EGP') return '🇪🇬';
        return '🏳️';
    }

    // Generate mini glowing SVG line sparkline charts
    function generateSparkline(data, width, height, strokeColor, fillGradientId) {
        if (!data || data.length === 0) return '';
        
        const min = Math.min(...data);
        const max = Math.max(...data);
        const range = max - min === 0 ? 1 : max - min;
        
        const points = data.map((val, index) => {
            const x = (index / (data.length - 1)) * width;
            const y = height - ((val - min) / range) * (height - 4) - 2; // buffer top/bottom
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
                <path d="${pathData}" fill="none" stroke="${strokeColor}" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        `;
    }

    // Render exchange rates table
    function renderCurrencyTable() {
        const tbody = document.getElementById('currency-table-body');
        if (!tbody) return;

        tbody.innerHTML = '';
        currenciesData.forEach(c => {
            const flag = getFlagEmoji(c.code);
            const changeClass = c.change >= 0 ? 'text-emerald-400 font-bold' : 'text-red-400 font-bold';
            const changeSign = c.change >= 0 ? '+' : '';
            
            const maxRate = Math.max(...c.history);
            const minRate = Math.min(...c.history);
            
            let volatilityBadge = '';
            if (c.volatility_buffer >= 4.0) {
                volatilityBadge = '<span class="px-2 py-0.5 rounded text-[10px] font-bold bg-red-950/20 text-red-400 border border-red-900/30">Kritis</span>';
            } else if (c.volatility_buffer >= 2.0) {
                volatilityBadge = '<span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-950/20 text-amber-400 border border-amber-900/30">Waspada</span>';
            } else {
                volatilityBadge = '<span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-950/20 text-emerald-400 border border-emerald-900/30">Stabil</span>';
            }

            const tr = document.createElement('tr');
            tr.id = `row-${c.code}`;
            tr.className = 'hover:bg-zinc-900/40 transition-colors cursor-pointer border-l-2 border-transparent';
            tr.onclick = () => selectCurrency(c.code);
            tr.innerHTML = `
                <td class="px-4 py-3 flex items-center gap-2">
                    <span class="text-base">${flag}</span>
                    <div>
                        <span class="font-bold text-white block">${c.code}</span>
                        <span class="text-[10px] text-zinc-500">${c.name}</span>
                    </div>
                </td>
                <td class="px-4 py-3 text-right font-extrabold text-zinc-200">Rp ${c.rate.toLocaleString('id-ID')}</td>
                <td class="px-4 py-3 text-center ${changeClass}">${changeSign}${c.change.toFixed(2)}%</td>
                <td class="px-4 py-3 text-center text-zinc-400">Rp ${maxRate.toLocaleString('id-ID')}</td>
                <td class="px-4 py-3 text-center text-zinc-400">Rp ${minRate.toLocaleString('id-ID')}</td>
                <td class="px-4 py-3 text-center">${volatilityBadge}</td>
                <td class="px-4 py-3 text-center">
                    <button class="px-2.5 py-1 rounded bg-zinc-900 hover:bg-zinc-800 text-zinc-300 hover:text-white border border-zinc-800 text-[10px] font-bold transition cursor-pointer">
                        Analisis
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
        });
    }

    // Select currency, updates active card, main chart, and calculator
    function selectCurrency(code) {
        activeCurrencyCode = code;
        const currency = currenciesData.find(c => c.code === code);
        if (!currency) return;

        // Toggle card active states
        currenciesData.forEach(c => {
            const card = document.getElementById(`card-${c.code}`);
            const tab = document.getElementById(`tab-${c.code}`);
            const row = document.getElementById(`row-${c.code}`);
            
            if (c.code === code) {
                card.classList.add('active-card');
                if (tab) {
                    tab.classList.add('bg-zinc-800', 'text-white');
                    tab.classList.remove('text-zinc-400');
                }
                if (row) {
                    row.classList.add('bg-zinc-900/80', 'border-amber-500');
                }
            } else {
                card.classList.remove('active-card');
                if (tab) {
                    tab.classList.remove('bg-zinc-800', 'text-white');
                    tab.classList.add('text-zinc-400');
                }
                if (row) {
                    row.classList.remove('bg-zinc-900/80', 'border-amber-500');
                }
            }
        });

        // Update Chart Subtitle
        document.getElementById('chart-subtitle').textContent = `Mata Uang: ${currency.name} (${currency.code}) | Nilai Tukar Saat Ini: Rp ${currency.rate.toLocaleString('id-ID')}`;

        // Render main large chart
        renderMainChart(currency);

        // Update Calculator dropdown and values
        const calcSelect = document.getElementById('calc-currency');
        if (calcSelect) {
            calcSelect.value = code;
        }
        document.getElementById('calc-symbol').textContent = currency.symbol;

        calculateImpact();
    }

    // Render Large Main Line Chart using SVG
    function renderMainChart(currency) {
        const container = document.getElementById('chart-container');
        const width = container.clientWidth - 40;
        const height = container.clientHeight - 40;
        
        const data = currency.history;
        const min = Math.min(...data);
        const max = Math.max(...data);
        const range = max - min === 0 ? 1 : max - min;
        
        const points = data.map((val, index) => {
            const x = (index / (data.length - 1)) * width;
            const y = height - ((val - min) / range) * (height - 30) - 15;
            return { x, y, val };
        });

        const pathData = points.map((p, i) => `${i === 0 ? 'M' : 'L'} ${p.x} ${p.y}`).join(' ');
        const fillPathData = `${pathData} L ${width} ${height} L 0 ${height} Z`;

        // Generate Y-axis grid lines and labels (3 intervals)
        const gridLines = [];
        const labelIntervals = 4;
        for (let i = 0; i <= labelIntervals; i++) {
            const yVal = min + (range / labelIntervals) * i;
            const yPos = height - (i / labelIntervals) * (height - 30) - 15;
            
            gridLines.push(`
                <line x1="0" y1="${yPos}" x2="${width}" y2="${yPos}" stroke="#27272a" stroke-dasharray="3, 5" stroke-width="0.7" />
                <text x="5" y="${yPos - 4}" fill="#71717a" font-size="9" font-family="monospace">Rp ${Math.round(yVal).toLocaleString('id-ID')}</text>
            `);
        }

        const chartColor = currency.change >= 0 ? '#34d399' : '#f87171'; // green / red

        // Generate hover data dots
        const hoverDots = points.map((p, index) => `
            <circle cx="${p.x}" cy="${p.y}" r="6" fill="${chartColor}" class="opacity-0 hover:opacity-100 cursor-pointer transition" onmouseover="showChartTooltip(event, ${p.val}, ${index})" onmouseout="hideChartTooltip()" />
        `).join('');

        // Render SVG elements
        container.innerHTML = `
            <svg width="${width}" height="${height}" class="overflow-visible select-none">
                <defs>
                    <linearGradient id="main-chart-grad-${currency.code}" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="${chartColor}" stop-opacity="0.15"/>
                        <stop offset="100%" stop-color="${chartColor}" stop-opacity="0"/>
                    </linearGradient>
                </defs>
                
                <!-- Grid Lines -->
                ${gridLines.join('')}

                <!-- Area Fill -->
                <path d="${fillPathData}" fill="url(#main-chart-grad-${currency.code})" />
                
                <!-- Trend Line -->
                <path d="${pathData}" fill="none" stroke="${chartColor}" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" />

                <!-- Hot glowing pulsing marker dot at the end -->
                <circle cx="${points[points.length - 1].x}" cy="${points[points.length - 1].y}" r="4" fill="${chartColor}" />
                <circle cx="${points[points.length - 1].x}" cy="${points[points.length - 1].y}" r="10" fill="none" stroke="${chartColor}" stroke-width="1.5" opacity="0.5" class="animate-ping" style="transform-origin: ${points[points.length - 1].x}px ${points[points.length - 1].y}px" />

                <!-- Interactive Hover Dots -->
                ${hoverDots}
            </svg>
        `;
    }

    // Show hovering exchange rate tooltip
    function showChartTooltip(event, val, index) {
        const tooltip = document.getElementById('chart-tooltip');
        if (!tooltip) return;

        // Estimate date based on index (30 days history)
        const date = new Date();
        date.setDate(date.getDate() - (29 - index));
        const dateStr = date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });

        tooltip.innerHTML = `
            <div class="text-zinc-500 font-extrabold text-[9px] uppercase tracking-wider">${dateStr}</div>
            <div class="text-zinc-100 font-black mt-0.5">Rp ${val.toLocaleString('id-ID')}</div>
        `;
        
        // Position tooltip relative to container
        const container = document.getElementById('chart-container');
        const rect = container.getBoundingClientRect();
        
        const x = event.clientX - rect.left + 15;
        const y = event.clientY - rect.top - 40;
        
        tooltip.style.left = `${x}px`;
        tooltip.style.top = `${y}px`;
        tooltip.classList.remove('hidden');
    }

    // Hide chart tooltip
    function hideChartTooltip() {
        const tooltip = document.getElementById('chart-tooltip');
        if (tooltip) {
            tooltip.classList.add('hidden');
        }
    }

    // Triggered when dropdown select in calculator changes
    function onCalculatorCurrencyChange(select) {
        selectCurrency(select.value);
    }

    // Perform cost conversion & volatility buffer calculations
    function calculateImpact() {
        const currency = currenciesData.find(c => c.code === activeCurrencyCode);
        if (!currency) return;

        const amountInput = document.getElementById('calc-amount');
        let amountVal = parseFloat(amountInput.value);
        if (isNaN(amountVal) || amountVal < 0) {
            amountVal = 0;
        }

        // Calculate exchange conversion
        const baseIdr = amountVal * currency.rate;
        
        // Volatility buffer percent
        const bufferPercent = currency.volatility_buffer;
        const bufferVal = baseIdr * (bufferPercent / 100);
        
        // Final Total safe estimated IDR
        const totalSafeIdr = baseIdr + bufferVal;

        // Populate calculator fields
        document.getElementById('out-base-idr').textContent = `Rp ${baseIdr.toLocaleString('id-ID', { maximumFractionDigits: 0 })}`;
        document.getElementById('out-current-rate').textContent = `1 ${currency.code} = Rp ${currency.rate.toLocaleString('id-ID')}`;
        
        // Volatility status styling
        const statusSpan = document.getElementById('out-volatility-status');
        let statusText = '';
        if (bufferPercent >= 4.0) {
            statusText = 'Kritis / Volatilitas Tinggi';
            statusSpan.className = 'text-xs font-bold mt-0.5 block text-red-400';
        } else if (bufferPercent >= 2.0) {
            statusText = 'Waspada / Volatilitas Menengah';
            statusSpan.className = 'text-xs font-bold mt-0.5 block text-amber-500';
        } else {
            statusText = 'Stabil / Volatilitas Rendah';
            statusSpan.className = 'text-xs font-bold mt-0.5 block text-emerald-400';
        }
        statusSpan.textContent = statusText;

        document.getElementById('out-buffer-percentage').textContent = `Buffer +${bufferPercent.toFixed(1)}%`;
        document.getElementById('out-buffer-amount').textContent = `+Rp ${bufferVal.toLocaleString('id-ID', { maximumFractionDigits: 0 })}`;
        document.getElementById('out-total-safe-idr').textContent = `Rp ${totalSafeIdr.toLocaleString('id-ID', { maximumFractionDigits: 0 })}`;

        // Supply chain advice description text
        const adviceContainer = document.getElementById('out-advice-text');
        let adviceText = '';
        if (activeCurrencyCode === 'USD') {
            adviceText = 'Mata uang US Dollar bertindak sebagai mata uang perdagangan utama. Meskipun fluktuasi harian relatif stabil, pastikan untuk memantau indeks DXY global guna mengantisipasi perubahan tarif musiman di awal kuartal.';
        } else if (activeCurrencyCode === 'EUR') {
            adviceText = 'Mata uang Euro dipengaruhi oleh dinamika suku bunga Bank Sentral Eropa (ECB) dan aturan CBAM baru. Disarankan mengunci nilai tukar (forward contract) jika pengiriman baru selesai dalam waktu > 30 hari.';
        } else if (activeCurrencyCode === 'CNY') {
            adviceText = 'Transaksi ekspor-impor Tiongkok diproteksi ketat oleh Bank Sentral Tiongkok (PBOC). Gunakan buffer +2.5% guna menutupi sanksi keterlambatan kliring dokumen ekspor akibat ketegangan dagang bilateral.';
        } else if (activeCurrencyCode === 'SGD') {
            adviceText = 'Singapore Dollar adalah mata uang yang paling stabil di kawasan Asia Tenggara. Margin buffer +1.0% sangat aman untuk menutupi biaya operasional logistik pelabuhan (bunkering/stevedoring) di pelabuhan Keppel.';
        } else if (activeCurrencyCode === 'EGP') {
            adviceText = 'PERINGATAN: Egyptian Pound sedang mengalami depresiasi tinggi akibat penurunan tajam kapal kargo Terusan Suez. Pilihlah opsi pembayaran di awal (advance payment) dan buffer risiko maksimal +5.0% guna meminimalisir kerugian kurs drastis saat kapal bersandar.';
        }
        adviceContainer.textContent = adviceText;

        // Initialize icons
        lucide.createIcons();
    }

    // Update threshold UI and alerts
    function updateAlertThreshold(slider) {
        const threshold = parseFloat(slider.value);
        document.getElementById('threshold-val').textContent = `${threshold.toFixed(1)}%`;
        renderTriggeredAlerts(threshold);
    }

    // Render active triggered alerts list
    function renderTriggeredAlerts(threshold) {
        const listContainer = document.getElementById('triggered-alerts-list');
        if (!listContainer) return;

        listContainer.innerHTML = '';
        let triggeredCount = 0;

        currenciesData.forEach(c => {
            const absChange = Math.abs(c.change);
            if (absChange >= threshold) {
                triggeredCount++;
                const flag = getFlagEmoji(c.code);
                const isDepresiasi = c.change < 0;
                
                const cardClass = isDepresiasi 
                    ? 'border-red-500/20 bg-red-950/10 text-red-400' 
                    : 'border-emerald-500/20 bg-emerald-950/10 text-emerald-400';
                
                const statusText = isDepresiasi ? 'Depresiasi Tajam' : 'Apresiasi Kuat';

                const alertDiv = document.createElement('div');
                alertDiv.className = `p-2.5 rounded-xl border text-[10px] leading-snug flex items-start gap-2 ${cardClass}`;
                alertDiv.innerHTML = `
                    <i data-lucide="${isDepresiasi ? 'alert-triangle' : 'info'}" class="w-3.5 h-3.5 shrink-0 mt-0.5"></i>
                    <div>
                        <div class="font-extrabold flex items-center gap-1">
                            <span>${flag} ${c.code}</span>
                            <span class="opacity-60 font-semibold">(${statusText})</span>
                        </div>
                        <p class="mt-0.5 opacity-80">
                            Perubahan ${c.change >= 0 ? '+' : ''}${c.change.toFixed(2)}% melebihi batas ${threshold.toFixed(1)}%.
                        </p>
                    </div>
                `;
                listContainer.appendChild(alertDiv);
            }
        });

        document.getElementById('triggered-count').textContent = triggeredCount;
        
        if (triggeredCount === 0) {
            listContainer.innerHTML = `
                <div class="text-center text-zinc-500 text-[10px] py-4">
                    Tidak ada fluktuasi melebihi batas ${threshold.toFixed(1)}%.
                </div>
            `;
        }
        
        lucide.createIcons();
    }

    // Run on DOM load
    window.addEventListener('DOMContentLoaded', () => {
        // Render sparklines on card components
        currenciesData.forEach(c => {
            // Flag emoji
            document.getElementById(`flag-${c.code}`).textContent = getFlagEmoji(c.code);

            const sparkColor = c.change >= 0 ? '#34d399' : '#f87171';
            document.getElementById(`sparkline-${c.code}`).innerHTML = generateSparkline(
                c.history, 
                80, 
                30, 
                sparkColor, 
                `spark-grad-${c.code}`
            );
        });

        // Render exchange rates table
        renderCurrencyTable();

        // Render initially triggered alerts (threshold 1.0)
        renderTriggeredAlerts(1.0);

        // Set initial active state (USD)
        selectCurrency('USD');

        // Re-draw chart on window resize for responsiveness
        window.addEventListener('resize', () => {
            const currency = currenciesData.find(c => c.code === activeCurrencyCode);
            if (currency) {
                renderMainChart(currency);
            }
        });
    });
</script>
@endsection
