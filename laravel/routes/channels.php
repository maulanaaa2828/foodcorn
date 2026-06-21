<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\Order;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Di sinilah Anda mendaftarkan semua callback otorisasi untuk channel
| broadcasting yang digunakan oleh aplikasi Anda.
|
*/

// 🔥 Otorisasi untuk channel chat pesanan
Broadcast::channel('chat.order.{orderId}', function ($user, $orderId) {
    // 1. Cari data order berdasarkan ID yang dikirim dari channel
    $order = Order::find($orderId);

    // 2. Jika order tidak ditemukan, otomatis tolak akses (kembalikan false)
    if (!$order) {
        return false;
    }

    // 3. Izinkan akses HANYA JIKA ID user yang sedang login 
    // sama dengan ID Mahasiswa pemesan ATAU ID Driver yang mengantar
    return $user->id === $order->mahasiswa_id || $user->id === $order->driver_id;
});