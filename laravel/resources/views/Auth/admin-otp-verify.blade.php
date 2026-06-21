<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP Admin - FoodCourt UIMY</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">
        
        <div class="text-center mb-6">
            <img src="{{ asset('assets/img/menu/logo.png') }}" alt="Logo FoodCourt" class="h-40 w-auto mx-auto object-contain mb-2">
            <h1 class="text-2xl font-bold text-orange-500">FoodCourt</h1>
            <p class="text-sm text-gray-500">Universitas Islam Mulia Yogyakarta</p>
        </div>

        @if (session('status'))
            <div class="bg-emerald-50 text-emerald-600 p-3 rounded-xl text-sm mb-6 border border-emerald-100 font-medium text-center">
                {{ session('status') }}
            </div>
        @endif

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
            <p class="font-bold">Verifikasi Dua Langkah</p>
            <p>Silakan masukkan 6 digit kode OTP yang telah dikirimkan ke email Admin Anda.</p>
        </div>

        <form action="{{ route('admin.otp.verify') }}" method="POST">
            @csrf
            
            <div class="mb-6">
                <label for="token" class="block text-xs font-bold text-gray-700 uppercase mb-1">Kode OTP (6 Digit)</label>
                <input id="token" type="number" name="token" required autofocus maxlength="6"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-orange-500 focus:border-orange-500 text-center text-xl tracking-[0.5em] font-bold"
                    placeholder="------">
            </div>

            <button type="submit" 
                class="w-full bg-orange-500 text-white font-bold py-2 px-4 rounded-md hover:bg-orange-600 transition duration-300">
                Validasi & Masuk Dashboard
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