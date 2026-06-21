<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache; // <-- TAMBAHAN CACHE
use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User; 
use App\Models\Message; 
use App\Events\OrderStatusUpdated; 
use App\Events\MessageSent; 
use App\Events\OrderCreated;
use App\Http\Controllers\Auth\FirstLoginController; 
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\AdminOtpController;
use App\Http\Controllers\AdminController;

// --- HALAMAN UTAMA (REDIRECT OTOMATIS) ---
Route::get('/', function () {
    if (Auth::check()) {
        $role = Auth::user()->role;
        if ($role === 'admin') {
            return session('admin_otp_verified') === true ? redirect('/admin/dashboard') : redirect()->route('admin.otp.form');
        }
        if ($role === 'driver') return redirect('/driver/dashboard'); 
        return redirect('/dashboard');
    }
    return redirect('/login');
});

// --- HALAMAN FORM LOGIN (GET) ---
Route::get('/login', function () {
    if (Auth::check()) {
        $role = Auth::user()->role;
        if ($role === 'admin') {
            return session('admin_otp_verified') === true ? redirect('/admin/dashboard') : redirect()->route('admin.otp.form');
        }
        if ($role === 'driver') return redirect('/driver/dashboard'); 
        return redirect('/dashboard');
    }
    return view('Auth.login');
})->name('login');

// --- PROSES LOGIN (SMOOTH AJAX ADAPTIVE) ---
Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'nim' => 'required',
        'password' => 'required'
    ]);

    if (Auth::attempt(['nim' => $credentials['nim'], 'password' => $credentials['password']])) {
        $request->session()->regenerate();
        
        $user = Auth::user();
        $role = $user->role;
        
        // --- LOGIKA PEMISAHAN REDIRECT ---
        if ($role === 'admin') {
            session(['admin_otp_verified' => false]); // Wajibkan OTP
            $redirectUrl = route('admin.otp.form');
        } elseif ($role === 'driver') {
            $user->is_online = false; 
            $user->save();
            $redirectUrl = url('/driver/dashboard'); 
        } else {
            $redirectUrl = url('/dashboard');
        }
        
        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Autentikasi berhasil! Mengalihkan halaman...',
                'redirect' => $redirectUrl
            ]);
        }
        return redirect($redirectUrl);
    }

    if ($request->wantsJson()) {
        return response()->json([
            'status' => 'error',
            'message' => 'NIM atau Password salah!'
        ], 422);
    }
    return back()->with('error', 'NIM atau Password salah!');
})->name('login.post');

// --- PROSES LOGOUT ---
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    if ($request->wantsJson()) {
        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil keluar dari sistem!',
            'redirect' => url('/')
        ]);
    }
    return redirect('/');
})->name('logout');


// --- FITUR LUPA PASSWORD (GUEST / SEBELUM LOGIN) ---
Route::middleware('guest')->group(function () {
    // Tahap 1: Form Input Email & Kirim Kode OTP
    Route::get('/lupa-password', [PasswordResetController::class, 'showLupaPasswordForm'])->name('lupa.password.form');
    Route::post('/lupa-password', [PasswordResetController::class, 'sendResetCode'])->name('lupa.password.post');

    // Tahap 2: Form Verifikasi Kode Unik OTP
    Route::get('/verifikasi-kode', [PasswordResetController::class, 'showVerifikasiKodeForm'])->name('verifikasi.kode.form');
    Route::post('/verifikasi-kode', [PasswordResetController::class, 'verifyCode'])->name('verifikasi.kode.post');

    // Tahap 3: Form Input Password Baru & Update Data
    Route::get('/reset-password', [PasswordResetController::class, 'showResetPasswordForm'])->name('reset.password.form');
    Route::post('/reset-password', [PasswordResetController::class, 'updatePassword'])->name('reset.password.post');
});


