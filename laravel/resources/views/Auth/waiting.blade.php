<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pesanan #FC-{{ $order->id }} - FoodCorn</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50/50 font-sans antialiased text-gray-900 min-h-screen flex flex-col justify-between">

    <div class="max-w-xl mx-auto px-4 py-12 w-full">
        <div class="text-center mb-8">
            <span class="text-4xl">🍿</span>
            <h1 class="text-xl font-black mt-2">Status Pesanan FoodCorn</h1>
            <p class="text-xs text-gray-400 font-mono mt-1">NOTA: #FC-{{ $order->id }} ({{ $order->order_type }})</p>
        </div>

        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm p-6 md:p-8 mb-6">
            
            <div class="mb-6 bg-slate-50 p-4 rounded-2xl border border-slate-100">
                <h3 class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-3 flex items-center gap-1.5">📦 Rincian Detail Item Pesanan</h3>
                <div class="space-y-2.5">
                    @foreach($order->items as $item)
                    <div class="flex justify-between items-center text-xs">
                        <div class="text-gray-700">
                            <span class="font-bold text-gray-900">{{ $item->menu->name ?? 'Menu Terhapus' }}</span>
                            <span class="text-gray-400 text-[10px] bg-white px-1.5 py-0.5 rounded border border-gray-100 ml-1">{{ $item->menu->category ?? 'Kantin' }}</span>
                        </div>
                        <div class="text-right font-mono">
                            <span class="text-gray-400 text-[11px] mr-4">{{ $item->quantity }}x</span>
                            <span class="font-bold text-gray-800">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            
            <hr class="border-gray-100 my-4">

            <h2 class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-6 text-center">💡 Alur Proses Pesanan</h2>

            <div class="relative pl-6 border-l-2 border-gray-100 space-y-8 ml-4 py-2">
                <div class="relative">
                    <span class="absolute -left-[31px] top-0.5 bg-orange-500 w-4 h-4 rounded-full border-4 border-white shadow-sm ring-4 ring-orange-100 animate-pulse"></span>
                    <div class="ml-2">
                        <h3 class="text-sm font-bold text-gray-900">Pesanan Di Proses</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Koki kantin sedang menyiapkan racikan masakan lezat pesananmu.</p>
                    </div>
                </div>

                @if($order->order_type === 'COD')
                    <div class="relative opacity-50">
                        <span class="absolute -left-[31px] top-0.5 bg-gray-300 w-4 h-4 rounded-full border-4 border-white shadow-sm"></span>
                        <div class="ml-2">
                            <h3 class="text-sm font-bold text-gray-700">Sudah Siap Di Antar</h3>
                            <p class="text-xs text-gray-400 mt-0.5">Makanan sudah matang sempurna dan dikemas rapi ke kotak kurir.</p>
                        </div>
                    </div>
                    <div class="relative opacity-50">
                        <span class="absolute -left-[31px] top-0.5 bg-gray-300 w-4 h-4 rounded-full border-4 border-white shadow-sm"></span>
                        <div class="ml-2">
                            <h3 class="text-sm font-bold text-gray-700">Menuju Tempatmu</h3>
                            <p class="text-xs text-gray-400 mt-0.5">Kurir internal FoodCorn sedang berjalan secepat kilat meluncur ke lokasimu.</p>
                        </div>
                    </div>
                @else
                    <div class="relative opacity-50">
                        <span class="absolute -left-[31px] top-0.5 bg-gray-300 w-4 h-4 rounded-full border-4 border-white shadow-sm"></span>
                        <div class="ml-2">
                            <h3 class="text-sm font-bold text-gray-700">Sudah Siap Di Ambil</h3>
                            <p class="text-xs text-gray-400 mt-0.5">Pesanan selesai dimasak! Silakan merapat ke stan FoodCorn utama untuk serah terima.</p>
                        </div>
                    </div>
                @endif
            </div>

            <div class="border-t border-gray-100 mt-8 pt-4 text-xs space-y-2.5 text-gray-600">
                <div class="flex justify-between">
                    <span>Metode Layanan:</span>
                    <span class="font-bold text-gray-800">{{ $order->order_type == 'COD' ? '🛵 Antar Ke Kelas (COD)' : '🏪 Ambil Sendiri (Pick Up)' }}</span>
                </div>
                
                @if($order->order_type == 'COD' && $order->delivery_notes)
                <div class="flex justify-between bg-orange-50/50 p-2.5 rounded-xl border border-orange-100/50">
                    <span class="text-orange-700 font-medium">Alamat Antar:</span>
                    <span class="font-bold text-gray-800 text-right max-w-[240px]">{{ $order->delivery_notes }}</span>
                </div>
                @endif

                <div class="flex justify-between border-t border-dashed pt-2">
                    <span>Total Bayar Ke Kasir:</span>
                    <span class="font-extrabold text-sm text-orange-500">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
            </div>

        </div>

        <div class="text-center">
            <a href="/dashboard" class="inline-block bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs px-6 py-3 rounded-xl transition duration-200">
                ← Kembali ke Dashboard Belanja
            </a>
        </div>
    </div>

    <footer class="text-center py-6 text-xs text-gray-400">
        © 2026 FoodCorn Ecosystem. All Rights Reserved.
    </footer>

</body>
</html>