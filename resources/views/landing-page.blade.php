<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FYlibrary</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white text-gray-700">

    <!-- ================= NAVBAR ================= -->
    <header class="absolute w-full z-50">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">

            <!-- LOGO -->
            <h1 class="text-2xl font-extrabold text-pink-600 tracking-wide">
                ✦ FYlibrary
            </h1>

            <!-- MENU -->
            <nav class="flex items-center gap-6 text-sm font-medium">

                <a href="#" class="text-gray-700 hover:text-pink-600 transition">
                    Beranda
                </a>

                <a href="{{ route('login') }}"
                   class="text-gray-700 hover:text-pink-600 transition">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="bg-pink-600 text-white px-5 py-2 rounded-full shadow hover:bg-pink-700 transition">
                    Daftar
                </a>

            </nav>
        </div>
    </header>


    <!-- ================= HERO ================= -->
    <section class="bg-gradient-to-br from-pink-100 via-pink-200 to-pink-300 pt-44 pb-32">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">

            <!-- TEXT -->
            <div>
                <h2 class="text-5xl font-extrabold leading-tight text-gray-800 mb-6">
                    Perpustakaan Digital <br>
                    <span class="text-pink-600">FYlibrary</span>
                </h2>

                <p class="text-lg text-gray-600 mb-8 max-w-lg">
                    Temukan berbagai buku menarik dan nikmati pengalaman membaca
                    yang mudah, cepat, dan nyaman melalui sistem perpustakaan digital.
                </p>

                <a href="{{ route('register') }}"
                   class="inline-block bg-pink-600 text-white font-semibold px-8 py-4 rounded-xl shadow-lg hover:bg-pink-700 transition">
                    Mulai Sekarang
                </a>
            </div>

            <!-- IMAGE -->
            <div class="flex justify-center">
                <img src="https://cdn-icons-png.flaticon.com/512/2232/2232688.png"
                     class="w-[380px] md:w-[420px] drop-shadow-2xl">
            </div>

        </div>
    </section>


    <!-- ================= KEUNGGULAN ================= -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6 text-center">

            <h3 class="text-3xl font-bold text-pink-600 mb-16">
                Kenapa Menggunakan FYlibrary?
            </h3>

            <div class="grid md:grid-cols-3 gap-10">

                <!-- CARD 1 -->
                <div class="bg-pink-50 p-8 rounded-2xl hover:shadow-xl hover:-translate-y-1 transition duration-300">
                    <img src="https://cdn-icons-png.flaticon.com/512/1048/1048953.png"
                         class="h-16 mx-auto mb-5">

                    <h4 class="font-bold text-lg mb-2 text-pink-600">
                        Banyak Koleksi Buku
                    </h4>

                    <p class="text-sm text-gray-600">
                        Berbagai koleksi buku yang dapat kamu pinjam dengan mudah.
                    </p>
                </div>

                <!-- CARD 2 -->
                <div class="bg-pink-50 p-8 rounded-2xl hover:shadow-xl hover:-translate-y-1 transition duration-300">
                    <img src="https://cdn-icons-png.flaticon.com/512/1828/1828884.png"
                         class="h-16 mx-auto mb-5">

                    <h4 class="font-bold text-lg mb-2 text-pink-600">
                        Peminjaman Mudah
                    </h4>

                    <p class="text-sm text-gray-600">
                        Proses peminjaman buku cepat dan praktis hanya dalam beberapa klik.
                    </p>
                </div>

                <!-- CARD 3 -->
                <div class="bg-pink-50 p-8 rounded-2xl hover:shadow-xl hover:-translate-y-1 transition duration-300">
                    <img src="https://cdn-icons-png.flaticon.com/512/1250/1250925.png"
                         class="h-16 mx-auto mb-5">

                    <h4 class="font-bold text-lg mb-2 text-pink-600">
                        Review Buku
                    </h4>

                    <p class="text-sm text-gray-600">
                        Bagikan pengalaman membaca kamu melalui ulasan buku.
                    </p>
                </div>

            </div>
        </div>
    </section>


    <!-- ================= CTA ================= -->
    <section class="py-28 bg-pink-50 text-center">
        <div class="max-w-3xl mx-auto px-6">

            <h3 class="text-4xl font-bold text-gray-800 mb-6">
                Mulai Membaca Sekarang
            </h3>

            <p class="text-gray-600 mb-10">
                Daftar sekarang dan nikmati kemudahan mengakses berbagai buku di FYlibrary.
            </p>

            <a href="{{ route('register') }}"
               class="bg-pink-600 text-white px-10 py-4 rounded-xl text-lg shadow hover:bg-pink-700 transition">
                Mulai Sekarang
            </a>

        </div>
    </section>


    <!-- ================= FOOTER ================= -->
    <footer class="bg-pink-600 text-white py-8 text-center">
        <p class="text-sm">
            © 2026 FYlibrary • Semua Hak Dilindungi
        </p>
    </footer>

</body>
</html>