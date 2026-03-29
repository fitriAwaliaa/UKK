<x-app-layout>  <div class="max-w-6xl mx-auto px-6 py-10">  {{-- Judul --}}  
<div class="mb-8">  
    <h1 class="text-3xl font-bold text-pink-600">  
        Riwayat Peminjaman  
    </h1>  
    <p class="text-gray-500 text-sm mt-1">  
        Lihat dan kelola riwayat peminjaman buku kamu ✨  
    </p>  
</div>  

{{-- STATISTIK --}}  
<div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-10">  

    <div class="bg-pink-50 p-5 rounded-2xl shadow border border-pink-200">  
        <p class="text-gray-500 text-sm">Total</p>  
        <h2 class="text-2xl font-bold text-pink-600">{{ $total }}</h2>  
    </div>  

    <div class="bg-pink-50 p-5 rounded-2xl shadow border border-pink-200">  
        <p class="text-gray-500 text-sm">Sedang Dipinjam</p>  
        <h2 class="text-2xl font-bold text-pink-600">{{ $aktif }}</h2>  
    </div>  

    <div class="bg-pink-50 p-5 rounded-2xl shadow border border-pink-200">  
        <p class="text-gray-500 text-sm">Selesai</p>  
        <h2 class="text-2xl font-bold text-pink-600">{{ $selesai }}</h2>  
    </div>  

    <div class="bg-pink-50 p-5 rounded-2xl shadow border border-pink-200">  
        <p class="text-gray-500 text-sm">Terlambat</p>  
        <h2 class="text-2xl font-bold text-pink-600">{{ $terlambat }}</h2>  
    </div>  

</div>  


{{-- LIST RIWAYAT --}}  
<div class="grid md:grid-cols-2 gap-6">  

    @forelse($riwayat as $item)  

        <div class="bg-white rounded-2xl p-6 shadow border border-pink-100 hover:shadow-lg hover:-translate-y-1 transition">  

            <div class="flex gap-4">  

                {{-- Cover --}}  
                <img src="{{ $item->buku->cover  
                    ? asset('storage/cover-buku/'.$item->buku->cover)  
                    : asset('images/default-book.png') }}"  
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
                        Jatuh Tempo: {{ \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d M Y') }}  
                    </p>  
 
                    <div class="mt-3">  

                        @if($item->status === 'dikembalikan')  
                            <span class="px-3 py-1 text-xs bg-pink-100 text-pink-700 rounded-full">  
                                Dikembalikan  
                            </span>  

                        @elseif($item->status === 'terlambat')  
                            <span class="px-3 py-1 text-xs bg-red-100 text-red-600 rounded-full">  
                                Terlambat  
                            </span>  

                        @elseif($item->status === 'menunggu_validasi')  
                            <span class="px-3 py-1 text-xs bg-pink-100 text-pink-600 rounded-full">  
                                Menunggu Validasi  
                            </span>  

                        @elseif($item->status === 'dipinjam')  
                            <span class="px-3 py-1 text-xs bg-pink-200 text-pink-700 rounded-full">  
                                Sedang Dipinjam  
                            </span>  

                        @else  
                            <span class="px-3 py-1 text-xs bg-gray-100 text-gray-600 rounded-full">  
                                Ditolak  
                            </span>  
                        @endif  

                    </div>  

                    <a href="{{ route('peminjam.riwayat-peminjaman.detail', $item->id) }}"  
                       class="inline-block mt-4 text-sm font-medium text-pink-600 hover:text-pink-800 transition">  
                        Lihat Bukti →  
                    </a>  

                </div>  

            </div>  

        </div>  

    @empty  

        <div class="col-span-2 text-center text-gray-500 py-10">  
            Belum ada riwayat peminjaman.  
        </div>  

    @endforelse  

</div>  

{{-- PAGINATION --}}  
<div class="mt-10">  
    {{ $riwayat->links() }}  
</div>

</div>  
</x-app-layout>