<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - FoodCourt Professional</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { transition: opacity 0.4s ease; }
        .scroll-area::-webkit-scrollbar { width: 5px; height: 5px; }
        .scroll-area::-webkit-scrollbar-track { background: transparent; }
        .scroll-area::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 10px; }
        .scroll-area::-webkit-scrollbar-thumb:hover { background-color: #94a3b8; }

        @media print {
            body * { visibility: hidden; }
            #print-receipt-area, #print-receipt-area * { visibility: visible; }
            #print-receipt-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                max-width: 80mm;
                padding: 10px;
                background: white;
                color: black;
            }
            .no-print { display: none !important; }
        }

      /* Container Utama Banner */
.alert-operasional {
    display: flex;
    align-items: center;
    padding: 12px;
    border-radius: 12px;
    margin-bottom: 16px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}

/* Warna dinamis sesuai status */
.status-buka { 
    background-color: #eff6ff; 
    border: 1px solid #bfdbfe; 
    color: #1e40af; 
}
.status-tutup { 
    background-color: #fef2f2; 
    border: 1px solid #fecaca; 
    color: #991b1b; 
}

/* --- Ikon Animasi Bounce --- */
.icon-lucu {
    padding-right: 12px;
    flex-shrink: 0;
    font-size: 1.1rem;
    animation: icon-bounce 1s ease-in-out infinite; /* Efek bounce dikembalikan */
}

/* Keyframes untuk Ikon Melompat */
@keyframes icon-bounce {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-5px); /* Ngangkat sedikit ke atas */
    }
}

/* --- Teks Diam dan Berkedip --- */
.teks-berkedip {
    animation: kedip-smooth 2s ease-in-out infinite; 
}

/* Keyframes untuk efek kedip (meredup lalu terang) */
@keyframes kedip-smooth {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.3; 
    }
}
       
    </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans flex flex-col lg:h-screen lg:overflow-hidden relative">

    {{-- MODAL SUKSES PESANAN (AJAX READY) --}}
    <div id="success-modal" class="fixed inset-0 z-[110] hidden bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl w-full max-w-sm shadow-2xl p-6 text-center relative border border-slate-100 max-h-[95vh] flex flex-col">
            
            <button type="button" id="close-x-btn" onclick="closeSuccessModal()" class="absolute top-4 right-5 text-slate-400 hover:text-slate-600 font-bold text-2xl transition">&times;</button>
            
            <div class="overflow-y-auto flex-1 scroll-area pr-1">
                <div class="w-14 h-14 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-3 text-2xl shadow-inner mt-2">
                    ✓
                </div>
                <h3 class="font-bold text-lg text-slate-800 mb-1">Pesanan Berhasil!</h3>
                <p class="text-xs text-slate-500 mb-4"></p>
                
                <div id="pickup-warning" class="hidden bg-amber-50 border border-amber-200 text-amber-800 text-xs rounded-xl p-3 text-left flex items-start gap-2.5 mb-4">
                    <span class="text-base mt-0.5">⚠️</span>
                    <div>
                        <p class="font-bold text-amber-950">Peringatan Penting (Pick Up):</p>
                        <p class="text-[11px] opacity-90 mt-0.5 leading-relaxed">Silakan <strong>Cetak Struk</strong> atau <strong>Screenshot</strong> tampilan struk di bawah ini terlebih dahulu untuk mengaktifkan tombol keluar dan memudahkan pengambilan makanan.</p>
                    </div>
                </div>
                
                <div id="print-receipt-area" class="hidden text-left font-mono text-xs p-4 bg-slate-50 border border-dashed border-slate-300 rounded-xl mb-2">
                    <div class="text-center border-b border-dashed pb-2 mb-2">
                        <h4 class="font-bold text-sm">🌽 FOODCOURT KANTIN</h4>
                        <p class="text-[10px]">Bukti Pembelian Konsumen</p>
                        <p class="text-[9px] text-slate-400 mt-0.5" id="print-date"></p>
                    </div>
                    <div class="space-y-1 text-[11px] border-b border-dashed pb-2 mb-2">
                        <p><strong>Nama:</strong> {{ $user->name }}</p>
                        <p><strong>NIM/ID:</strong> {{ $user->nim }}</p>
                        <p><strong>Metode:</strong> <span id="print-order-type" class="bg-white px-1 rounded font-bold border border-slate-200 text-[10px]"></span></p>
                        <p><strong>Bayar:</strong> <span id="print-payment" class="font-bold"></span></p>
                    </div>
                    <div id="print-items" class="space-y-2 border-b border-dashed pb-2 mb-2 text-[11px]"></div>
                    <div class="flex justify-between font-bold text-xs">
                        <span>TOTAL TAGIHAN:</span>
                        <span id="print-total" class="text-orange-600"></span>
                    </div>
                    <div class="text-center mt-3 pt-2 border-t border-dashed text-[10px] text-slate-400">
                        <p id="print-footer-note">Tunjukkan struk ini ke kasir/stand jika diperlukan</p>
                        <p class="font-bold mt-0.5 text-slate-600">Terima Kasih! 🙏</p>
                    </div>
                </div>
            </div>

            <div class="space-y-2 mt-4 pt-2 border-t border-slate-100 flex-none">
                <div class="grid grid-cols-2 gap-2" id="action-receipt-buttons">
                    <button type="button" id="print-receipt-btn" onclick="handlePrintReceipt()" class="w-full bg-blue-600 text-white font-bold py-2.5 rounded-xl hover:bg-blue-700 transition shadow-md text-xs flex items-center justify-center gap-1.5">
                        🖨️ Cetak Struk
                    </button>
                    <button type="button" id="screenshot-btn" onclick="unlockSuccessModal('screenshot')" class="w-full bg-indigo-600 text-white font-bold py-2.5 rounded-xl hover:bg-indigo-700 transition shadow-md text-xs flex items-center justify-center gap-1.5">
                        📸 Sudah SS
                    </button>
                </div>
                
                <button type="button" id="order-again-btn" onclick="closeSuccessModal()" class="w-full text-center font-bold py-3 rounded-xl transition text-sm">
                    Pesan Makanan Lagi
                </button>
            </div>
        </div>
    </div>

    {{-- MODAL KONFIRMASI CHECKOUT --}}
    <div id="confirm-modal" class="fixed inset-0 z-[100] hidden bg-black/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
            <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-white sticky top-0">
                <h3 class="font-bold text-lg text-slate-800">📋 Konfirmasi Pesanan</h3>
                <button type="button" onclick="closeConfirmModal()" class="text-slate-400 hover:text-red-500 font-bold text-2xl transition">&times;</button>
            </div>
            
            <div class="p-5 overflow-y-auto flex-1 bg-slate-50/50 scroll-area">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Daftar Pesanan</p>
                <div id="modal-order-items" class="space-y-3 mb-5 bg-white p-4 rounded-xl border border-slate-100 shadow-sm"></div>

                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Detail Pengiriman & Pembayaran</p>
                <div class="space-y-2 text-sm text-slate-600 bg-white p-4 rounded-xl border border-slate-100 shadow-sm mb-2">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500 text-xs">Metode</span>
                        <span id="modal-order-type" class="font-bold text-slate-800 bg-slate-100 px-2 py-1 rounded text-xs"></span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500 text-xs">Pembayaran</span>
                        <span id="modal-payment-method" class="font-bold text-slate-800 bg-slate-100 px-2 py-1 rounded text-xs"></span>
                    </div>
                    <hr class="border-dashed border-slate-200 my-2">
                    <div class="flex justify-between">
                        <span class="text-slate-500 text-xs">Subtotal</span>
                        <span id="modal-subtotal" class="font-bold text-slate-700 text-xs"></span>
                    </div>
                    <div class="flex justify-between text-slate-600" id="modal-delivery-fee-row" style="display:none;">
                        <span class="text-slate-500 text-xs">Biaya Antar</span>
                        <span class="font-bold text-slate-700 text-xs">Rp 2.000</span>
                    </div>
                </div>
            </div>

            <div class="p-4 border-t border-slate-100 bg-white">
                <div class="flex justify-between items-center mb-4 px-1">
                    <span class="font-bold text-slate-500 text-sm">Total Tagihan:</span>
                    <span id="modal-total" class="font-black text-orange-500 text-xl"></span>
                </div>
                <div class="flex gap-2">
                    <button type="button" onclick="closeConfirmModal()" class="flex-1 bg-slate-100 text-slate-600 font-bold py-3 rounded-xl hover:bg-slate-200 transition text-sm">Kembali</button>
                    <button type="button" onclick="submitCheckoutForm()" class="flex-[2] bg-orange-500 text-white font-bold py-3 rounded-xl hover:bg-orange-600 transition shadow-md text-sm">Konfirmasi & Pesan</button>
                </div>
            </div>
        </div>
    </div>

    {{-- TOPBAR BRAND & WELCOME BANNER --}}
    <div class="flex-none bg-slate-50 px-4 md:px-6 pt-4 pb-2 z-50 border-b border-slate-200 shadow-sm">
        <div class="max-w-7xl mx-auto space-y-3">
            
            <div class="flex justify-between items-center bg-white p-3.5 rounded-xl shadow-sm border border-slate-100">
                <div class="font-black text-xl text-orange-500 flex items-center gap-2 tracking-tight">
                    🌽   FoodCourt UIMY
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right hidden sm:block">
                        <p class="font-bold text-sm text-slate-700">{{ $user->name }} <span class="text-orange-500 text-[10px] bg-orange-50 px-1.5 py-0.5 rounded-md font-bold ml-1 uppercase border border-orange-200">{{ $user->role }}</span></p>
                        <p class="text-[11px] text-gray-400 font-medium">NIM/ID: {{ $user->nim }}</p>
                    </div>
                    <form id="form-logout" action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-xs text-red-500 border border-red-200 px-3 py-1.5 rounded-lg hover:bg-red-50 font-bold transition">Keluar</button>
                    </form>
                </div>
            </div>

            {{-- BANNER OPERASIONAL KANTIN (BUKA/TUTUP) --}}
