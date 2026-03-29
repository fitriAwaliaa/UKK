<x-app-layout>
    <div class="max-w-6xl mx-auto px-6 py-10">
        {{-- Judul --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-pink-600">
                Pengembalian Buku
            </h1>
            <p class="text-gray-500 text-sm mt-1">
                Daftar buku yang sedang kamu pinjam dan bisa dikembalikan ✨
            </p>
        </div>

        {{-- Menampilkan Pesan Sukses / Error --}}
        @if (session('success'))
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: '{{ session('success') }}',
                        confirmButtonColor: '#ec4899'
                    });
                });
            </script>
        @endif

        @if (session('error'))
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: '{{ session('error') }}',
                        confirmButtonColor: '#ec4899'
                    });
                });
            </script>
        @endif

        {{-- LIST BUKU DIPINJAM --}}
        <div class="grid md:grid-cols-2 gap-6">
            @forelse($peminjaman as $item)
                <div class="bg-white rounded-2xl p-6 shadow border border-pink-100 hover:shadow-lg hover:-translate-y-1 transition">
                    <div class="flex gap-4">
                        {{-- Cover --}}
                        <img src="{{ $item->buku->cover ? asset('storage/cover-buku/'.$item->buku->cover) : asset('images/default-book.png') }}"
                             class="w-20 h-28 object-cover rounded-xl shadow">

                        {{-- Info --}}
                        <div class="flex-1">
                            <h3 class="font-semibold text-pink-600 text-lg">
                                {{ $item->buku->judul_buku }}
                            </h3>
                            <p class="text-sm text-gray-500 mt-1">
                                Pinjam: {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}
                            </p>
                            <p class="text-sm text-gray-500">
                                Jatuh Tempo: <span class="{{ $item->status === 'terlambat' ? 'text-red-500 font-bold' : '' }}">{{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d M Y') }}</span>
                            </p>

                            <div class="mt-3">
                                @if($item->status === 'terlambat')
                                    <span class="px-3 py-1 text-xs bg-red-100 text-red-600 rounded-full">
                                        Terlambat
                                    </span>
                                @elseif($item->status === 'menunggu_konfirmasi_kembali')
                                    <span class="px-3 py-1 text-xs bg-yellow-100 text-yellow-700 rounded-full font-semibold">
                                        Menunggu Konfirmasi Pengembalian
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-xs bg-pink-200 text-pink-700 rounded-full">
                                        Sedang Dipinjam
                                    </span>
                                @endif
                            </div>

                            {{-- Tombol Kembalikan --}}
                            <div class="mt-4">
                                @if($item->status === 'menunggu_konfirmasi_kembali')
                                    <button type="button" disabled class="w-full bg-yellow-500 text-white px-4 py-2 rounded-xl text-sm font-semibold opacity-80 cursor-not-allowed transition shadow">
                                        Menunggu Proses...
                                    </button>
                                @else
                                    <form action="{{ route('peminjam.pengembalian.store', $item->id) }}" method="POST" id="form-kembali-{{ $item->id }}">
                                        @csrf
                                        @method('PUT')
                                        <button type="button" onclick="confirmReturn({{ $item->id }})" class="w-full bg-pink-600 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-pink-700 transition shadow">
                                            Kembalikan Buku
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-2 text-center bg-white rounded-2xl p-10 shadow border border-pink-100">
                    <p class="text-gray-500 text-lg">Hore! Tidak ada buku yang sedang dipinjam saat ini 🎉</p>
                </div>
            @endforelse
        </div>

        {{-- PAGINATION --}}
        <div class="mt-10">
            {{ $peminjaman->links() }}
        </div>
    </div>

    {{-- SweetAlert Konfirmasi Script --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmReturn(id) {
            Swal.fire({
                title: 'Kembalikan Buku?',
                text: "Kamu yakin ingin mengembalikan buku ini sekarang?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ec4899',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Kembalikan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-kembali-' + id).submit();
                }
            })
        }
    </script>
</x-app-layout>
