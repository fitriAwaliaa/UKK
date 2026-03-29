<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - FYlibrary</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-pink-50 min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-lg rounded-2xl p-8 w-full max-w-md border border-pink-200">

        <h2 class="text-3xl font-bold text-center text-pink-700 mb-6">
            Buat Akun Baru
        </h2>

        <form action="{{ route('register') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Menampilkan Error Validasi Umum -->
            @if ($errors->any())
                <div class="mb-4 bg-red-50 text-red-600 p-3 rounded-lg text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Nama -->
            <div>
                <label class="block text-sm font-medium text-pink-700 mb-1">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama') }}"
                       class="w-full px-4 py-2 border border-pink-300 rounded-xl focus:ring-2 focus:ring-pink-400 focus:outline-none"
                       required>
            </div>

            <!-- Username -->
            <div>
                <label class="block text-sm font-medium text-pink-700 mb-1">Username</label>
                <input type="text" name="username" value="{{ old('username') }}"
                       class="w-full px-4 py-2 border border-pink-300 rounded-xl focus:ring-2 focus:ring-pink-400 focus:outline-none"
                       required>
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-pink-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="w-full px-4 py-2 border border-pink-300 rounded-xl focus:ring-2 focus:ring-pink-400 focus:outline-none"
                       required>
            </div>

            <!-- Password -->
            <div>
                <label class="block text-sm font-medium text-pink-700 mb-1">Password</label>
                <input type="password" name="password"
                       class="w-full px-4 py-2 border border-pink-300 rounded-xl focus:ring-2 focus:ring-pink-400 focus:outline-none"
                       required>
            </div>

            <!-- Konfirmasi Password -->
            <div>
                <label class="block text-sm font-medium text-pink-700 mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                       class="w-full px-4 py-2 border border-pink-300 rounded-xl focus:ring-2 focus:ring-pink-400 focus:outline-none"
                       required>
            </div>

            <!-- Tombol -->
            <button type="submit"
                    class="w-full bg-pink-600 text-white py-3 rounded-xl font-semibold hover:bg-pink-700 transition shadow-md">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-sm text-center text-gray-600 mt-6">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-pink-600 font-medium hover:underline">Login di sini</a>
        </p>

    </div>

</body>
</html>