@php 
    $isKantinOpenStatus = Cache::get('kantin_status', 'buka') === 'buka'; 
@endphp

<div id="banner-operasional" class="alert-operasional {{ $isKantinOpenStatus ? 'status-buka' : 'status-tutup' }}">
    <div class="icon-lucu">📢</div>
    <div class="teks-berkedip">
        @if($isKantinOpenStatus)
             Selamat Datang! Kantin saat ini sedang <strong>BUKA</strong>. Jam operasional kantin adalah Senin-Jumat, 08:00 - 16:00 WIB. Yuk, pesan santapanmu sekarang!
        @else
            <strong>Perhatian!</strong> Saat ini kantin sedang <strong>TUTUP</strong>. Jam operasional kantin adalah Senin-Jumat, 08:00 - 16:00 WIB.
        @endif
    </div>
</div>

            <div class="bg-gradient-to-r from-orange-500 to-amber-500 p-5 rounded-xl text-white shadow-md flex justify-between items-center">
                <div>
                    <h1 class="text-xl font-black tracking-tight">Hallo, {{ $user->name }}! 👋</h1>
                    <p class="text-xs opacity-90 mt-0.5">Mau jajan makanan atau minuman apa di Kantin FoodCourt hari ini?</p>
                </div>
            </div>

            @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl shadow-sm text-xs font-bold">
                ❌ {{ session('error') }}
            </div>
            @endif

        </div>
    </div>

    {{-- MAIN LAYOUT DASHBOARD --}}
    <div class="flex-1 flex flex-col lg:overflow-hidden px-4 md:px-6 pt-4 pb-4">
        <div class="max-w-7xl mx-auto w-full h-full flex flex-col lg:flex-row gap-6 items-start">
            
            {{-- SEKSI KIRI: DAFTAR MENU & RIWAYAT --}}
            <div class="flex-1 w-full lg:h-full lg:overflow-y-auto scroll-area pr-0 lg:pr-3 pb-10">
                
                @php $isKantinOpen = Cache::get('kantin_status', 'buka') === 'buka'; @endphp

                <div id="alert-tutup-statis" style="display: {{ !$isKantinOpen ? 'flex' : 'none' }};" class="mb-6 bg-rose-50 border border-rose-200 p-4 rounded-2xl items-center gap-4 shadow-sm animate-pulse">
                    <div class="bg-rose-100 w-12 h-12 rounded-full text-2xl flex items-center justify-center flex-none shadow-inner border border-rose-200">🛑</div>
                    <div>
                        <h2 class="font-black text-rose-700 text-sm tracking-tight uppercase">Kantin Sedang Tutup</h2>
                        <p class="text-[11px] text-rose-600/90 mt-0.5 leading-relaxed font-medium">Mohon maaf, FoodCourt saat ini sedang tidak menerima pesanan. Silakan cek kembali beberapa saat lagi ya!</p>
                    </div>
                </div>

                {{-- INTEGRASI BARU: TOMBOL FILTER STAND KANTIN --}}
                <div class="mb-6 bg-white p-4 rounded-2xl border border-slate-200/70 shadow-sm">
                    <h2 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3 flex items-center gap-1.5">
                        <span>🏪</span> Pilih Stand FoodCourt
                    </h2>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-2" id="stand-filters">
                        <button onclick="filterStand('Semua')" data-filter="Semua" class="stand-btn bg-orange-500 text-white font-bold py-2 px-3 rounded-xl border border-orange-200 shadow-sm transition text-xs">Semua Menu</button>
                        <button onclick="filterStand('Bu Cahya')" data-filter="Bu Cahya" class="stand-btn bg-white text-slate-600 hover:bg-orange-50 hover:text-orange-600 font-bold py-2 px-3 rounded-xl border border-slate-200 shadow-sm transition text-xs text-ellipsis overflow-hidden whitespace-nowrap">Stand Bu Cahya</button>
                        <button onclick="filterStand('Bu Dewi')" data-filter="Bu Dewi" class="stand-btn bg-white text-slate-600 hover:bg-orange-50 hover:text-orange-600 font-bold py-2 px-3 rounded-xl border border-slate-200 shadow-sm transition text-xs text-ellipsis overflow-hidden whitespace-nowrap">Stand Bu Dewi</button>
                        <button onclick="filterStand('Mas Epall')" data-filter="Mas Epall" class="stand-btn bg-white text-slate-600 hover:bg-orange-50 hover:text-orange-600 font-bold py-2 px-3 rounded-xl border border-slate-200 shadow-sm transition text-xs text-ellipsis overflow-hidden whitespace-nowrap">Stand Mas Epall</button>
                        <button onclick="filterStand('Pak Slamet')" data-filter="Pak Slamet" class="stand-btn bg-white text-slate-600 hover:bg-orange-50 hover:text-orange-600 font-bold py-2 px-3 rounded-xl border border-slate-200 shadow-sm transition text-xs text-ellipsis overflow-hidden whitespace-nowrap">Stand Pak Slamet</button>
                    </div>
                </div>
                {{-- SECTION MENU MAKANAN --}}
                <div class="mb-6 bg-white p-5 rounded-2xl border border-slate-200/70 shadow-sm">
                    <div class="flex justify-between items-center mb-4 border-b pb-3">
                        <h2 class="text-xs font-bold text-gray-400 uppercase tracking-wider">🍛 Menu Makanan Utama</h2>
                        <span class="text-[10px] bg-orange-50 text-orange-600 px-2 py-0.5 font-bold rounded-full">Tersedia</span>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3.5">
                        @foreach($menus->where('category', 'Makanan') as $menu)
                        <div class="menu-card bg-slate-50 p-3 rounded-xl border border-slate-200/60 flex gap-3 items-center hover:border-orange-300 hover:bg-white hover:shadow-md transition duration-200 h-28 {{ $menu->stock <= 0 ? 'opacity-70 grayscale-[30%]' : '' }}" data-id="{{ $menu->id }}" data-stand="{{ $menu->stand }}">
                            <img src="{{ $menu->image ? asset('assets/img/menu/' . $menu->image) : 'https://placehold.co/200x200/ffedd5/ea580c?text=Food' }}" 
                                 alt="{{ $menu->name }}" 
                                 onerror="this.src='https://placehold.co/200x200/ffedd5/ea580c?text=Food'"
                                 class="w-20 h-20 object-cover rounded-lg shadow-sm flex-none">
                            <div class="flex-1 min-w-0">
                                <h3 class="font-bold text-slate-700 text-xs leading-tight truncate">{{ $menu->name }}</h3>
                                <p class="text-[9px] text-orange-600 bg-orange-50 font-bold px-1.5 py-0.5 rounded-md inline-block mt-0.5 mb-0.5 border border-orange-100">🏪 {{ $menu->stand }}</p>
                                <p class="menu-stock-text text-[10px] text-gray-400 mt-0.5 font-medium" data-id="{{ $menu->id }}">Stok: {{ $menu->stock }}</p>
                                <p class="text-orange-500 font-black mt-1 text-xs">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                            </div>
                            <div class="flex-none">
                                <button onclick="addToCart({{ $menu->id }}, '{{ addslashes($menu->name) }}', {{ $menu->price }}, {{ $menu->stock }}, '{{ $menu->stand }}')" 
                                    data-id="{{ $menu->id }}"
                                    data-color="orange"
                                    class="menu-action-btn transition font-bold shadow-sm flex items-center justify-center {{ ($menu->stock > 0 && $isKantinOpen) ? 'bg-white text-orange-500 border border-orange-200 w-8 h-8 rounded-xl hover:bg-orange-500 hover:text-white' : 'bg-slate-100 text-slate-400 border border-slate-200 px-1.5 py-1 rounded-md text-[9px] cursor-not-allowed' }}"
                                    {{ ($menu->stock <= 0 || !$isKantinOpen) ? 'disabled' : '' }}>
                                    {{ !$isKantinOpen ? 'Tutup' : ($menu->stock > 0 ? '+' : 'Habis') }}
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

               {{-- SECTION MENU MINUMAN --}}
                <div class="mb-6 bg-white p-5 rounded-2xl border border-slate-200/70 shadow-sm">
                    <div class="flex justify-between items-center mb-4 border-b pb-3">
                        <h2 class="text-xs font-bold text-gray-400 uppercase tracking-wider">🍹 Menu Minuman Segar</h2>
                        <span class="text-[10px] bg-blue-50 text-blue-600 px-2 py-0.5 font-bold rounded-full">Dingin & Hangat</span>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3.5">
                        @foreach($menus->where('category', 'Minuman') as $menu)
                        <div class="menu-card bg-slate-50 p-3 rounded-xl border border-slate-200/60 flex gap-3 items-center hover:border-blue-300 hover:bg-white hover:shadow-md transition duration-200 h-28 {{ $menu->stock <= 0 ? 'opacity-70 grayscale-[30%]' : '' }}" data-id="{{ $menu->id }}" data-stand="{{ $menu->stand }}">
                            <img src="{{ $menu->image ? asset('assets/img/menu/' . $menu->image) : 'https://placehold.co/200x200/e0f2fe/0284c7?text=Drink' }}" 
                                 alt="{{ $menu->name }}" 
                                 onerror="this.src='https://placehold.co/200x200/e0f2fe/0284c7?text=Drink'"
                                 class="w-20 h-20 object-cover rounded-lg shadow-sm flex-none">
                            <div class="flex-1 min-w-0">
                                <h3 class="font-bold text-slate-700 text-xs leading-tight truncate">{{ $menu->name }}</h3>
                                <p class="text-[9px] text-blue-600 bg-blue-50 font-bold px-1.5 py-0.5 rounded-md inline-block mt-0.5 mb-0.5 border border-blue-100">🏪 {{ $menu->stand }}</p>
                                <p class="menu-stock-text text-[10px] text-gray-400 mt-0.5 font-medium" data-id="{{ $menu->id }}">Stok: {{ $menu->stock }}</p>
                                <p class="text-blue-500 font-black mt-1 text-xs">Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
                            </div>
                            <div class="flex-none">
                                <button onclick="addToCart({{ $menu->id }}, '{{ addslashes($menu->name) }}', {{ $menu->price }}, {{ $menu->stock }}, '{{ $menu->stand }}')" 
                                    data-id="{{ $menu->id }}"
                                    data-color="blue"
                                    class="menu-action-btn transition font-bold shadow-sm flex items-center justify-center {{ ($menu->stock > 0 && $isKantinOpen) ? 'bg-white text-blue-500 border border-blue-200 w-8 h-8 rounded-xl hover:bg-blue-500 hover:text-white' : 'bg-slate-100 text-slate-400 border border-slate-200 px-1.5 py-1 rounded-md text-[9px] cursor-not-allowed' }}"
                                    {{ ($menu->stock <= 0 || !$isKantinOpen) ? 'disabled' : '' }}>
                                    {{ !$isKantinOpen ? 'Tutup' : ($menu->stock > 0 ? '+' : 'Habis') }}
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- RIWAYAT PESANAN --}}
                <div class="mt-6">
                    <h2 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3 border-b pb-1">🧾 Riwayat Transaksi</h2>
                    @if($orders->count() == 0)
                        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 text-center text-gray-400 text-xs">
                            Belum ada riwayat pesanan dari akun Anda.
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($orders as $order)
                            <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200 relative hover:shadow-md transition">
                                <div id="status-badge-{{ $order->id }}" class="absolute top-4 right-4 text-[10px] font-bold px-2 py-0.5 rounded-md uppercase {{ $order->status == 'pending' ? 'bg-yellow-50 text-yellow-700 border border-yellow-200' : ($order->status == 'diproses' ? 'bg-blue-50 text-blue-700 border border-blue-200' : ($order->status == 'dikirim' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-green-50 text-green-700 border border-green-200')) }}">
                                    {{ $order->status }}
                                </div>
                                <h3 class="font-bold text-slate-700 text-sm">Order #{{ $order->id }}</h3>
                                <p class="text-[10px] text-gray-400 mb-3">{{ $order->created_at->format('d M Y, H:i') }} WIB</p>
                                
                                <div class="bg-slate-50 p-2.5 rounded-lg text-xs mb-3 space-y-1 text-slate-600 border border-slate-100">
                                    <p class="flex justify-between"><span>Metode Ambil:</span> <span class="font-medium text-slate-700">{{ $order->order_type }}</span></p>
                                    @if($order->order_type == 'Antar ke Kelas' && $order->delivery_notes)
                                        <p class="flex justify-between"><span>Tujuan Kelas:</span> <span class="font-medium text-slate-700">{{ $order->delivery_notes }}</span></p>
                                    @endif
                                    
                                    @if($order->order_type == 'Antar ke Kelas')
                                        <p class="flex justify-between border-t border-dashed border-slate-200 pt-1 mt-1">
                                            <span>🛵 Driver Pengantar:</span> 
                                            <span id="driver-name-{{ $order->id }}" class="font-black text-orange-600">
                                                {{ $order->driver->name ?? 'Mencari Driver Terdekat...' }}
                                            </span>
                                        </p>
                                    @endif

                                    <p class="flex justify-between"><span>Pembayaran:</span> <span class="uppercase font-bold text-orange-600">{{ $order->payment_method }}</span></p>
                                </div>

                                <div class="space-y-1.5 mb-3 border-b border-slate-100 pb-3 text-xs">
                                    @foreach($order->items as $item)
                                    <div>
                                        <div class="flex justify-between">
                                            <span class="text-slate-600">{{ $item->quantity }}x {{ $item->menu->name ?? 'Menu' }}</span>
                                            <span class="text-slate-700 font-medium">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                                        </div>
                                        @if($item->notes)
                                            <p class="text-[10px] text-orange-500 italic mt-0.5 bg-orange-50/50 px-1.5 py-0.5 rounded">Catatan: {{ $item->notes }}</p>
                                        @endif
                                    </div>
                                    @endforeach
                                </div>
                                
                                <div class="flex justify-between items-center font-black text-orange-500 text-sm">
                                    <span>Total Bayar</span>
                                    <span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                                </div>

                                @if($order->order_type == 'Antar ke Kelas' && $order->created_at->gt(now()->subDay()))
                                <div class="mt-4 pt-3 border-t border-slate-100">
                                    <button type="button" onclick="toggleChatBox({{ $order->id }})" class="w-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-2 px-3 rounded-xl text-xs flex items-center justify-center gap-1.5 transition">
                                        💬 Hubungi Driver <span id="chat-alert-{{ $order->id }}" class="hidden w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                                    </button>
                                    
                                    <div id="chat-box-{{ $order->id }}" class="hidden mt-3 border border-slate-200 rounded-xl bg-slate-50 flex flex-col h-64 overflow-hidden shadow-inner transition duration-200">
                                        <div class="bg-slate-200 px-3 py-2 text-[11px] font-bold text-slate-700 flex justify-between items-center border-b border-slate-300">
                                            <span id="chat-header-name-{{ $order->id }}">{{ $order->driver->name ?? 'Mencari Driver...' }}</span>
                                            <span class="text-[9px] bg-emerald-500 text-white px-1.5 py-0.5 rounded font-mono uppercase tracking-widest">Live</span>
                                        </div>
                                        <div id="chat-messages-{{ $order->id }}" class="flex-1 p-3 overflow-y-auto space-y-2 text-xs scroll-area flex flex-col">
                                            @if(isset($order->messages) && $order->messages->count() > 0)
                                                @foreach($order->messages as $msg)
                                                    <div class="flex flex-col {{ $msg->user_id == $user->id ? 'items-end' : 'items-start' }}">
                                                        <div class="p-2.5 rounded-2xl max-w-[85%] break-words shadow-sm {{ $msg->user_id == $user->id ? 'bg-orange-500 text-white rounded-tr-none' : 'bg-white text-slate-700 border border-slate-200 rounded-tl-none' }}">
                                                            {{ $msg->message }}
                                                        </div>
                                                        <span class="text-[8px] text-gray-400 mt-0.5 px-1">{{ $msg->created_at->format('H:i') }}</span>
                                                    </div>
                                                @endforeach
                                            @else
                                                <p id="chat-empty-{{ $order->id }}" class="text-center text-slate-400 text-[10px] py-12 my-auto">Belum ada percakapan. Silakan mulai obrolan.</p>
                                            @endif
                                        </div>
                                        
                                        <div id="chat-input-wrapper-{{ $order->id }}">
                                            @if($order->status == 'selesai')
                                                <div class="p-2.5 border-t border-slate-200 bg-slate-100 text-center text-[11px] font-bold text-slate-400">
                                                    🔒 Chat telah berakhir (Riwayat disimpan 24 jam)
                                                </div>
                                            @else
                                                <form id="chat-form-{{ $order->id }}" onsubmit="sendLiveMessage(event, {{ $order->id }})" class="p-2 border-t border-slate-200 bg-white flex gap-1.5 items-center">
                                                    @csrf
                                                    <input type="text" id="chat-input-{{ $order->id }}" placeholder="Ketik pesan..." class="flex-1 px-3 py-1.5 border rounded-lg text-xs focus:outline-none focus:ring-1 focus:ring-orange-400 bg-slate-50" autocomplete="off">
                                                    <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-3 py-1.5 rounded-lg text-xs font-bold transition flex-none shadow">Kirim</button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endif

                            </div>
                            @endforeach
                        </div>
                    @endif
                </div>

            </div>

            {{-- SEKSI KANAN: KERANJANG BELANJA --}}
            <div class="w-full lg:w-80 flex-none lg:h-full flex flex-col sticky top-0">
                <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-200/80 flex flex-col h-full max-h-full">
                    <h2 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3 border-b pb-2 flex-none">🛒 Ringkasan Keranjang</h2>
                    
                    <div id="cart-items" class="flex-1 overflow-y-auto text-sm mb-3 scroll-area pr-1">
                        <p class="text-gray-400 text-center py-8 text-xs">Keranjang masih kosong, yuk jajan!</p>
                    </div>

                    <div class="flex-none border-t pt-3">
                        <div class="space-y-1 text-xs mb-3">
                            <div class="flex justify-between font-medium text-slate-600">
                                <span>Subtotal Menu:</span>
                                <span id="cart-subtotal" class="font-bold text-slate-800">Rp 0</span>
                            </div>
                            <div class="flex justify-between text-slate-500" id="delivery-fee-display" style="display: none;">
                                <span>Biaya Kirim Kelas:</span>
                                <span class="font-bold text-slate-800">Rp 2.000</span>
                            </div>
                            <div class="flex justify-between font-black text-orange-500 text-base pt-2 border-t border-dashed">
                                <span>Total Tagihan:</span>
                                <span id="cart-total">Rp 0</span>
                            </div>
                        </div>

                        <form action="{{ route('checkout') }}" method="POST" id="checkout-form">
                            @csrf
                            <input type="hidden" name="cart_data" id="cart-data-input">
                            
                            <div class="mb-3">
                                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1.5">🚚 Metode Pengambilan</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <label class="flex items-center justify-center text-center p-2 rounded-lg border cursor-pointer hover:bg-slate-50 transition">
                                        <input type="radio" name="order_type" value="Pick Up" class="sr-only peer" checked onchange="updateTotal()">
                                        <div class="bg-white border border-transparent rounded-md w-full py-1 peer-checked:border-orange-200 peer-checked:bg-orange-50/50 peer-checked:text-orange-600 text-slate-600 transition">
                                            <span class="text-[11px] font-bold block">Pick Up</span>
                                            <span class="text-[8px] opacity-70 block -mt-0.5">Ambil di Stand</span>
                                        </div>
                                    </label>

                                    <div id="driver-status-wrapper" class="w-full">
                                        @if($onlineDriversCount > 0)
                                        <label class="flex items-center justify-center text-center p-2 rounded-lg border cursor-pointer hover:bg-slate-50 transition relative h-full w-full">
                                            <input type="radio" name="order_type" value="Antar ke Kelas" class="sr-only peer" onchange="updateTotal()">
                                            <div class="bg-white border border-transparent rounded-md w-full py-1 peer-checked:border-orange-200 peer-checked:bg-orange-50/50 peer-checked:text-orange-600 text-slate-600 transition">
                                                <span class="text-[11px] font-bold block">Antar Kelas</span>
                                                <span id="online-drivers-badge" class="text-[8px] text-emerald-600 font-bold animate-pulse block -mt-0.5">🟢 {{ $onlineDriversCount }} Driver Aktif</span>
                                            </div>
                                        </label>
                                        @else
                                        <div class="flex items-center justify-center text-center p-2 rounded-lg border cursor-not-allowed bg-slate-50 opacity-60 relative group h-full w-full">
                                            <div class="w-full py-1">
                                                <span class="text-[11px] font-bold text-slate-400 line-through block">Antar Kelas</span>
                                                <span class="text-[8px] text-rose-500 font-bold block -mt-0.5">🔴 Tidak Tersedia</span>
                                            </div>
                                            <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-slate-800 text-white text-[9px] px-2 py-1 rounded hidden group-hover:block whitespace-nowrap z-10 shadow-md">
                                                Semua driver offline
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3" id="delivery-notes-container" style="display: none;">
                                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">📝 Nomor / Nama Kelas</label>
                                <input type="text" name="delivery_notes" placeholder="Contoh: Gedung B Ruang 302" class="w-full text-xs p-2 border rounded-lg focus:outline-none bg-slate-50 focus:bg-white focus:ring-1 focus:ring-orange-400">
                            </div>

                            <div class="mb-4">
                                <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">💳 Metode Pembayaran</label>
                                <select name="payment_method" class="w-full p-2 border rounded-lg text-xs bg-slate-50 focus:outline-none font-bold text-slate-700">
                                    <option value="Cash">💵 Cash (Tunai ke Kasir)</option>
                                    <option value="QRIS">📱 QRIS / Digital Wallet</option>
                                </select>
                            </div>

                            <button type="button" onclick="openConfirmModal()" class="w-full bg-orange-500 text-white font-bold py-2.5 rounded-xl hover:bg-orange-600 transition disabled:opacity-40 disabled:cursor-not-allowed shadow-md text-sm" id="checkout-btn" disabled>
                                Amankan Pesanan
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- LOGIKA JAVASCRIPT DASHBOARD --}}
    <script>
        let cart = JSON.parse(localStorage.getItem('active_cart')) || {};
        let isUnlocked = false; 
        let successModalOrderType = 'Pick Up';
        
        let isKantinOpenJS = {{ Cache::get('kantin_status', 'buka') === 'buka' ? 'true' : 'false' }};

        // INTEGRASI BARU: FUNGSI FILTER STAND
        function filterStand(namaStand) {
            // 1. Ubah warna tombol filter aktif
            const buttons = document.querySelectorAll('.stand-btn');
            buttons.forEach(btn => {
                if (btn.getAttribute('data-filter') === namaStand) {
                    btn.className = "stand-btn bg-orange-500 text-white font-bold py-2 px-3 rounded-xl border border-orange-200 shadow-sm transition text-xs";
                } else {
                    btn.className = "stand-btn bg-white text-slate-600 hover:bg-orange-50 hover:text-orange-600 font-bold py-2 px-3 rounded-xl border border-slate-200 shadow-sm transition text-xs text-ellipsis overflow-hidden whitespace-nowrap";
                }
            });

            // 2. Tampilkan atau sembunyikan kartu menu berdasarkan data-stand
            const menuCards = document.querySelectorAll('.menu-card');
            menuCards.forEach(card => {
                const standPemilik = card.getAttribute('data-stand');
                if (namaStand === 'Semua' || standPemilik === namaStand) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            });
        }

        // PERUBAHAN: Menambahkan parameter standName
        function addToCart(id, name, price, maxStock, standName = 'Kantin') {
            if (!isKantinOpenJS) {
                Swal.fire({
                    icon: 'error',
                    title: 'Kantin Tutup',
                    text: 'Maaf, kantin sedang tutup. Anda tidak bisa menambahkan pesanan ke keranjang.',
                    confirmButtonColor: '#ea580c'
                });
                return;
            }

            if (cart[id]) {
                if (cart[id].qty >= maxStock) {
                    alert(`⚠️ Maaf, sisa stok ${name} hanya tinggal ${maxStock} porsi.`);
                    return;
                }
                cart[id].qty++;
                cart[id].maxStock = maxStock;
            } else {
                if (maxStock <= 0) {
                    alert(`⚠️ Maaf, ${name} saat ini sudah habis terjual.`);
                    return;
                }
                // PERUBAHAN: Menyimpan nama stand ke dalam objek keranjang
                cart[id] = { id: id, name: name, price: price, qty: 1, note: '', maxStock: maxStock, stand: standName }; 
            }
            renderCart();
        }

        function removeFromCart(id) {
            if (cart[id]) {
                cart[id].qty--;
                if (cart[id].qty <= 0) {
                    delete cart[id];
                }
            }
            renderCart();
        }

        function updateItemNote(id, noteValue) {
            if (cart[id]) {
                cart[id].note = noteValue;
                document.getElementById('cart-data-input').value = JSON.stringify(Object.values(cart));
                localStorage.setItem('active_cart', JSON.stringify(cart));
                localStorage.setItem('last_cart_print', JSON.stringify(Object.values(cart)));
            }
        }

        function renderCart() {
            const cartContainer = document.getElementById('cart-items');
            const checkoutBtn = document.getElementById('checkout-btn');
            const cartInput = document.getElementById('cart-data-input');
            
            let html = '';
            let subtotal = 0;
            let hasItems = false;

            for (let id in cart) {
                hasItems = true;
                let item = cart[id];
                subtotal += item.price * item.qty;

                // PERUBAHAN: Menampilkan label stand di ringkasan keranjang
                html += `
                    <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl mb-3 shadow-sm hover:bg-white transition duration-150">
                        <div class="flex justify-between items-start gap-2">
                            <div class="flex-1 min-w-0">
                                <p class="font-bold text-slate-800 text-xs leading-tight truncate">${item.name} <span class="text-[9px] text-orange-600 bg-orange-50 px-1.5 py-0.5 rounded-md border border-orange-100 ml-1 font-medium">🏪 ${item.stand || 'Kantin'}</span></p>
                                <p class="text-[11px] font-semibold text-orange-500 mt-0.5">Rp ${item.price.toLocaleString('id-ID')}</p>
                            </div>
                            <div class="flex items-center border border-slate-200 bg-white rounded-lg p-0.5 flex-none shadow-sm">
                                <button type="button" onclick="removeFromCart(${id})" class="w-6 h-6 flex items-center justify-center text-slate-500 hover:text-red-500 font-black text-xs transition">-</button>
                                <span class="w-6 text-center text-xs font-bold text-slate-800">${item.qty}</span>
                                <button type="button" onclick="addToCart(${id}, '${item.name.replace(/'/g, "\\'")}', ${item.price}, ${item.maxStock}, '${item.stand || 'Kantin'}')" class="w-6 h-6 flex items-center justify-center text-slate-500 hover:text-orange-500 font-black text-xs transition">+</button>
                            </div>
                        </div>
                        <div class="mt-2 pt-2 border-t border-slate-200/60">
                            <input type="text" placeholder="Catatan khusus (mis: pedas, es dikit)..." 
                                   class="w-full px-2.5 py-1.5 text-[11px] bg-white border border-slate-200 rounded-md focus:outline-none focus:border-orange-400 text-slate-600 placeholder-slate-400 transition" 
                                   value="${item.note || ''}" 
                                   oninput="updateItemNote(${id}, this.value)">
                        </div>
                    </div>
                `;
            }

            if (!hasItems) {
                html = `
                    <div class="flex flex-col items-center justify-center py-10 px-4 text-center">
                        <div class="w-12 h-12 bg-slate-50 rounded-full flex items-center justify-center mb-2">
                            <span class="text-xl">🛒</span>
                        </div>
                        <p class="text-slate-400 font-bold text-xs">Keranjang Belanja Kosong</p>
                        <p class="text-[10px] text-slate-300 mt-0.5">Silakan pilih santapan Anda di panel menu.</p>
                    </div>
                `;
                checkoutBtn.disabled = true;
                checkoutBtn.innerText = "Amankan Pesanan";
            } else {
                checkoutBtn.disabled = !isKantinOpenJS;
                checkoutBtn.innerText = isKantinOpenJS ? "Amankan Pesanan" : "Kantin Sedang Tutup";
            }

            cartContainer.innerHTML = html;
            
            if (cartInput) cartInput.value = JSON.stringify(Object.values(cart));
            localStorage.setItem('active_cart', JSON.stringify(cart));
            localStorage.setItem('last_cart_print', JSON.stringify(Object.values(cart)));
            
            document.getElementById('cart-subtotal').innerText = 'Rp ' + subtotal.toLocaleString('id-ID');
            updateTotal(subtotal);
        }

        function updateTotal(passedSubtotal = null) {
            let subtotal = passedSubtotal;
            if (subtotal === null) {
                subtotal = 0;
                for (let id in cart) {
                    subtotal += cart[id].price * cart[id].qty;
                }
            }

            const orderTypeInputs = document.getElementsByName('order_type');
            let selectedType = 'Pick Up';
            for (let i = 0; i < orderTypeInputs.length; i++) {
                if (orderTypeInputs[i].checked) {
                    selectedType = orderTypeInputs[i].value;
                    break;
                }
            }

            const deliveryFeeDisplay = document.getElementById('delivery-fee-display');
            const deliveryNotesContainer = document.getElementById('delivery-notes-container');
            let total = subtotal;

            if (selectedType === 'Antar ke Kelas' && subtotal > 0) {
                deliveryFeeDisplay.style.display = 'flex';
                deliveryNotesContainer.style.display = 'block';
                total += 2000;
            } else {
                deliveryFeeDisplay.style.display = 'none';
                deliveryNotesContainer.style.display = 'none';
            }

            document.getElementById('cart-total').innerText = 'Rp ' + total.toLocaleString('id-ID');
            
            localStorage.setItem('last_order_type', selectedType);
            localStorage.setItem('last_payment_method', document.querySelector('select[name="payment_method"]').value);
            localStorage.setItem('last_total_print', 'Rp ' + total.toLocaleString('id-ID'));
        }

        document.querySelector('select[name="payment_method"]').addEventListener('change', function() {
            localStorage.setItem('last_payment_method', this.value);
            updateTotal();
        });

        function openConfirmModal() {
            const orderType = document.querySelector('input[name="order_type"]:checked').value;
            const deliveryNotesInput = document.querySelector('input[name="delivery_notes"]');
            const deliveryNotes = deliveryNotesInput.value.trim();

            if (orderType === 'Antar ke Kelas' && deliveryNotes === '') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Tujuan Belum Diisi!',
                    text: 'Mohon isi "Nomor / Nama Kelas" agar kami tahu pesanan harus diantar ke mana.',
                    confirmButtonColor: '#ea580c'
                }).then(() => {
                    deliveryNotesInput.focus();
                });
                return;
            }

            let itemsHtml = '';
            for(let id in cart) {
                let item = cart[id];
                // PERUBAHAN: Menambahkan nama stand pada modal konfirmasi
                itemsHtml += `
                    <div class="flex justify-between items-start text-xs border-b border-slate-50 pb-2 mb-2 last:border-0 last:mb-0 last:pb-0">
                        <div>
                            <span class="font-bold text-slate-800">${item.qty}x ${item.name} <span class="text-gray-400 font-normal text-[10px]">(${item.stand || 'Kantin'})</span></span>
                            ${item.note ? `<p class="text-[10px] text-orange-500 italic mt-0.5 border-l-2 border-orange-300 pl-1">📝 ${item.note}</p>` : ''}
                        </div>
                        <span class="font-bold text-slate-600">Rp ${(item.price * item.qty).toLocaleString('id-ID')}</span>
                    </div>
                `;
            }
            document.getElementById('modal-order-items').innerHTML = itemsHtml;

            const paymentMethod = document.querySelector('select[name="payment_method"]').value;
            let orderTypeDisplay = orderType;
            
            if (orderType === 'Antar ke Kelas' && deliveryNotes) {
                orderTypeDisplay += ` (${deliveryNotes})`;
            }

            document.getElementById('modal-order-type').innerText = orderTypeDisplay;
            document.getElementById('modal-payment-method').innerText = paymentMethod;

            document.getElementById('modal-subtotal').innerText = document.getElementById('cart-subtotal').innerText;
            document.getElementById('modal-total').innerText = document.getElementById('cart-total').innerText;

            if(orderType === 'Antar ke Kelas') {
                document.getElementById('modal-delivery-fee-row').style.display = 'flex';
            } else {
                document.getElementById('modal-delivery-fee-row').style.display = 'none';
            }

            document.getElementById('confirm-modal').classList.remove('hidden');
        }

        function closeConfirmModal() {
            document.getElementById('confirm-modal').classList.add('hidden');
        }
        
        async function submitCheckoutForm() {
            const form = document.getElementById('checkout-form');
            const formData = new FormData(form);
            
            const confirmBtn = document.querySelector('#confirm-modal button[onclick="submitCheckoutForm()"]');
            const originalText = confirmBtn ? confirmBtn.innerText : 'Konfirmasi & Pesan';
            if(confirmBtn) {
                confirmBtn.innerText = 'Memproses...';
                confirmBtn.disabled = true;
            }

            try {
                const response = await fetch(form.action || "{{ route('checkout') }}", {
                    method: "POST",
                    headers: {
                        "X-Requested-With": "XMLHttpRequest",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value
                    },
                    body: formData
                });

                const data = await response.json();

                if (response.ok && data.status === 'success') {
                    closeConfirmModal();

                    const orderType = formData.get('order_type');
                    const paymentMethod = formData.get('payment_method');
                    const totalText = document.getElementById('cart-total').innerText;
                    
                    triggerSuccessModalAjax(data.message || 'Pesanan berhasil dibuat!', orderType, paymentMethod, totalText, Object.values(cart));

                    cart = {};
                    localStorage.removeItem('active_cart');
                    renderCart();

                    if(data.order) {
                        addNewOrderCardToDOM(data.order);
                    }
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: data.message || 'Terjadi kesalahan' });
                }
            } catch (error) {
                Swal.fire({ icon: 'error', title: 'Gagal', text: 'Terjadi gangguan jaringan saat memproses.' });
            } finally {
                if(confirmBtn) {
                    confirmBtn.innerText = originalText;
                    confirmBtn.disabled = false;
                }
            }
        }

        function triggerSuccessModalAjax(messageText, orderType, paymentMethod, totalText, cartItems) {
            successModalOrderType = orderType;
            
            const msgEl = document.querySelector('#success-modal p.text-slate-500');
            if(msgEl) msgEl.innerText = messageText;
            
            const printDateEl = document.getElementById('print-date');
            if (printDateEl) {
                const tgl = new Date();
                printDateEl.innerText = tgl.toLocaleDateString('id-ID', { 
                    year: 'numeric', month: 'long', day: 'numeric', 
                    hour: '2-digit', minute: '2-digit' 
                }) + ' WIB';
            }

            document.getElementById('print-order-type').innerText = orderType.toUpperCase();
            document.getElementById('print-payment').innerText = paymentMethod === 'Cash' ? 'TUNAI (CASH)' : 'QRIS / E-WALLET';
            document.getElementById('print-total').innerText = totalText;

            const actionReceiptButtons = document.getElementById('action-receipt-buttons');
            const pickupWarning = document.getElementById('pickup-warning');
            const footerNote = document.getElementById('print-footer-note');
            const orderAgainBtn = document.getElementById('order-again-btn');

            if (orderType === 'Pick Up') {
                isUnlocked = false; 
                if(pickupWarning) pickupWarning.classList.remove('hidden');
                if (actionReceiptButtons) actionReceiptButtons.classList.remove('hidden'); 
                if (footerNote) footerNote.innerText = "Tunjukkan struk ini ke kasir/stand saat mengambil";
                if (orderAgainBtn) {
                    orderAgainBtn.className = "w-full text-center bg-slate-200 text-slate-400 font-bold py-3 rounded-xl transition text-sm cursor-not-allowed";
                }
            } else {
                isUnlocked = true; 
                if(pickupWarning) pickupWarning.classList.add('hidden');
                if (actionReceiptButtons) actionReceiptButtons.classList.remove('hidden');
                if (footerNote) footerNote.innerText = "Pesanan Anda sedang diproses dan akan diantar ke kelas";
                if (orderAgainBtn) {
                    orderAgainBtn.className = "w-full text-center bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-xl transition text-sm shadow-md cursor-pointer";
                }
            }

            const printItemsContainer = document.getElementById('print-items');
            let printHtml = '';
            cartItems.forEach(item => {
                // PERUBAHAN: Menampilkan nama stand pada cetakan struk
                printHtml += `
                    <div class="space-y-0.5">
                        <div class="flex justify-between font-bold">
                            <span>${item.qty}x ${item.name} <span class="font-normal text-[9px] text-slate-500">[${item.stand || 'Kantin'}]</span></span>
                            <span>Rp ${(item.price * item.qty).toLocaleString('id-ID')}</span>
                        </div>
                        ${item.note ? `<p class="text-[9px] italic text-slate-500 pl-2">- Catatan: ${item.note}</p>` : ''}
                    </div>
                `;
            });
            
            if (orderType === 'Antar ke Kelas') {
                printHtml += `
                    <div class="flex justify-between border-t border-dashed pt-1 mt-1 text-slate-600">
                        <span>Biaya Antar Kelas</span>
                        <span>Rp 2.000</span>
                    </div>
                `;
            }

            printItemsContainer.innerHTML = printHtml;
            document.getElementById('print-receipt-area').classList.remove('hidden');
            document.getElementById('success-modal').classList.remove('hidden');
        }

        async function addNewOrderCardToDOM(order) {
            try {
                const res = await fetch(window.location.href);
                const html = await res.text();
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                
                const newGrid = doc.querySelector('.mt-6 .grid');
                const historySection = document.querySelector('.mt-6');
                
                if (newGrid && historySection) {
                    const emptyPlaceholder = historySection.querySelector('.bg-white.p-6.text-center');
                    if (emptyPlaceholder) {
                        emptyPlaceholder.remove();
                    }
                    
                    let currentGrid = historySection.querySelector('.grid');
                    if (!currentGrid) {
                        const newGridContainer = document.createElement('div');
                        newGridContainer.className = "grid grid-cols-1 md:grid-cols-2 gap-4";
                        historySection.appendChild(newGridContainer);
                        currentGrid = newGridContainer;
                    }
                    
                    const firstNewCard = newGrid.firstElementChild;
                    if(firstNewCard) {
                        currentGrid.insertBefore(firstNewCard, currentGrid.firstChild);
                    }
                    
                    if (order.order_type === 'Antar ke Kelas' && typeof window.Echo !== 'undefined') {
                        window.Echo.channel(`order-chat.${order.id}`)
                            .listen('.MessageSent', (data) => {
                                const chatContainer = document.getElementById(`chat-messages-${order.id}`);
                                const emptyText = document.getElementById(`chat-empty-${order.id}`);
                                const currentUserId = "{{ $user->id }}";

                                if (emptyText) emptyText.remove();

                                const isMe = data.message.user_id == currentUserId;
                                const bubbleWrapper = document.createElement('div');
                                bubbleWrapper.className = `flex flex-col ${isMe ? 'items-end' : 'items-start'}`;

                                const now = new Date();
                                const formattedTime = now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');

                                bubbleWrapper.innerHTML = `
                                    <div class="p-2.5 rounded-2xl max-w-[85%] break-words shadow-sm ${isMe ? 'bg-orange-500 text-white rounded-tr-none' : 'bg-white text-slate-700 border border-slate-200 rounded-tl-none'}">
                                        ${data.message.message}
                                    </div>
                                    <span class="text-[8px] text-gray-400 mt-0.5 px-1">${formattedTime}</span>
                                `;

                                if (chatContainer) {
                                    chatContainer.appendChild(bubbleWrapper);
                                    const container = document.getElementById(`chat-messages-${order.id}`);
                                    if (container) container.scrollTop = container.scrollHeight;
                                }

                                const chatBox = document.getElementById(`chat-box-${order.id}`);
                                if (chatBox && chatBox.classList.contains('hidden')) {
                                    const alertBadge = document.getElementById(`chat-alert-${order.id}`);
                                    if (alertBadge) alertBadge.classList.remove('hidden');
                                }
                            });
                    }
                }
            } catch(e) {
                console.error("Gagal menyisipkan UI order baru:", e);
            }
        }

        function closeSuccessModal() {
            if (successModalOrderType === 'Pick Up' && !isUnlocked) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Tunggu Sebentar!',
                    text: 'Harap lakukan Cetak Struk atau klik "Sudah SS" terlebih dahulu sebagai bukti pengambilan pesanan Anda.',
                    confirmButtonColor: '#ea580c'
                });
                return;
            }
            document.getElementById('success-modal').classList.add('hidden');
        }

        function triggerUnlockModal(actionType) {
            isUnlocked = true;
            const orderAgainBtn = document.getElementById('order-again-btn');
            if (orderAgainBtn) {
                orderAgainBtn.className = "w-full text-center bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-xl transition text-sm shadow-md cursor-pointer";
            }
            if (actionType === 'screenshot') {
                Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Bukti Screenshot Tersimpan! Akses keluar telah diaktifkan.', confirmButtonColor: '#ea580c' });
            } else if (actionType === 'print') {
                Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Struk berhasil dicetak! Akses keluar telah diaktifkan.', confirmButtonColor: '#ea580c' });
            }
        }

        function handlePrintReceipt() {
            window.print();
            triggerUnlockModal('print');
        }

        function unlockSuccessModal(actionType) {
            triggerUnlockModal(actionType);
        }

        document.addEventListener("DOMContentLoaded", function() {
            renderCart();

            const successModal = document.getElementById('success-modal');
            if (successModal && !successModal.classList.contains('hidden')) {
                const lastCart = JSON.parse(localStorage.getItem('last_cart_print')) || [];
                const lastOrderType = localStorage.getItem('last_order_type') || 'Pick Up';
                const lastPaymentMethod = localStorage.getItem('last_payment_method') || 'Cash';
                const lastTotal = localStorage.getItem('last_total_print') || 'Rp 0';
                
                successModalOrderType = lastOrderType;

                const printDateEl = document.getElementById('print-date');
                if (printDateEl) {
                    const tgl = new Date();
                    printDateEl.innerText = tgl.toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' }) + ' WIB';
                }

                document.getElementById('print-order-type').innerText = lastOrderType.toUpperCase();
                document.getElementById('print-payment').innerText = lastPaymentMethod === 'Cash' ? 'TUNAI (CASH)' : 'QRIS / E-WALLET';
                document.getElementById('print-total').innerText = lastTotal;

                const actionReceiptButtons = document.getElementById('action-receipt-buttons');
                const footerNote = document.getElementById('print-footer-note');
                const orderAgainBtn = document.getElementById('order-again-btn');

                if (lastOrderType === 'Pick Up') {
                    isUnlocked = false; 
                    document.getElementById('pickup-warning').classList.remove('hidden');
                    if (actionReceiptButtons) actionReceiptButtons.classList.remove('hidden'); 
                    if (footerNote) footerNote.innerText = "Tunjukkan struk ini ke kasir/stand saat mengambil";
                    
                    if (orderAgainBtn) {
                        orderAgainBtn.className = "w-full text-center bg-slate-200 text-slate-400 font-bold py-3 rounded-xl transition text-sm cursor-not-allowed";
                    }
                } else {
                    isUnlocked = true; 
                    document.getElementById('pickup-warning').classList.add('hidden');
                    if (actionReceiptButtons) actionReceiptButtons.classList.remove('hidden');
                    if (footerNote) footerNote.innerText = "Pesanan Anda sedang diproses dan akan diantar ke kelas";
                    
                    if (orderAgainBtn) {
                        orderAgainBtn.className = "w-full text-center bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 rounded-xl transition text-sm shadow-md cursor-pointer";
                    }
                }

                const printItemsContainer = document.getElementById('print-items');
                let printHtml = '';
                lastCart.forEach(item => {
                    // PERUBAHAN: Menampilkan label stand saat halaman direfresh pada struk
                    printHtml += `
                        <div class="space-y-0.5">
                            <div class="flex justify-between font-bold">
                                <span>${item.qty}x ${item.name} <span class="font-normal text-[9px] text-slate-500">[${item.stand || 'Kantin'}]</span></span>
                                <span>Rp ${(item.price * item.qty).toLocaleString('id-ID')}</span>
                            </div>
                            ${item.note ? `<p class="text-[9px] italic text-slate-500 pl-2">- Catatan: ${item.note}</p>` : ''}
                        </div>
                    `;
                });
                
                if (lastOrderType === 'Antar ke Kelas') {
                    printHtml += `
                        <div class="flex justify-between border-t border-dashed pt-1 mt-1 text-slate-600">
                            <span>Biaya Antar Kelas</span>
                            <span>Rp 2.000</span>
                        </div>
                    `;
                }

                printItemsContainer.innerHTML = printHtml;
                document.getElementById('print-receipt-area').classList.remove('hidden');
            }
        });
    </script>
    
    {{-- PERBAIKAN SINKRONISASI STATUS & STOK --}}
    <script>
    function syncKantinStatusOnline() {
        const currentUrl = window.location.href.split('?')[0];
        const fetchUrl = currentUrl + '?_t=' + new Date().getTime();

        fetch(fetchUrl)
            .then(res => res.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                
                // Ambil banner versi baru dari server
                const remoteBanner = doc.getElementById('banner-operasional');
                const localBanner = document.getElementById('banner-operasional');
                const alertStatis = document.getElementById('alert-tutup-statis');

                if (remoteBanner && localBanner) {
                    // Cek warna/class banner yang datang dari server (buka atau tutup)
                    const isClosedNow = remoteBanner.classList.contains('status-tutup');
                    
                    // 1. UPDATE BANNER OTOMATIS: Samakan warna & teks berjalan
                    localBanner.className = remoteBanner.className;
                    localBanner.innerHTML = remoteBanner.innerHTML;

                    // 2. JALANKAN EVENT APABILA ADA PERUBAHAN STATUS
                    if (isClosedNow && isKantinOpenJS === true) {
                        isKantinOpenJS = false;
                        if(alertStatis) alertStatis.style.display = 'flex';
                        if(typeof renderCart === 'function') renderCart(); 
                        if(typeof syncMenuStocks === 'function') syncMenuStocks(); 
                        if(typeof closeConfirmModal === 'function') closeConfirmModal();
                    } else if (!isClosedNow && isKantinOpenJS === false) {
                        isKantinOpenJS = true;
                        if(alertStatis) alertStatis.style.display = 'none';
                        if(typeof renderCart === 'function') renderCart(); 
                        if(typeof syncMenuStocks === 'function') syncMenuStocks(); 
                    }
                }
            })
            .catch(err => console.error("Gagal sinkron status kantin:", err));
    }
    // Cek setiap 5 detik
    setInterval(syncKantinStatusOnline, 5000); 

    function checkOrderStatusAutomatic() {
        fetch("{{ route('user.check.status') }}")
            .then(response => response.json())
            .then(orders => {
                if (!Array.isArray(orders)) return;

                orders.forEach(order => {
                    const statusBadge = document.getElementById(`status-badge-${order.id}`);
                    if (statusBadge) {
                        const currentStatusText = statusBadge.innerText.trim().toLowerCase();
                        const newStatusText = order.status.toLowerCase();

                        if (currentStatusText !== newStatusText) {
                            statusBadge.innerText = order.status;
                            statusBadge.className = "absolute top-4 right-4 text-[10px] font-bold px-2 py-0.5 rounded-md uppercase transition duration-300 ";
                            
                            if (newStatusText === 'pending') {
                                statusBadge.classList.add('bg-yellow-50', 'text-yellow-700', 'border', 'border-yellow-200');
                            } else if (newStatusText === 'diproses') {
                                statusBadge.classList.add('bg-blue-50', 'text-blue-700', 'border', 'border-blue-200');
                            } else if (newStatusText === 'dikirim') {
                                statusBadge.classList.add('bg-amber-50', 'text-amber-700', 'border', 'border-amber-200');
                            } else {
                                statusBadge.classList.add('bg-green-50', 'text-green-700', 'border', 'border-green-200');
                            }
                        }
                    }

                    if (order.status.toLowerCase() === 'selesai') {
                        const chatInputWrapper = document.getElementById(`chat-input-wrapper-${order.id}`);
                        const chatFormExists = document.getElementById(`chat-form-${order.id}`);
                        if (chatInputWrapper && chatFormExists) {
                            chatInputWrapper.innerHTML = `
                                <div class="p-2.5 border-t border-slate-200 bg-slate-100 text-center text-[11px] font-bold text-slate-400 w-full">
                                    🔒 Chat telah berakhir (Riwayat disimpan 24 jam)
                                </div>
                            `;
                        }
                    }

                    if (order.driver && order.driver.name) {
                        const namePlaceholder = document.getElementById(`driver-name-${order.id}`);
                        const chatHeaderName = document.getElementById(`chat-header-name-${order.id}`);
                        
                        if (namePlaceholder && (namePlaceholder.innerText.includes('Mencari') || namePlaceholder.innerText.trim() !== order.driver.name)) {
                            namePlaceholder.innerText = order.driver.name;
                        }
                        if (chatHeaderName && (chatHeaderName.innerText.includes('Mencari') || chatHeaderName.innerText.trim() !== order.driver.name)) {
                            chatHeaderName.innerText = order.driver.name;
                        }
                    }
                });
            })
            .catch(error => console.error('Gagal mengecek status pesanan otomatis:', error));
    }
    setInterval(checkOrderStatusAutomatic, 5000);

    function syncMenuStocks() {
        fetch("{{ route('api.check.stocks') }}")
            .then(response => response.json())
            .then(data => {
                let cartUpdated = false;

                data.forEach(menu => {
                    let stockText = document.querySelector(`.menu-stock-text[data-id="${menu.id}"]`);
                    if(stockText) {
                        stockText.innerText = `Stok: ${menu.stock}`;
                    }

                    let actionBtn = document.querySelector(`.menu-action-btn[data-id="${menu.id}"]`);
                    let menuCard = document.querySelector(`.menu-card[data-id="${menu.id}"]`);
                    
                    if (actionBtn && menuCard) {
                        let nameEl = menuCard.querySelector('h3');
                        let menuName = nameEl ? nameEl.innerText : 'Menu';

                        let priceEl = menuCard.querySelector('.text-orange-500, .text-blue-500');
                        let menuPrice = priceEl ? priceEl.innerText.replace(/[^0-9]/g, '') : 0;

                        // PERUBAHAN: Menarik parameter stand saat sync update stok jalan agar tidak menimpa param
                        let standName = menuCard.getAttribute('data-stand') || 'Kantin';
                        actionBtn.setAttribute('onclick', `addToCart(${menu.id}, '${menuName.replace(/'/g, "\\'")}', ${menuPrice}, ${menu.stock}, '${standName}')`);
                        
                        let themeColor = actionBtn.getAttribute('data-color') || 'orange';

                        if(menu.stock <= 0) {
                            actionBtn.disabled = true;
                            actionBtn.innerText = 'Habis';
                            actionBtn.className = `menu-action-btn transition font-bold shadow-sm flex items-center justify-center bg-red-50 text-red-500 border border-red-100 px-1.5 py-1 rounded-md text-[9px] cursor-not-allowed`;
                            if(menuCard) menuCard.classList.add('opacity-70', 'grayscale-[30%]');
                        } else {
                            if(!isKantinOpenJS) {
                                actionBtn.disabled = true;
                                actionBtn.innerText = 'Tutup';
                                actionBtn.className = `bg-slate-100 text-slate-400 border border-slate-200 px-1.5 py-1 rounded-md text-[9px] cursor-not-allowed`;
                            } else {
                                actionBtn.disabled = false;
                                actionBtn.innerText = '+';
                                if(themeColor === 'orange') {
                                    actionBtn.className = `menu-action-btn transition font-bold shadow-sm flex items-center justify-center bg-white text-orange-500 border border-orange-200 w-8 h-8 rounded-xl hover:bg-orange-500 hover:text-white`;
                                } else {
                                    actionBtn.className = `menu-action-btn transition font-bold shadow-sm flex items-center justify-center bg-white text-blue-500 border border-blue-200 w-8 h-8 rounded-xl hover:bg-blue-500 hover:text-white`;
                                }
                                if(menuCard) menuCard.classList.remove('opacity-70', 'grayscale-[30%]');
                            }
                        }
                    }

                    if (cart[menu.id]) {
                        cart[menu.id].maxStock = menu.stock;
                        
                        if (menu.stock <= 0) {
                            delete cart[menu.id]; 
                            cartUpdated = true;
                            alert(`Maaf, menu telah habis dibeli orang lain dan dihapus dari keranjang Anda.`);
                        } else if (cart[menu.id].qty > menu.stock) {
                            cart[menu.id].qty = menu.stock; 
                            cartUpdated = true;
                            alert(`Perhatian! Stok ${cart[menu.id].name} sisa ${menu.stock}. Jumlah di keranjang Anda disesuaikan otomatis.`);
                        }
                    }
                });

                if (cartUpdated) {
                    renderCart();
                }
            })
            .catch(error => console.error("Gagal sinkronisasi stok otomatis:", error));
    }
    setInterval(syncMenuStocks, 8000); 
    </script>

    <script>
        document.getElementById('form-logout')?.addEventListener('submit', async function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'Ingin Keluar?',
                text: "Anda akan keluar dari sesi ini.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ea580c',
                cancelButtonColor: '#9ca3af',
                confirmButtonText: 'Ya, Keluar',
                cancelButtonText: 'Batal'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Mengakhiri Sesi...',
                        allowOutsideClick: false,
                        didOpen: () => { Swal.showLoading(); }
                    });

                    try {
                        const response = await fetch(this.action, {
                            method: "POST",
                            headers: {
                                "X-Requested-With": "XMLHttpRequest",
                                "Accept": "application/json",
                                "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value
                            }
                        });

                        const data = await response.json();

                        if (response.ok && data.status === 'success') {
                            document.body.style.opacity = '0';
                            setTimeout(() => {
                                window.location.href = data.redirect;
                            }, 400);
                        }
                    } catch (error) {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: 'Terjadi gangguan jaringan.' });
                    }
                }
            });
        });
    </script>

    {{-- BROADCAST REAL-TIME LARAVEL ECHO & WEBSOCKET REVERB (SAMA) --}}
    @vite(['resources/js/app.js'])
    
    <script>
        function toggleChatBox(orderId) {
            const chatBox = document.getElementById(`chat-box-${orderId}`);
            const alertBadge = document.getElementById(`chat-alert-${orderId}`);
            if (chatBox) {
                chatBox.classList.toggle('hidden');
                if (!chatBox.classList.contains('hidden')) {
                    if(alertBadge) alertBadge.classList.add('hidden');
                    scrollChatBottom(orderId);
                }
            }
        }

        function scrollChatBottom(orderId) {
            const container = document.getElementById(`chat-messages-${orderId}`);
            if (container) {
                container.scrollTop = container.scrollHeight;
            }
        }

        function sendLiveMessage(event, orderId) {
            event.preventDefault();
            const inputEl = document.getElementById(`chat-input-${orderId}`);
            const text = inputEl.value.trim();
            if (!text) return;

            inputEl.value = '';

            fetch(`/orders/${orderId}/chat`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ message: text })
            })
            .catch(err => console.error('Gagal mengirim obrolan:', err));
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (typeof window.Echo !== 'undefined') {
                
                window.Echo.channel('orders')
                    .listen('.OrderStatusUpdated', (data) => {
                        const order = data.order;
                        const statusBadge = document.getElementById(`status-badge-${order.id}`);
                        if (statusBadge) {
                            statusBadge.innerText = order.status.toUpperCase();
                            statusBadge.className = "absolute top-4 right-4 text-[10px] font-bold px-2 py-0.5 rounded-md uppercase ";
                            
                            if (order.status === 'pending') {
                                statusBadge.classList.add('bg-yellow-50', 'text-yellow-700', 'border', 'border-yellow-200');
                            } else if (order.status === 'diproses') {
                                statusBadge.classList.add('bg-blue-50', 'text-blue-700', 'border', 'border-blue-200');
                            } else if (order.status === 'dikirim') {
                                statusBadge.classList.add('bg-amber-50', 'text-amber-700', 'border', 'border-amber-200');
                            } else {
                                statusBadge.classList.add('bg-green-50', 'text-green-700', 'border', 'border-green-200');
                            }
                        }

                        if (order.status === 'selesai') {
                            const chatInputWrapper = document.getElementById(`chat-input-wrapper-${order.id}`);
                            const chatFormExists = document.getElementById(`chat-form-${order.id}`);
                            if (chatInputWrapper && chatFormExists) {
                                chatInputWrapper.innerHTML = `
                                    <div class="p-2.5 border-t border-slate-200 bg-slate-100 text-center text-[11px] font-bold text-slate-400 w-full">
                                        🔒 Chat telah berakhir (Riwayat disimpan 24 jam)
                                    </div>
                                `;
                            }
                        }

                        const namePlaceholder = document.getElementById(`driver-name-${order.id}`);
                        const chatHeaderName = document.getElementById(`chat-header-name-${order.id}`);
                        
                        if (order.driver) {
                            if (namePlaceholder) namePlaceholder.innerText = order.driver.name;
                            if (chatHeaderName) chatHeaderName.innerText = order.driver.name;
                        }
                    });

                function updateDriverStatusDOM(onlineDriversCount) {
                    const wrapper = document.getElementById('driver-status-wrapper');
                    if (!wrapper) return;

                    const badge = document.getElementById('online-drivers-badge');
                    
                    if (onlineDriversCount > 0) {
                        if (badge) {
                            badge.innerHTML = `🟢 ${onlineDriversCount} Driver Aktif`;
                        } else {
                            const wasChecked = document.querySelector('input[name="order_type"]:checked')?.value === 'Antar ke Kelas';
                            wrapper.innerHTML = `
                                <label class="flex items-center justify-center text-center p-2 rounded-lg border cursor-pointer hover:bg-slate-50 transition relative h-full w-full">
                                    <input type="radio" name="order_type" value="Antar ke Kelas" class="sr-only peer" onchange="updateTotal()" ${wasChecked ? 'checked' : ''}>
                                    <div class="bg-white border border-transparent rounded-md w-full py-1 peer-checked:border-orange-200 peer-checked:bg-orange-50/50 peer-checked:text-orange-600 text-slate-600 transition">
                                        <span class="text-[11px] font-bold block">Antar Kelas</span>
                                        <span id="online-drivers-badge" class="text-[8px] text-emerald-600 font-bold animate-pulse block -mt-0.5">🟢 ${onlineDriversCount} Driver Aktif</span>
                                    </div>
                                </label>
                            `;
                            if (wasChecked) updateTotal();
                        }
                    } else {
                        wrapper.innerHTML = `
                            <div class="flex items-center justify-center text-center p-2 rounded-lg border cursor-not-allowed bg-slate-50 opacity-60 relative group h-full w-full">
                                <div class="w-full py-1">
                                    <span class="text-[11px] font-bold text-slate-400 line-through block">Antar Kelas</span>
                                    <span class="text-[8px] text-rose-500 font-bold block -mt-0.5">🔴 Tidak Tersedia</span>
                                </div>
                                <div class="absolute -top-8 left-1/2 -translate-x-1/2 bg-slate-800 text-white text-[9px] px-2 py-1 rounded hidden group-hover:block whitespace-nowrap z-10 shadow-md">
                                    Semua driver offline
                                </div>
                            </div>
                        `;
                        const checkedOrderType = document.querySelector('input[name="order_type"]:checked');
                        if (checkedOrderType && checkedOrderType.value === 'Antar ke Kelas') {
                            const pickupRadio = document.querySelector('input[name="order_type"][value="Pick Up"]');
                            if (pickupRadio) pickupRadio.checked = true;
                            updateTotal();
                        }
                    }
                }

                window.Echo.channel('drivers')
                    .listen('.DriverStatusChanged', (data) => {
                        const count = data.onlineDriversCount !== undefined ? data.onlineDriversCount : 0;
                        updateDriverStatusDOM(count);
                    });

                function syncDriverStatusesFallback() {
                    fetch(window.location.href)
                        .then(res => res.text())
                        .then(html => {
                            const parser = new DOMParser();
                            const doc = parser.parseFromString(html, 'text/html');
                            const remoteBadge = doc.getElementById('online-drivers-badge');
                            
                            let count = 0;
                            if (remoteBadge) {
                                const match = remoteBadge.innerText.match(/\d+/);
                                if (match) count = parseInt(match[0], 10);
                            }
                            updateDriverStatusDOM(count);
                        })
                        .catch(err => console.error("Gagal sinkronisasi fallback status driver:", err));
                }
                setInterval(syncDriverStatusesFallback, 7000);

                @foreach($orders->where('order_type', 'Antar ke Kelas')->where('created_at', '>', now()->subDay()) as $order)
                    window.Echo.channel('order-chat.{{ $order->id }}')
                        .listen('.MessageSent', (data) => {
                            const chatContainer = document.getElementById('chat-messages-{{ $order->id }}');
                            const emptyText = document.getElementById('chat-empty-{{ $order->id }}');
                            const currentUserId = "{{ $user->id }}";

                            if (emptyText) emptyText.remove();

                            const isMe = data.message.user_id == currentUserId;
                            const bubbleWrapper = document.createElement('div');
                            bubbleWrapper.className = `flex flex-col ${isMe ? 'items-end' : 'items-start'}`;

                            const now = new Date();
                            const formattedTime = now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');

                            bubbleWrapper.innerHTML = `
                                <div class="p-2.5 rounded-2xl max-w-[85%] break-words shadow-sm ${isMe ? 'bg-orange-500 text-white rounded-tr-none' : 'bg-white text-slate-700 border border-slate-200 rounded-tl-none'}">
                                    ${data.message.message}
                                </div>
                                <span class="text-[8px] text-gray-400 mt-0.5 px-1">${formattedTime}</span>
                            `;

                            if (chatContainer) {
                                chatContainer.appendChild(bubbleWrapper);
                                scrollChatBottom({{ $order->id }});
                            }

                            const chatBox = document.getElementById('chat-box-{{ $order->id }}');
                            if (chatBox && chatBox.classList.contains('hidden')) {
                                const alertBadge = document.getElementById('chat-alert-{{ $order->id }}');
                                if (alertBadge) alertBadge.classList.remove('hidden');
                            }
                        });
                @endforeach
            }
        });
    </script>
</body>
</html>