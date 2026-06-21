<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - FoodCourt Professional</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: opacity 0.4s ease;
        }
        /* Desain Scrollbar Premium (Sesuai Dashboard) */
        .scroll-area::-webkit-scrollbar { width: 5px; height: 5px; }
        .scroll-area::-webkit-scrollbar-track { background: transparent; }
        .scroll-area::-webkit-scrollbar-thumb { background-color: #e2e8f0; border-radius: 20px; }
        .scroll-area::-webkit-scrollbar-thumb:hover { background-color: #cbd5e1; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .page-transition {
            animation: fadeIn 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
</head>
<body class="bg-slate-50/70 text-slate-800 lg:h-screen lg:overflow-hidden flex flex-col antialiased">

    {{-- NAVBAR UTAMA --}}
    <nav class="bg-white border-b border-slate-200/80 px-6 py-3.5 sticky top-0 z-50 backdrop-blur-md bg-white/90 flex-none">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            
            {{-- Logo / Brand --}}
            <div class="font-extrabold text-lg text-slate-900 flex items-center gap-3 selection:bg-transparent">
                <div class="bg-gradient-to-br from-orange-500 to-amber-500 text-white p-2.5 rounded-xl shadow-md shadow-orange-500/10 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2"/></svg>
                </div>
                <span class="tracking-tight">Panel <span class="text-orange-500 font-black">Admin</span></span>
            </div>
            
            {{-- Navigasi Kapsul Premium --}}
            <div class="flex bg-slate-100 p-1 rounded-xl border border-slate-200/40 hidden sm:flex">
                <a href="{{ route('admin.dashboard') }}" 
                   class="px-4 py-2 rounded-lg text-xs font-semibold text-slate-500 hover:text-slate-800 transition-all duration-200 flex items-center gap-2">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    Antrean Kasir
                </a>
                <a href="{{ url('/admin/laporan') }}" 
                   class="px-4 py-2 rounded-lg text-xs font-bold bg-white text-slate-900 shadow-sm border border-slate-200/50 transition-all duration-200 flex items-center gap-2">
                    <svg class="w-3.5 h-3.5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2"/></svg>
                    Laporan Penjualan
                </a>
            </div>

            {{-- Sisi Kanan / Info Akun Singkat & Logout --}}
            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <p class="font-bold text-xs text-slate-800 leading-none mb-1.5">{{ Auth::user()->name ?? 'Admin' }}</p>
                    <span class="text-[10px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded-md border border-slate-200 font-semibold uppercase tracking-wider">Kantin Staff</span>
                </div>
                
                <form id="form-logout" action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="text-xs text-rose-600 border border-rose-200 px-3 py-1.5 rounded-lg hover:bg-rose-50 font-medium transition bg-white shadow-sm flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 013 3H6a3 3 0 013-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    {{-- KONTEN UTAMA WRAPPER --}}
    <div class="flex-1 flex flex-col max-w-7xl w-full mx-auto p-4 md:p-6 lg:overflow-hidden page-transition">
        
        {{-- HEADER & FORM FILTER KALENDER --}}
        <div class="mb-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200/70 shadow-sm flex-none">
            <div>
                <h1 class="text-lg font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2"/></svg>
                    Analitik & Laporan Keuangan
                </h1>
                <p class="text-[10px] text-slate-400 font-bold mt-1 uppercase tracking-wider flex items-center gap-1.5">
                    Periode Data: 
                    <span class="bg-orange-50 text-orange-600 px-2 py-0.5 rounded border border-orange-200/60">{{ \Carbon\Carbon::parse($tanggalFilter)->translatedFormat('d F Y') }}</span>
                </p>
            </div>

            {{-- Form Input Kalender Premium --}}
            <form action="{{ url('/admin/laporan') }}" method="GET" class="flex flex-wrap items-center gap-2 m-0">
                <div class="relative">
                    <input type="date" name="tanggal" value="{{ $tanggalFilter }}" class="bg-slate-50 border border-slate-200/80 text-slate-700 text-xs rounded-xl block pl-3 pr-4 py-2.5 font-bold outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition shadow-2xs cursor-pointer">
                </div>
                <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white font-bold py-2.5 px-4 rounded-xl text-xs transition-all shadow-sm shadow-slate-900/10 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    Filter
                </button>
                @if(request('tanggal') && request('tanggal') != \Carbon\Carbon::today()->format('Y-m-d'))
                    <a href="{{ url('/admin/laporan') }}" class="bg-slate-50 hover:bg-slate-100 text-slate-500 border border-slate-200 font-bold py-2.5 px-3 rounded-xl text-xs transition">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- FILTER TABS NAVIGATION (KESELURUHAN & PER STAND) --}}
        <div class="flex gap-2 overflow-x-auto pb-2 mb-4 flex-none scroll-area">
            <button type="button" 
                    onclick="switchReportTab('keseluruhan')" 
                    id="btn-tab-keseluruhan" 
                    class="report-tab-btn shrink-0 px-4 py-2 rounded-xl text-xs font-bold transition-all duration-200 bg-slate-900 text-white shadow-sm border border-slate-900 flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                Keseluruhan
            </button>
            
            {{-- Loop Nama Stand (jika ada data dari controller) --}}
            @foreach($laporanPerStand ?? [] as $standName => $data)
                <button type="button" 
                        onclick="switchReportTab('{{ Str::slug($standName) }}')" 
                        id="btn-tab-{{ Str::slug($standName) }}" 
                        class="report-tab-btn shrink-0 px-4 py-2 rounded-xl text-xs font-bold transition-all duration-200 bg-white text-slate-600 border border-slate-200/80 hover:bg-slate-50 shadow-sm flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>
                    {{ $standName }}
                </button>
            @endforeach
        </div>

        {{-- AREA KONTEN SCROLLABLE --}}
        <div class="flex-1 overflow-y-auto scroll-area min-h-0 pb-4">
            
            {{-- ==================== TAB: KESELURUHAN ==================== --}}
            <div id="panel-keseluruhan" class="report-panel-content space-y-5">
                
                {{-- RINGKASAN OMZET (KESELURUHAN) --}}
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm transition-all hover:border-slate-300 hover:shadow-md relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-3 opacity-10"><svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">Hari Pilihan</span>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-800 tracking-tight">Rp {{ number_format($omzet['hari'] ?? 0, 0, ',', '.') }}</h2>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm transition-all hover:border-slate-300 hover:shadow-md relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-3 opacity-10"><svg class="w-12 h-12 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">Minggu Pilihan</span>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-800 tracking-tight">Rp {{ number_format($omzet['minggu'] ?? 0, 0, ',', '.') }}</h2>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm transition-all hover:border-slate-300 hover:shadow-md relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-3 opacity-10"><svg class="w-12 h-12 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2"/></svg></div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">Bulan Pilihan</span>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-800 tracking-tight">Rp {{ number_format($omzet['bulan'] ?? 0, 0, ',', '.') }}</h2>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm transition-all hover:border-slate-300 hover:shadow-md relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-3 opacity-10"><svg class="w-12 h-12 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/></svg></div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">Tahun Pilihan</span>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-800 tracking-tight">Rp {{ number_format($omzet['tahun'] ?? 0, 0, ',', '.') }}</h2>
                    </div>
                </div>

                {{-- METODE PEMBAYARAN & TOP MENU (KESELURUHAN) --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                    
                    {{-- KIRI: PEMBAGIAN CASH VS QRIS --}}
                    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm h-full flex flex-col">
                        <h2 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            Pemasukan (Bulan Pilihan)
                        </h2>
                        <div class="space-y-3 flex-1">
                            <div class="flex items-center justify-between p-4 bg-emerald-50/70 border border-emerald-100 rounded-xl transition-all hover:bg-emerald-50">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center border border-emerald-200/60 shadow-2xs">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xs font-bold text-slate-800">Tunai (CASH)</h3>
                                        <p class="text-[10px] text-slate-500 font-medium mt-0.5">Transaksi langsung</p>
                                    </div>
                                </div>
                                <span class="text-lg font-extrabold text-emerald-700">Rp {{ number_format($pemasukanCash ?? 0, 0, ',', '.') }}</span>
                            </div>

                            <div class="flex items-center justify-between p-4 bg-blue-50/70 border border-blue-100 rounded-xl transition-all hover:bg-blue-50">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center border border-blue-200/60 shadow-2xs">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xs font-bold text-slate-800">QRIS / Transfer</h3>
                                        <p class="text-[10px] text-slate-500 font-medium mt-0.5">e-Wallet & Bank</p>
                                    </div>
                                </div>
                                <span class="text-lg font-extrabold text-blue-700">Rp {{ number_format($pemasukanQris ?? 0, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- KANAN: TOP MENU --}}
                    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm h-full flex flex-col">
                        <h2 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                            <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            Top 5 Menu Keseluruhan (Bulan Ini)
                        </h2>
                        <div class="space-y-2 flex-1">
                            @forelse($menuTerlaris ?? [] as $item)
                                <div class="flex justify-between items-center p-2.5 bg-slate-50/50 border border-slate-100 rounded-xl hover:bg-slate-50 hover:border-slate-200 transition-all duration-200">
                                    <div class="flex items-center gap-3">
                                        <div class="w-7 h-7 rounded-lg bg-white shadow-sm border border-slate-200 text-slate-700 font-extrabold flex items-center justify-center text-xs">
                                            {{ $loop->iteration }}
                                        </div>
                                        <div>
                                            <span class="font-bold text-slate-800 text-xs block leading-tight">{{ $item->name }}</span>
                                            <span class="text-[9px] text-slate-400 font-semibold uppercase tracking-wider flex items-center gap-1 mt-0.5">
                                                {{ $item->stand ?? 'Kantin' }} • <span class="text-orange-500 font-bold">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                            </span>
                                        </div>
                                    </div>
                                    <span class="bg-white text-slate-700 text-[10px] font-extrabold px-2.5 py-1.5 rounded-lg border border-slate-200 shadow-sm whitespace-nowrap">
                                        {{ $item->total_terjual }} Porsi
                                    </span>
                                </div>
                            @empty
                                <div class="flex flex-col items-center justify-center py-8 bg-slate-50 rounded-xl border border-dashed border-slate-200 h-full">
                                    <svg class="w-8 h-8 text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4a2 2 0 012-2m16 0h-4m-12 0h4m4 0v4m0 0h4m-4 0H8m4 0v-4"/></svg>
                                    <p class="text-xs text-slate-400 font-bold">Belum ada data penjualan.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>
            </div>

            {{-- ==================== TAB: PER STAND (LOOP) ==================== --}}
            @foreach($laporanPerStand ?? [] as $standName => $data)
            <div id="panel-{{ Str::slug($standName) }}" class="report-panel-content space-y-5 hidden">
                
                {{-- RINGKASAN OMZET (STAND) --}}
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm transition-all hover:border-slate-300 relative overflow-hidden">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">Hari Pilihan</span>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-800 tracking-tight">Rp {{ number_format($data['omzet']['hari'] ?? 0, 0, ',', '.') }}</h2>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm transition-all hover:border-slate-300 relative overflow-hidden">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">Minggu Pilihan</span>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-800 tracking-tight">Rp {{ number_format($data['omzet']['minggu'] ?? 0, 0, ',', '.') }}</h2>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm transition-all hover:border-slate-300 relative overflow-hidden">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">Bulan Pilihan</span>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-800 tracking-tight">Rp {{ number_format($data['omzet']['bulan'] ?? 0, 0, ',', '.') }}</h2>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm transition-all hover:border-slate-300 relative overflow-hidden">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest block mb-1">Tahun Pilihan</span>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-800 tracking-tight">Rp {{ number_format($data['omzet']['tahun'] ?? 0, 0, ',', '.') }}</h2>
                    </div>
                </div>

                {{-- METODE PEMBAYARAN & TOP MENU (STAND) --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                    
                    {{-- KIRI: PEMBAGIAN CASH VS QRIS --}}
                    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm h-full flex flex-col">
                        <h2 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            Pemasukan Stand (Bulan Ini)
                        </h2>
                        <div class="space-y-3 flex-1">
                            <div class="flex items-center justify-between p-4 bg-emerald-50/70 border border-emerald-100 rounded-xl transition-all hover:bg-emerald-50">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center border border-emerald-200/60 shadow-2xs">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xs font-bold text-slate-800">Tunai (CASH)</h3>
                                    </div>
                                </div>
                                <span class="text-lg font-extrabold text-emerald-700">Rp {{ number_format($data['pemasukanCash'] ?? 0, 0, ',', '.') }}</span>
                            </div>

                            <div class="flex items-center justify-between p-4 bg-blue-50/70 border border-blue-100 rounded-xl transition-all hover:bg-blue-50">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center border border-blue-200/60 shadow-2xs">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xs font-bold text-slate-800">QRIS / Transfer</h3>
                                    </div>
                                </div>
                                <span class="text-lg font-extrabold text-blue-700">Rp {{ number_format($data['pemasukanQris'] ?? 0, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- KANAN: TOP MENU --}}
                    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm h-full flex flex-col">
                        <h2 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4 flex items-center gap-2">
                            <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            Top Menu {{ $standName }} (Bulan Ini)
                        </h2>
                        <div class="space-y-2 flex-1">
                            @forelse($data['menuTerlaris'] ?? [] as $item)
                                <div class="flex justify-between items-center p-2.5 bg-slate-50/50 border border-slate-100 rounded-xl hover:bg-slate-50 hover:border-slate-200 transition-all duration-200">
                                    <div class="flex items-center gap-3">
                                        <div class="w-7 h-7 rounded-lg bg-white shadow-sm border border-slate-200 text-slate-700 font-extrabold flex items-center justify-center text-xs">
                                            {{ $loop->iteration }}
                                        </div>
                                        <div>
                                            <span class="font-bold text-slate-800 text-xs block leading-tight">{{ $item->name }}</span>
                                            <span class="text-[9px] text-slate-400 font-semibold uppercase tracking-wider flex items-center gap-1 mt-0.5">
                                                <span class="text-orange-500 font-bold">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                            </span>
                                        </div>
                                    </div>
                                    <span class="bg-white text-slate-700 text-[10px] font-extrabold px-2.5 py-1.5 rounded-lg border border-slate-200 shadow-sm whitespace-nowrap">
                                        {{ $item->total_terjual }} Porsi
                                    </span>
                                </div>
                            @empty
                                <div class="flex flex-col items-center justify-center py-8 bg-slate-50 rounded-xl border border-dashed border-slate-200 h-full">
                                    <p class="text-xs text-slate-400 font-bold">Belum ada data penjualan.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>
            </div>
            @endforeach

        </div>
    </div>

    {{-- SCRIPT UNTUK TAB NAVIGASI --}}
    <script>
        function switchReportTab(tabId) {
            // Sembunyikan semua konten panel
            document.querySelectorAll('.report-panel-content').forEach(el => el.classList.add('hidden'));
            
            // Tampilkan panel yang dituju
            const activePanel = document.getElementById('panel-' + tabId);
            if (activePanel) activePanel.classList.remove('hidden');

            // Reset semua tombol ke style default (non-aktif)
            document.querySelectorAll('.report-tab-btn').forEach(btn => {
                btn.className = "report-tab-btn shrink-0 px-4 py-2 rounded-xl text-xs font-bold transition-all duration-200 bg-white text-slate-600 border border-slate-200/80 hover:bg-slate-50 shadow-sm flex items-center gap-1.5";
                
                // Tambahkan dot orange ke tombol stand
                if(btn.id !== 'btn-tab-keseluruhan') {
                    if(!btn.querySelector('.bg-orange-500')) {
                        btn.innerHTML = `<span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>` + btn.innerHTML;
                    }
                } else {
                    // Balikkan icon svg untuk tab keseluruhan
                    btn.innerHTML = `<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg> Keseluruhan`;
                }
            });

            // Ubah style tombol aktif ke warna hitam premium
            const activeBtn = document.getElementById('btn-tab-' + tabId);
            if (activeBtn) {
                if (tabId === 'keseluruhan') {
                    activeBtn.className = "report-tab-btn shrink-0 px-4 py-2 rounded-xl text-xs font-bold transition-all duration-200 bg-slate-900 text-white shadow-sm border border-slate-900 flex items-center gap-1.5";
                } else {
                    // Bersihkan dot orange agar lebih rapi untuk state aktif (opsional)
                    const standNameText = activeBtn.innerText.trim();
                    activeBtn.className = "report-tab-btn shrink-0 px-4 py-2 rounded-xl text-xs font-bold transition-all duration-200 bg-slate-900 text-white shadow-sm border border-slate-900 flex items-center gap-1.5";
                    activeBtn.innerHTML = standNameText; // Remove the orange dot when active
                }
            }
        }
    </script>

    {{-- SCRIPT LOGOUT SWEETALERT --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.getElementById('form-logout')?.addEventListener('submit', async function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Ingin Keluar?',
                text: "Anda akan keluar dari panel admin.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#0f172a',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, Keluar',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton: 'rounded-xl px-4 py-2 font-bold text-xs',
                    cancelButton: 'rounded-xl px-4 py-2 font-bold text-xs'
                }
            }).then(async (result) => {
                if (result.isConfirmed) {
                    Swal.fire({ title: 'Mengakhiri Sesi...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
                    try {
                        const response = await fetch("{{ route('logout') }}", {
                            method: "POST",
                            headers: { "X-Requested-With": "XMLHttpRequest", "Accept": "application/json", "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value }
                        });
                        const data = await response.json();
                        if (response.ok && data.status === 'success') {
                            document.body.style.opacity = '0';
                            setTimeout(() => { window.location.href = data.redirect; }, 400);
                        }
                    } catch (error) {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: 'Terjadi gangguan jaringan saat mencoba keluar.' });
                    }
                }
            });
        });
    </script>
</body>
</html>