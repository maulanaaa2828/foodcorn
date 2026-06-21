<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Struk #FC-{{ $order->id }}</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        @media print { 
            .no-print { display: none !important; } 
            body { background-color: #ffffff; padding: 0; }
        }
    </style>
</head>
<body class="bg-gray-100 flex flex-col items-center justify-center min-h-screen py-8 font-mono text-xs text-gray-800">

    <div class="bg-white w-80 p-6 shadow-md border-t-4 border-orange-500 rounded-sm">
        <div class="text-center mb-4">
            <h1 class="font-black text-lg text-gray-900">🌽 Food<span class="text-orange-500">Court</span></h1>
            <p class="text-[10px] text-gray-400">Nota Resmi Penjualan Kantin Kampus</p>
            <p class="text-[10px] text-gray-400">{{ $order->created_at->format('d M Y - H:i') }} WIB</p>
        </div>

        <div class="border-b border-dashed border-gray-300 my-3"></div>

        <div class="space-y-1 text-[11px]">
            <p><span class="text-gray-400">Pembeli   :</span> <span class="font-bold uppercase">{{ $order->user->name ?? 'Mahasiswa' }}</span></p>
            <p><span class="text-gray-400">Nota ID   :</span> <span class="font-bold">#FC-{{ $order->id }}</span></p>
            <p><span class="text-gray-400">Metode    :</span> <span class="font-bold text-orange-600">{{ $order->order_type }}</span></p>
            <p><span class="text-gray-400">Bayar     :</span> <span class="font-bold">{{ $order->payment_method }}</span></p>
        </div>

        <div class="border-b border-dashed border-gray-300 my-3"></div>

        <div class="space-y-2">
            @foreach($order->items as $item)
            <div class="flex justify-between items-start">
                <div>
                    <span class="font-bold text-gray-800">{{ $item->menu->name ?? 'Menu Terhapus' }}</span>
                    <span class="block text-[10px] text-gray-400">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                    @if($item->notes)
                        <p class="text-[10px] text-orange-500 italic">"${{ $item->notes }}"</p>
                    @endif
                </div>
                <span class="font-bold text-gray-900">Rp {{ number_format($item->quantity * $item->price, 0, ',', '.') }}</span>
            </div>
            @endforeach
        </div>

        <div class="border-b border-dashed border-gray-300 my-3"></div>

        <div class="flex justify-between items-center text-sm font-black text-gray-900 pt-1">
            <span>TOTAL STRUK</span>
            <span class="text-orange-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
        </div>

        <div class="border-b border-dashed border-gray-300 my-3"></div>

        <div class="text-center text-[10px] text-gray-400 mt-4 space-y-1">
            <p class="font-bold text-gray-600">Bawa Lembar Struk Ini Ke Kasir</p>
            <p>Sebagai Bukti Pengambilan Makanan</p>
        </div>

        <div class="mt-6 no-print space-y-2">
            <button onclick="window.print()" class="w-full bg-slate-950 text-white font-bold py-2 rounded-xl transition cursor-pointer">🖨️ Cetak Dokumen</button>
            <a href="/dashboard" class="block text-center text-[11px] text-gray-400 hover:text-gray-600 font-bold">← Kembali</a>
        </div>
    </div>

</body>
</html>