@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('page_title', 'Admin Dashboard')

@section('content')
<div class="flex-1 overflow-y-auto p-6 space-y-6 bg-zinc-950">
    <!-- Header Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-5 flex items-center gap-4 shadow-lg">
            <div class="p-3 bg-blue-500/10 text-blue-400 rounded-xl">
                <i data-lucide="link" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-zinc-500 uppercase tracking-wider font-sans">Total API Integrasi</p>
                <h3 class="text-xl font-bold font-sans text-zinc-100">3 Layanan</h3>
            </div>
        </div>

        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-5 flex items-center gap-4 shadow-lg">
            <div class="p-3 bg-emerald-500/10 text-emerald-400 rounded-xl">
                <i data-lucide="activity" class="w-6 h-6 animate-pulse"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-zinc-500 uppercase tracking-wider font-sans">Kesehatan Sistem</p>
                <h3 class="text-xl font-bold font-sans text-zinc-100">100% Online</h3>
            </div>
        </div>

        <div class="bg-zinc-900 border border-zinc-800 rounded-2xl p-5 flex items-center gap-4 shadow-lg">
            <div class="p-3 bg-amber-500/10 text-amber-400 rounded-xl">
                <i data-lucide="clock" class="w-6 h-6"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-zinc-500 uppercase tracking-wider font-sans">Mode Operasional</p>
                <h3 class="text-xl font-bold font-sans text-zinc-100">Live API Sync</h3>
            </div>
        </div>
    </div>

    <!-- API Control & Sync Hub Panel -->
    <div class="bg-zinc-900 border border-zinc-800 rounded-2xl shadow-lg overflow-hidden">
        <div class="p-6 border-b border-zinc-800 flex items-center justify-between bg-zinc-900/50">
            <div>
                <h3 class="text-base font-bold text-zinc-100 font-sans">API Control & Sync Hub</h3>
                <p class="text-xs text-zinc-400 font-sans">Kelola dan lakukan sinkronisasi data API eksternal secara real-time</p>
            </div>
            <span class="px-2.5 py-1 text-[10px] font-bold bg-zinc-950 text-zinc-400 rounded-full font-mono border border-zinc-800">ROLE: ADMIN</span>
        </div>

        <div class="divide-y divide-zinc-800">
            <!-- Open-Meteo Weather API -->
            <div class="p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-6 hover:bg-zinc-950/20 transition" id="api-card-weather">
                <div class="flex items-start gap-4">
                    <div class="p-3 bg-blue-500/10 text-blue-400 rounded-2xl shrink-0 mt-1">
                        <i data-lucide="cloud-lightning" class="w-6 h-6"></i>
                    </div>
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <h4 class="text-sm font-bold text-zinc-100 font-sans">Open-Meteo Weather API</h4>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                Active
                            </span>
                        </div>
                        <p class="text-xs text-zinc-400 font-sans max-w-xl">Mengambil status cuaca ekstrem harian dan prakiraan untuk 9 pelabuhan utama di seluruh dunia secara otomatis.</p>
                        <div class="flex items-center gap-4 pt-1.5 text-[11px] text-zinc-400 font-sans">
                            <span class="flex items-center gap-1"><i data-lucide="calendar" class="w-3.5 h-3.5"></i> Update Terakhir: <strong class="text-zinc-200 ml-0.5" id="sync-time-weather">{{ $syncTimes['weather'] }}</strong></span>
                            <span class="flex items-center gap-1"><i data-lucide="server" class="w-3.5 h-3.5"></i> Endpoint: <span class="text-zinc-500 font-mono">api.open-meteo.com</span></span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <button onclick="triggerSync('weather')" id="btn-sync-weather" class="px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-zinc-950 text-xs font-bold rounded-xl shadow-lg shadow-amber-500/10 transition duration-200 flex items-center gap-2 cursor-pointer">
                        <i data-lucide="refresh-cw" class="w-3.5 h-3.5" id="icon-sync-weather"></i>
                        <span>Sinkronisasi Sekarang</span>
                    </button>
                </div>
            </div>

            <!-- Open Exchange Rates API -->
            <div class="p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-6 hover:bg-zinc-950/20 transition" id="api-card-currency">
                <div class="flex items-start gap-4">
                    <div class="p-3 bg-amber-500/10 text-amber-400 rounded-2xl shrink-0 mt-1">
                        <i data-lucide="coins" class="w-6 h-6"></i>
                    </div>
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <h4 class="text-sm font-bold text-zinc-100 font-sans">Open Exchange Rates API</h4>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                Active
                            </span>
                        </div>
                        <p class="text-xs text-zinc-400 font-sans max-w-xl">Memantau pergerakan nilai tukar USD terhadap IDR, EUR, CNY, SGD, dan EGP. Melakukan backfill data historis otomatis.</p>
                        <div class="flex items-center gap-4 pt-1.5 text-[11px] text-zinc-400 font-sans">
                            <span class="flex items-center gap-1"><i data-lucide="calendar" class="w-3.5 h-3.5"></i> Update Terakhir: <strong class="text-zinc-200 ml-0.5" id="sync-time-currency">{{ $syncTimes['currency'] }}</strong></span>
                            <span class="flex items-center gap-1"><i data-lucide="server" class="w-3.5 h-3.5"></i> Endpoint: <span class="text-zinc-500 font-mono">open.er-api.com</span></span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <button onclick="triggerSync('currency')" id="btn-sync-currency" class="px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-zinc-950 text-xs font-bold rounded-xl shadow-lg shadow-amber-500/10 transition duration-200 flex items-center gap-2 cursor-pointer">
                        <i data-lucide="refresh-cw" class="w-3.5 h-3.5" id="icon-sync-currency"></i>
                        <span>Sinkronisasi Sekarang</span>
                    </button>
                </div>
            </div>

            <!-- World Bank API -->
            <div class="p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-6 hover:bg-zinc-950/20 transition" id="api-card-country">
                <div class="flex items-start gap-4">
                    <div class="p-3 bg-purple-500/10 text-purple-400 rounded-2xl shrink-0 mt-1">
                        <i data-lucide="globe-2" class="w-6 h-6"></i>
                    </div>
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <h4 class="text-sm font-bold text-zinc-100 font-sans">World Bank API</h4>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[9px] font-bold bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">
                                Active
                            </span>
                        </div>
                        <p class="text-xs text-zinc-400 font-sans max-w-xl">Menghubungkan langsung ke data inflasi tahunan dan pertumbuhan PDB Bank Dunia untuk menilai bobot skor risiko negara.</p>
                        <div class="flex items-center gap-4 pt-1.5 text-[11px] text-zinc-400 font-sans">
                            <span class="flex items-center gap-1"><i data-lucide="calendar" class="w-3.5 h-3.5"></i> Update Terakhir: <strong class="text-zinc-200 ml-0.5" id="sync-time-country">{{ $syncTimes['country'] }}</strong></span>
                            <span class="flex items-center gap-1"><i data-lucide="server" class="w-3.5 h-3.5"></i> Endpoint: <span class="text-zinc-500 font-mono">api.worldbank.org</span></span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-3 shrink-0">
                    <button onclick="triggerSync('country')" id="btn-sync-country" class="px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-zinc-950 text-xs font-bold rounded-xl shadow-lg shadow-amber-500/10 transition duration-200 flex items-center gap-2 cursor-pointer">
                        <i data-lucide="refresh-cw" class="w-3.5 h-3.5" id="icon-sync-country"></i>
                        <span>Sinkronisasi Sekarang</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // AJAX Function to trigger artisan commands
    async function triggerSync(type) {
        const btn = document.getElementById(`btn-sync-${type}`);
        const icon = document.getElementById(`icon-sync-${type}`);
        const timeDisplay = document.getElementById(`sync-time-${type}`);

        if (!btn || btn.disabled) return;

        // Visual loading state
        btn.disabled = true;
        btn.classList.add('bg-zinc-800', 'text-zinc-500');
        btn.classList.remove('bg-amber-500', 'hover:bg-amber-600', 'text-zinc-950');
        icon.classList.add('animate-spin');

        try {
            const response = await fetch(`/admin/sync/${type}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });

            const data = await response.json();

            if (data.success) {
                timeDisplay.textContent = data.last_sync;
                
                // Show floating alert (custom success)
                showNotification('Sukses', data.message, 'success');
            } else {
                showNotification('Error', data.error || 'Terjadi kesalahan sinkronisasi', 'error');
            }
        } catch (error) {
            showNotification('Error', 'Gagal menghubungi server.', 'error');
        } finally {
            // Restore visual state
            btn.disabled = false;
            btn.classList.remove('bg-zinc-800', 'text-zinc-500');
            btn.classList.add('bg-amber-500', 'hover:bg-amber-600', 'text-zinc-950');
            icon.classList.remove('animate-spin');
        }
    }

    // Custom floating notification helper
    function showNotification(title, message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `fixed bottom-6 right-6 p-4 rounded-xl shadow-2xl border border-zinc-800 transition duration-300 transform translate-y-10 opacity-0 z-50 flex items-center gap-3 ${
            type === 'success' 
                ? 'bg-zinc-900 text-emerald-400' 
                : 'bg-zinc-900 text-rose-400'
        }`;
        
        const iconName = type === 'success' ? 'check-circle' : 'alert-circle';
        
        toast.innerHTML = `
            <i data-lucide="${iconName}" class="w-5 h-5"></i>
            <div>
                <h5 class="text-xs font-bold font-sans">${title}</h5>
                <p class="text-[10px] font-sans opacity-95 text-zinc-400">${message}</p>
            </div>
        `;
        
        document.body.appendChild(toast);
        lucide.createIcons();
        
        // Trigger animation
        setTimeout(() => {
            toast.classList.remove('translate-y-10', 'opacity-0');
        }, 50);

        // Remove after 4 seconds
        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-5');
            setTimeout(() => toast.remove(), 300);
        }, 4000);
    }
</script>
@endsection
