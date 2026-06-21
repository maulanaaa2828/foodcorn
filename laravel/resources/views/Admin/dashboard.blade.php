<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - FoodCourt Professional</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: opacity 0.4s ease;
        }
        /* Desain Scrollbar Premium */
        .scroll-area::-webkit-scrollbar { width: 5px; height: 5px; }
        .scroll-area::-webkit-scrollbar-track { background: transparent; }
        .scroll-area::-webkit-scrollbar-thumb { background-color: #e2e8f0; border-radius: 20px; }
        .scroll-area::-webkit-scrollbar-thumb:hover { background-color: #cbd5e1; }

        /* Sembunyikan spinner default input angka */
        .no-spinners::-webkit-inner-spin-button,
        .no-spinners::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .no-spinners { -moz-appearance: textfield; }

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
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <span class="tracking-tight">Panel <span class="text-orange-500 font-black">Admin</span></span>
            </div>
            
            {{-- Navigasi Kapsul Premium --}}
            <div class="flex bg-slate-100 p-1 rounded-xl border border-slate-200/40">
                <a href="{{ route('admin.dashboard') }}" 
                   class="px-4 py-2 rounded-lg text-xs font-bold bg-white text-slate-900 shadow-sm border border-slate-200/50 transition-all duration-200 flex items-center gap-2">
                    <svg class="w-3.5 h-3.5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    Antrean Kasir
                </a>
                <a href="{{ url('/admin/laporan') }}" 
                   class="px-4 py-2 rounded-lg text-xs font-semibold text-slate-500 hover:text-slate-800 transition-all duration-200 flex items-center gap-2">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2"/></svg>
                    Laporan Penjualan
                </a>
            </div>

            {{-- Sisi Kanan / Info Akun Singkat & Logout --}}
            <div class="flex items-center gap-4">
                
                {{-- TOMBOL BUKA/TUTUP KANTIN --}}
                @php 
                    $isOpen = \Illuminate\Support\Facades\Cache::get('is_foodcourt_open', true); 
                @endphp
                <form action="{{ url('/admin/toggle-kantin') }}" method="POST" class="m-0 hidden sm:block border-r border-slate-200 pr-4">
                    @csrf
                    @if($isOpen)
                        <button type="submit" onclick="return confirm('Yakin ingin MENUTUP kantin? Mahasiswa tidak akan bisa memesan.')" 
                                class="text-xs bg-emerald-50 text-emerald-700 border border-emerald-200/60 px-3 py-1.5 rounded-lg hover:bg-emerald-100/70 font-semibold transition flex items-center gap-2">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                            </span>
                            Kantin Buka
                        </button>
                    @else($isClose)
                        <button type="submit" onclick="return confirm('Yakin ingin MEMBUKA kantin? Mahasiswa bisa mulai memesan lagi.')" 
                                class="text-xs bg-rose-50 text-rose-700 border border-rose-200/60 px-3 py-1.5 rounded-lg hover:bg-rose-100/70 font-semibold transition flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-rose-500"></span>
                            Kantin Tutup
                        </button>
                    @endif
                </form>

                <div class="text-right hidden sm:block">
                    <p class="font-bold text-xs text-slate-800 leading-none mb-1.5">{{ Auth::user()->name }}</p>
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
        
        {{-- NOTIFIKASI SUKSES --}}
        @if(session('success'))
        <div id="alert-box" class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl shadow-sm mb-4 font-semibold text-sm flex justify-between items-center flex-none">
            <span class="flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('success') }}
            </span>
            <button onclick="document.getElementById('alert-box').remove()" class="text-emerald-400 hover:text-emerald-600 text-lg">&times;</button>
        </div>
        @endif

        {{-- GRID UTAMA SPLIT PANEL --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start flex-1 min-h-0 pb-4">
            
            {{-- ==================== PANEL KIRI: KELOLA PESANAN ==================== --}}
            <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/70 shadow-sm flex flex-col h-full max-h-full overflow-hidden">
                
                <div class="flex-none p-4 border-b border-slate-100">
                    <div class="flex justify-between items-center mb-3">
                        <h2 class="text-xs font-bold text-slate-400 uppercase tracking-widest flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                            Kelola Antrean Pesanan
                        </h2>
                    </div>

                    <div class="flex flex-wrap gap-1.5 text-xs font-semibold">
                        <button onclick="filterOrders('all')" id="btn-tab-all" class="px-3.5 py-2 rounded-xl bg-slate-900 text-white shadow transition flex items-center gap-2">
                            Semua <span class="bg-slate-700 text-white text-[10px] px-2 py-0.5 rounded-md font-bold">{{ collect($orders)->count() }}</span>
                        </button>
                        <button onclick="filterOrders('pending')" id="btn-tab-pending" class="px-3.5 py-2 rounded-xl bg-slate-50 text-slate-600 border border-slate-200/60 hover:bg-slate-100 transition flex items-center gap-2">
                            Pending <span class="bg-amber-500 text-white text-[10px] px-2 py-0.5 rounded-md font-bold">{{ collect($orders)->where('status','pending')->count() }}</span>
                        </button>
                        <button onclick="filterOrders('diproses')" id="btn-tab-diproses" class="px-3.5 py-2 rounded-xl bg-slate-50 text-slate-600 border border-slate-200/60 hover:bg-slate-100 transition flex items-center gap-2">
                            Diproses <span class="bg-blue-500 text-white text-[10px] px-2 py-0.5 rounded-md font-bold">{{ collect($orders)->where('status','diproses')->count() }}</span>
                        </button>
                        <button onclick="filterOrders('selesai')" id="btn-tab-selesai" class="px-3.5 py-2 rounded-xl bg-slate-50 text-slate-600 border border-slate-200/60 hover:bg-slate-100 transition flex items-center gap-2">
                            Selesai <span class="bg-emerald-500 text-white text-[10px] px-2 py-0.5 rounded-md font-bold">{{ collect($orders)->where('status','selesai')->count() }}</span>
                        </button>
                        <button onclick="filterOrders('dibatalkan')" id="btn-tab-dibatalkan" class="px-3.5 py-2 rounded-xl bg-slate-50 text-slate-600 border border-slate-200/60 hover:bg-slate-100 transition flex items-center gap-2">
                            Batal <span class="bg-rose-500 text-white text-[10px] px-2 py-0.5 rounded-md font-bold">{{ collect($orders)->where('status','dibatalkan')->count() }}</span>
                        </button>
                    </div>
                </div>
                
                <div class="flex-1 overflow-y-auto scroll-area p-4 pt-2" id="orders-container">
                    @php $currentDate = ''; @endphp
                    @forelse($orders as $order)
                        @php $orderDate = $order->created_at->format('d M Y'); @endphp
                        @if($currentDate != $orderDate)
                            <div class="date-divider flex items-center gap-3 mt-5 mb-3 first:mt-0">
                                <div class="h-px bg-slate-200 flex-1"></div>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest bg-slate-50 px-2 rounded">{{ $orderDate }}</span>
                                <div class="h-px bg-slate-200 flex-1"></div>
                            </div>
                            @php $currentDate = $orderDate; @endphp
                        @endif
                        
                        <div class="order-card p-4 rounded-2xl border mb-4 last:mb-0 transition-all duration-200 shadow-sm bg-white border-slate-200/80 hover:border-slate-300 hover:shadow-md" 
                             data-status="{{ strtolower($order->status) }}"
                             data-id="{{ $order->id }}"
                             data-time="{{ $order->created_at->format('d/m/Y H:i') }}"
                             data-customer="{{ $order->user->name ?? 'Pelanggan' }}"
                             data-nim="{{ $order->user->nim ?? '-' }}"
                             data-type="{{ $order->order_type }}"
                             data-delivery-notes="{{ $order->delivery_notes ?? '' }}"
                             data-payment-method="{{ $order->payment_method }}"
                             data-total="Rp {{ number_format($order->total_price, 0, ',', '.') }}">
                            
                            <div class="flex justify-between items-start mb-3 border-b border-slate-100 pb-3">
                                <div>
                                    <h3 class="font-extrabold text-slate-900 text-base">Order #{{ $order->id }}</h3>
                                    <p class="text-[10px] font-medium text-slate-400 mt-0.5 flex items-center gap-1">
                                        <svg class="w-3 h-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Waktu: {{ $order->created_at->format('H:i') }} WIB
                                    </p>
                                </div>
                                <span class="text-[10px] font-bold px-2.5 py-1 rounded-lg uppercase tracking-wider flex items-center gap-1.5 border
                                    {{ $order->status == 'pending' ? 'bg-amber-50 text-amber-700 border-amber-200/60 animate-pulse' : '' }}
                                    {{ $order->status == 'diproses' ? 'bg-blue-50 text-blue-700 border-blue-200/60' : '' }}
                                    {{ $order->status == 'selesai' ? 'bg-emerald-50 text-emerald-700 border-emerald-200/60' : '' }}
                                    {{ $order->status == 'dibatalkan' ? 'bg-rose-50 text-rose-700 border-rose-200/60' : '' }}">
                                    <span class="w-1.5 h-1.5 rounded-full 
                                        {{ $order->status == 'pending' ? 'bg-amber-500' : '' }}
                                        {{ $order->status == 'diproses' ? 'bg-blue-500' : '' }}
                                        {{ $order->status == 'selesai' ? 'bg-emerald-500' : '' }}
                                        {{ $order->status == 'dibatalkan' ? 'bg-rose-500' : '' }}">
                                    </span>
                                    {{ $order->status }}
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-50 p-3 rounded-xl border border-slate-200/40 mb-3 text-xs">
                                <div class="truncate">
                                    <span class="text-slate-400 block font-medium uppercase text-[9px] mb-0.5">Nama Mahasiswa</span>
                                    <span class="font-bold text-slate-800 flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        {{ $order->user->name ?? 'User Tidak Ditemukan' }}
                                    </span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block font-medium uppercase text-[9px] mb-0.5">NIM</span>
                                    <span class="font-bold text-slate-700 bg-white px-2 py-0.5 rounded-md border border-slate-200/60 inline-flex items-center gap-1">
                                        <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 012-2h2a2 2 0 012 2v1m-4 0a2 2 0 014 0"/></svg>
                                        {{ $order->user->nim ?? '-' }}
                                    </span>
                                </div>
                            </div>

                            <div class="bg-slate-50/50 p-3 rounded-xl text-xs space-y-2 border border-slate-200/40 mb-3 text-slate-600">
                                <div class="flex justify-between items-center">
                                    <span class="flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1m-4 0h4"/></svg>
                                        Opsi Pengambilan:
                                    </span> 
                                    <span class="font-bold px-2.5 py-0.5 bg-white border border-slate-200/80 rounded-md text-slate-700 shadow-xs">{{ $order->order_type }}</span>
                                </div>
                                @if($order->order_type == 'Antar ke Kelas' && $order->delivery_notes)
                                <div class="flex justify-between items-center bg-orange-50/70 p-2 rounded-lg border border-orange-100">
                                    <span class="text-orange-800 font-semibold flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        Detail Tujuan:
                                    </span> 
                                    <span class="font-extrabold text-orange-950">{{ $order->delivery_notes }}</span>
                                </div>
                                @endif
                                <div class="flex justify-between items-center pt-2 border-t border-slate-200/60">
                                    <span class="flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                        Metode Pembayaran:
                                    </span> 
                                    <span class="font-bold uppercase text-orange-600 bg-orange-50 px-2 py-0.5 rounded-md border border-orange-200 text-[10px] tracking-wide shadow-2xs">{{ $order->payment_method }}</span>
                                </div>
                            </div>

                            <div class="space-y-2 border-b border-slate-100 pb-3 mb-3">
                                <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest block">Daftar Item Menu</span>
                                @foreach($order->items as $item)
                                <div class="item-row text-xs bg-slate-50/40 p-2.5 rounded-xl border border-slate-200/40 hover:bg-slate-50 transition"
                                     data-name="{{ $item->menu->name ?? 'Menu' }}"
                                     data-stand="{{ $item->menu->stand ?? 'Kantin' }}"
                                     data-qty="{{ $item->quantity }}"
                                     data-notes="{{ $item->notes ?? '' }}"
                                     data-price="Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}">
                                    <div class="flex justify-between items-start">
                                        <div class="flex flex-col">
                                            <span class="text-slate-800 font-semibold">
                                                <span class="text-orange-500 font-extrabold mr-1 bg-orange-50 border border-orange-100 px-1.5 py-0.5 rounded-md text-[11px]">{{ $item->quantity }}x</span> 
                                                {{ $item->menu->name ?? 'Menu' }}
                                            </span>
                                            <span class="text-[9px] font-semibold text-slate-400 uppercase tracking-wider mt-1.5 flex items-center gap-1">
                                                <svg class="w-3 h-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1"/></svg>
                                                {{ $item->menu->stand ?? 'Kantin' }}
                                            </span>
                                        </div>
                                        <span class="text-slate-800 font-bold">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                                    </div>
                                    @if($item->notes)
                                    <p class="text-[11px] text-amber-700 font-medium italic bg-amber-50/70 border border-amber-200/50 px-2.5 py-1.5 mt-2 rounded-lg flex items-start gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        <span>Catatan: "{{ $item->notes }}"</span>
                                    </p>
                                    @endif
                                </div>
                                @endforeach
                            </div>

                            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 pt-1">
                                <div class="flex items-baseline gap-1.5">
                                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total</span>
                                    <span class="font-extrabold text-slate-900 text-lg">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                                </div>

                                <div class="flex flex-wrap items-center gap-2">
                                    <button type="button" 
                                            onclick="executePrintReceipt(this)" 
                                            class="bg-slate-800 text-white font-bold px-3 py-2 rounded-xl hover:bg-slate-700 transition text-xs shadow-sm flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4"/></svg>
                                        Cetak Struk
                                    </button>

                                    <form action="{{ url('/admin/order/' . $order->id . '/status') }}" method="POST" class="flex gap-1.5 items-center m-0">
                                        @csrf
                                        <select name="status" class="p-2 border border-slate-200 rounded-xl text-xs bg-white font-bold text-slate-700 focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none shadow-xs cursor-pointer">
                                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="diproses" {{ $order->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                            <option value="selesai" {{ $order->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                            <option value="dibatalkan" {{ $order->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                        </select>
                                        <button type="submit" class="bg-blue-600 text-white font-bold px-3.5 py-2 rounded-xl hover:bg-blue-700 transition text-xs shadow-sm shadow-blue-500/10">
                                            Update
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-center p-4 text-slate-400">Belum ada pesanan masuk.</p>
                    @endforelse

                    <div id="js-empty-state" class="hidden text-center py-12 bg-slate-50 border rounded-2xl border-dashed border-slate-200 mt-4">
                        <svg class="w-10 h-10 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4a2 2 0 012-2m16 0h-4m-12 0h4m4 0v4m0 0h4m-4 0H8m4 0v-4"/></svg>
                        <p class="text-slate-400 text-sm font-bold">Tidak ada pesanan dalam status ini.</p>
                    </div>

                </div>
            </div>

            {{-- ==================== PANEL KANAN: KELOLA STOK (VERSI TABS + SEARCH) ==================== --}}
            @php 
                $groupedMenus = collect($menus)->groupBy('stand'); 
            @endphp
            <div class="lg:col-span-5 flex flex-col gap-5 h-full max-h-full min-h-0">
                <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm flex flex-col flex-1 min-h-0 overflow-hidden">
                    
                    {{-- Header Panel --}}
                    <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/60 flex-none">
                        <div>
                            <h2 class="font-extrabold text-slate-900 text-sm flex items-center gap-2">
                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                Logistik Manajemen Stok
                            </h2>
                            <p class="text-[10px] text-slate-400 font-medium mt-0.5">Kelola ketersediaan menu cepat per stand</p>
                        </div>
                        <button type="submit" form="bulk-stock-form" class="bg-slate-900 hover:bg-slate-800 text-white font-bold px-4 py-2 rounded-xl transition text-xs shadow-md shadow-slate-900/10 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            Simpan Stok
                        </button>
                    </div>

                    {{-- FILTER TABS NAVIGATION (PER STAND) --}}
                    <div class="flex gap-1.5 overflow-x-auto pb-2.5 pt-3 px-4 border-b border-slate-100 flex-none scroll-area bg-slate-50/30">
                        @foreach($groupedMenus as $standName => $standMenus)
                            <button type="button" 
                                    onclick="switchStandTab({{ $loop->index }})" 
                                    id="btn-stand-{{ $loop->index }}" 
                                    class="stand-tab-btn shrink-0 px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all duration-200">
                                {{ $standName ?: 'Kantin Pusat' }}
                            </button>
                        @endforeach
                    </div>

                    {{-- SEARCH BAR INTERNAL STAND --}}
                    <div class="p-4 pb-0 flex-none bg-white">
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </span>
                            <input type="text" id="search-menu-input" onkeyup="searchMenuStock()" placeholder="Cari nama menu di stand ini..." class="w-full pl-9 pr-4 py-2 border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-orange-500/10 focus:border-orange-500 outline-none transition shadow-2xs">
                        </div>
                    </div>

                    {{-- Form Scroll Area Content --}}
                    <div class="flex-1 overflow-y-auto scroll-area bg-white p-4 pt-2">
                        <form action="{{ route('admin.menu.stock.bulk') }}" method="POST" id="bulk-stock-form">
                            @csrf

                            @foreach($groupedMenus as $standName => $standMenus)
                                <div id="panel-stand-{{ $loop->index }}" class="stand-panel-content hidden">
                                    
                                    {{-- Stand Info Sub-header --}}
                                    <div class="mb-3 flex justify-between items-center">
                                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>
                                            Daftar Menu {{ $standName ?: 'Kantin Pusat' }}
                                        </span>
                                        <span class="text-[9px] font-bold text-slate-500 bg-slate-50 border border-slate-200 px-2 py-0.5 rounded-md uppercase tracking-wider">{{ $standMenus->count() }} Item Total</span>
                                    </div>

                                    {{-- Data Grid Menu --}}
                                    <div class="border border-slate-200/60 rounded-xl overflow-hidden shadow-2xs">
                                        <table class="w-full text-left border-collapse">
                                            <tbody class="divide-y divide-slate-100 bg-white">
                                                @foreach($standMenus as $menu)
                                                <tr class="menu-stock-row hover:bg-slate-50/80 transition {{ $menu->stock == 0 ? 'bg-rose-50/20' : '' }}" data-menu-name="{{ strtolower($menu->name) }}">
                                                    
                                                    {{-- Kolom Gambar --}}
                                                    <td class="p-3 w-14 text-center align-middle">
                                                        <img src="{{ $menu->image ? asset('assets/img/menu/' . $menu->image) : 'https://placehold.co/100x100/ffedd5/ea580c?text=Menu' }}" 
                                                             class="w-10 h-10 rounded-lg object-cover border border-slate-200/80 shadow-3xs mx-auto"
                                                             onerror="this.src='https://placehold.co/100x100/ffedd5/ea580c?text=Menu'">
                                                    </td>
                                                    
                                                    {{-- Kolom Detail Menu --}}
                                                    <td class="p-3 align-middle">
                                                        <div class="font-bold text-slate-800 text-xs mb-0.5 leading-snug">{{ $menu->name }}</div>
                                                        <div class="text-[9px] text-slate-400 font-semibold uppercase tracking-wider flex items-center gap-1">
                                                            {{ $menu->category ?? 'Umum' }} 
                                                            <span class="text-slate-300">•</span> 
                                                            <span class="text-orange-600 font-extrabold">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                                        </div>
                                                    </td>
                                                    
                                                    {{-- Kolom Input Stok --}}
                                                    <td class="p-3 text-right align-middle w-32">
                                                        <div class="inline-flex items-center justify-center p-0.5 border {{ $menu->stock == 0 ? 'border-rose-300 bg-rose-50/50' : 'border-slate-200' }} rounded-xl bg-white shadow-2xs focus-within:border-orange-500 focus-within:ring-2 focus-within:ring-orange-500/10 transition-all">
                                                            <button type="button" onclick="this.nextElementSibling.stepDown();" class="w-6 h-6 rounded-lg bg-slate-50 hover:bg-slate-100 active:scale-95 text-slate-600 hover:text-rose-600 font-bold text-xs transition border border-slate-200 flex justify-center items-center">-</button>
                                                            
                                                            <input type="number" name="stocks[{{ $menu->id }}]" value="{{ $menu->stock }}" min="0" class="no-spinners w-10 text-center text-xs font-extrabold text-slate-800 py-1 focus:outline-none {{ $menu->stock == 0 ? 'text-rose-600 font-black' : '' }}">
                                                            
                                                            <button type="button" onclick="this.previousElementSibling.stepUp();" class="w-6 h-6 rounded-lg bg-slate-50 hover:bg-slate-100 active:scale-95 text-slate-600 hover:text-emerald-600 font-bold text-xs transition border border-slate-200 flex justify-center items-center">+</button>
                                                        </div>
                                                    </td>

                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                </div>
                            @endforeach
                        </form>
                    </div>

                </div>
            </div>

        </div>
    </div>

    {{-- SCRIPTS UTAMA --}}
    <script>
        let currentPendingCount = {{ collect($orders)->where('status','pending')->count() }};
        let currentLatestOrderId = {{ collect($orders)->max('id') ?? 0 }};

        // KONTROL TABS & MANAGEMENT SEARCH UNTUK PANEL STOK KANTIN
        function switchStandTab(index) {
            localStorage.setItem('adminActiveStockTab', index);
            
            // Sembunyikan seluruh section isi menu stand
            const contents = document.querySelectorAll('.stand-panel-content');
            contents.forEach(content => content.classList.add('hidden'));
            
            // Tampilkan stand terpilih
            const activeContent = document.getElementById('panel-stand-' + index);
            if(activeContent) activeContent.classList.remove('hidden');

            // Reset value input search saat pindah tab agar data tidak tersaring salah
            const searchInput = document.getElementById('search-menu-input');
            if(searchInput) {
                searchInput.value = '';
                searchMenuStock();
            }

            // Normalisasi seluruh style button tab stand ke non-aktif
            const buttons = document.querySelectorAll('.stand-tab-btn');
            buttons.forEach(btn => {
                btn.className = "stand-tab-btn shrink-0 px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all duration-200 bg-slate-50 text-slate-600 border border-slate-200/60 hover:bg-slate-100";
            });
            
            // Ubah button terpilih menjadi bergaya premium aktif
            const activeBtn = document.getElementById('btn-stand-' + index);
            if(activeBtn) {
                activeBtn.className = "stand-tab-btn shrink-0 px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all duration-200 bg-slate-900 text-white shadow-sm";
            }
        }

        function searchMenuStock() {
            const query = document.getElementById('search-menu-input').value.toLowerCase();
            const activePanel = document.querySelector('.stand-panel-content:not(.hidden)');
            if(!activePanel) return;

            const rows = activePanel.querySelectorAll('.menu-stock-row');
            rows.forEach(row => {
                const name = row.getAttribute('data-menu-name');
                if(name.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        function executePrintReceipt(button) {
            const card = button.closest('.order-card');
            if(!card) return;

            const id = card.getAttribute('data-id');
            const time = card.getAttribute('data-time');
            const customer = card.getAttribute('data-customer');
            const nim = card.getAttribute('data-nim');
            const orderType = card.getAttribute('data-type');
            const deliveryNotes = card.getAttribute('data-delivery-notes');
            const paymentMethod = card.getAttribute('data-payment-method');
            const totalPrice = card.getAttribute('data-total');

            let itemsHtml = '';
            const itemRows = card.querySelectorAll('.item-row');
            itemRows.forEach(row => {
                const name = row.getAttribute('data-name');
                const stand = row.getAttribute('data-stand');
                const qty = row.getAttribute('data-qty');
                const notes = row.getAttribute('data-notes');
                const price = row.getAttribute('data-price');

                itemsHtml += `
                    <tr>
                        <td>
                            <b>${qty}x</b> ${name} <br><span style="font-size:9px; color:#555;">[${stand}]</span>
                            ${notes ? `<br><span class="receipt-notes">* Catatan: "${notes}"</span>` : ''}
                        </td>
                        <td class="text-right" style="vertical-align: top;">${price}</td>
                    </tr>
                `;
            });

            const printWindow = window.open('', '_blank', 'width=450,height=600');
            if(!printWindow) {
                alert('Gagal mencetak! Mohon izinkan Pop-Up Blocker browser Anda untuk situs ini.');
                return;
            }

            const receiptTemplate = `
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Print Order #${id}</title>
                    <style>
                        @page { size: 80mm auto; margin: 0; }
                        body { font-family: 'Courier New', Courier, monospace; width: 72mm; padding: 4mm 2mm; margin: 0; font-size: 12px; color: #000; line-height: 1.3; }
                        .text-center { text-align: center; }
                        .text-right { text-align: right; }
                        .bold { font-weight: bold; }
                        .shop-title { font-size: 15px; font-weight: bold; text-transform: uppercase; }
                        .divider { border-top: 1px dashed #000; margin: 6px 0; }
                        .info-table, .items-table { width: 100%; border-collapse: collapse; }
                        .info-table td { font-size: 11px; padding: 1px 0; vertical-align: top; }
                        .items-table td { padding: 4px 0; vertical-align: top; font-size: 11px; }
                        .receipt-notes { font-style: italic; font-size: 10px; display: block; margin-top: 2px; color: #333; }
                        .total-row td { font-size: 13px; padding-top: 6px; }
                        .footer { font-size: 10px; margin-top: 12px; }
                    </style>
                </head>
                <body>
                    <div class="text-center shop-title">FOODCOURT UIMY</div>
                    <div class="text-center" style="font-size: 9px;">STRUK ANTRIAN DAPUR</div>
                    <div class="divider"></div>
                    
                    <table class="info-table">
                        <tr><td><b>ORDER ID :</b> #${id}</td><td class="text-right">${time}</td></tr>
                        <tr><td><b>NAMA    :</b> ${customer}</td><td class="text-right">${nim}</td></tr>
                        <tr><td><b>AMBIL   :</b> ${orderType}</td><td class="text-right"></td></tr>
                        ${deliveryNotes ? `<tr><td colspan="2" style="background:#f3f4f6; padding:3px; margin-top:2px;"><b>📍 KELAS:</b> ${deliveryNotes}</td></tr>` : ''}
                        <tr><td><b>BAYAR   :</b> ${paymentMethod}</td><td class="text-right"></td></tr>
                    </table>
                    
                    <div class="divider"></div>
                    <table class="items-table"><tbody>${itemsHtml}</tbody></table>
                    <div class="divider"></div>
                    
                    <table class="info-table">
                        <tr class="bold total-row"><td>TOTAL TAGIHAN:</td><td class="text-right">${totalPrice}</td></tr>
                    </table>
                    
                    <div class="divider"></div>
                    <div class="text-center footer">
                        * Serahkan struk ini ke stand foodcourt *<br>Terima Kasih & Selamat Menikmati
                    </div>
                </body>
                </html>
            `;

            printWindow.document.write(receiptTemplate);
            printWindow.document.close();
            printWindow.setTimeout(function() { printWindow.print(); printWindow.close(); }, 350);
        }

        function filterOrders(status) {
            localStorage.setItem('adminActiveTab', status);
            const container = document.getElementById('orders-container');
            if(!container) return;

            const cards = container.querySelectorAll('.order-card');
            let hasVisibleCard = false;
            
            cards.forEach(card => {
                if (status === 'all' || card.getAttribute('data-status') === status) {
                    card.style.display = 'block';
                    hasVisibleCard = true;
                } else {
                    card.style.display = 'none';
                }
            });

            let children = container.children;
            let currentDivider = null;
            let visibleCount = 0;

            for (let i = 0; i < children.length; i++) {
                let el = children[i];
                if (el.classList.contains('date-divider')) {
                    if (currentDivider !== null) currentDivider.style.display = visibleCount > 0 ? 'flex' : 'none';
                    currentDivider = el;
                    visibleCount = 0;
                } else if (el.classList.contains('order-card') && el.style.display !== 'none') {
                    visibleCount++;
                }
            }
            if (currentDivider !== null) currentDivider.style.display = visibleCount > 0 ? 'flex' : 'none';

            const buttons = document.querySelectorAll('[id^="btn-tab-"]');
            buttons.forEach(btn => btn.className = "px-3.5 py-2 rounded-xl bg-slate-50 text-slate-600 border border-slate-200/60 hover:bg-slate-100 transition flex items-center gap-2");
            const activeBtn = document.getElementById('btn-tab-' + status);
            if (activeBtn) activeBtn.className = "px-3.5 py-2 rounded-xl bg-slate-900 text-white shadow transition flex items-center gap-2";

            const jsEmpty = document.getElementById('js-empty-state');
            if(jsEmpty) jsEmpty.style.display = hasVisibleCard ? 'none' : 'block';
        }

        function checkIncomingOrdersAutomatic() {
            fetch("{{ route('admin.check.orders') }}")
                .then(response => response.json())
                .then(data => {
                    if (data.latest_order_id > currentLatestOrderId || data.pending_count > currentPendingCount) {
                        currentPendingCount = data.pending_count;
                        currentLatestOrderId = data.latest_order_id;
                        window.location.reload();
                    }
                })
                .catch(error => console.error("Error saat sinkronisasi data antrean:", error));
        }

        document.addEventListener("DOMContentLoaded", function() {
            // Pemulihan Tab Status Order
            let savedTab = localStorage.getItem('adminActiveTab') || 'all';
            filterOrders(savedTab);
            
            // Pemulihan Tab Stand Stok Aktif (Default ke index 0 jika tidak ada)
            let savedStockTab = localStorage.getItem('adminActiveStockTab') || 0;
            switchStandTab(parseInt(savedStockTab));

            setInterval(checkIncomingOrdersAutomatic, 10000);
        });
    </script>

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