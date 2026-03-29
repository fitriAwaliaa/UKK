<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-pink-600">Data Peminjaman (Admin)</h1>
    </x-slot>

    <div class="py-10 bg-pink-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- NOTIF -->
            @if(session('success'))
            <div class="bg-pink-400 text-white px-4 py-3 rounded-2xl shadow">
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="bg-red-100 text-red-600 px-4 py-3 rounded-2xl shadow">
                {{ session('error') }}
            </div>
            @endif

            <!-- STATISTIK -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white shadow-md rounded-2xl p-5 border-l-4 border-pink-400">
                    <p class="text-sm text-gray-500">Sedang Dipinjam</p>
                    <h3 class="text-2xl font-bold text-pink-600">{{ $totalDipinjam }}</h3>
                </div>
                <div class="bg-white shadow-md rounded-2xl p-5 border-l-4 border-yellow-500">
                    <p class="text-sm text-gray-500">Menunggu Konfirmasi Kembali</p>
                    <h3 class="text-2xl font-bold text-yellow-500">{{ $totalMenungguKembali }}</h3>
                </div>
                <div class="bg-white shadow-md rounded-2xl p-5 border-l-4 border-red-500">
                    <p class="text-sm text-gray-500">Terlambat</p>
                    <h3 class="text-2xl font-bold text-red-500">{{ $totalTerlambat }}</h3>
                </div>
            </div>

            <!-- FILTER -->
            <div class="bg-white rounded-2xl shadow-md p-6">
                <form method="GET" class="flex flex-col md:flex-row gap-3 items-center">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari judul / nama peminjam..."
                        class="w-full md:w-1/2 border border-pink-300 rounded-xl px-4 py-2">

                    <select name="status"
                        class="w-full md:w-1/4 border border-pink-300 rounded-xl px-3 py-2">
                        <option value="">Semua Status</option>
                        <option value="dipinjam" {{ request('status')=='dipinjam'?'selected':'' }}>Dipinjam</option>
                        <option value="menunggu_konfirmasi_kembali" {{ request('status')=='menunggu_konfirmasi_kembali'?'selected':'' }}>Menunggu Kembali</option>
                        <option value="terlambat" {{ request('status')=='terlambat'?'selected':'' }}>Terlambat</option>
                    </select>

                    <button class="bg-pink-500 text-white px-5 py-2 rounded-xl hover:bg-pink-600">
                        Filter
                    </button>
                </form>
            </div>

            <!-- TABEL -->
            <div class="overflow-x-auto bg-white rounded-2xl shadow-md">
                <table class="w-full table-auto text-sm text-left">
                    <thead class="bg-pink-500 text-white rounded-t-2xl">
                        <tr>
                            <th class="px-4 py-3 w-12">No</th>
                            <th class="px-4 py-3">Judul Buku</th>
                            <th class="px-4 py-3">Peminjam</th>
                            <th class="px-4 py-3 text-center">Tanggal Pinjam</th>
                            <th class="px-4 py-3 text-center">Jatuh Tempo</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">
                        @forelse($peminjaman as $index => $item)
                        <tr class="hover:bg-pink-50 transition">

                            <td class="px-4 py-3">{{ $peminjaman->firstItem() + $index }}</td>
                            <td class="px-4 py-3 font-medium">{{ $item->buku->judul_buku }}</td>
                            <td class="px-4 py-3">{{ $item->peminjam->nama ?? $item->peminjam->username }}</td>

                            <td class="px-4 py-3 text-center">{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-center">{{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d M Y') }}</td>

                            <td class="px-4 py-3 text-center">
                                @if($item->status === 'terlambat')
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-600">
                                    Terlambat
                                </span>
                                @elseif($item->status === 'dipinjam')
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-pink-100 text-pink-600">
                                    Dipinjam
                                </span>
                                @elseif($item->status === 'menunggu_konfirmasi_kembali')
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-600">
                                    Menunggu Pengembalian
                                </span>
                                @endif
                            </td>

                            <td class="px-4 py-3 text-center">
                                <div class="flex flex-col md:flex-row justify-center items-center gap-2">
                                    {{-- KONFIRMASI --}}
                                    @if($item->status === 'menunggu_konfirmasi_kembali')
                                    <form action="{{ route('admin.admin.data-peminjaman.konfirmasi', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin konfirmasi pengajuan pengembalian buku ini?')">
                                        @csrf
                                        @method('PUT')
                                        <button class="px-4 py-1 text-xs rounded-lg bg-pink-500 text-white hover:bg-pink-600">
                                            Konfirmasi Kembali
                                        </button>
                                    </form>
                                    @endif

                                </div>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-6 text-gray-500">
                                Tidak ada data peminjaman aktif.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $peminjaman->links() }}
            </div>

        </div>
    </div>
</x-app-layout>