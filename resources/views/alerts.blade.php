@extends('layouts.app')

@section('page_title', 'Pusat Peringatan & Keputusan')

@section('content')
<div class="flex-1 flex flex-col md:flex-row min-w-0 overflow-hidden h-full">

    <!-- Timeline Alerts List (Left Column) -->
    <div class="w-full md:w-3/5 border-r border-zinc-800 flex flex-col h-full bg-zinc-950/20">
        
        <!-- Daily Risk Summary Banner -->
        <div class="p-6 border-b border-zinc-800 bg-gradient-to-r from-red-950/10 to-amber-950/5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 shrink-0">
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 bg-red-500/10 border border-red-500/20 text-red-500 font-extrabold text-[8px] uppercase tracking-wider rounded-md animate-pulse">Status Operasi Tegang</span>
                    <span class="text-[10px] text-zinc-500 font-mono">Diperbarui: Hari ini, 21:52 WIB</span>
                </div>
                <h3 class="text-xs font-bold text-zinc-400 uppercase tracking-widest">Indeks Risiko Rantai Pasok</h3>
                <div class="flex items-baseline gap-2">
                    <strong class="text-2xl font-black text-red-500 tracking-tight">68 <span class="text-xs font-medium text-zinc-500">/ 100</span></strong>
                    <span class="text-[10px] text-red-400 font-semibold flex items-center gap-0.5 font-mono">
                        <i data-lucide="trending-up" class="w-3.5 h-3.5"></i> +4.2% (vs kemarin)
                    </span>
                </div>
            </div>
            <div class="max-w-xs text-[10px] text-zinc-500 leading-relaxed border-l-2 border-zinc-850 pl-3">
                <strong>Sorotan Hari Ini:</strong> 1 Pelabuhan Kritis (Suez), 1 Cuaca Ekstrem (Shanghai), dan gejolak kurs USD (+3.5%) mendominasi indeks risiko global. Disarankan mengaktifkan rute darat darurat.
            </div>
        </div>

        <!-- Summary Cards Header -->
        <div class="p-6 border-b border-zinc-800 space-y-4">
            <div class="grid grid-cols-4 gap-3">
                <div class="bg-zinc-900/40 border border-zinc-800 p-3 rounded-xl">
                    <span class="text-[9px] text-zinc-500 uppercase font-bold tracking-wider block">Total Aktif</span>
                    <span class="text-xl font-black text-zinc-100 block mt-1" id="stat-total">5</span>
                </div>
                <div class="bg-zinc-900/40 border border-zinc-800 p-3 rounded-xl border-l-red-500/50">
                    <span class="text-[9px] text-zinc-500 uppercase font-bold tracking-wider block flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Kritis
                    </span>
                    <span class="text-xl font-black text-red-500 block mt-1" id="stat-critical">2</span>
                </div>
                <div class="bg-zinc-900/40 border border-zinc-800 p-3 rounded-xl border-l-amber-500/50">
                    <span class="text-[9px] text-zinc-500 uppercase font-bold tracking-wider block flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Waspada
                    </span>
                    <span class="text-xl font-black text-amber-500 block mt-1" id="stat-warning">2</span>
                </div>
                <div class="bg-zinc-900/40 border border-zinc-800 p-3 rounded-xl border-l-sky-500/50">
                    <span class="text-[9px] text-zinc-500 uppercase font-bold tracking-wider block flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span> Info
                    </span>
                    <span class="text-xl font-black text-sky-400 block mt-1" id="stat-info">1</span>
                </div>
            </div>

            <!-- Filters -->
            <div class="flex flex-col gap-2.5">
                <div class="flex items-center gap-2 overflow-x-auto pb-1" id="category-filters">
                    <span class="text-[10px] text-zinc-500 font-bold uppercase tracking-wider shrink-0 mr-1">Kategori:</span>
                    <button onclick="filterCategory('all')" class="px-2.5 py-1 text-[10px] font-bold rounded-lg border border-amber-500/30 bg-amber-500/10 text-amber-500 transition shrink-0" data-cat="all">Semua</button>
                    <button onclick="filterCategory('cuaca')" class="px-2.5 py-1 text-[10px] font-bold rounded-lg border border-zinc-800 bg-zinc-900/50 text-zinc-400 hover:text-zinc-200 transition shrink-0" data-cat="cuaca">Cuaca</button>
                    <button onclick="filterCategory('geopolitik')" class="px-2.5 py-1 text-[10px] font-bold rounded-lg border border-zinc-800 bg-zinc-900/50 text-zinc-400 hover:text-zinc-200 transition shrink-0" data-cat="geopolitik">Geopolitik</button>
                    <button onclick="filterCategory('valas')" class="px-2.5 py-1 text-[10px] font-bold rounded-lg border border-zinc-800 bg-zinc-900/50 text-zinc-400 hover:text-zinc-200 transition shrink-0" data-cat="valas">Valas</button>
                    <button onclick="filterCategory('pelabuhan')" class="px-2.5 py-1 text-[10px] font-bold rounded-lg border border-zinc-800 bg-zinc-900/50 text-zinc-400 hover:text-zinc-200 transition shrink-0" data-cat="pelabuhan">Pelabuhan</button>
                </div>

                <div class="flex items-center gap-2 overflow-x-auto pb-1" id="level-filters">
                    <span class="text-[10px] text-zinc-500 font-bold uppercase tracking-wider shrink-0 mr-1">Tingkat:</span>
                    <button onclick="filterLevel('all')" class="px-2.5 py-1 text-[10px] font-bold rounded-lg border border-amber-500/30 bg-amber-500/10 text-amber-500 transition shrink-0" data-level="all">Semua Level</button>
                    <button onclick="filterLevel('critical')" class="px-2.5 py-1 text-[10px] font-bold rounded-lg border border-zinc-800 bg-zinc-900/50 text-zinc-400 hover:text-zinc-200 transition shrink-0" data-level="critical">Kritis</button>
                    <button onclick="filterLevel('warning')" class="px-2.5 py-1 text-[10px] font-bold rounded-lg border border-zinc-800 bg-zinc-900/50 text-zinc-400 hover:text-zinc-200 transition shrink-0" data-level="warning">Waspada</button>
                    <button onclick="filterLevel('info')" class="px-2.5 py-1 text-[10px] font-bold rounded-lg border border-zinc-800 bg-zinc-900/50 text-zinc-400 hover:text-zinc-200 transition shrink-0" data-level="info">Info</button>
                </div>
            </div>
        </div>

        <!-- Alert Feed List -->
        <div class="flex-1 overflow-y-auto p-6 space-y-4" id="alert-feed-list">
            @foreach($alerts as $alert)
            <div class="bg-zinc-900/35 border border-zinc-800/80 rounded-xl p-5 space-y-4 hover:border-zinc-700/60 transition-all cursor-pointer relative overflow-hidden alert-card" 
                 data-category="{{ $alert['category'] }}" 
                 data-level="{{ $alert['severity'] }}" 
                 id="alert-card-{{ $alert['id'] }}"
                 onclick="selectAlertForSimulation({{ $alert['id'] }})">
                
                <!-- Status Border Indicator -->
                <div class="absolute left-0 top-0 bottom-0 w-1 
                    {{ $alert['severity'] === 'critical' ? 'bg-red-500' : ($alert['severity'] === 'warning' ? 'bg-amber-500' : 'bg-sky-500') }}">
                </div>

                <!-- Card Header -->
                <div class="flex justify-between items-start gap-4">
                    <div class="flex items-center gap-2">
                        <span class="p-1.5 rounded-lg bg-zinc-900 border border-zinc-850 text-zinc-400">
                            <i data-lucide="{{ $alert['icon'] }}" class="w-3.5 h-3.5"></i>
                        </span>
                        <div>
                            <span class="text-[9px] font-bold uppercase tracking-wider text-zinc-500 block">{{ $alert['category_label'] }}</span>
                            <span class="text-[10px] font-medium text-zinc-300">{{ $alert['location'] }}</span>
                        </div>
                    </div>
                    <span class="text-[9px] font-mono text-zinc-600">{{ $alert['timestamp'] }}</span>
                </div>

                <!-- Content -->
                <div class="space-y-1.5">
                    <h4 class="text-xs font-extrabold text-zinc-200">{{ $alert['title'] }}</h4>
                    <p class="text-[10px] text-zinc-500 leading-relaxed">{{ $alert['description'] }}</p>
                </div>

                <!-- Mitigation Tip Block -->
                <div class="bg-zinc-950/50 border border-zinc-900 p-3 rounded-lg flex gap-2">
                    <i data-lucide="shield-alert" class="w-4 h-4 text-amber-500 shrink-0 mt-0.5 animate-pulse"></i>
                    <div>
                        <span class="text-[8px] text-zinc-500 uppercase font-black block tracking-wider">Rekomendasi Mitigasi</span>
                        <p class="text-[10px] text-zinc-400 font-medium leading-relaxed">{{ $alert['mitigation'] }}</p>
                    </div>
                </div>

                <!-- Footer Action Buttons -->
                <div class="flex gap-2 pt-1 border-t border-zinc-900 justify-end">
                    <button onclick="event.stopPropagation(); openAlertDetailModal({{ $alert['id'] }})" 
                            class="px-3 py-1.5 bg-zinc-900 hover:bg-zinc-800 text-[10px] font-bold text-zinc-300 rounded-lg transition flex items-center gap-1.5">
                        <i data-lucide="eye" class="w-3 h-3 text-sky-400"></i>
                        <span>Detail</span>
                    </button>
                    <button onclick="event.stopPropagation(); selectAlertForSimulation({{ $alert['id'] }})" 
                            class="px-3 py-1.5 bg-zinc-900 hover:bg-zinc-800 text-[10px] font-bold text-zinc-300 rounded-lg transition flex items-center gap-1.5">
                        <i data-lucide="calculator" class="w-3 h-3 text-amber-500"></i>
                        <span>Simulasi</span>
                    </button>
                    <button onclick="event.stopPropagation(); executeMitigation({{ $alert['id'] }})" 
                            class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-[10px] font-bold text-zinc-950 rounded-lg transition flex items-center gap-1.5"
                            id="mitigation-btn-{{ $alert['id'] }}">
                        <i data-lucide="play" class="w-3 h-3"></i>
                        <span>Terapkan</span>
                    </button>
                </div>
            </div>
            @endforeach

            <!-- Empty State Feed -->
            <div id="alert-feed-empty" class="hidden py-16 text-center space-y-3">
                <div class="w-12 h-12 rounded-full bg-zinc-900 border border-zinc-800 flex items-center justify-center mx-auto text-zinc-600">
                    <i data-lucide="bell-off" class="w-5 h-5"></i>
                </div>
                <div class="text-xs text-zinc-400 font-bold">Tidak ada peringatan aktif</div>
                <p class="text-[10px] text-zinc-600 max-w-xs mx-auto">Semua peringatan pada filter/tingkat ini telah diselesaikan atau dinonaktifkan.</p>
            </div>
        </div>
    </div>

    <!-- Decision Simulation Column (Right Column) -->
    <div class="w-full md:w-2/5 flex flex-col h-full bg-zinc-950/60 p-6 space-y-6 overflow-y-auto">
        <div class="space-y-1">
            <h3 class="text-sm font-black text-zinc-100 flex items-center gap-2">
                <i data-lucide="sliders" class="w-4 h-4 text-amber-500"></i>
                <span>Pusat Simulasi Keputusan</span>
            </h3>
            <p class="text-[10px] text-zinc-500 leading-relaxed">Simulasikan dampak keputusan taktis rantai pasok dan pilih jalur optimal berdasarkan prioritas biaya, waktu, dan sisa risiko.</p>
        </div>

        <!-- Quick Recommendations List -->
        <div class="bg-zinc-900/30 border border-zinc-800 rounded-xl p-4 space-y-3 shrink-0">
            <h4 class="text-[9px] font-black uppercase text-zinc-400 tracking-wider flex items-center gap-1.5">
                <i data-lucide="zap" class="w-3.5 h-3.5 text-amber-500 animate-pulse"></i>
                <span>Tindakan Rekomendasi Instan (AI-Driven)</span>
            </h4>
            <div class="space-y-2 text-[10px] text-zinc-400">
                <div class="flex items-center justify-between p-2 rounded bg-zinc-950/40 border border-zinc-900 hover:border-zinc-800 transition">
                    <span class="flex items-center gap-2">
                        <i data-lucide="cloud-lightning" class="w-3 h-3 text-red-500"></i>
                        <span>Shanghai: Tunda keberangkatan kapal</span>
                    </span>
                    <button onclick="executeMitigation(1)" id="quick-mit-1" class="text-amber-500 hover:text-amber-400 font-bold">Terapkan</button>
                </div>
                <div class="flex items-center justify-between p-2 rounded bg-zinc-950/40 border border-zinc-900 hover:border-zinc-800 transition">
                    <span class="flex items-center gap-2">
                        <i data-lucide="globe-2" class="w-3 h-3 text-red-500"></i>
                        <span>Suez: Alihkan rute memutar Cape</span>
                    </span>
                    <button onclick="executeMitigation(2)" id="quick-mit-2" class="text-amber-500 hover:text-amber-400 font-bold">Terapkan</button>
                </div>
                <div class="flex items-center justify-between p-2 rounded bg-zinc-950/40 border border-zinc-900 hover:border-zinc-800 transition">
                    <span class="flex items-center gap-2">
                        <i data-lucide="coins" class="w-3 h-3 text-amber-500"></i>
                        <span>Valas: Hedging Forward Contract</span>
                    </span>
                    <button onclick="executeMitigation(3)" id="quick-mit-3" class="text-amber-500 hover:text-amber-400 font-bold">Terapkan</button>
                </div>
                <div class="flex items-center justify-between p-2 rounded bg-zinc-950/40 border border-zinc-900 hover:border-zinc-800 transition">
                    <span class="flex items-center gap-2">
                        <i data-lucide="anchor" class="w-3 h-3 text-amber-500"></i>
                        <span>LAX: Alihkan kargo ke Oakland</span>
                    </span>
                    <button onclick="executeMitigation(4)" id="quick-mit-4" class="text-amber-500 hover:text-amber-400 font-bold">Terapkan</button>
                </div>
            </div>
        </div>

        <!-- Tab Selectors -->
        <div class="flex border-b border-zinc-850 shrink-0">
            <button onclick="switchTab('simulasi')" id="tab-btn-simulasi" class="flex-1 py-2.5 text-center text-[10px] uppercase tracking-wider font-extrabold border-b-2 border-amber-500 text-amber-500 transition">
                Simulasi Keputusan
            </button>
            <button onclick="switchTab('pengaturan')" id="tab-btn-pengaturan" class="flex-1 py-2.5 text-center text-[10px] uppercase tracking-wider font-extrabold border-b-2 border-transparent text-zinc-500 hover:text-zinc-300 transition">
                Pengaturan Notifikasi
            </button>
        </div>

        <!-- Tab Content: Decision Simulation -->
        <div id="tab-content-simulasi" class="flex-1 flex flex-col min-h-0 space-y-6">
            <!-- Simulation Placeholder (Default State) -->
            <div id="sim-placeholder" class="flex-1 flex flex-col items-center justify-center py-20 text-center space-y-4 border border-dashed border-zinc-800/80 rounded-2xl bg-zinc-900/10">
            <div class="w-14 h-14 rounded-full bg-zinc-900 border border-zinc-800 flex items-center justify-center text-zinc-500 shadow-inner">
                <i data-lucide="brain-circuit" class="w-6 h-6 text-zinc-500"></i>
            </div>
            <div class="space-y-1">
                <h4 class="text-xs font-extrabold text-zinc-400">Pilih Peringatan Aktif</h4>
                <p class="text-[10px] text-zinc-600 max-w-[240px] leading-relaxed mx-auto">Klik tombol "Simulasi" pada kartu peringatan di sebelah kiri untuk memuat alternatif keputusan bisnis.</p>
            </div>
        </div>

        <!-- Simulation Widget Container (Active State) -->
        <div id="sim-container" class="hidden space-y-5">
            
            <!-- Loaded Alert Summary Card -->
            <div class="bg-zinc-900/50 border border-zinc-800 rounded-xl p-4 space-y-2 relative overflow-hidden">
                <div id="sim-alert-level-bar" class="absolute left-0 top-0 bottom-0 w-1"></div>
                <div class="flex items-center gap-2 text-zinc-500 text-[9px] uppercase font-bold tracking-wider">
                    <span id="sim-alert-category">-</span>
                    <span>•</span>
                    <span id="sim-alert-location">-</span>
                </div>
                <h4 class="text-xs font-extrabold text-zinc-200" id="sim-alert-title">-</h4>
            </div>

            <!-- Priority Driver Selector -->
            <div class="space-y-2">
                <label class="text-[9px] text-zinc-500 uppercase font-black tracking-wider block">Faktor Prioritas Anda</label>
                <div class="grid grid-cols-3 gap-2">
                    <button onclick="changePriorityDriver('cost')" id="driver-cost" class="py-2 px-3 text-[10px] font-bold rounded-lg border border-amber-500/30 bg-amber-500/10 text-amber-500 text-center transition flex flex-col items-center gap-1">
                        <i data-lucide="dollar-sign" class="w-3.5 h-3.5"></i>
                        <span>Biaya Terendah</span>
                    </button>
                    <button onclick="changePriorityDriver('time')" id="driver-time" class="py-2 px-3 text-[10px] font-bold rounded-lg border border-zinc-800 bg-zinc-900/50 text-zinc-400 text-center hover:text-zinc-200 transition flex flex-col items-center gap-1">
                        <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                        <span>Waktu Tercepat</span>
                    </button>
                    <button onclick="changePriorityDriver('risk')" id="driver-risk" class="py-2 px-3 text-[10px] font-bold rounded-lg border border-zinc-800 bg-zinc-900/50 text-zinc-400 text-center hover:text-zinc-200 transition flex flex-col items-center gap-1">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                        <span>Risiko Terkecil</span>
                    </button>
                </div>
            </div>

            <!-- Alternatives Options Selector -->
            <div class="space-y-3">
                <label class="text-[9px] text-zinc-500 uppercase font-black tracking-wider block">Alternatif Keputusan Taktis</label>
                
                <!-- Option 1 Card -->
                <div onclick="selectAlternative(0)" id="alt-card-0" class="bg-zinc-900/20 border border-zinc-800 rounded-xl p-4 space-y-3 cursor-pointer hover:border-zinc-700 transition">
                    <div class="flex justify-between items-start">
                        <div class="flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full bg-zinc-850 flex items-center justify-center text-[10px] font-extrabold text-zinc-300" id="alt-label-0">A</span>
                            <h5 class="text-xs font-bold text-zinc-300" id="alt-title-0">-</h5>
                        </div>
                        <span class="hidden text-[9px] font-black uppercase bg-emerald-500/10 text-emerald-500 border border-emerald-500/20 px-1.5 py-0.5 rounded" id="alt-badge-0">Rekomendasi</span>
                    </div>
                    
                    <!-- Metrics Compare bars -->
                    <div class="space-y-2 text-[9px]">
                        <div>
                            <div class="flex justify-between text-zinc-400 mb-1">
                                <span>Biaya Tambahan (Cost)</span>
                                <span class="font-bold font-mono text-zinc-200" id="alt-cost-val-0">-$0</span>
                            </div>
                            <div class="w-full bg-zinc-950 h-1.5 rounded-full overflow-hidden">
                                <div class="bg-red-500 h-full rounded-full transition-all duration-500" id="alt-cost-bar-0" style="width: 0%;"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-zinc-400 mb-1">
                                <span>Keterlambatan Transit (Time)</span>
                                <span class="font-bold font-mono text-zinc-200" id="alt-time-val-0">+0 hari</span>
                            </div>
                            <div class="w-full bg-zinc-950 h-1.5 rounded-full overflow-hidden">
                                <div class="bg-amber-500 h-full rounded-full transition-all duration-500" id="alt-time-bar-0" style="width: 0%;"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-zinc-400 mb-1">
                                <span>Estimasi Sisa Risiko (Residual Risk)</span>
                                <span class="font-bold font-mono text-zinc-200" id="alt-risk-val-0">0%</span>
                            </div>
                            <div class="w-full bg-zinc-950 h-1.5 rounded-full overflow-hidden">
                                <div class="bg-sky-500 h-full rounded-full transition-all duration-500" id="alt-risk-bar-0" style="width: 0%;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Option 2 Card -->
                <div onclick="selectAlternative(1)" id="alt-card-1" class="bg-zinc-900/20 border border-zinc-800 rounded-xl p-4 space-y-3 cursor-pointer hover:border-zinc-700 transition">
                    <div class="flex justify-between items-start">
                        <div class="flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full bg-zinc-850 flex items-center justify-center text-[10px] font-extrabold text-zinc-300" id="alt-label-1">B</span>
                            <h5 class="text-xs font-bold text-zinc-300" id="alt-title-1">-</h5>
                        </div>
                        <span class="hidden text-[9px] font-black uppercase bg-emerald-500/10 text-emerald-500 border border-emerald-500/20 px-1.5 py-0.5 rounded" id="alt-badge-1">Rekomendasi</span>
                    </div>
                    
                    <!-- Metrics Compare bars -->
                    <div class="space-y-2 text-[9px]">
                        <div>
                            <div class="flex justify-between text-zinc-400 mb-1">
                                <span>Biaya Tambahan (Cost)</span>
                                <span class="font-bold font-mono text-zinc-200" id="alt-cost-val-1">-$0</span>
                            </div>
                            <div class="w-full bg-zinc-950 h-1.5 rounded-full overflow-hidden">
                                <div class="bg-red-500 h-full rounded-full transition-all duration-500" id="alt-cost-bar-1" style="width: 0%;"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-zinc-400 mb-1">
                                <span>Keterlambatan Transit (Time)</span>
                                <span class="font-bold font-mono text-zinc-200" id="alt-time-val-1">+0 hari</span>
                            </div>
                            <div class="w-full bg-zinc-950 h-1.5 rounded-full overflow-hidden">
                                <div class="bg-amber-500 h-full rounded-full transition-all duration-500" id="alt-time-bar-1" style="width: 0%;"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-zinc-400 mb-1">
                                <span>Estimasi Sisa Risiko (Residual Risk)</span>
                                <span class="font-bold font-mono text-zinc-200" id="alt-risk-val-1">0%</span>
                            </div>
                            <div class="w-full bg-zinc-950 h-1.5 rounded-full overflow-hidden">
                                <div class="bg-sky-500 h-full rounded-full transition-all duration-500" id="alt-risk-bar-1" style="width: 0%;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Option 3 Card -->
                <div onclick="selectAlternative(2)" id="alt-card-2" class="bg-zinc-900/20 border border-zinc-800 rounded-xl p-4 space-y-3 cursor-pointer hover:border-zinc-700 transition">
                    <div class="flex justify-between items-start">
                        <div class="flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full bg-zinc-850 flex items-center justify-center text-[10px] font-extrabold text-zinc-300" id="alt-label-2">C</span>
                            <h5 class="text-xs font-bold text-zinc-300" id="alt-title-2">-</h5>
                        </div>
                        <span class="hidden text-[9px] font-black uppercase bg-emerald-500/10 text-emerald-500 border border-emerald-500/20 px-1.5 py-0.5 rounded" id="alt-badge-2">Rekomendasi</span>
                    </div>
                    
                    <!-- Metrics Compare bars -->
                    <div class="space-y-2 text-[9px]">
                        <div>
                            <div class="flex justify-between text-zinc-400 mb-1">
                                <span>Biaya Tambahan (Cost)</span>
                                <span class="font-bold font-mono text-zinc-200" id="alt-cost-val-2">-$0</span>
                            </div>
                            <div class="w-full bg-zinc-950 h-1.5 rounded-full overflow-hidden">
                                <div class="bg-red-500 h-full rounded-full transition-all duration-500" id="alt-cost-bar-2" style="width: 0%;"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-zinc-400 mb-1">
                                <span>Keterlambatan Transit (Time)</span>
                                <span class="font-bold font-mono text-zinc-200" id="alt-time-val-2">+0 hari</span>
                            </div>
                            <div class="w-full bg-zinc-950 h-1.5 rounded-full overflow-hidden">
                                <div class="bg-amber-500 h-full rounded-full transition-all duration-500" id="alt-time-bar-2" style="width: 0%;"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-zinc-400 mb-1">
                                <span>Estimasi Sisa Risiko (Residual Risk)</span>
                                <span class="font-bold font-mono text-zinc-200" id="alt-risk-val-2">0%</span>
                            </div>
                            <div class="w-full bg-zinc-950 h-1.5 rounded-full overflow-hidden">
                                <div class="bg-sky-500 h-full rounded-full transition-all duration-500" id="alt-risk-bar-2" style="width: 0%;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Simulation Recommendation Conclusion -->
            <div class="bg-emerald-500/10 border border-emerald-500/20 rounded-xl p-4 flex gap-3">
                <i data-lucide="award" class="w-5 h-5 text-emerald-500 shrink-0"></i>
                <div class="space-y-1">
                    <span class="text-[9px] text-emerald-500 font-black uppercase tracking-wider block">Kesimpulan Rekomendasi</span>
                    <p class="text-[10px] text-zinc-300 leading-relaxed" id="sim-recommendation-text">Sistem merekomendasikan pilihan ini karena memenuhi aspek efisiensi optimum.</p>
                </div>
            </div>

            <button onclick="applySimulatedAlternative()" 
                    class="w-full bg-amber-500 hover:bg-amber-600 text-zinc-950 text-xs font-bold py-3 rounded-xl border border-amber-600 shadow-lg shadow-amber-950/20 transition flex items-center justify-center gap-2">
                <i data-lucide="check-circle" class="w-4 h-4"></i>
                <span>Terapkan Keputusan Terpilih</span>
            </button>
        </div>
        </div> <!-- End of tab-content-simulasi -->

        <!-- Tab Content: Notification Settings -->
        <div id="tab-content-pengaturan" class="hidden space-y-6">
            <div class="space-y-4">
                <h4 class="text-[9px] font-black uppercase text-zinc-500 tracking-wider">Saluran Pengiriman Peringatan</h4>
                
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3.5 bg-zinc-900/20 border border-zinc-800 rounded-xl">
                        <div>
                            <span class="text-xs font-bold text-zinc-300 block">Notifikasi Email</span>
                            <span class="text-[9.5px] text-zinc-500">Kirim laporan ringkasan risiko harian ke alamat terdaftar.</span>
                        </div>
                        <!-- Toggle Switch -->
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" checked class="sr-only peer">
                            <div class="w-9 h-5 bg-zinc-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-[14px] after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-zinc-400 peer-checked:after:bg-zinc-950 after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-amber-500"></div>
                        </label>
                    </div>

                    <div class="flex items-center justify-between p-3.5 bg-zinc-900/20 border border-zinc-800 rounded-xl">
                        <div>
                            <span class="text-xs font-bold text-zinc-300 block">SMS / Telegram Darurat</span>
                            <span class="text-[9.5px] text-zinc-500">Kirim alarm peringatan kritis langsung ke ponsel operator.</span>
                        </div>
                        <!-- Toggle Switch -->
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer">
                            <div class="w-9 h-5 bg-zinc-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-[14px] after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-zinc-400 peer-checked:after:bg-zinc-950 after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-amber-500"></div>
                        </label>
                    </div>

                    <div class="flex items-center justify-between p-3.5 bg-zinc-900/20 border border-zinc-800 rounded-xl">
                        <div>
                            <span class="text-xs font-bold text-zinc-300 block">Sinyal Peta & Panel Web</span>
                            <span class="text-[9.5px] text-zinc-500">Aktifkan efek pulsing denyut pin peta pada dashboard.</span>
                        </div>
                        <!-- Toggle Switch -->
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" checked class="sr-only peer">
                            <div class="w-9 h-5 bg-zinc-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-[14px] after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-zinc-400 peer-checked:after:bg-zinc-950 after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-amber-500"></div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Threshold Sliders -->
            <div class="space-y-4 pt-4 border-t border-zinc-900">
                <h4 class="text-[9px] font-black uppercase text-zinc-500 tracking-wider">Batas Ambang Pemicu Alarm (Thresholds)</h4>

                <div class="space-y-4">
                    <!-- Slider 1 -->
                    <div class="space-y-2 bg-zinc-900/10 border border-zinc-850 p-4 rounded-xl">
                        <div class="flex justify-between text-[10px]">
                            <span class="font-bold text-zinc-300">Kecepatan Angin Maksimal (Cuaca)</span>
                            <span class="font-extrabold text-amber-500 font-mono" id="val-thr-wind">35 knot</span>
                        </div>
                        <input type="range" min="10" max="100" value="35" oninput="updateThresholdValue('wind', this.value)" class="w-full h-1 bg-zinc-800 rounded-lg appearance-none cursor-pointer accent-amber-500">
                        <div class="flex justify-between text-[8px] text-zinc-600 font-mono">
                            <span>10 knot</span>
                            <span>100 knot</span>
                        </div>
                    </div>

                    <!-- Slider 2 -->
                    <div class="space-y-2 bg-zinc-900/10 border border-zinc-850 p-4 rounded-xl">
                        <div class="flex justify-between text-[10px]">
                            <span class="font-bold text-zinc-300">Waktu Dwelling Pelabuhan (Logistik)</span>
                            <span class="font-extrabold text-amber-500 font-mono" id="val-thr-port">3.0 hari</span>
                        </div>
                        <input type="range" min="1" max="10" step="0.5" value="3.0" oninput="updateThresholdValue('port', this.value)" class="w-full h-1 bg-zinc-800 rounded-lg appearance-none cursor-pointer accent-amber-500">
                        <div class="flex justify-between text-[8px] text-zinc-600 font-mono">
                            <span>1.0 hari</span>
                            <span>10.0 hari</span>
                        </div>
                    </div>

                    <!-- Slider 3 -->
                    <div class="space-y-2 bg-zinc-900/10 border border-zinc-850 p-4 rounded-xl">
                        <div class="flex justify-between text-[10px]">
                            <span class="font-bold text-zinc-300">Fluktuasi Harian Kurs Valas (Moneter)</span>
                            <span class="font-extrabold text-amber-500 font-mono" id="val-thr-currency">2.5%</span>
                        </div>
                        <input type="range" min="0.5" max="10" step="0.1" value="2.5" oninput="updateThresholdValue('currency', this.value)" class="w-full h-1 bg-zinc-800 rounded-lg appearance-none cursor-pointer accent-amber-500">
                        <div class="flex justify-between text-[8px] text-zinc-600 font-mono">
                            <span>0.5%</span>
                            <span>10.0%</span>
                        </div>
                    </div>

                    <!-- Slider 4 -->
                    <div class="space-y-2 bg-zinc-900/10 border border-zinc-850 p-4 rounded-xl">
                        <div class="flex justify-between text-[10px]">
                            <span class="font-bold text-zinc-300">Skor Risiko Geopolitik (Keamanan)</span>
                            <span class="font-extrabold text-amber-500 font-mono" id="val-thr-risk">70 / 100</span>
                        </div>
                        <input type="range" min="10" max="100" value="70" oninput="updateThresholdValue('risk', this.value)" class="w-full h-1 bg-zinc-800 rounded-lg appearance-none cursor-pointer accent-amber-500">
                        <div class="flex justify-between text-[8px] text-zinc-600 font-mono">
                            <span>10</span>
                            <span>100</span>
                        </div>
                    </div>
                </div>
            </div>

            <button onclick="saveNotificationSettings()" 
                    class="w-full bg-zinc-900 hover:bg-zinc-850 text-zinc-200 text-xs font-bold py-3 rounded-xl border border-zinc-800 transition flex items-center justify-center gap-2">
                <i data-lucide="save" class="w-4 h-4"></i>
                <span>Simpan Batas Threshold</span>
            </button>
        </div>
    </div>
