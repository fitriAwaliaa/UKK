<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-pink-700 tracking-wide">
            Dashboard Peminjam
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

        <!-- Welcome -->
        <div class="bg-gradient-to-r from-pink-500 to-pink-400 text-white p-6 rounded-2xl shadow">
            <h3 class="text-lg font-bold">
                Hai, {{ Auth::user()->nama }} ✨
            </h3>
            <p class="text-sm opacity-90 mt-1">
                Selamat datang kembali di FYlibrary!
            </p>
        </div>

        <!-- FAVORIT -->
        <div>
            <h3 class="text-lg font-semibold text-pink-700 mb-3">
                📚 Buku Favorit Kamu
            </h3>

            @if($bukuFavorit->count())
                <div class="flex gap-4 overflow-x-auto pb-2">
                    @foreach($bukuFavorit as $buku)
                        <a href="{{ route('peminjam.buku.detail', $buku->id) }}"
                           class="min-w-[160px] bg-white rounded-xl border hover:shadow-lg transition">

                            <img src="{{ $buku->cover ? asset('storage/cover-buku/'.$buku->cover) : asset('images/default-book.png') }}"
                                class="h-48 w-full object-cover rounded-t-xl">

                            <div class="p-3">
                                <p class="text-sm font-semibold text-pink-700 line-clamp-2">
                                    {{ $buku->judul_buku }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500">Belum ada buku favorit.</p>
            @endif
        </div>

        <!-- STATISTIK -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="bg-white p-6 rounded-xl shadow border-l-4 border-pink-500">
                <p class="text-sm text-gray-500">Sedang Dipinjam</p>
                <p class="text-3xl font-bold text-pink-600 mt-2">{{ $bukuAktif }}</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow border-l-4 border-yellow-400">
                <p class="text-sm text-gray-500">Hampir Jatuh Tempo</p>
                <p class="text-3xl font-bold text-yellow-500 mt-2">{{ $hampirJatuhTempo }}</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow border-l-4 border-pink-300">
                <p class="text-sm text-gray-500">Total Riwayat</p>
                <p class="text-3xl font-bold text-pink-600 mt-2">{{ $totalRiwayat }}</p>
            </div>

        </div>

        <!-- ALERT -->
        <div class="space-y-4">

            @if($peringatanJatuhTempo->count())
                <div class="bg-yellow-50 border border-yellow-300 p-4 rounded-xl">
                    <p class="text-sm text-yellow-700 font-semibold mb-2">
                        ⚠️ Peringatan Jatuh Tempo
                    </p>
                    <ul class="text-sm text-yellow-700 space-y-1">
                        @foreach($peringatanJatuhTempo as $item)
                            <li>
                                {{ $item->buku->judul_buku }} - 
                                {{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d M Y') }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if($terlambat > 0)
                <div class="bg-red-50 border border-red-300 p-4 rounded-xl flex justify-between items-center">
                    <p class="text-sm text-red-700 font-semibold">
                        ⚠️ Kamu memiliki {{ $terlambat }} buku terlambat.
                    </p>
                </div>
            @endif

        </div>

        <!-- BUKU AKTIF -->
        <div class="bg-white p-6 rounded-xl shadow">
            <h3 class="text-lg font-semibold text-pink-700 mb-4">
                Buku Yang Sedang Dipinjam
            </h3>

            <div class="space-y-4">
                @forelse($bukuDipinjam as $pinjam)
                    <div class="border rounded-xl p-4 flex justify-between items-center hover:shadow transition">

                        <div>
                            <p class="font-semibold text-pink-700">
                                {{ $pinjam->buku->judul_buku }}
                            </p>
                            <p class="text-xs text-gray-500">
                                Jatuh tempo {{ \Carbon\Carbon::parse($pinjam->tanggal_jatuh_tempo)->format('d M Y') }}
                            </p>
                        </div>

                        @php
                            $hariIni = now()->startOfDay();
                            $jatuhTempo = \Carbon\Carbon::parse($pinjam->tanggal_jatuh_tempo)->startOfDay();
                            $sisaHari = $hariIni->diffInDays($jatuhTempo, false);
                        @endphp

                        @if($sisaHari < 0)
                            <span class="px-3 py-1 rounded-full bg-red-100 text-red-600 text-xs">
                                Terlambat {{ abs($sisaHari) }} Hari
                            </span>
                        @elseif($sisaHari <= 1)
                            <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-xs">
                                {{ $sisaHari }} Hari Lagi
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full bg-pink-100 text-pink-700 text-xs">
                                Aman
                            </span>
                        @endif

                    </div>
                @empty
                    <p class="text-sm text-gray-500">Tidak ada buku aktif.</p>
                @endforelse
            </div>
        </div>

        <!-- QUICK ACTION -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <a href="{{ route('peminjam.buku.index') }}"
                class="bg-pink-600 text-white p-5 rounded-xl text-center font-semibold hover:bg-pink-700 transition shadow">
                🔍 Cari Buku
            </a>

            <a href="{{ route('peminjam.riwayat-peminjaman.index') }}"
                class="bg-white border-2 border-pink-500 text-pink-600 p-5 rounded-xl text-center font-semibold hover:bg-pink-50 transition shadow">
                📄 Lihat Riwayat
            </a>

        </div>

    </div>

</x-app-layout>