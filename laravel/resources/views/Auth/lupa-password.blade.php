<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemulihan Akun - FoodCourt</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">
        
        <div class="text-center mb-6">
            <div class="text-4xl mb-2">🌽</div>
            <h1 class="text-2xl font-bold text-orange-500">FoodCourt</h1>
            <p class="text-sm text-gray-500">Universitas Islam Mulia Yogyakarta</p>
        </div>

        @if (session('status'))
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 text-sm" role="alert">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 text-sm" role="alert">
                <ul class="list-disc pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        @if (request()->routeIs('reset.password.form'))
            
            <h2 class="text-lg font-bold text-center mb-4 text-gray-700">Buat Password Baru</h2>
            
            <form method="POST" action="{{ url('/update-password') }}">
                @csrf
                <div class="mb-4">
                    <label for="password" class="block text-xs font-bold text-gray-700 uppercase mb-1">Password Baru</label>
                    <input id="password" type="password" name="password" required autofocus
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-orange-500 focus:border-orange-500"
                        placeholder="Minimal 8 karakter">
                </div>
                <div class="mb-6">
                    <label for="password_confirmation" class="block text-xs font-bold text-gray-700 uppercase mb-1">Konfirmasi Password Baru</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-orange-500 focus:border-orange-500"
                        placeholder="Ketik ulang password baru">
                </div>
                <button type="submit" class="w-full bg-orange-500 text-white font-bold py-2 px-4 rounded-md hover:bg-orange-600 transition duration-300">
                    Simpan Password
                </button>
            </form>

        @elseif (request()->routeIs('verifikasi.kode.form'))

            <h2 class="text-lg font-bold text-center mb-2 text-gray-700">Masukkan Kode Verifikasi</h2>
            <p class="text-xs text-center text-gray-500 mb-6">Kami telah mengirimkan 6 digit kode unik ke email <strong>{{ session('reset_email') }}</strong></p>
            
            <form method="POST" action="{{ url('/verify-kode') }}">
                @csrf
                <div class="mb-6">
                    <label for="token" class="block text-xs font-bold text-gray-700 uppercase mb-1 text-center">Kode 6 Digit</label>
                    <input id="token" type="text" name="token" required autofocus maxlength="6"
                        class="w-full px-3 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 text-center text-2xl tracking-[0.5em] font-bold"
                        placeholder="------">
                </div>
                <button type="submit" class="w-full bg-orange-500 text-white font-bold py-2 px-4 rounded-md hover:bg-orange-600 transition duration-300">
                    Verifikasi Kode
                </button>
            </form>

        @else

            <h2 class="text-lg font-bold text-center mb-2 text-gray-700">Lupa Password?</h2>
            <p class="text-xs text-center text-gray-500 mb-6">Masukkan email resmi kampus Anda untuk menerima kode pemulihan akun.</p>

            <form method="POST" action="{{ url('/send-reset-code') }}">
                @csrf
                <div class="mb-6">
                    <label for="email" class="block text-xs font-bold text-gray-700 uppercase mb-1">Email Resmi Kampus</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-orange-500 focus:border-orange-500"
                        placeholder="NIM@uim-yogya.ac.id">
                </div>
                <button type="submit" class="w-full bg-orange-500 text-white font-bold py-2 px-4 rounded-md hover:bg-orange-600 transition duration-300">
                    Kirim Kode OTP
                </button>
            </form>

        @endif

        <div class="mt-4 text-center">
            <a href="{{ route('login') }}" class="text-sm text-gray-500 hover:text-orange-500 font-semibold transition duration-300">
                &larr; Kembali ke halaman Login
            </a>
        </div>

    </div>

</body>
</html>