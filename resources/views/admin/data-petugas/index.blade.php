<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-extrabold text-pink-700">
            Data Petugas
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

            <div class="bg-white shadow-2xl rounded-2xl p-6">

                {{-- Header --}}
                <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">

                    {{-- Form search --}}
                    <form method="GET" class="flex gap-2">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari nama / username / email..."
                            class="border border-pink-500 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none"
                        >
                        <button
                            class="bg-pink-700 hover:bg-pink-800 text-white px-4 py-2 rounded-lg shadow transition">
                            Cari
                        </button>
                    </form>

                    {{-- Action Buttons --}}
                    <div class="flex gap-2">
                        <a
                            href="{{ route('admin.admin.data-petugas.create') }}"
                            class="bg-pink-700 hover:bg-pink-800 text-white px-5 py-2 rounded-lg shadow transition">
                            + Tambah Petugas
                        </a>

                    </div>

                </div>

                {{-- Table --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left table-fixed">
                        <thead class="bg-pink-700 text-white">
                            <tr>
                                <th class="px-4 py-3 w-16">No</th>
                                <th class="px-4 py-3 w-1/4">Nama</th>
                                <th class="px-4 py-3 w-1/4">Username</th>
                                <th class="px-4 py-3 w-1/4">Email</th>
                                <th class="px-4 py-3 w-1/4 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse($petugas as $index => $item)
                                <tr class="hover:bg-pink-50 transition">

                                    <td class="px-4 py-3">
                                        {{ $petugas->firstItem() + $index }}
                                    </td>

                                    <td class="px-4 py-3 font-semibold text-pink-800">
                                        {{ $item->nama }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $item->username }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $item->email }}
                                    </td>

                                    <td class="px-4 py-3 text-center space-x-2">

                                        {{-- Edit --}}
                                        <a
                                            href="{{ route('admin.admin.data-petugas.edit', $item->id) }}"
                                            class="bg-pink-500 hover:bg-pink-600 text-white px-3 py-1 rounded-lg transition">
                                            Edit
                                        </a>

                                        {{-- Delete --}}
                                        <form
                                            action="{{ route('admin.admin.data-petugas.destroy', $item->id) }}"
                                            method="POST"
                                            class="inline"
                                            onsubmit="return confirm('Yakin hapus petugas ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg transition">
                                                Hapus
                                            </button>
                                        </form>

                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-6 text-gray-500">
                                        Data petugas kosong
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-6">
                    {{ $petugas->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>