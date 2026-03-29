<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class RiwayatPeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $riwayat = Peminjaman::with(['buku','peminjam'])
            ->whereIn('status', ['dikembalikan','ditolak'])
            ->when($search, function ($query) use ($search) {
                $query->whereHas('buku', function ($q) use ($search) {
                    $q->where('judul_buku', 'like', "%{$search}%");
                })->orWhereHas('peminjam', function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhere('username', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Statistik
        $total = Peminjaman::count();
        $aktif = Peminjaman::where('status','dipinjam')->count();
        $selesai = Peminjaman::where('status','dikembalikan')->count();
        $terlambat = Peminjaman::where('status','terlambat')->count();

        return view('petugas.riwayat-peminjaman.index', compact(
            'riwayat',
            'search',
            'total',
            'aktif',
            'selesai',
            'terlambat'
        ));
    }

    public function cetak()
{
    $riwayat = Peminjaman::with(['buku','peminjam'])
        ->whereIn('status', ['dikembalikan','ditolak'])
        ->latest()
        ->get();

    $pdf = Pdf::loadView('petugas.riwayat-peminjaman.pdf', compact('riwayat'));

    return $pdf->stream('riwayat-peminjaman.pdf');
}

}