<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengembalianController extends Controller
{
    /**
     * Display a listing of active borrowings that can be returned.
     */
    public function index()
    {
        // Get active borrowings (dipinjam, terlambat, or menunggu_konfirmasi_kembali)
        $peminjaman = Peminjaman::with('buku')
            ->where('peminjam_id', Auth::id())
            ->whereIn('status', ['dipinjam', 'terlambat', 'menunggu_konfirmasi_kembali'])
            ->latest()
            ->paginate(10);

        return view('peminjam.pengembalian.index', compact('peminjaman'));
    }

    /**
     * Submit a return request.
     */
    public function store(Request $request, Peminjaman $peminjaman)
    {
        // Security check
        if ($peminjaman->peminjam_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Only allow request if status is dipinjam or terlambat
        if (!in_array($peminjaman->status, ['dipinjam', 'terlambat'])) {
            return back()->with('error', 'Status peminjaman tidak valid untuk dikembalikan.');
        }

        // Update status
        $peminjaman->update([
            'status' => 'menunggu_konfirmasi_kembali'
        ]);

        return redirect()->route('peminjam.pengembalian.index')
            ->with('success', 'Pengajuan pengembalian berhasil! Menunggu konfirmasi dari petugas.');
    }
}
