<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Menu;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. AKUN ADMIN UTAMA KANTIN
        User::create([
            'name' => 'Admin Kantin',
            'nim' => 'admin',
            'role' => 'admin',
            'password' => Hash::make('admin')
        ]);

        // 2. DAFTAR 20 AKUN MAHASISWA & DOSEN
        $daftar_user = [
            // Mahasiswa
            ['nim' => '2123026', 'name' => 'Maulana Raka Saputra', 'role' => 'mahasiswa'],
            ['nim' => '2123027', 'name' => 'Fibriana Ahkeelah Saffire', 'role' => 'mahasiswa'],
            ['nim' => '2123024', 'name' => 'Sadam', 'role' => 'mahasiswa'],
            ['nim' => '21010104', 'name' => 'Eko Prasetyo', 'role' => 'mahasiswa'],
            ['nim' => '21010105', 'name' => 'Siti Nurhaliza', 'role' => 'mahasiswa'],
            ['nim' => '21010106', 'name' => 'Bambang Pamungkas', 'role' => 'mahasiswa'],
            ['nim' => '21010107', 'name' => 'Adi Hidayat', 'role' => 'mahasiswa'],
            ['nim' => '21010108', 'name' => 'Mega Utami', 'role' => 'mahasiswa'],
            ['nim' => '21010109', 'name' => 'Fajar Sidik', 'role' => 'mahasiswa'],
            ['nim' => '21010110', 'name' => 'Gita Gutawa', 'role' => 'mahasiswa'],
            ['nim' => '21010111', 'name' => 'Hendra Setiawan', 'role' => 'mahasiswa'],
            ['nim' => '21010112', 'name' => 'Indah Permatasari', 'role' => 'mahasiswa'],
            ['nim' => '21010113', 'name' => 'Joko Widodo', 'role' => 'mahasiswa'],
            ['nim' => '21010114', 'name' => 'Kartika Putri', 'role' => 'mahasiswa'],
            ['nim' => '21010115', 'name' => 'Lukman Hakim', 'role' => 'mahasiswa'],

            // Dosen
            ['nim' => 'NIDN01001', 'name' => 'Dr. Ahmad Sanusi', 'role' => 'dosen'],
            ['nim' => 'NIDN01002', 'name' => 'Prof. Susi Susanti', 'role' => 'dosen'],
            ['nim' => 'NIDN01003', 'name' => 'Ir. Budi Raharjo', 'role' => 'dosen'],
            ['nim' => 'NIDN01004', 'name' => 'Dr. Sri Mulyani', 'role' => 'dosen'],
            ['nim' => 'NIDN01005', 'name' => 'Drs. Ridwan Kamil', 'role' => 'dosen'],
        ];

        foreach ($daftar_user as $user) {
            User::create([
                'name' => $user['name'],
                'nim' => $user['nim'],
                'role' => $user['role'],
                'password' => Hash::make($user['nim'])
            ]);
        }

        // 3. DAFTAR AKUN DRIVER (BARU)
        $daftar_driver = [
            ['nim' => 'DRV001', 'name' => 'Driver Budi', 'role' => 'driver', 'is_online' => false],
            ['nim' => 'DRV002', 'name' => 'Driver Andi', 'role' => 'driver', 'is_online' => false],
            ['nim' => 'DRV003', 'name' => 'Driver Citra', 'role' => 'driver', 'is_online' => false],
            ['nim' => 'DRV004', 'name' => 'Driver Doni', 'role' => 'driver', 'is_online' => false],
            ['nim' => 'DRV005', 'name' => 'Driver Eka', 'role' => 'driver', 'is_online' => false],
        ];

        foreach ($daftar_driver as $driver) {
            User::create([
                'name' => $driver['name'],
                'nim' => $driver['nim'],
                'role' => $driver['role'],
                'is_online' => $driver['is_online'],
                'password' => Hash::make($driver['nim'])
            ]);
        }

        // 4. DAFTAR 56 MENU (4 STAND x 14 Menu)
        $daftar_menu = [
            // --- STAND BU CAHYA ---
            ['name' => 'Nasi Goreng Spesial', 'category' => 'Makanan', 'price' => 15000, 'stock' => 20, 'image' => 'nasi.goreng.spesial.jpg', 'stand' => 'Bu Cahya'],
            ['name' => 'Mie Goreng Telur', 'category' => 'Makanan', 'price' => 10000, 'stock' => 20, 'image' => 'mie.goreng.telur.jpg', 'stand' => 'Bu Cahya'],
            ['name' => 'Nasi Bakar Kemangi', 'category' => 'Makanan', 'price' => 12000, 'stock' => 30, 'image' => 'nasi.bakar.kemangi.jpg', 'stand' => 'Bu Cahya'],
            ['name' => 'Nasi Kuning Balado', 'category' => 'Makanan', 'price' => 10000, 'stock' => 25, 'image' => 'nasi.kuning.balado.jpg', 'stand' => 'Bu Cahya'],
            ['name' => 'Bakso Sapi Urat', 'category' => 'Makanan', 'price' => 15000, 'stock' => 30, 'image' => 'baksosapi.jpg', 'stand' => 'Bu Cahya'],
            ['name' => 'Gado-Gado Lontong', 'category' => 'Makanan', 'price' => 12000, 'stock' => 25, 'image' => 'gadogado.jpeg', 'stand' => 'Bu Cahya'],
            ['name' => 'Mie Rebus Spesial', 'category' => 'Makanan', 'price' => 10000, 'stock' => 20, 'image' => 'mie.rebus.spesial.jpg', 'stand' => 'Bu Cahya'],
            ['name' => 'Es Teh Manis', 'category' => 'Minuman', 'price' => 4000, 'stock' => 50, 'image' => 'estehmanis.jpeg', 'stand' => 'Bu Cahya'],
            ['name' => 'Teh Hangat', 'category' => 'Minuman', 'price' => 3000, 'stock' => 50, 'image' => 'tehhangat.jpeg', 'stand' => 'Bu Cahya'],
            ['name' => 'Es Jeruk', 'category' => 'Minuman', 'price' => 5000, 'stock' => 30, 'image' => 'estehmanis.jpeg', 'stand' => 'Bu Cahya'],
            ['name' => 'Kopi Hitam', 'category' => 'Minuman', 'price' => 4000, 'stock' => 30, 'image' => 'kopihitam.jpeg', 'stand' => 'Bu Cahya'],
            ['name' => 'Es Kelapa Muda', 'category' => 'Minuman', 'price' => 7000, 'stock' => 30, 'image' => 'eskelapa.jpeg', 'stand' => 'Bu Cahya'],
            ['name' => 'Jus Jambu', 'category' => 'Minuman', 'price' => 8000, 'stock' => 30, 'image' => 'jusjambu.jpeg', 'stand' => 'Bu Cahya'],
            ['name' => 'Air Mineral', 'category' => 'Minuman', 'price' => 3000, 'stock' => 100, 'image' => 'airmineral.jpeg', 'stand' => 'Bu Cahya'],

            // --- STAND BU DEWI ---
            ['name' => 'Ayam Geprek', 'category' => 'Makanan', 'price' => 13000, 'stock' => 20, 'image' => 'ayam.gerpek.sambal.jpg', 'stand' => 'Bu Dewi'],
            ['name' => 'Ayam Bakar', 'category' => 'Makanan', 'price' => 15000, 'stock' => 20, 'image' => 'ayambakar.jpeg', 'stand' => 'Bu Dewi'],
            ['name' => 'Soto Ayam', 'category' => 'Makanan', 'price' => 12000, 'stock' => 25, 'image' => 'sotoayam.jpeg', 'stand' => 'Bu Dewi'],
            ['name' => 'Nasi Pecel', 'category' => 'Makanan', 'price' => 10000, 'stock' => 20, 'image' => 'nasipecel.jpeg', 'stand' => 'Bu Dewi'],
            ['name' => 'Rawon', 'category' => 'Makanan', 'price' => 15000, 'stock' => 20, 'image' => 'Rawon.jpeg', 'stand' => 'Bu Dewi'],
            ['name' => 'Nasi Campur', 'category' => 'Makanan', 'price' => 12000, 'stock' => 30, 'image' => 'nasicampur.jpeg', 'stand' => 'Bu Dewi'],
            ['name' => 'Sate Ayam', 'category' => 'Makanan', 'price' => 15000, 'stock' => 30, 'image' => 'sateayam.jpeg', 'stand' => 'Bu Dewi'],
            ['name' => 'Es Milo', 'category' => 'Minuman', 'price' => 7000, 'stock' => 30, 'image' => 'esmilo.jpeg', 'stand' => 'Bu Dewi'],
            ['name' => 'Matcha Latte', 'category' => 'Minuman', 'price' => 10000, 'stock' => 20, 'image' => 'matcha.jpg', 'stand' => 'Bu Dewi'],
            ['name' => 'Cappuccino', 'category' => 'Minuman', 'price' => 10000, 'stock' => 30, 'image' => 'kopicapucino.jpeg', 'stand' => 'Bu Dewi'],
            ['name' => 'Es Coklat', 'category' => 'Minuman', 'price' => 8000, 'stock' => 30, 'image' => 'escoklat.jpeg', 'stand' => 'Bu Dewi'],
            ['name' => 'Lemon Tea', 'category' => 'Minuman', 'price' => 6000, 'stock' => 20, 'image' => 'eslemontea.jpeg', 'stand' => 'Bu Dewi'],
            ['name' => 'Jus Alpukat', 'category' => 'Minuman', 'price' => 12000, 'stock' => 20, 'image' => 'jusalpukat.jpeg', 'stand' => 'Bu Dewi'],
            ['name' => 'Susu Jahe', 'category' => 'Minuman', 'price' => 5000, 'stock' => 30, 'image' => 'susujahe.jpeg', 'stand' => 'Bu Dewi'],

            // --- STAND MAS EPALL ---
            ['name' => 'Burger Spesial', 'category' => 'Makanan', 'price' => 15000, 'stock' => 30, 'image' => 'burger.jpeg', 'stand' => 'Mas Epall'],
            ['name' => 'Hotdog', 'category' => 'Makanan', 'price' => 12000, 'stock' => 20, 'image' => 'hotdog.jpeg', 'stand' => 'Mas Epall'],
            ['name' => 'Kentang Goreng', 'category' => 'Makanan', 'price' => 10000, 'stock' => 50, 'image' => 'kentang.jpeg', 'stand' => 'Mas Epall'],
            ['name' => 'Sandwich', 'category' => 'Makanan', 'price' => 12000, 'stock' => 25, 'image' => 'sandwich.jpeg', 'stand' => 'Mas Epall'],
            ['name' => 'Spaghetti', 'category' => 'Makanan', 'price' => 15000, 'stock' => 20, 'image' => 'spaghetti.jpeg', 'stand' => 'Mas Epall'],
            ['name' => 'Chicken Wings', 'category' => 'Makanan', 'price' => 15000, 'stock' => 25, 'image' => 'wings.jpeg', 'stand' => 'Mas Epall'],
            ['name' => 'Roti Bakar', 'category' => 'Makanan', 'price' => 8000, 'stock' => 40, 'image' => 'rotibakar.jpeg', 'stand' => 'Mas Epall'],
            ['name' => 'Es Thai Tea', 'category' => 'Minuman', 'price' => 8000, 'stock' => 50, 'image' => 'thaitea.jpeg', 'stand' => 'Mas Epall'],
            ['name' => 'Es Kopi Susu', 'category' => 'Minuman', 'price' => 9000, 'stock' => 40, 'image' => 'kopisusu.jpeg', 'stand' => 'Mas Epall'],
            ['name' => 'Lychee Tea', 'category' => 'Minuman', 'price' => 7000, 'stock' => 40, 'image' => 'lecitea.jpeg', 'stand' => 'Mas Epall'],
            ['name' => 'Milkshake Vanila', 'category' => 'Minuman', 'price' => 10000, 'stock' => 30, 'image' => 'susuvanila.jpeg', 'stand' => 'Mas Epall'],
            ['name' => 'Es Cincau', 'category' => 'Minuman', 'price' => 5000, 'stock' => 40, 'image' => 'escincau.jpeg', 'stand' => 'Mas Epall'],
            ['name' => 'Jus Mangga', 'category' => 'Minuman', 'price' => 10000, 'stock' => 30, 'image' => 'jusmangga.jpeg', 'stand' => 'Mas Epall'],
            ['name' => 'Lemonade', 'category' => 'Minuman', 'price' => 6000, 'stock' => 40, 'image' => 'lemonade.jpeg', 'stand' => 'Mas Epall'],

            // --- STAND PAK SLAMET ---
            ['name' => 'Nasi Uduk', 'category' => 'Makanan', 'price' => 10000, 'stock' => 40, 'image' => 'nasiuduk.jpeg', 'stand' => 'Pak Slamet'],
            ['name' => 'Lontong Sayur', 'category' => 'Makanan', 'price' => 10000, 'stock' => 35, 'image' => 'lontongsayur.jpeg', 'stand' => 'Pak Slamet'],
            ['name' => 'Bubur Ayam', 'category' => 'Makanan', 'price' => 10000, 'stock' => 30, 'image' => 'buburayam.jpeg', 'stand' => 'Pak Slamet'],
            ['name' => 'Nasi Goreng Petai', 'category' => 'Makanan', 'price' => 13000, 'stock' => 25, 'image' => 'nasigorengpetai.jpeg', 'stand' => 'Pak Slamet'],
            ['name' => 'Mie Instan Telur', 'category' => 'Makanan', 'price' => 8000, 'stock' => 60, 'image' => 'mieinstantelur.jpeg', 'stand' => 'Pak Slamet'],
            ['name' => 'Sate Usus', 'category' => 'Makanan', 'price' => 5000, 'stock' => 50, 'image' => 'sateusus.jpeg', 'stand' => 'Pak Slamet'],
            ['name' => 'Tahu Gejrot', 'category' => 'Makanan', 'price' => 8000, 'stock' => 30, 'image' => 'tahugejrot.jpeg', 'stand' => 'Pak Slamet'],
            ['name' => 'Es Teh Tarik', 'category' => 'Minuman', 'price' => 7000, 'stock' => 40, 'image' => 'tehtarik.jpeg', 'stand' => 'Pak Slamet'],
            ['name' => 'Wedang Ronde', 'category' => 'Minuman', 'price' => 6000, 'stock' => 30, 'image' => 'wedangronde.jpeg', 'stand' => 'Pak Slamet'],
            ['name' => 'Es Doger', 'category' => 'Minuman', 'price' => 8000, 'stock' => 30, 'image' => 'esdoger.jpeg', 'stand' => 'Pak Slamet'],
            ['name' => 'Jus Melon', 'category' => 'Minuman', 'price' => 8000, 'stock' => 30, 'image' => 'jusmelon.jpeg', 'stand' => 'Pak Slamet'],
            ['name' => 'Susu Murni', 'category' => 'Minuman', 'price' => 5000, 'stock' => 50, 'image' => 'susumurni.jpeg', 'stand' => 'Pak Slamet'],
            ['name' => 'Es Sirup', 'category' => 'Minuman', 'price' => 4000, 'stock' => 60, 'image' => 'essirup.jpeg', 'stand' => 'Pak Slamet'],
            ['name' => 'Air Mineral', 'category' => 'Minuman', 'price' => 3000, 'stock' => 100, 'image' => 'airmineral.jpeg', 'stand' => 'Pak Slamet'],
        ];

        foreach ($daftar_menu as $menu) {
            Menu::create($menu);
        }
    }
}