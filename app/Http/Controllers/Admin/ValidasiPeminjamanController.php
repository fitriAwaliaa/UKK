<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;

class ValidasiPeminjamanController extends Controller
{
    // Tampilkan list peminjaman menunggu validasi
    public function index()
    {
        $peminjaman = Peminjaman::with(['buku.kategori', 'peminjam'])
            ->where('status', 'menunggu_validasi')
            ->latest()
            ->paginate(9);

        $totalMenunggu = Peminjaman::where('status', 'menunggu_validasi')->count();

        return view('admin.validasi-peminjaman.index', compact(
            'peminjaman',
            'totalMenunggu'
        ));
    }

    // Tampilkan detail peminjaman untuk divalidasi
    public function detail(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'menunggu_validasi') {
            return redirect()
                ->route('admin.validasi-peminjaman.index')
                ->with('error', 'Data tidak tersedia untuk divalidasi.');
        }

        $peminjaman->load(['buku.kategori', 'peminjam.profil']);

        // Hitung riwayat terlambat peminjam
        $riwayatTerlambat = $peminjaman->peminjam
            ->peminjaman()
            ->where('status', 'terlambat')
            ->count();

        return view('admin.validasi-peminjaman.detail', compact(
            'peminjaman',
            'riwayatTerlambat'
        ));
    }

    // Setujui peminjaman
    public function verify(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'menunggu_validasi') {
            return back()->with('error', 'Peminjaman sudah diproses.');
        }

        $buku = $peminjaman->buku;

        if ($buku->jumlah_buku < $peminjaman->jumlah_dipinjam) {
            return back()->with('error', 'Stok buku tidak mencukupi.');
        }

        $peminjaman->update([
            'status' => 'dipinjam',
            'validated_by' => Auth::id(),
            'validated_at' => now(),
        ]);

        // Kurangi stok buku
        $buku->decrement('jumlah_buku', $peminjaman->jumlah_dipinjam);

        return redirect()
            ->route('admin.validasi-peminjaman.index')
            ->with('success', 'Peminjaman berhasil disetujui.');
    }

    // Tolak peminjaman
    public function reject(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'menunggu_validasi') {
            return back()->with('error', 'Peminjaman sudah diproses.');
        }

        $request->validate([
            'alasan_penolakan' => 'required|string|max:500'
        ]);

        $peminjaman->update([
            'status' => 'ditolak',
            'validated_by' => Auth::id(),
            'validated_at' => now(),
            'alasan_penolakan' => $request->alasan_penolakan,
        ]);

        return redirect()
            ->route('admin.validasi-peminjaman.index')
            ->with('success', 'Peminjaman berhasil ditolak.');
    }
}