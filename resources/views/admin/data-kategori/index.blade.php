<x-app-layout>
    <x-slot name="header">
     <h2 class="text-xl font-extrabold text-pink-700">
            Data Kategori Buku
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Notifikasi --}}
            @if(session('success'))
                <div class="mb-4 bg-pink-400 text-white px-4 py-3 rounded-lg shadow-md">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Card Container --}}
            <div class="bg-white shadow-2xl rounded-2xl p-6">

                {{-- Header Atas --}}
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-pink-800">
                        Daftar Kategori Buku
                    </h3>

                    <a href="{{ route('admin.admin.data-kategori.create') }}"
                       class="bg-pink-700 hover:bg-pink-800 text-white px-5 py-2 rounded-lg shadow transition">
                        + Tambah Kategori
                    </a>
                </div>

                {{-- Table --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left table-fixed">
                        <thead class="bg-pink-700 text-white">
                            <tr>
                                <th class="px-4 py-3 w-16">No</th>
                                <th class="px-4 py-3 w-1/3">Nama Kategori</th>
                                <th class="px-4 py-3 w-1/3 text-center">Jumlah Buku</th>
                                <th class="px-4 py-3 w-1/3 text-center">Aksi</th>
                            </tr>
                        </thead

                        <tbody class="divide-y divide-gray-200">
                            @forelse($kategori as $item)
                                <tr class="hover:bg-pink-50 transition">

                                    {{-- Nomor --}}
                                    <td class="px-4 py-3">
                                        {{ $loop->iteration }}
                                    </td>

                                    {{-- Nama Kategori --}}
                                    <td class="px-4 py-3 font-semibold text-grey-800">
                                        {{ $item->nama_kategori }}
                                    </td>

                                    {{-- Jumlah Buku --}}
                                    <td class="px-4 py-3 text-center">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                                            {{ $item->buku_count > 0 ? 'bg-pink-200 text-pink-700' : 'bg-gray-200 text-gray-600' }}">
                                            {{ $item->buku_count }} Buku
                                        </span>
                                    </td>

                                    {{-- Aksi --}}
                                    <td class="px-4 py-3 text-center">

                                        {{-- Edit --}}
                                        <a href="{{ route('admin.admin.data-kategori.edit', $item->id) }}"
                                           class="bg-pink-500 hover:bg-pink-600 text-white px-3 py-1 rounded-lg transition mr-2">
                                            Edit
                                        </a>

                                        {{-- Delete --}}
                                        @if($item->buku_count > 0)
                                            <button disabled
                                                    class="bg-gray-400 text-white cursor-not-allowed px-3 py-1 rounded-lg">
                                                Hapus
                                            </button>
                                        @else
                                            <form action="{{ route('admin.admin.data-kategori.destroy', $item->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Hapus kategori ini?')"
                                                  class="inline-block">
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
                                    <td colspan="4" class="text-center py-6 text-gray-500">
                                        Belum ada kategori.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>