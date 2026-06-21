<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FoodCourt</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* Efek transisi meredup untuk perpindahan halaman */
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
            <p class="text-slate-400 mt-1 text-sm font-medium">FoodCourt Universitas Islam Mulia Yogyakarta</p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 text-red-600 p-3.5 rounded-xl text-sm mb-5 font-medium border border-red-100">
                {{ $errors->first() }}
            </div>
        @endif

        @if(session('success'))
            <div class="bg-emerald-50 text-emerald-600 p-3.5 rounded-xl text-sm mb-5 font-medium border border-emerald-100">
                {{ session('success') }}
            </div>
        @endif

        <form id="form-login" action="{{ route('login.post') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">NIM / NIDN Pengguna</label>
                <input type="text" name="nim" value="{{ old('nim') }}" required autocomplete="off" placeholder="Contoh: 21010123" 
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400 focus:bg-white transition font-medium">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Password Akun</label>
                <input type="password" name="password" required placeholder="••••••••" 
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-amber-400 focus:bg-white transition font-medium">
                
                <div class="flex justify-between items-center mt-2">
                    <span class="text-[11px] text-slate-400 block">*Gunakan NIM: <strong>NIM anda</strong></span>
                    <a href="{{ route('lupa.password.form') }}" class="text-[11px] font-bold text-amber-500 hover:text-amber-600 transition">Lupa Password?</a>
                </div>
            </div>

            <button type="submit" 
                class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-3.5 px-4 rounded-xl transition shadow-lg shadow-amber-200 cursor-pointer text-center">
                Masuk Sistem Kantin
            </button>
        </form>
    </div>

    <script>
        document.getElementById('form-login').addEventListener('submit', async function(e) {
            e.preventDefault(); 
            
            // Tampilkan animasi loading
            Swal.fire({
                title: 'Memverifikasi Data...',
                text: 'Mohon tunggu sebentar.',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            const formData = new FormData(this);

            try {
                const response = await fetch(this.action, {
                    method: "POST",
                    headers: {
                        "X-Requested-With": "XMLHttpRequest",
                        "Accept": "application/json"
                    },
                    body: formData
                });

                const data = await response.json();

                if (response.ok && data.status === 'success') {
                    // Notifikasi sukses singkat
                    Swal.fire({
                        icon: 'success',
                        title: 'Login Berhasil!',
                        text: data.message,
                        showConfirmButton: false,
                        timer: 1000,
                        timerProgressBar: true
                    });

                    // Efek meredup (fade-out) sebelum redirect
                    setTimeout(() => {
                        document.body.style.opacity = '0';
                        setTimeout(() => {
                            window.location.href = data.redirect;
                        }, 500);
                    }, 800);

                } else {
                    // Notifikasi jika password salah
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Masuk',
                        text: data.message || 'NIM atau Password yang Anda masukkan salah!'
                    });
                }
            } catch (error) {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Gagal terhubung ke server.' });
            }
        });
    </script>
</body>
</html>