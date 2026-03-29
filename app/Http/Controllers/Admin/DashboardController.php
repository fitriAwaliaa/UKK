<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\User;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalBuku' => Buku::count(),
            'totalUser' => User::count(),
            'peminjamanAktif' => Peminjaman::whereNull('tanggal_kembali')->count(),
            'terlambat' => Peminjaman::whereNull('tanggal_kembali')
                                ->where('tanggal_jatuh_tempo', '<', now())
                                ->count(),
            'latestPeminjaman' => Peminjaman::latest()->take(5)->get(),
        ]);
    }
}
