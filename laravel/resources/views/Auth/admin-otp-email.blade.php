<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirim OTP Admin - FoodCourt UIMY</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">
        
        <div class="text-center mb-6">
            <img src="{{ asset('assets/img/menu/logo.png') }}" alt="Logo FoodCourt" class="h-40 w-auto mx-auto object-contain mb-2">
            <h1 class="text-2xl font-bold text-orange-500">FoodCourt</h1>
            <p class="text-sm text-gray-500">Universitas Islam Mulia Yogyakarta</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 text-sm" role="alert">
                <p class="font-bold mb-1">Terjadi Kesalahan:</p>
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 mb-6 text-sm" role="alert">
            <p class="font-bold">Verifikasi Keamanan Admin</p>
            <p>Silakan masukkan email Anda. Kami akan mengirimkan <strong>Kode OTP</strong> rahasia untuk memvalidasi akses login Admin.</p>
        </div>

        <form action="{{ route('admin.otp.send') }}" method="POST">
            @csrf
            
            <div class="mb-6">
                <label for="email" class="block text-xs font-bold text-gray-700 uppercase mb-1">Email Admin</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-orange-500 focus:border-orange-500"
                    placeholder="Masukkan email resmi admin...">
            </div>

            <button type="submit" 
                class="w-full bg-orange-500 text-white font-bold py-2 px-4 rounded-md hover:bg-orange-600 transition duration-300">
                Kirim Kode OTP
            </button>
        </form>

        <form action="{{ route('logout') }}" method="POST" class="mt-3">
            @csrf
            <button type="submit" 
                class="w-full bg-white text-gray-600 font-bold py-2 px-4 border border-gray-300 rounded-md hover:bg-gray-50 transition duration-300">
                Batal & Kembali ke Login
            </button>
        </form>

    </div>

</body>
</html>