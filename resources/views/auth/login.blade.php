<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FYlibrary</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-pink-50 min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-lg rounded-2xl p-8 w-full max-w-md border border-pink-200">

        <h2 class="text-3xl font-bold text-center text-pink-700 mb-6">
            Selamat Datang Kembali
        </h2>

        <form action="{{ route('login') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Email -->
            <div>
                <label class="block text-sm font-medium text-pink-700 mb-1">Email</label>
                <input type="email" name="email"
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

            <!-- Tombol Login -->
            <button type="submit"
                    class="w-full bg-pink-600 text-white py-3 rounded-xl font-semibold hover:bg-pink-700 transition shadow-md">
                Masuk
            </button>
        </form>

        <p class="text-sm text-center text-gray-600 mt-6">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-pink-600 font-medium hover:underline">Daftar sekarang</a>
        </p>

    </div>

</body>
</html>