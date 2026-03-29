<x-app-layout>
    <x-slot name="header">
        Validasi Peminjaman (Admin)
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- ALERT --}}
            @if(session('success'))
                <div class="mb-4 bg-pink-400 text-white px-4 py-3 rounded-xl shadow">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-100 text-red-600 px-4 py-3 rounded-xl shadow">
                    {{ session('error') }}
                </div>
            @endif

            {{-- GRID PEMINJAMAN --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                @forelse($peminjaman as $item)
                    <div class="bg-white shadow-xl rounded-2xl overflow-hidden hover:shadow-2xl transition">

                        {{-- COVER BUKU --}}
                        @if($item->buku->cover && file_exists(storage_path('app/public/cover-buku/'.$item->buku->cover)))
                            <img src="{{ asset('storage/cover-buku/'.$item->buku->cover) }}"
                                 class="h-48 w-full object-cover"
                                 alt="{{ $item->buku->judul_buku }}">
                        @else
                            <div class="h-48 w-full bg-gray-200 flex items-center justify-center text-gray-400">
                                No Image
                            </div>
                        @endif

                        <div class="p-5 space-y-2">
                            <h3 class="font-bold text-pink-600 text-lg">
                                {{ $item->buku->judul_buku }}
                            </h3>

                            <p class="text-sm text-gray-500">
                                {{ $item->buku->kategori->nama_kategori ?? 'Kategori tidak tersedia' }}
                            </p>

                            <div class="text-sm text-gray-600">
                                <p><strong>Peminjam:</strong> {{ $item->peminjam->nama }}</p>
                                <p><strong>Jumlah:</strong> {{ $item->jumlah_dipinjam }}</p>
                                <p><strong>Tgl Pinjam:</strong>
                                    {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}</p>
                                <p><strong>Jatuh Tempo:</strong>
                                    {{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d M Y') }}</p>
                                <p><strong>Stok Tersedia:</strong> {{ $item->buku->jumlah_buku }}</p>
                            </div>

                            @if($item->buku->jumlah_buku < $item->jumlah_dipinjam)
                                <div class="bg-red-100 text-red-600 text-xs px-3 py-2 rounded-lg">
                                    Stok tidak mencukupi
                                </div>
                            @endif

                            <a href="{{ route('admin.validasi-peminjaman.detail', $item->id) }}"
                               class="block text-center mt-3 bg-pink-600 hover:bg-pink-400 text-white py-2 rounded-lg transition">
                                Detail
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 col-span-3 text-center">Tidak ada data menunggu validasi.</p>
                @endforelse

            </div>

            {{-- PAGINATION --}}
            <div class="mt-6">
                {{ $peminjaman->links() }}
            </div>

        </div>
    </div>
</x-app-layout>