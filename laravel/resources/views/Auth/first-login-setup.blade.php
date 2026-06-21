<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Akun Keamanan - FoodCourt</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            opacity: 1;
            transition: opacity 0.5s ease;
        }
    </style>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen font-sans">

    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md border border-slate-100">
        
        <div class="text-center mb-8">
            <img src="{{ asset('assets/img/menu/logo.png') }}" alt="Logo FoodCourt" class="h-40 w-auto mx-auto object-contain">
            <h1 class="text-3xl font-black text-amber-500 tracking-tight mt-2">FoodCourt</h1>
            <p class="text-slate-400 mt-1 text-sm font-medium">Universitas Islam Mulia Yogyakarta</p>
        </div>

        @if(session('status'))
            <div class="bg-emerald-50 text-emerald-600 p-3.5 rounded-xl text-sm mb-6 border border-emerald-100 font-medium text-center">
                {{ session('status') }}
            </div>
        @endif

        {{-- ======================================================= --}}
        {{-- TAHAP 3: FORM PASSWORD BARU                             --}}
        {{-- ======================================================= --}}
        @if(session('setup_verified'))
            
            <div class="bg-blue-50 text-blue-600 p-4 rounded-xl text-sm mb-6 border border-blue-100 font-medium" role="alert">
                <p class="font-bold text-blue-700 uppercase tracking-wider text-xs mb-1">Langkah Terakhir!</p>
                <p>Silakan buat password baru Anda. Pastikan password mudah diingat dan aman.</p>
            </div>

            <form method="POST" action="{{ route('password.first_login.setup') }}" class="space-y-5">
                @csrf
                
                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Password Baru</label>
                    <input id="password" type="password" name="password" required autofocus
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400 focus:bg-white transition font-medium"
                        placeholder="Minimal 8 karakter">
                    @error('password')
                        <span class="text-xs text-red-500 mt-2 block font-medium">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400 focus:bg-white transition font-medium"
                        placeholder="Ulangi password baru">
                </div>

                <button type="submit" 
                    class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-3.5 px-4 rounded-xl transition shadow-lg shadow-amber-200 cursor-pointer text-center mt-2">
                    Simpan & Masuk Aplikasi
                </button>
            </form>

        {{-- ======================================================= --}}
        {{-- TAHAP 2: FORM VERIFIKASI OTP                            --}}
        {{-- ======================================================= --}}
        @elseif(session('setup_email'))

            <div class="bg-blue-50 text-blue-600 p-4 rounded-xl text-sm mb-6 border border-blue-100 font-medium" role="alert">
                <p class="font-bold text-blue-700 uppercase tracking-wider text-xs mb-1">Cek Inbox/Spam Email Anda!</p>
                <p>Kode OTP 6-digit telah dikirim ke <strong class="text-blue-800">{{ session('setup_email') }}</strong>. Masukkan kode di bawah ini.</p>
            </div>

            <form method="POST" action="{{ route('password.first_login.verifikasi.post') }}" class="space-y-5">
                @csrf
                
                <div>
                    <label for="token" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Kode Verifikasi (OTP)</label>
                    <input id="token" type="text" name="token" required autofocus maxlength="6" autocomplete="off"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400 focus:bg-white transition font-bold text-center text-2xl tracking-[0.5em]"
                        placeholder="••••••">
                    @error('token')
                        <span class="text-xs text-red-500 mt-2 block font-medium text-center">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" 
                    class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-3.5 px-4 rounded-xl transition shadow-lg shadow-amber-200 cursor-pointer text-center">
                    Verifikasi Kode
                </button>
            </form>

        {{-- ======================================================= --}}
        {{-- TAHAP 1: FORM INPUT EMAIL KAMPUS (Tampilan Awal)        --}}
        {{-- ======================================================= --}}
        @else
            
            <div class="bg-blue-50 text-blue-600 p-4 rounded-xl text-sm mb-6 border border-blue-100 font-medium" role="alert">
                <p class="font-bold text-blue-700 uppercase tracking-wider text-xs mb-1">Login Pertama Kali!</p>
                <p>Silakan masukkan Email Resmi Kampus Anda. Kami akan mengirimkan <strong>Kode Verifikasi (OTP)</strong> ke email tersebut.</p>
            </div>

            <form method="POST" action="{{ route('password.first_login.send_code') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Email Resmi Kampus</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="off"
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400 focus:bg-white transition font-medium"
                        placeholder="{{ auth()->user()->nim ?? 'NIM' }}@uim-yogya.ac.id">
                    
                    <div class="flex justify-between items-center mt-2">
                        <span class="text-[11px] text-slate-400 block">*Format: <strong>{{ auth()->user()->nim ?? 'NIM' }}@uim-yogya.ac.id</strong></span>
                    </div>
                    
                    {{-- Pesan Error Real-time dari Javascript --}}
                    <span id="js-email-error" class="text-xs bg-red-50 text-red-600 p-2 rounded-lg border border-red-100 mt-2 block font-medium hidden"></span>
                    
                    @error('email')
                        <span class="text-xs text-red-500 mt-2 block font-medium">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" id="btn-submit-otp"
                    class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-3.5 px-4 rounded-xl transition shadow-lg shadow-amber-200 cursor-pointer text-center">
                    Kirim Kode Verifikasi
                </button>
            </form>

        @endif

        <form action="{{ route('logout') }}" method="POST" class="mt-4">
            @csrf
            <button type="submit" 
                class="w-full bg-white hover:bg-slate-50 text-slate-600 font-bold py-3.5 px-4 rounded-xl transition border border-slate-200 shadow-sm cursor-pointer text-center">
                Batal & Kembali ke Login
            </button>
        </form>

    </div>

    {{-- ======================================================= --}}
    {{-- JAVASCRIPT PROTEKSI: KUNCI TOMBOL JIKA EMAIL TIDAK COCOK --}}
    {{-- ======================================================= --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const emailInput = document.getElementById('email');
            const submitBtn = document.getElementById('btn-submit-otp');
            const errorSpan = document.getElementById('js-email-error');
            
            if (emailInput && submitBtn) {
                // Ambil NIM user yang sedang login dari Laravel Auth
                const userNim = "{{ auth()->user()->nim ?? '' }}".toLowerCase().trim();
                const expectedEmail = userNim + "@uim-yogya.ac.id";
                
                function cekValidasiEmail() {
                    const typedEmail = emailInput.value.toLowerCase().trim();
                    
                    if (typedEmail !== expectedEmail) {
                        // Kunci tombol & ubah gaya agar terlihat non-aktif
                        submitBtn.disabled = true;
                        submitBtn.classList.remove('bg-amber-500', 'hover:bg-amber-600', 'shadow-amber-200', 'shadow-lg');
                        submitBtn.classList.add('bg-slate-300', 'text-slate-500', 'cursor-not-allowed');
                        
                        // Tampilkan pesan peringatan jika sudah mulai mengetik
                        if (typedEmail.length > 0) {
                            errorSpan.textContent = `⚠️ Email wajib menggunakan: ${expectedEmail}`;
                            errorSpan.classList.remove('hidden');
                        }
                    } else {
                        // Buka kunci tombol & kembalikan gaya aslinya
                        submitBtn.disabled = false;
                        submitBtn.classList.remove('bg-slate-300', 'text-slate-500', 'cursor-not-allowed');
                        submitBtn.classList.add('bg-amber-500', 'hover:bg-amber-600', 'shadow-amber-200', 'shadow-lg');
                        errorSpan.classList.add('hidden');
                    }
                }

                // Jalankan fungsi setiap kali mahasiswa mengetik sesuatu
                emailInput.addEventListener('input', cekValidasiEmail);
                
                // Jalankan pertama kali saat halaman dimuat
                cekValidasiEmail();
            }
        });
    </script>
</body>
</html>