// --- GRUP ROUTE (HARUS LOGIN) ---
Route::middleware('auth')->group(function () {
    
    // =========================================================================
    // FITUR SETUP AKUN PERTAMA KALI (MAHASISWA/DOSEN)
    // =========================================================================
    Route::get('/setup-akun', [FirstLoginController::class, 'showForm'])->name('password.first_login.form');
    Route::post('/setup-akun/send-code', [FirstLoginController::class, 'sendCode'])->name('password.first_login.send_code');
    Route::get('/setup-akun/verifikasi', [FirstLoginController::class, 'showVerifikasiForm'])->name('password.first_login.verifikasi.form');
    Route::post('/setup-akun/verifikasi', [FirstLoginController::class, 'verifyCode'])->name('password.first_login.verifikasi.post');
    Route::get('/setup-akun/password', [FirstLoginController::class, 'showPasswordForm'])->name('password.first_login.password.form');
    Route::post('/setup-akun/password', [FirstLoginController::class, 'setupPassword'])->name('password.first_login.setup');

    // =========================================================================
    // FITUR OTP ADMIN (2FA LOGIN)
    // =========================================================================
    Route::get('/admin/otp/setup', [AdminOtpController::class, 'showEmailForm'])->name('admin.otp.form');
    Route::post('/admin/otp/send', [AdminOtpController::class, 'sendAdminCode'])->name('admin.otp.send');
    Route::get('/admin/otp/verify', [AdminOtpController::class, 'showVerifyForm'])->name('admin.otp.verify.form');
    Route::post('/admin/otp/verify', [AdminOtpController::class, 'verifyAdminCode'])->name('admin.otp.verify');


    // MIDDLEWARE KEAMANAN FIRST LOGIN (Hanya mengunci mahasiswa/dosen)
    Route::middleware('check.first.login')->group(function () {
        
        // ==========================================
        // AREA MAHASISWA / PEMBELI
        // ==========================================

        Route::get('/dashboard', function () {
            $user = Auth::user();
            if ($user->role === 'admin') return redirect('/admin/dashboard');
            if ($user->role === 'driver') return redirect('/driver/dashboard');

            $onlineDriversCount = User::where('role', 'driver')->where('is_online', true)->count();
            
            // <-- CEK STATUS KANTIN DARI CACHE -->
            $isFoodcourtOpen = Cache::get('is_foodcourt_open', true);

            return view('Auth.dashboard', [
                'user' => $user,
                'menus' => Menu::all(),
                'onlineDriversCount' => $onlineDriversCount, 
                'isFoodcourtOpen' => $isFoodcourtOpen, // <-- PASSING DATA KE BLADE
                'orders' => Order::where('user_id', $user->id)
                                ->with(['items.menu', 'driver', 'messages'])
                                ->orderBy('created_at', 'desc')
                                ->get()
            ]);
        })->name('dashboard');

        Route::get('/dashboard/check-status', function () {
            $user = Auth::user();
            $orders = Order::where('user_id', $user->id)
                            ->with('driver:id,name') 
                            ->orderBy('updated_at', 'desc')
                            ->get(['id', 'status', 'driver_id']);
            return response()->json($orders);
        })->name('user.check.status');

        Route::post('/checkout', function (Request $request) {
            // <-- PROTEKSI BACKEND: JIKA KANTIN TUTUP, TOLAK CHECKOUT -->
            $isFoodcourtOpen = Cache::get('is_foodcourt_open', true);
            if (!$isFoodcourtOpen) {
                if ($request->wantsJson()) {
                    return response()->json(['status' => 'error', 'message' => 'Maaf, FoodCourt sedang tutup!'], 403);
                }
                return redirect()->back()->with('error', 'Maaf, FoodCourt sedang tutup!');
            }

            $cartData = json_decode($request->input('cart_data'), true);
            
            if (empty($cartData)) {
                if ($request->wantsJson()) {
                    return response()->json(['status' => 'error', 'message' => 'Keranjang kosong!'], 400);
                }
                return redirect()->back()->with('error', 'Keranjang kosong!');
            }

            $userId = Auth::id();
            $orderType = $request->input('order_type'); 
            $paymentMethod = $request->input('payment_method'); 
            $deliveryNotes = $request->input('delivery_notes');
            $deliveryFee = ($orderType === 'Antar ke Kelas') ? 2000 : 0;
            
            $driverId = null;

            if ($orderType === 'Antar ke Kelas') {
                $driver = User::where('role', 'driver')
                    ->where('is_online', true)
                    ->withCount(['driverOrders' => function ($query) {
                        $query->whereDate('created_at', today()); 
                    }])
                    ->orderBy('driver_orders_count', 'asc') 
                    ->first();

                if (!$driver) {
                    if ($request->wantsJson()) {
                        return response()->json(['status' => 'error', 'message' => 'Metode Antar ke Kelas gagal, driver baru saja offline. Silakan pilih Pick Up.'], 422);
                    }
                    return redirect()->back()->with('error', 'Metode Antar ke Kelas gagal, driver baru saja offline. Silakan pilih Pick Up.');
                }
                $driverId = $driver->id;
            }
            
            $order = DB::transaction(function () use ($cartData, $userId, $orderType, $paymentMethod, $deliveryNotes, $deliveryFee, $driverId) {
                $subtotal = collect($cartData)->sum(fn($item) => $item['price'] * $item['qty']);
                
                $newOrder = Order::create([
                    'user_id' => $userId, 
                    'driver_id' => $driverId, 
                    'total_price' => $subtotal + $deliveryFee,
                    'order_type' => $orderType,
                    'payment_method' => $paymentMethod,
                    'delivery_notes' => ($orderType === 'Antar ke Kelas') ? $deliveryNotes : null,
                    'status' => 'pending'
                ]);

                foreach ($cartData as $item) {
                    OrderItem::create([
                        'order_id' => $newOrder->id, 
                        'menu_id' => $item['id'], 
                        'quantity' => $item['qty'], 
                        'price' => $item['price'],
                        'notes' => $item['note'] ?? null
                    ]);
                    Menu::find($item['id'])->decrement('stock', $item['qty']);
                }

                return $newOrder;
            });

            if ($order->driver_id && class_exists('App\Events\OrderCreated')) {
                broadcast(new OrderCreated($order));
            }

            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Pesanan FoodCourt berhasil dikirim!',
                    'order' => $order->load(['items.menu', 'driver'])
                ]);
            }

            return redirect()->route('dashboard')->with('success', 'Pesanan FoodCourt berhasil dikirim!');
        })->name('checkout');

        Route::get('/api/check-stocks', function () {
            return response()->json(Menu::all(['id', 'stock']));
        })->name('api.check.stocks');

        Route::get('/orders/{id}/chat', function ($id) {
            $order = Order::where('id', $id)->where(function($q) {
                $q->where('user_id', Auth::id())->orWhere('driver_id', Auth::id());
            })->firstOrFail();

            $messages = Message::where('order_id', $order->id)
                                ->with('user:id,name,role')
                                ->orderBy('created_at', 'asc')
                                ->get();

            return response()->json([
                'order_status' => $order->status,
                'messages' => $messages
            ]);
        })->name('chat.messages');

        Route::post('/orders/{id}/chat', function (Request $request, $id) {
            $order = Order::where('id', $id)->where(function($q) {
                $q->where('user_id', Auth::id())->orWhere('driver_id', Auth::id());
            })->firstOrFail();

            if ($order->status === 'selesai') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Chat telah berakhir karena pesanan sudah selesai.'
                ], 403);
            }

            $request->validate(['message' => 'required|string']);

            $message = Message::create([
                'order_id' => $order->id,
                'user_id' => Auth::id(),
                'message' => $request->message
            ]);

            broadcast(new MessageSent($message));

            return response()->json(['status' => 'success', 'message' => $message->load('user:id,name,role')]);
        })->name('chat.send');


        // ==========================================
        // AREA DRIVER / PENGANTAR
        // ==========================================

        Route::get('/driver/dashboard', function () {
            if (Auth::user()->role !== 'driver') abort(403);
            $user = Auth::user();
            $orders = Order::where('driver_id', $user->id)
                            ->with(['user', 'items.menu', 'messages'])
                            ->orderBy('created_at', 'desc')
                            ->get();
            return view('Driver.dashboard', compact('user', 'orders'));
        })->name('driver.dashboard');

        Route::post('/driver/toggle-status', function (Request $request) { 
            if (Auth::user()->role !== 'driver') abort(403);
            $driver = Auth::user();
            $driver->is_online = !$driver->is_online;
            $driver->save();

            $statusMessage = $driver->is_online ? 'Status aktif! Anda siap menerima orderan.' : 'Status offline! Anda tidak akan menerima orderan.';
            
            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'success',
                    'message' => $statusMessage,
                    'is_online' => $driver->is_online
                ]);
            }
            return redirect()->back()->with('success', $statusMessage);
        })->name('driver.toggle.status');

        Route::post('/driver/order/{id}/update-status', function (Request $request, $id) {
            if (Auth::user()->role !== 'driver') abort(403);
            $order = Order::where('id', $id)->where('driver_id', Auth::id())->firstOrFail();
            
            $request->validate([
                'status' => 'required|in:diproses,dikirim,selesai,menuju_kelas'
            ]);
            
            $order->update(['status' => $request->status]);

            event(new OrderStatusUpdated($order));

            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Status pesanan #' . $id . ' berhasil diperbarui!',
                    'order_status' => $order->status
                ]);
            }

            return redirect()->back()->with('success', 'Status pesanan #' . $id . ' berhasil diperbarui!');
        })->name('driver.order.update_status');


        // ==========================================
        // AREA ADMIN KANTIN (DILINDUNGI OTP MIDDLEWARE)
        // ==========================================
        Route::middleware(['admin.verified'])->group(function () {

            Route::get('/admin/dashboard', function () {
                if (Auth::user()->role !== 'admin') abort(403);

                $omzetHariIni = Order::where('status', 'selesai')->whereDate('created_at', today())->sum('total_price');
                $omzetMingguIni = Order::where('status', 'selesai')->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->sum('total_price');
                $omzetBulanIni = Order::where('status', 'selesai')->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('total_price');
                $omzetTahunIni = Order::where('status', 'selesai')->whereYear('created_at', now()->year)->sum('total_price');

                $menuTerlaris = OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
                    ->join('menus', 'order_items.menu_id', '=', 'menus.id')
                    ->where('orders.status', 'selesai')
                    ->select('menus.name', DB::raw('SUM(order_items.quantity) as total_terjual'), 'menus.price')
                    ->groupBy('order_items.menu_id', 'menus.name', 'menus.price')
                    ->orderBy('total_terjual', 'desc')
                    ->take(5)
                    ->get();

                return view('Admin.dashboard', [
                    'orders' => Order::with(['items.menu', 'user', 'driver'])->orderBy('created_at', 'desc')->get(), 
                    'menus' => Menu::all(),
                    'omzet' => [
                        'hari'   => $omzetHariIni,
                        'minggu' => $omzetMingguIni,
                        'bulan'  => $omzetBulanIni,
                        'tahun'  => $omzetTahunIni,
                    ],
                    'menuTerlaris' => $menuTerlaris
                ]);
            })->name('admin.dashboard');

            // <-- ROUTE BARU: TOGGLE STATUS KANTIN -->
            Route::post('/admin/toggle-kantin', function () {
                if (Auth::user()->role !== 'admin') abort(403);
                $currentState = Cache::get('is_foodcourt_open', true);
                Cache::put('is_foodcourt_open', !$currentState);
                
                $pesan = !$currentState ? 'Kantin berhasil DIBUKA!' : 'Kantin berhasil DITUTUP!';
                return redirect()->back()->with('success', $pesan);
            })->name('admin.toggle_kantin');

            // =======================================================
            // INI BAGIAN YANG SUDAH DIPERBAIKI
            // MENJADI HANYA 1 BARIS DAN MEMBACA ADMINCONTROLLER
            // =======================================================
            Route::get('/admin/laporan', [AdminController::class, 'laporan'])->name('admin.laporan');

            Route::get('/admin/check-orders', function () {
                if (Auth::user()->role !== 'admin') abort(403);
                $latestOrder = Order::latest('id')->first();
                return response()->json([
                    'latest_order_id' => $latestOrder ? $latestOrder->id : 0,
                    'pending_count'   => Order::where('status', 'pending')->count()
                ]);
            })->name('admin.check.orders');

            Route::post('/admin/order/{id}/status', function (Request $request, $id) {
                if (Auth::user()->role !== 'admin') abort(403);
                $request->validate(['status' => 'required|in:pending,diproses,selesai,dibatalkan']);
                Order::findOrFail($id)->update(['status' => $request->status]);
                return redirect()->back()->with('success', 'Status pesanan #' . $id . ' diperbarui!');
            })->name('admin.order.update_status');

            Route::post('/admin/menu/stock/bulk', function (Request $request) {
                if (Auth::user()->role !== 'admin') abort(403);
                $request->validate(['stocks' => 'required|array', 'stocks.*' => 'required|integer|min:0']);
                foreach ($request->stocks as $menuId => $stockValue) {
                    Menu::where('id', $menuId)->update(['stock' => $stockValue]);
                }
                return redirect()->back()->with('success', 'Semua stok menu berhasil diperbarui!');
            })->name('admin.menu.stock.bulk');
            
            Route::get('/jalankan-seeder', function () {
                \Artisan::call('db:seed');
                return 'Data seeder berhasil dimasukkan ke database! Silakan kembali ke halaman login.';
            });
            
        }); 
        
    }); 
});