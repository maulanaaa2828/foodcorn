<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class PasswordResetController extends Controller
{
    // ==========================================
    // TAHAP 1: FORM INPUT EMAIL
    // ==========================================
    public function showLupaPasswordForm()
    {
        return view('Auth.lupa-password');
    }

    public function sendResetCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak terdaftar di sistem FoodCourt kami.']);
        }

        // Generate 6 Digit Kode Unik OTP
        $code = rand(100000, 999999);

        // Simpan atau update token ke database
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => $code,
                'created_at' => Carbon::now()
            ]
        );

        // Kirim email OTP
        Mail::raw("Halo, ini adalah kode pemulihan akun FoodCourt UIMY Anda: $code \n\nKode ini hanya berlaku selama 15 menit. Mohon tidak membagikan kode ini kepada orang lain.", function ($message) use ($request) {
            $message->to($request->email)->subject('Kode Reset Password - FoodCourt');
        });

        // Simpan email ke dalam session
        session(['reset_email' => $request->email]);

        return redirect()->route('verifikasi.kode.form')->with('status', 'Kode unik verifikasi berhasil dikirim ke email Anda.');
    }

    // ==========================================
    // TAHAP 2: VERIFIKASI KODE UNIK (OTP)
    // ==========================================
    public function showVerifikasiKodeForm()
    {
        if (!session('reset_email')) {
            return redirect()->route('lupa.password.form')->withErrors(['email' => 'Sesi habis, masukkan email Anda kembali.']);
        }
        
        // Tetap menggunakan file view yang sama
        return view('Auth.lupa-password');
    }

    public function verifyCode(Request $request)
    {
        $request->validate([
            'token' => 'required|numeric'
        ], [
            'token.required' => 'Kode unik wajib diisi.',
            'token.numeric' => 'Kode harus berupa angka.'
        ]);

        $email = session('reset_email');

        if (!$email) {
            return redirect()->route('lupa.password.form')->withErrors(['email' => 'Sesi habis, silakan ulangi proses.']);
        }

        $resetData = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->where('token', $request->token)
            ->first();

        // Cek apakah kode valid dan belum melewati 15 menit
        if (!$resetData || Carbon::parse($resetData->created_at)->addMinutes(15)->isPast()) {
            return back()->withErrors(['token' => 'Kode unik salah atau sudah kedaluwarsa.']);
        }

        // Tandai session bahwa OTP berhasil diverifikasi
        session(['is_verified' => true]);

        return redirect()->route('reset.password.form');
    }

    // ==========================================
    // TAHAP 3: FORM UPDATE PASSWORD BARU
    // ==========================================
    public function showResetPasswordForm()
    {
        if (!session('is_verified') || !session('reset_email')) {
            return redirect()->route('lupa.password.form');
        }

        // Tetap menggunakan file view yang sama
        return view('Auth.lupa-password');
    }

    public function updatePassword(Request $request)
    {
        if (!session('is_verified') || !session('reset_email')) {
            return redirect()->route('login');
        }

        $request->validate([
            'password' => 'required|min:6|confirmed', 
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password minimal terdiri dari 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.'
        ]);

        $email = session('reset_email');

        // Update password di tabel users
        User::where('email', $email)->update([
            'password' => Hash::make($request->password)
        ]);

        // Hapus token dari database agar tidak bisa dipakai lagi
        DB::table('password_reset_tokens')->where('email', $email)->delete();

        // Bersihkan session reset password
        session()->forget(['reset_email', 'is_verified']);

        // GANTI BARIS INI (Cari di bagian paling bawah file):
return redirect('/login')->with('success', 'Password Anda berhasil diperbarui! Silakan login menggunakan password baru.');
    }
}