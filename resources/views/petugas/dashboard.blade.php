<x-app-layout>

    {{-- HEADER BARU PINK --}}
    <x-slot name="header">
        <div class="bg-pink-500 rounded-3xl p-8 shadow-md border border-pink-200">
            <h1 class="text-2xl font-bold text-white">
                Hai, {{ Auth::user()->nama }} 🌸
            </h1>
            <p class="text-sm text-pink-50 mt-1">
                Pusat Kendali Operasional Perpustakaan
            </p>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-6 py-10 space-y-10">

        {{-- STATISTIK --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-white rounded-3xl p-6 shadow-md border border-pink-200">
                <p class="text-sm text-gray-500">Peminjaman Aktif</p>
                <p class="text-3xl font-bold text-pink-600 mt-2">{{ $peminjamanAktif }}</p>
            </div>

            <div class="bg-white rounded-3xl p-6 shadow-md border border-pink-200">
                <p class="text-sm text-gray-500">Menunggu Validasi</p>
                <p class="text-3xl font-bold text-pink-500 mt-2">{{ $menungguValidasi }}</p>
            </div>

            <div class="bg-white rounded-3xl p-6 shadow-md border border-red-200">
                <p class="text-sm text-gray-500">Buku Terlambat</p>
                <p class="text-3xl font-bold text-red-500 mt-2">{{ $terlambat }}</p>
            </div>

            <div class="bg-white rounded-3xl p-6 shadow-md border border-pink-200">
                <p class="text-sm text-gray-500">Total Buku</p>
                <p class="text-3xl font-bold text-pink-600 mt-2">{{ $totalBuku }}</p>
            </div>
        </div>

        {{-- AKTIVITAS HARI INI SAJA --}}
        <div class="bg-white rounded-3xl shadow-md border border-pink-200 p-8 max-w-3xl mx-auto">
            <h3 class="text-xl font-bold text-pink-600 mb-6">
                Aktivitas Hari Ini
            </h3>

            <div class="space-y-4 text-sm">

                @if($pengembalianHariIni > 0)
                <div class="flex justify-between">
                    <span class="text-gray-600">📚 Pengembalian Diproses</span>
                    <span class="font-bold text-pink-600">{{ $pengembalianHariIni }}</span>
                </div>
                @endif

                @if($bukuHariIni > 0)
                <div class="flex justify-between">
                    <span class="text-gray-600">📝 Buku Baru Ditambahkan</span>
                    <span class="font-bold text-pink-600">{{ $bukuHariIni }}</span>
                </div>
                @endif

                @if($ulasanHariIni > 0)
                <div class="flex justify-between">
                    <span class="text-gray-600">⭐ Ulasan Masuk</span>
                    <span class="font-bold text-pink-600">{{ $ulasanHariIni }}</span>
                </div>
                @endif

                @if($pengembalianHariIni == 0 && $bukuHariIni == 0 && $ulasanHariIni == 0)
                <p class="text-gray-400 text-center mt-4">
                    Belum ada aktivitas hari ini
                </p>
                @endif

            </div>
        </div>

        {{-- QUICK ACTIONS --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <a href="{{ route('petugas.petugas.data-buku.create') }}"
               class="bg-pink-600 text-white p-5 rounded-2xl text-center font-semibold shadow-md hover:bg-pink-700 transition">
                + Tambah Buku
            </a>

            <a href="{{ route('petugas.validasi-peminjaman.index') }}"
               class="bg-white border border-pink-300 text-pink-600 p-5 rounded-2xl text-center font-semibold hover:bg-pink-50 transition">
                Validasi Peminjaman
            </a>

            <a href="{{ route('petugas.petugas.data-ulasan.index') }}"
               class="bg-white border border-red-300 text-red-500 p-5 rounded-2xl text-center font-semibold hover:bg-red-50 transition">
                Moderasi Ulasan
            </a>

        </div>

    </div>

</x-app-layout>