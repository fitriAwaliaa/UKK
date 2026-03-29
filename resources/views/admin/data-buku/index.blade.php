<x-app-layout>
    <x-slot name="header">
       <h2 class="text-xl font-extrabold text-pink-700">
        Data Buku
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Notifikasi --}}
            @if(session('success'))
                <div class="mb-4 bg-rose-300 text-white px-4 py-3 rounded-xl shadow">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-200 text-red-700 px-4 py-3 rounded-xl shadow">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Kontainer Utama --}}
            <div class="bg-white shadow-xl rounded-2xl p-6">

                {{-- Bagian Atas --}}
                <div class="flex flex-col gap-4 md:flex-row md:justify-between md:items-end mb-6">

                    {{-- Search Form --}}
                    <form method="GET" class="flex gap-2">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari buku..."
                            class="border border-rose-400 rounded-lg px-4 py-2 focus:ring-2 focus:ring-rose-500 focus:outline-none w-64"
                        >

                        <button
                            class="bg-rose-600 text-white px-4 py-2 rounded-lg hover:bg-rose-700 transition">
                            Cari
                        </button>
                    </form>

        {{-- Button Aksi --}}
                <div class="flex gap-3">
                <a href="{{ route('admin.admin.data-buku.cetak') }}"
                    class="bg-rose-800 text-white px-5 py-2 rounded-lg shadow hover:bg-rose-800 transition">
                    Cetak PDF
                </a>

                <a href="{{ route('admin.admin.data-buku.create') }}"
                    class="bg-rose-700 text-white px-5 py-2 rounded-lg shadow hover:bg-rose-800 transition">
                    + Tambah Buku
                </a>
                </div>
                </div>

                {{-- Tabel --}}
                <div class="overflow-x-auto">
                    <table class="w-full table-fixed text-sm text-left">
                        <thead class="bg-rose-700 text-white">
                            <tr>
                                <th class="px-4 py-3 w-16">No</th>
                                <th class="px-4 py-3 w-1/4">Judul</th>
                                <th class="px-4 py-3 w-40">Kategori</th>
                                <th class="px-4 py-3 w-28 text-center">Jumlah</th>
                                <th class="px-4 py-3 w-32 text-center">Dipinjam</th>
                                <th class="px-4 py-3 w-32 text-center">Status</th>
                                <th class="px-4 py-3 w-40">Ditambahkan Oleh</th>
                                <th class="px-4 py-3 w-40 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse($buku as $index => $item)
                            <tr class="hover:bg-pink-50 transition">

                                <td class="px-4 py-3">
                                    {{ $buku->firstItem() + $index }}
                                </td>

                                <td class="px-4 py-3 font-semibold text-grey-800">
                                    {{ $item->judul_buku }}
                                </td>

                                <td class="px-4 py-3">
                                    {{ $item->kategori->nama_kategori }}
                                </td>

                                <td class="px-4 py-3 text-center">
                                    {{ $item->jumlah_buku }}
                                </td>

                                <td class="px-4 py-3 text-center">
                                    @if($item->sedang_dipinjam > 0)
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-pink-200 text-pink-700">
                                            {{ $item->sedang_dipinjam }} Aktif
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-200 text-gray-600">
                                            0
                                        </span>
                                    @endif
                                </td>

                                <td class="px-4 py-3 text-center">
                                    <span
                                        class="px-3 py-1 rounded-full text-xs font-semibold
                                        {{ $item->status === 'tersedia'
                                            ? 'bg-green-100 text-green-600'
                                            : 'bg-red-200 text-red-700' }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 text-grey-700 font-semibold">
                                    {{ $item->creator->nama ?? $item->creator->username ?? '-' }}
                                </td>

                                <td class="px-4 py-3 text-center space-x-2">

                                    {{-- Edit --}}
                                    <a
                                        href="{{ route('admin.admin.data-buku.edit', $item->id) }}"
                                        class="bg-pink-400 hover:bg-pink-500 text-white px-3 py-1 rounded-lg transition">
                                        Edit
                                    </a>

                                    {{-- Hapus --}}
                                    @if($item->sedang_dipinjam > 0)
                                        <button disabled
                                            class="bg-gray-400 cursor-not-allowed text-white px-3 py-1 rounded-lg">
                                            Hapus
                                        </button>
                                    @else
                                        <form
                                            action="{{ route('admin.admin.data-buku.destroy', $item->id) }}"
                                            method="POST"
                                            class="inline"
                                            onsubmit="return confirm('Hapus buku ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif

                                </td>

                            </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-6 text-gray-500">
                                        Tidak ada data buku.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-6">
                    {{ $buku->links() }}
                </div>

                <p class="mt-4 text-sm text-gray-500">
                    * Buku yang sedang dipinjam tidak dapat dihapus.
                </p>

            </div>
        </div>
    </div>
</x-app-layout>