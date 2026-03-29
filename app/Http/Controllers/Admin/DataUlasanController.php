<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Ulasan;

class DataUlasanController extends Controller
{
    public function index()
    {
        $ulasan = Ulasan::with(['buku', 'peminjam'])
            ->latest()
            ->paginate(10);

        return view('admin.data-ulasan.index', compact('ulasan'));
    }

}
