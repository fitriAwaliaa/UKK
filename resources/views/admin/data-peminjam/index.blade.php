<x-app-layout>
    <x-slot name="header">
        Manajemen Data Peminjam
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Success Alert --}}
            @if(session('success'))
                <div class="mb-4 bg-pink-400 text-white px-4 py-3 rounded-lg shadow-md">
                    {{ session('success') }}
                </div>
            @endif

             {{-- Header --}}
                <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">

                    {{-- Form search --}}
                    <form method="GET" class="flex gap-2">
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari nama..."
                            class="border border-pink-500 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400 focus:outline-none"
                        >
                        <button
                            class="bg-pink-700 hover:bg-pink-800 text-white px-4 py-2 rounded-lg shadow transition">
                            Cari
                        </button>
                    </form>
                </div>

                {{-- Table --}}
            <div class="overflow-x-auto bg-white rounded-lg shadow">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left">
                         <thead class="bg-pink-700 text-white">
                            <tr>
                                <th class="px-4 py-3">No</th>
                                <th class="px-4 py-3">Nama</th>
                                <th class="px-4 py-3">Email</th>
                                <th class="px-4 py-3">Telepon</th>
                                <th class="px-4 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($dataPeminjam as $index => $peminjam)
                                <tr class="hover:bg-[#EBF4F6] transition">
                                    <td class="px-4 py-3">
                                        {{ $dataPeminjam->firstItem() + $index }}
                                    </td>
                                    <td class="px-4 py-3 font-medium">
                                        {{ $peminjam->nama }}
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $peminjam->email }}
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ $peminjam->profil->nomor_telepon ?? '-' }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <form method="POST"
                                              action="{{ route('admin.admin.data-peminjam.destroy', $peminjam->id) }}"
                                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="bg-red-500 text-white px-3 py-1 rounded-lg hover:bg-red-600 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-6 text-gray-500">
                                        Tidak ada data peminjam.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

                {{-- Pagination --}}
                <div class="mt-6">
                    {{ $dataPeminjam->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
