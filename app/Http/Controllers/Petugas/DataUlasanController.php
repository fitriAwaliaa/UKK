<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;

class DataUlasanController extends Controller
{
    public function index()
    {
        $ulasan = Ulasan::with(['buku','peminjam'])
            ->latest()
            ->paginate(10);

        return view('petugas.data-ulasan.index', compact('ulasan'));
    }
}
