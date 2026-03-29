<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>{{ $buku->judul_buku }}</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-pink-50">

    {{-- HEADER --}}
    <div class="bg-white shadow-sm sticky top-0 z-50 border-b border-pink-200">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <h1 class="font-bold text-pink-600 text-lg">Detail Buku</h1>
        </div>
    </div>


    {{-- CONTENT --}}
    <div class="max-w-6xl mx-auto px-6 py-10">

        {{-- BACK BUTTON --}}
        <a href="{{ route('peminjam.buku.index') }}"
            class="flex items-center gap-2 text-pink-600 hover:text-pink-700 transition mb-6">

            <svg xmlns="http://www.w3.org/2000/svg"
                class="w-6 h-6" fill="none"
                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>

            <span class="text-lg font-medium">Kembali</span>
        </a>


        {{-- CARD --}}
        <div class="bg-white rounded-2xl shadow-lg border border-pink-200 p-8">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">

                {{-- COVER --}}
                <div>
                    <img src="{{ $buku->cover ? asset('storage/cover-buku/' . $buku->cover) : asset('images/default-book.png') }}"
                        class="w-full h-[450px] object-cover rounded-xl shadow-md border border-pink-100">
                </div>

                {{-- INFORMASI --}}
                <div class="flex flex-col justify-between">

                    {{-- Badge --}}
                    <span class="px-3 py-1 text-xs rounded-full bg-pink-100 text-pink-600 font-semibold w-fit">
                        {{ $buku->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                    </span>

                    {{-- Judul --}}
                    <h1 class="text-3xl font-bold text-pink-600 mt-3">
                        {{ $buku->judul_buku }}
                    </h1>

                    {{-- Pengarang --}}
                    <p class="text-gray-600 mt-1">
                        Oleh <span class="font-semibold text-pink-600">{{ $buku->pengarang }}</span>
                    </p>


                    {{-- INFO + DESKRIPSI DIGABUNG --}}
                    <div class="mt-6 space-y-2 bg-pink-50/50 p-4 rounded-xl border border-pink-100 text-gray-700 text-sm">

                        <p><span class="font-semibold text-pink-600">Penerbit:</span> {{ $buku->penerbit }}</p>
                        <p><span class="font-semibold text-pink-600">Tahun:</span> {{ $buku->tahun_terbit }}</p>
                        <p><span class="font-semibold text-pink-600">Stok:</span> {{ $stokTersedia }}</p>
                        <p><span class="font-semibold text-pink-600">Favorit:</span> {{ $totalFavorit }}</p>

                        <hr class="my-3 border-pink-200">

                        <p class="font-semibold text-pink-600">Deskripsi Buku:</p>
                        <p class="leading-relaxed text-gray-700">
                            {{ $buku->deskripsi ?? 'Tidak ada deskripsi tersedia.' }}
                        </p>

                    </div>


                    {{-- ACTION BUTTONS --}}
                    <div class="mt-6 space-y-3">

                        {{-- FAVORIT --}}
                        <form action="{{ route('peminjam.buku.favorit', $buku->id) }}" method="POST">
                            @csrf
                            <button class="w-full py-3 rounded-xl font-semibold shadow-sm
                                {{ $isFavorit
                                    ? 'bg-red-100 text-red-600 hover:bg-red-200'
                                    : 'bg-pink-100 text-pink-600 hover:bg-pink-200' }}">
                                {{ $isFavorit ? '❤️ Hapus dari Favorit' : '🤍 Tambahkan ke Favorit' }}
                            </button>
                        </form>

                        {{-- PINJAM --}}
                        @if(!$profilLengkap)

                        <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 p-4 rounded-xl text-sm">
                            <p class="font-semibold">Profil belum lengkap</p>
                            <p class="mt-1">Lengkapi profil sebelum meminjam buku.</p>
                        </div>

                        <button disabled
                            class="w-full py-3 rounded-xl bg-gray-200 text-gray-400">
                            Ajukan Peminjaman
                        </button>

                        @elseif(!$isDipinjam && $buku->status == 'tersedia')

                        <a href="{{ route('peminjam.form-peminjaman', $buku->id) }}"
                            class="block text-center bg-pink-500 text-white py-3 rounded-xl font-semibold hover:bg-pink-600 transition shadow-md">
                            Ajukan Peminjaman
                        </a>

                        @elseif($isDipinjam)

                        <div class="text-center py-3 rounded-xl bg-yellow-100 text-yellow-700 font-medium">
                            Buku sedang kamu pinjam
                        </div>

                        @else

                        <div class="text-center py-3 rounded-xl bg-gray-200 text-gray-600 font-medium">
                            Buku tidak tersedia
                        </div>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- FOOTER --}}
    <div class="text-center text-sm text-pink-600 py-6">
        © 2026 FYlibrary. Semua hak dilindungi.
    </div>

</body>

</html>