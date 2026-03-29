<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Bukti Peminjaman</title>

<style>

body{
    font-family: Arial, Helvetica, sans-serif;
    background:#FFE6EF;
    padding:40px;
}

/* CARD */

.card{
    max-width:650px;
    margin:auto;
    background:white;
    border-radius:20px;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
    overflow:hidden;
    border:1px solid #f3b3c9;
}

/* HEADER */

.header{
    background:#ec407a;
    color:white;
    text-align:center;
    padding:20px;
}

.header h1{
    margin:0;
    font-size:22px;
}

.header p{
    margin:5px 0 0;
    font-size:13px;
}

/* COVER */

.cover{
    text-align:center;
    padding:25px 20px 10px 20px;
}

.cover img{
    width:160px;
    height:220px;
    object-fit:cover;
    border-radius:12px;
    border:2px solid #f6c1d2;
}

/* BOOK INFO */

.book-info{
    text-align:center;
    padding:10px 25px;
}

.book-title{
    font-size:20px;
    font-weight:bold;
    color:#d81b60;
    margin-bottom:6px;
}

.book-meta{
    font-size:14px;
    color:#555;
}

/* SECTION */

.section{
    padding:20px 25px;
}

/* BOX */

.info-box{
    background:#fff0f5;
    border:1px solid #f3b3c9;
    border-radius:12px;
    padding:15px;
}

/* INFO LIST */

.info-item{
    font-size:14px;
    margin-bottom:8px;
}

.label{
    font-weight:bold;
    color:#444;
}

/* STATUS */

.status{
    font-weight:bold;
    color:#444;
}

.dikembalikan{
    background:#fce4ec;
    color:#c2185b;
}

.dipinjam{
    background:#fff3cd;
    color:#856404;
}

.terlambat{
    background:#f8d7da;
    color:#721c24;
}

.ditolak{
    background:#f8d7da;
    color:#721c24;
}

/* FOOTER */

.footer{
    text-align:center;
    font-size:12px;
    color:#888;
    padding:15px;
    border-top:1px solid #f3b3c9;
}

</style>
</head>

<body>

<div class="card">

<div class="header">
<h1>Bukti Peminjaman Buku</h1>
<p>FYLibrary Digital Library</p>
</div>

<div class="cover">
<img src="{{ public_path('storage/cover-buku/' . ($peminjaman->buku->cover ?? 'default.jpg')) }}">
</div>

<div class="book-info">
<div class="book-title">
{{ $peminjaman->buku->judul_buku }}
</div>

<div class="book-meta">
Penulis: {{ $peminjaman->buku->pengarang }} <br>
Kategori: {{ $peminjaman->buku->kategori->nama_kategori }}
</div>
</div>

<div class="section">

<div class="info-box">

<div class="info-item">
<span class="label">Tanggal Pinjam :</span>
{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d M Y') }}
</div>

<div class="info-item">
<span class="label">Jatuh Tempo :</span>
{{ \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->format('d M Y') }}
</div>

<div class="info-item">
<span class="label">Tanggal Kembali :</span>
{{ $peminjaman->tanggal_kembali ? \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d M Y') : '-' }}
</div>

@php
$statusClass = [
'dikembalikan'=>'dikembalikan',
'dipinjam'=>'dipinjam',
'terlambat'=>'terlambat',
'ditolak'=>'ditolak'
];
@endphp

<div class="info-item">
<span class="label">Status :</span>
<span class="status {{ $statusClass[$peminjaman->status] ?? '' }}">
{{ ucfirst(str_replace('_',' ',$peminjaman->status)) }}
</span>
</div>

</div>

</div>

<div class="footer">
Dokumen otomatis dari sistem FYLibrary
</div>

</div>

</body>
</html>