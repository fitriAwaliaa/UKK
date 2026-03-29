<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">

        <!-- Header -->
        <div class="bg-white p-6 rounded-2xl shadow-md border border-pink-200">
            <h1 class="text-3xl font-bold text-pink-600">
                Buku
            </h1>

            <p class="text-sm text-pink-500 mt-1">
                Jelajahi berbagai koleksi buku favoritmu 🎀
            </p>

            <form method="GET" class="mt-6 grid grid-cols-1 md:grid-cols-12 gap-4 items-center">

    <!-- Search -->
    <div class="md:col-span-5">
        <input type="text" name="search" value="{{ request('search') }}"
        placeholder="Cari judul atau pengarang..."
        class="w-full px-4 py-2 border border-pink-300 rounded-xl focus:ring-2 focus:ring-pink-400 focus:outline-none">
    </div>

    <!-- Status -->
    <div class="md:col-span-3">
        <select name="status"
        class="w-full px-4 py-2 border border-pink-300 rounded-xl focus:ring-2 focus:ring-pink-400">

            <option value="">Semua Ketersediaan</option>

            <option value="tersedia"
            {{ request('status')=='tersedia'?'selected':'' }}>
            📚 Tersedia
            </option>

            <option value="dipinjam"
            {{ request('status')=='dipinjam'?'selected':'' }}>
            ⏳ Sedang Dipinjam
            </option>

        </select>
    </div>

    <!-- Sort -->
    <div class="md:col-span-2">
        <select name="sort"
        class="w-full px-4 py-2 border border-pink-300 rounded-xl focus:ring-2 focus:ring-pink-400">

            <option value="">🔽 Urutkan</option>

            <option value="az"
            {{ request('sort')=='az'?'selected':'' }}>
            Judul A → Z
            </option>

            <option value="za"
            {{ request('sort')=='za'?'selected':'' }}>
            Judul Z → A
            </option>

        </select>
    </div>

    <!-- Button -->
    <div class="md:col-span-2">
        <button type="submit"
        class="w-full bg-pink-500 text-white py-2 rounded-xl hover:bg-pink-600 transition shadow font-semibold">
        Cari
        </button>
    </div>

</form>

        </div>

        @if($dataBuku->count() > 0)

        <!-- Grid Buku -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-7">

            @foreach ($dataBuku as $buku)
            <div class="bg-white rounded-2xl shadow-md hover:shadow-lg border border-pink-100 transition overflow-hidden">

                <!-- Cover -->
                <div class="relative">
                  <img src="{{ asset('storage/cover-buku/'.$buku->cover) }}?v={{ time() }}"
class="h-64 w-full object-cover">

                    <!-- Favorit -->
                    <form method="POST" action="{{ route('peminjam.buku.favorit', $buku->id) }}"
                        class="absolute top-3 right-3">
                        @csrf

                        <button type="submit"
                            class="bg-white p-2 rounded-full shadow-md hover:scale-110 transition">

                            @if(in_array($buku->id, $favoritIds))
                            <svg class="w-5 h-5 text-pink-500 fill-current" viewBox="0 0 20 20">
                                <path
                                    d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" />
                            </svg>
                            @else
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4.318 6.318a4 4 0 015.656 0L12 8.344l2.026-2.026a4 4 0 115.656 5.656L12 19.656 4.318 11.974a4 4 0 010-5.656z" />
                            </svg>
                            @endif

                        </button>
                    </form>
                </div>

                <!-- Content -->
                <div class="p-4 space-y-2">

                    <h2 class="font-bold text-gray-800 text-lg line-clamp-2">
                        {{ $buku->judul_buku }}
                    </h2>

                    <p class="text-sm text-gray-500">
                        {{ $buku->pengarang }}
                    </p>

                    @if($buku->jumlah_buku > 0)
                    <span
                        class="text-xs px-3 py-1 rounded-full bg-pink-100 text-pink-600 font-semibold">
                        Tersedia
                    </span>
                    @else
                    <span class="text-xs px-3 py-1 rounded-full bg-red-100 text-red-600 font-semibold">
                        Buku Habis
                    </span>
                    @endif

                    @if($buku->jumlah_buku > 0)
                    <a href="{{ route('peminjam.buku.detail', $buku->id) }}"
                        class="block mt-3 text-center bg-pink-500 text-white py-2 rounded-xl hover:bg-pink-600 transition text-sm font-semibold shadow">
                        Lihat Detail
                    </a>
                    @else
                    <button disabled
                        class="block mt-3 text-center bg-gray-200 text-gray-400 py-2 rounded-xl text-sm font-semibold cursor-not-allowed">
                        Buku Habis
                    </button>
                    @endif

                </div>

            </div>
            @endforeach

        </div>

        @else

        <!-- State Empty -->
        <div class="bg-white rounded-2xl shadow-md border border-pink-200 p-16 text-center">
            <h2 class="text-xl font-semibold text-pink-600">
                Tidak Ada Buku Ditemukan 🎀
            </h2>
        </div>

        @endif

        <!-- Pagination -->
        <div>
            {{ $dataBuku->links() }}
        </div>

    </div>
</x-app-layout>