</div>

<!-- Mitigation Confirmation Modal -->
<div id="confirm-modal" class="fixed inset-0 bg-black/80 flex items-center justify-center hidden z-[1000] p-4 backdrop-blur-sm">
    <div class="bg-zinc-950 border border-zinc-800 w-full max-w-sm rounded-2xl p-6 space-y-4 text-center">
        <div class="w-12 h-12 rounded-full bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center mx-auto text-emerald-500">
            <i data-lucide="shield-check" class="w-6 h-6"></i>
        </div>
        <div class="space-y-1">
            <h4 class="text-sm font-extrabold text-zinc-100">Mitigasi Berhasil Diterapkan</h4>
            <p class="text-[10px] text-zinc-500 leading-relaxed">Keputusan taktis telah didaftarkan ke log operasi rantai pasok. Status peringatan diubah menjadi "Resolved".</p>
        </div>
        <button onclick="closeConfirmModal()" class="w-full bg-zinc-900 hover:bg-zinc-800 text-zinc-300 text-xs font-bold py-2.5 rounded-xl border border-zinc-800 transition">
            Selesai
        </button>
    </div>
</div>

<!-- Alert Detail Modal -->
<div id="alert-detail-modal" class="fixed inset-0 bg-black/80 flex items-center justify-center hidden z-[1000] p-4 backdrop-blur-sm">
    <div class="bg-zinc-950 border border-zinc-800 w-full max-w-md rounded-2xl p-6 space-y-5 relative">
        <button onclick="closeAlertDetailModal()" class="absolute right-4 top-4 text-zinc-500 hover:text-zinc-300">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>

        <div class="space-y-1">
            <div class="flex items-center gap-2">
                <span class="text-[9px] font-black uppercase tracking-wider px-2 py-0.5 rounded text-zinc-950" id="detail-modal-badge">-</span>
                <span class="text-[10px] text-zinc-500 font-mono" id="detail-modal-time">-</span>
            </div>
            <h3 class="text-sm font-black text-zinc-100" id="detail-modal-title">-</h3>
            <p class="text-[10px] text-zinc-500 font-mono" id="detail-modal-location">-</p>
        </div>

        <!-- Description -->
        <div class="space-y-1.5 pt-3 border-t border-zinc-900">
            <h4 class="text-[9px] font-bold text-zinc-400 uppercase tracking-wider">Deskripsi Lengkap Gangguan</h4>
            <p class="text-[10.5px] text-zinc-400 leading-relaxed font-sans" id="detail-modal-desc">-</p>
        </div>

        <!-- Recommendation -->
        <div class="bg-amber-500/10 border border-amber-500/20 p-3.5 rounded-xl space-y-1">
            <span class="text-amber-500 block uppercase font-bold tracking-wider text-[8px]">Rekomendasi Kontinjensi</span>
            <p class="text-[10.5px] text-zinc-300 leading-relaxed font-medium font-sans" id="detail-modal-mitigation">-</p>
        </div>

        <div class="pt-3 border-t border-zinc-900 grid grid-cols-2 gap-4 text-[9px] text-zinc-550">
            <div>
                <span class="block text-zinc-500 uppercase font-black tracking-wider">Status Respon</span>
                <strong class="text-zinc-400" id="detail-modal-status">Menunggu Tindakan</strong>
            </div>
            <div>
                <span class="block text-zinc-500 uppercase font-black tracking-wider">Otoritas Terkait</span>
                <strong class="text-zinc-400">Global Supply Chain Command Center</strong>
            </div>
        </div>

        <div class="flex gap-3">
            <button onclick="closeAlertDetailModal()" class="flex-1 bg-zinc-900 hover:bg-zinc-800 text-zinc-300 text-xs font-bold py-2.5 rounded-xl border border-zinc-800 transition">
                Tutup Detail
            </button>
            <button onclick="applyMitigationFromDetailModal()" class="flex-1 bg-amber-500 hover:bg-amber-600 text-zinc-950 text-xs font-bold py-2.5 rounded-xl border border-amber-600 transition" id="detail-modal-action-btn">
                Terapkan Mitigasi
            </button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const alertsData = @json($alerts);
    let selectedCategoryId = 'all';
    let selectedLevelId = 'all';
    let activeAlertIdForSim = null;
    let selectedAlternativeIndex = 0;
    let currentPriorityDriver = 'cost';

    // Mock scenario alternatives for simulation
    const simulationScenarios = {
        1: [ // Topan CNSHA
            {
                title: 'Opsi A: Alihkan Kapal ke Selat Sunda',
                cost: 25000,
                costPct: 40,
                time: 3,
                timePct: 35,
                risk: 10,
                riskPct: 10,
                description: 'Mengalihkan rute kapal menghindari daerah badai melalui jalur alternatif. Menambah biaya bahan bakar tetapi menjaga risiko kerusakan barang tetap sangat rendah.'
            },
            {
                title: 'Opsi B: Tunda Keberangkatan & Tunggu Badai Mereda',
                cost: 5000,
                costPct: 10,
                time: 5,
                timePct: 60,
                risk: 15,
                riskPct: 15,
                description: 'Menunggu di area sandar aman sampai kecepatan angin di bawah batas kritis. Menghemat biaya operasional rute tetapi menambah waktu delay transit kargo.'
            },
            {
                title: 'Opsi C: Lanjutkan Pelayaran dengan Pengamanan Ekstra',
                cost: 15000,
                costPct: 25,
                time: 1,
                timePct: 10,
                risk: 80,
                riskPct: 80,
                description: 'Memaksakan kapal berlayar melalui batas aman dengan pengawasan cuaca taktis harian. Risiko kerusakan kapal dan kargo sangat tinggi akibat angin kencang.'
            }
        ],
        2: [ // Terusan Suez geopolitik
            {
                title: 'Opsi A: Alihkan Rute Melalui Tanjung Harapan',
                cost: 45000,
                costPct: 60,
                time: 10,
                timePct: 85,
                risk: 5,
                riskPct: 5,
                description: 'Rute memutar melewati ujung selatan Afrika. Menghindari total zona bahaya keamanan dengan biaya bahan bakar tinggi dan waktu tempuh lama.'
            },
            {
                title: 'Opsi B: Konvoi Taktis Bersama Pengawalan Militer',
                cost: 15000,
                costPct: 25,
                time: 3,
                timePct: 30,
                risk: 45,
                riskPct: 45,
                description: 'Memasuki Terusan Suez secara berkelompok menunggu pengawalan korvet patroli bersenjata. Sisa risiko serangan asimetris masih sedang.'
            },
            {
                title: 'Opsi C: Batalkan Pengapalan Regional & Beli Sourcing Domestik',
                cost: 95000,
                costPct: 95,
                time: 2,
                timePct: 20,
                risk: 0,
                riskPct: 0,
                description: 'Membatalkan kontrak pengapalan laut regional dan beralih ke pemasok lokal darurat. Risiko nol, waktu cepat, namun biaya premi pembelian bahan baku lokal sangat mahal.'
            }
        ],
        3: [ // Valas USD
            {
                title: 'Opsi A: Aktifkan Kontrak Forward Kurs Mengikat',
                cost: 3500,
                costPct: 15,
                time: 0,
                timePct: 0,
                risk: 5,
                riskPct: 5,
                description: 'Mengunci nilai tukar dengan bank di Rp 16.400 untuk pembayaran 30 hari depan. Menjamin stabilitas harga dengan biaya fee administrasi minimal.'
            },
            {
                title: 'Opsi B: Konversi Transaksi ke Mata Uang Rupiah (IDR)',
                cost: 12000,
                costPct: 50,
                time: 0,
                timePct: 0,
                risk: 10,
                riskPct: 10,
                description: 'Meminta re-negosiasi invoice dengan partner agar ditagihkan dalam IDR. Biaya restrukturisasi tagihan tinggi namun menghilangkan risiko valas selamanya.'
            },
            {
                title: 'Opsi C: Tunda Pembayaran Menunggu Kurs Spot Kembali Normal',
                cost: 0,
                costPct: 0,
                time: 15,
                timePct: 50,
                risk: 75,
                riskPct: 75,
                description: 'Menangguhkan pembayaran invoice sampai bulan depan dengan harapan pasar bergejolak kembali normal. Risiko denda penalti keterlambatan dan risiko nilai tukar bertambah tinggi.'
            }
        ],
        4: [ // Kemacetan USLAX
            {
                title: 'Opsi A: Alihkan Bongkar Muat ke Port of Oakland',
                cost: 18000,
                costPct: 30,
                time: 2,
                timePct: 25,
                risk: 15,
                riskPct: 15,
                description: 'Mengarahkan kapal sandar di Oakland dan mentransfer kargo menggunakan truk ekspres ke Los Angeles. Mengurangi waktu antrean pelabuhan secara signifikan.'
            },
            {
                title: 'Opsi B: Gunakan Kereta Darat Pedalaman (Intermodal)',
                cost: 25000,
                costPct: 45,
                time: 4,
                timePct: 40,
                risk: 10,
                riskPct: 10,
                description: 'Mengirim kargo melalui koridor rel intermodal pedalaman langsung ke gudang distribusi regional. Biaya logistik kereta api sedang dengan ketepatan waktu baik.'
            },
            {
                title: 'Opsi C: Tetap Mengikuti Antrean Kapal Sandar (Status Quo)',
                cost: 6000,
                costPct: 12,
                time: 8,
                timePct: 75,
                risk: 40,
                riskPct: 40,
                description: 'Menunggu giliran alokasi slot dermaga di pelabuhan Los Angeles. Biaya operasional rendah namun waktu transit molor panjang dan berisiko denda keterlambatan pembeli.'
            }
        ],
        5: [ // Kabut DEHAM
            {
                title: 'Opsi A: Alihkan Bongkar Muat ke Port of Rotterdam',
                cost: 14000,
                costPct: 35,
                time: 1.5,
                timePct: 25,
                risk: 10,
                riskPct: 10,
                description: 'Mengalihkan rute feeder regional ke Rotterdam dan mendistribusikan ulang via jalur darat Eropa Utara.'
            },
            {
                title: 'Opsi B: Tunda Pelayaran Feeder Regional',
                cost: 3000,
                costPct: 10,
                time: 2.5,
                timePct: 40,
                risk: 15,
                riskPct: 15,
                description: 'Menangguhkan pergerakan kapal feeder sampai kabut tebal mereda di esok pagi.'
            },
            {
                title: 'Opsi C: Lanjutkan Pelayaran dengan Panduan Radar Taktis',
                cost: 8000,
                costPct: 20,
                time: 0.5,
                timePct: 10,
                risk: 60,
                riskPct: 60,
                description: 'Berlayar dengan kecepatan lambat (dead slow ahead) menggunakan radar navigasi laut intensif. Risiko tabrakan di muara sungai cukup tinggi.'
            }
        ]
    };

    // Filter Category Action
    function filterCategory(category) {
        selectedCategoryId = category;
        
        // Update active filter button styling
        const buttons = document.querySelectorAll('#category-filters button');
        buttons.forEach(btn => {
            if (btn.getAttribute('data-cat') === category) {
                btn.className = "px-2.5 py-1 text-[10px] font-bold rounded-lg border border-amber-500/30 bg-amber-500/10 text-amber-500 transition shrink-0";
            } else {
                btn.className = "px-2.5 py-1 text-[10px] font-bold rounded-lg border border-zinc-800 bg-zinc-900/50 text-zinc-400 hover:text-zinc-200 transition shrink-0";
            }
        });

        applyFilters();
    }

    // Filter Level Action
    function filterLevel(level) {
        selectedLevelId = level;
        
        // Update active filter button styling
        const buttons = document.querySelectorAll('#level-filters button');
        buttons.forEach(btn => {
            if (btn.getAttribute('data-level') === level) {
                btn.className = "px-2.5 py-1 text-[10px] font-bold rounded-lg border border-amber-500/30 bg-amber-500/10 text-amber-500 transition shrink-0";
            } else {
                btn.className = "px-2.5 py-1 text-[10px] font-bold rounded-lg border border-zinc-800 bg-zinc-900/50 text-zinc-400 hover:text-zinc-200 transition shrink-0";
            }
        });

        applyFilters();
    }

    // Apply combined filters to the alert list
    function applyFilters() {
        const cards = document.querySelectorAll('.alert-card');
        let visibleCount = 0;

        cards.forEach(card => {
            const cat = card.getAttribute('data-category');
            const lvl = card.getAttribute('data-level');
            
            const matchCat = (selectedCategoryId === 'all' || cat === selectedCategoryId);
            const matchLvl = (selectedLevelId === 'all' || lvl === selectedLevelId);

            if (matchCat && matchLvl) {
                card.classList.remove('hidden');
                visibleCount++;
            } else {
                card.classList.add('hidden');
            }
        });

        // Toggle Empty Feed State
        const emptyState = document.getElementById('alert-feed-empty');
        if (visibleCount === 0) {
            emptyState.classList.remove('hidden');
        } else {
            emptyState.classList.add('hidden');
        }
    }

    // Select Alert for Simulation
    function selectAlertForSimulation(id) {
        activeAlertIdForSim = id;
        const alert = alertsData.find(a => a.id === id);
        if (!alert) return;

        // Toggle active visual card outline
        const cards = document.querySelectorAll('.alert-card');
        cards.forEach(c => {
            if (c.id === `alert-card-${id}`) {
                c.classList.add('border-amber-500/40', 'bg-zinc-900/60');
            } else {
                c.classList.remove('border-amber-500/40', 'bg-zinc-900/60');
            }
        });

        // Hide placeholder and show simulation content
        document.getElementById('sim-placeholder').classList.add('hidden');
        document.getElementById('sim-container').classList.remove('hidden');

        // Populate summary
        const levelBar = document.getElementById('sim-alert-level-bar');
        levelBar.className = `absolute left-0 top-0 bottom-0 w-1 ${alert.severity === 'critical' ? 'bg-red-500' : (alert.severity === 'warning' ? 'bg-amber-500' : 'bg-sky-500')}`;
        
        document.getElementById('sim-alert-category').textContent = alert.category_label;
        document.getElementById('sim-alert-location').textContent = alert.location;
        document.getElementById('sim-alert-title').textContent = alert.title;

        // Populate alternatives options
        const alternatives = simulationScenarios[id];
        if (alternatives && alternatives.length === 3) {
            for (let i = 0; i < 3; i++) {
                const alt = alternatives[i];
                document.getElementById(`alt-title-${i}`).textContent = alt.title;
                document.getElementById(`alt-cost-val-${i}`).textContent = `-$${alt.cost.toLocaleString()}`;
                document.getElementById(`alt-time-val-${i}`).textContent = `+${alt.time} hari`;
                document.getElementById(`alt-risk-val-${i}`).textContent = `${alt.risk}%`;

                // Set progress bar widths
                document.getElementById(`alt-cost-bar-${i}`).style.width = `${alt.costPct}%`;
                document.getElementById(`alt-time-bar-${i}`).style.width = `${alt.timePct}%`;
                document.getElementById(`alt-risk-bar-${i}`).style.width = `${alt.riskPct}%`;
            }
        }

        // Calculate and apply system recommendation
        evaluateRecommendation();
        
        // Select Alternative 0 (first) by default on load
        selectAlternative(0);
    }

    // Change Priority driver (Cost-driven, Time-driven, Risk-driven)
    function changePriorityDriver(driver) {
        currentPriorityDriver = driver;

        // Update driver button UI
        const drivers = ['cost', 'time', 'risk'];
        drivers.forEach(d => {
            const btn = document.getElementById(`driver-${d}`);
            if (d === driver) {
                btn.className = "py-2 px-3 text-[10px] font-bold rounded-lg border border-amber-500/30 bg-amber-500/10 text-amber-500 text-center transition flex flex-col items-center gap-1";
            } else {
                btn.className = "py-2 px-3 text-[10px] font-bold rounded-lg border border-zinc-800 bg-zinc-900/50 text-zinc-400 text-center hover:text-zinc-200 transition flex flex-col items-center gap-1";
            }
        });

        // Recalculate recommendation
        evaluateRecommendation();
    }

    // Evaluate Recommendation based on the priority driver
    function evaluateRecommendation() {
        if (!activeAlertIdForSim) return;
        const alternatives = simulationScenarios[activeAlertIdForSim];
        if (!alternatives) return;

        let bestIndex = 0;
        let bestText = "";

        if (currentPriorityDriver === 'cost') {
            // Find lowest cost
            let minCost = Infinity;
            alternatives.forEach((alt, idx) => {
                if (alt.cost < minCost) {
                    minCost = alt.cost;
                    bestIndex = idx;
                }
            });
            bestText = `Opsi ${String.fromCharCode(65 + bestIndex)} adalah yang termurah dengan penghematan anggaran logistik maksimum (total pengeluaran tambahan -$${alternatives[bestIndex].cost.toLocaleString()}).`;
        } else if (currentPriorityDriver === 'time') {
            // Find lowest transit delay time
            let minTime = Infinity;
            alternatives.forEach((alt, idx) => {
                if (alt.time < minTime) {
                    minTime = alt.time;
                    bestIndex = idx;
                }
            });
            bestText = `Opsi ${String.fromCharCode(65 + bestIndex)} direkomendasikan karena meminimalkan total penundaan rantai pasok menjadi hanya +${alternatives[bestIndex].time} hari transit.`;
        } else if (currentPriorityDriver === 'risk') {
            // Find lowest residual risk percentage
            let minRisk = Infinity;
            alternatives.forEach((alt, idx) => {
                if (alt.risk < minRisk) {
                    minRisk = alt.risk;
                    bestIndex = idx;
                }
            });
            bestText = `Opsi ${String.fromCharCode(65 + bestIndex)} menawarkan keamanan tertinggi dengan estimasi sisa risiko kerusakan barang terkecil (${alternatives[bestIndex].risk}%).`;
        }

        // Update badge visibility
        for (let i = 0; i < 3; i++) {
            const badge = document.getElementById(`alt-badge-${i}`);
            if (i === bestIndex) {
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        }

        // Set recommendation conclusion text
        document.getElementById('sim-recommendation-text').textContent = bestText;
    }

    // Select alternative card
    function selectAlternative(index) {
        selectedAlternativeIndex = index;

        // Toggle border highlight on selected alternative card
        for (let i = 0; i < 3; i++) {
            const card = document.getElementById(`alt-card-${i}`);
            const label = document.getElementById(`alt-label-${i}`);
            
            if (i === index) {
                card.className = "bg-zinc-900/60 border border-amber-500/40 rounded-xl p-4 space-y-3 cursor-pointer transition";
                label.className = "w-5 h-5 rounded-full bg-amber-500 flex items-center justify-center text-[10px] font-extrabold text-zinc-950";
            } else {
                card.className = "bg-zinc-900/20 border border-zinc-800 rounded-xl p-4 space-y-3 cursor-pointer hover:border-zinc-700 transition";
                label.className = "w-5 h-5 rounded-full bg-zinc-850 flex items-center justify-center text-[10px] font-extrabold text-zinc-300";
            }
        }
    }

    // Execute direct mitigation click
    function executeMitigation(id) {
        // Find alert elements
        const btn = document.getElementById(`mitigation-btn-${id}`);
        const quickBtn = document.getElementById(`quick-mit-${id}`);
        
        if (btn) {
            btn.innerHTML = `<i data-lucide="check" class="w-3 h-3 text-emerald-500"></i> <span class="text-emerald-500">Diterapkan</span>`;
            btn.className = "px-3 py-1.5 bg-emerald-500/10 border border-emerald-500/20 text-[10px] font-bold rounded-lg cursor-default flex items-center gap-1.5";
            btn.removeAttribute('onclick');
        }

        if (quickBtn) {
            quickBtn.innerHTML = `<i data-lucide="check" class="w-3 h-3 text-emerald-500 inline mr-0.5"></i> Selesai`;
            quickBtn.className = "text-emerald-500 cursor-default font-bold";
            quickBtn.removeAttribute('onclick');
        }

        // Set modal content back to mitigation success
        const modal = document.getElementById('confirm-modal');
        modal.querySelector('h4').textContent = "Mitigasi Berhasil Diterapkan";
        modal.querySelector('p').textContent = "Keputusan taktis telah didaftarkan ke log operasi rantai pasok. Status peringatan diubah menjadi 'Resolved'.";

        // Open confirm success modal
        modal.classList.remove('hidden');
        lucide.createIcons();
    }

    // Apply alternative simulated choice
    function applySimulatedAlternative() {
        if (!activeAlertIdForSim) return;
        executeMitigation(activeAlertIdForSim);
    }

    // Modal Close
    function closeConfirmModal() {
        document.getElementById('confirm-modal').classList.add('hidden');
    }

    // Switch Tab content
    function switchTab(tabName) {
        const simContent = document.getElementById('tab-content-simulasi');
        const settingsContent = document.getElementById('tab-content-pengaturan');
        const simBtn = document.getElementById('tab-btn-simulasi');
        const settingsBtn = document.getElementById('tab-btn-pengaturan');

        if (tabName === 'simulasi') {
            simContent.classList.remove('hidden');
            settingsContent.classList.add('hidden');
            simBtn.className = "flex-1 py-2.5 text-center text-[10px] uppercase tracking-wider font-extrabold border-b-2 border-amber-500 text-amber-500 transition";
            settingsBtn.className = "flex-1 py-2.5 text-center text-[10px] uppercase tracking-wider font-extrabold border-b-2 border-transparent text-zinc-500 hover:text-zinc-300 transition";
        } else {
            simContent.classList.add('hidden');
            settingsContent.classList.remove('hidden');
            simBtn.className = "flex-1 py-2.5 text-center text-[10px] uppercase tracking-wider font-extrabold border-b-2 border-transparent text-zinc-500 hover:text-zinc-300 transition";
            settingsBtn.className = "flex-1 py-2.5 text-center text-[10px] uppercase tracking-wider font-extrabold border-b-2 border-amber-500 text-amber-500 transition";
        }
    }

    // Update threshold slider labels
    function updateThresholdValue(type, val) {
        if (type === 'wind') {
            document.getElementById('val-thr-wind').textContent = `${val} knot`;
        } else if (type === 'port') {
            document.getElementById('val-thr-port').textContent = `${parseFloat(val).toFixed(1)} hari`;
        } else if (type === 'currency') {
            document.getElementById('val-thr-currency').textContent = `${parseFloat(val).toFixed(1)}%`;
        } else if (type === 'risk') {
            document.getElementById('val-thr-risk').textContent = `${val} / 100`;
        }
    }

    // Save notification configuration
    function saveNotificationSettings() {
        const modal = document.getElementById('confirm-modal');
        const title = modal.querySelector('h4');
        const desc = modal.querySelector('p');

        title.textContent = "Pengaturan Berhasil Disimpan";
        desc.textContent = "Batas ambang threshold notifikasi rantai pasok global telah diperbarui pada server lokal Anda.";
        modal.classList.remove('hidden');
    }

    // Alert Detail Modal operations
    let activeAlertIdForDetail = null;

    function openAlertDetailModal(id) {
        activeAlertIdForDetail = id;
        const alert = alertsData.find(a => a.id === id);
        if (!alert) return;

        // Set badge color class
        const badge = document.getElementById('detail-modal-badge');
        badge.textContent = alert.severity.toUpperCase();
        if (alert.severity === 'critical') {
            badge.className = "text-[9px] font-black uppercase tracking-wider px-2 py-0.5 rounded bg-red-500 text-white";
        } else if (alert.severity === 'warning') {
            badge.className = "text-[9px] font-black uppercase tracking-wider px-2 py-0.5 rounded bg-amber-500 text-zinc-950";
        } else {
            badge.className = "text-[9px] font-black uppercase tracking-wider px-2 py-0.5 rounded bg-sky-500 text-white";
        }

        document.getElementById('detail-modal-time').textContent = alert.timestamp;
        document.getElementById('detail-modal-title').textContent = alert.title;
        document.getElementById('detail-modal-location').textContent = alert.location;
        document.getElementById('detail-modal-desc').textContent = alert.description;
        document.getElementById('detail-modal-mitigation').textContent = alert.mitigation;

        // Check if already mitigated
        const btn = document.getElementById(`mitigation-btn-${id}`);
        const actionBtn = document.getElementById('detail-modal-action-btn');
        const statusEl = document.getElementById('detail-modal-status');
        
        if (btn) {
            if (btn.innerHTML.includes('check') || !btn.onclick) {
                statusEl.textContent = 'Mitigasi Diterapkan';
                statusEl.className = 'text-emerald-500';
                actionBtn.classList.add('hidden');
            } else {
                statusEl.textContent = 'Menunggu Tindakan';
                statusEl.className = 'text-amber-500';
                actionBtn.classList.remove('hidden');
            }
        } else {
            statusEl.textContent = 'Menunggu Tindakan';
            statusEl.className = 'text-amber-500';
            actionBtn.classList.remove('hidden');
        }

        document.getElementById('alert-detail-modal').classList.remove('hidden');
        lucide.createIcons();
    }

    // Close alert detail modal
    function closeAlertDetailModal() {
        document.getElementById('alert-detail-modal').classList.add('hidden');
    }

    // Apply mitigation from detail modal
    function applyMitigationFromDetailModal() {
        if (!activeAlertIdForDetail) return;
        executeMitigation(activeAlertIdForDetail);
        closeAlertDetailModal();
    }
</script>
@endsection
