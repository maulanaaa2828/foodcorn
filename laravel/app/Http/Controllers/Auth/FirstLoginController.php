<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Exception;

class FirstLoginController extends Controller
{
    /**
     * TAHAP 1: Tampilkan Form Input Email Kampus
     */
    public function showForm()
    {
        return view('Auth.first-login-setup');
    }

    /**
     * TAHAP 1 (POST): Proses Kirim Kode OTP ke Email Kampus
     */
    public function sendCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ], [
            'email.required' => 'Email wajib diisi!',
            'email.email'    => 'Format email tidak valid!'
        ]);

        // =========================================================================
        // TEMBOK PERTAHANAN BACKEND: Validasi kecocokan NIM dengan email input
        // =========================================================================
        $user = Auth::user(); 
        
        // Buat format email wajib (nim dirubah ke huruf kecil & tanpa spasi untuk keamanan)
        $nimSiswa = strtolower(trim($user->nim));
        $emailWajib = $nimSiswa . '@uim-yogya.ac.id';

        // Cek apakah email yang diketik SAMA PERSIS dengan email wajib
        if (strtolower(trim($request->email)) !== $emailWajib) {
            return back()->withErrors([
                'email' => "Akses Ditolak: Anda wajib menggunakan email resmi NIM Anda sendiri ({$emailWajib})!"
            ])->withInput();
        }
        // =========================================================================

        try {
            // Generate 6 digit angka unik untuk OTP
            $otp = rand(100000, 999999);

            // Simpan data OTP dan Email ke dalam Session sementara (berlaku 10 menit)
            session([
                'setup_email' => $request->email,
                'setup_otp' => $otp,
                'setup_otp_expires_at' => now()->addMinutes(10)
            ]);

            // Kirim email OTP menggunakan Mail bawaan Laravel
            Mail::raw("Kode OTP Aktivasi Akun FoodCourt UIMY Anda adalah: $otp. Kode ini berlaku selama 10 menit.", function ($message) use ($request) {
                $message->to($request->email)
                        ->subject('Kode OTP Aktivasi Akun - FoodCourt UIMY');
            });

            return redirect()->route('password.first_login.verifikasi.form')
                             ->with('status', 'Kode OTP berhasil dikirim ke email kampus Anda!');

        } catch (Exception $e) {
            return back()->withErrors(['email' => 'Gagal mengirim email: ' . $e->getMessage()]);
        }
    }

    /**
     * TAHAP 2: Tampilkan Form Verifikasi OTP
     */
    public function showVerifikasiForm()
    {
        if (!session('setup_email')) {
            return redirect()->route('password.first_login.form');
        }
        return view('Auth.first-login-setup');
    }

    /**
     * TAHAP 2 (POST): Proses Validasi Kode OTP
     */
    public function verifyCode(Request $request)
    {
        $request->validate([
            'token' => 'required|numeric'
        ], [
            'token.required' => 'Kode OTP wajib diisi!',
            'token.numeric'  => 'Kode OTP harus berupa angka!'
        ]);

        $sessionOtp = session('setup_otp');
        $sessionExpiry = session('setup_otp_expires_at');

        if ($request->token == $sessionOtp && now()->lt($sessionExpiry)) {
            // Jika cocok, tandai session bahwa email sukses diverifikasi
            session(['setup_verified' => true]);
            
            return redirect()->route('password.first_login.password.form')
                             ->with('status', 'Email berhasil diverifikasi! Silakan buat password baru Anda.');
        }

        return back()->withErrors(['token' => 'Kode OTP salah atau telah kedaluwarsa!']);
    }

    /**
     * TAHAP 3: Tampilkan Form Buat Password Baru
     */
    public function showPasswordForm()
    {
        if (!session('setup_verified')) {
            return redirect()->route('password.first_login.form');
        }
        return view('Auth.first-login-setup');
    }

    /**
     * TAHAP 3 (POST): Simpan Password & Matikan Status First Login
     */
    public function setupPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:8|confirmed'
        ], [
            'password.required'  => 'Password baru wajib diisi!',
            'password.min'       => 'Password minimal harus 8 karakter!',
            'password.confirmed' => 'Konfirmasi password tidak cocok!'
        ]);

        $user = Auth::user();
        
        // 1. Update password user dengan yang baru
        $user->password = Hash::make($request->password);
        
        // 2. Matikan status akun baru agar bisa lolos dari middleware 'check.first.login'
        $user->is_first_login = false; 
        $user->save();

        // 3. Bersihkan sisa session setup akun
        session()->forget(['setup_email', 'setup_otp', 'setup_otp_expires_at', 'setup_verified']);

        // 4. Arahkan ke dashboard utama sesuai dengan role masing-masing
        $role = $user->role;
        if ($role === 'admin') return redirect('/admin/dashboard')->with('success', 'Aktivasi akun berhasil!');
        if ($role === 'driver') return redirect('/driver/dashboard')->with('success', 'Aktivasi akun berhasil!');
        
        return redirect('/dashboard')->with('success', 'Aktivasi akun berhasil! Selamat datang di FoodCourt UIMY.');
    }
}