<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Menu;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    /**
     * Menampilkan Halaman Laporan Keuangan (Omzet) & Menu Terlaris
     */
    public function laporan(Request $request)
    {
        // 1. Ambil filter tanggal (Default hari ini)
        $tanggalFilter = $request->input('tanggal', Carbon::today()->format('Y-m-d'));
        $date = Carbon::parse($tanggalFilter);

        // Siapkan rentang waktu
        $startOfDay = $date->copy()->startOfDay();
        $endOfDay = $date->copy()->endOfDay();
        $startOfWeek = $date->copy()->startOfWeek();
        $endOfWeek = $date->copy()->endOfWeek();
        $startOfMonth = $date->copy()->startOfMonth();
        $endOfMonth = $date->copy()->endOfMonth();
        $startOfYear = $date->copy()->startOfYear();
        $endOfYear = $date->copy()->endOfYear();

        // 2. DATA KESELURUHAN (Ditambahkan proteksi ?? 0 jika null)
        $omzet = [
            'hari'   => Order::where('status', 'selesai')->whereBetween('created_at', [$startOfDay, $endOfDay])->sum('total_price') ?? 0,
            'minggu' => Order::where('status', 'selesai')->whereBetween('created_at', [$startOfWeek, $endOfWeek])->sum('total_price') ?? 0,
            'bulan'  => Order::where('status', 'selesai')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->sum('total_price') ?? 0,
            'tahun'  => Order::where('status', 'selesai')->whereBetween('created_at', [$startOfYear, $endOfYear])->sum('total_price') ?? 0,
        ];

        $pemasukanCash = Order::where('status', 'selesai')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->where('payment_method', 'cash')->sum('total_price') ?? 0;
        $pemasukanQris = Order::where('status', 'selesai')->whereBetween('created_at', [$startOfMonth, $endOfMonth])->whereIn('payment_method', ['qris', 'transfer'])->sum('total_price') ?? 0;

        $menuTerlaris = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('menus', 'order_items.menu_id', '=', 'menus.id')
            ->where('orders.status', 'selesai')
            ->whereBetween('orders.created_at', [$startOfMonth, $endOfMonth])
            ->select('menus.name', 'menus.stand', 'menus.price', DB::raw('SUM(order_items.quantity) as total_terjual'))
            ->groupBy('order_items.menu_id', 'menus.name', 'menus.stand', 'menus.price')
            ->orderBy('total_terjual', 'desc')
            ->take(5)
            ->get();

        // 3. DATA PER STAND (UBAHAN: Menggunakan array manual agar langsung dirender oleh Blade)
        $listStands = ['Bu Cahya', 'Bu Dewi', 'Mas Epall', 'Pak Slamet'];

        $laporanPerStand = [];

        foreach ($listStands as $standName) {
            // Ditambahkan perlindungan ?? 0 karena DB::raw sum pada data kosong menghasilkan null
            $getOmzet = function($start, $end) use ($standName) {
                return DB::table('order_items')
                    ->join('orders', 'order_items.order_id', '=', 'orders.id')
                    ->join('menus', 'order_items.menu_id', '=', 'menus.id')
                    ->where('orders.status', 'selesai')
                    ->whereBetween('orders.created_at', [$start, $end])
                    ->where('menus.stand', $standName)
                    ->sum(DB::raw('order_items.price * order_items.quantity')) ?? 0;
            };

            $getPayment = function($method) use ($standName, $startOfMonth, $endOfMonth) {
                $query = DB::table('order_items')
                    ->join('orders', 'order_items.order_id', '=', 'orders.id')
                    ->join('menus', 'order_items.menu_id', '=', 'menus.id')
                    ->where('orders.status', 'selesai')
                    ->whereBetween('orders.created_at', [$startOfMonth, $endOfMonth])
                    ->where('menus.stand', $standName);
                
                if ($method == 'cash') {
                    return $query->where('orders.payment_method', 'cash')->sum(DB::raw('order_items.price * order_items.quantity')) ?? 0;
                }
                
                return $query->whereIn('orders.payment_method', ['qris', 'transfer'])->sum(DB::raw('order_items.price * order_items.quantity')) ?? 0;
            };

            $laporanPerStand[$standName] = [
                'omzet' => [
                    'hari'   => $getOmzet($startOfDay, $endOfDay),
                    'minggu' => $getOmzet($startOfWeek, $endOfWeek),
                    'bulan'  => $getOmzet($startOfMonth, $endOfMonth),
                    'tahun'  => $getOmzet($startOfYear, $endOfYear),
                ],
                'pemasukanCash' => $getPayment('cash'),
                'pemasukanQris' => $getPayment('qris'),
                'menuTerlaris'  => DB::table('order_items')
                    ->join('orders', 'order_items.order_id', '=', 'orders.id')
                    ->join('menus', 'order_items.menu_id', '=', 'menus.id')
                    ->where('orders.status', 'selesai')
                    ->whereBetween('orders.created_at', [$startOfMonth, $endOfMonth])
                    ->where('menus.stand', $standName)
                    ->select('menus.name', 'menus.price', DB::raw('SUM(order_items.quantity) as total_terjual'))
                    ->groupBy('order_items.menu_id', 'menus.name', 'menus.price')
                    ->orderBy('total_terjual', 'desc')
                    ->take(5)
                    ->get()
            ];
        }

        // PASTIKAN 'listStands' ikut dimasukkan ke dalam compact() di bawah ini
        return view('admin.laporan', compact(
            'tanggalFilter', 'omzet', 'pemasukanCash', 'pemasukanQris', 
            'menuTerlaris', 'laporanPerStand', 'listStands'
        ));
    }
}