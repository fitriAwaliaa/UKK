<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
    <style>
        body { font-family: sans-serif; }
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid black; padding:6px; }
        th { background:#eee; }
    </style>
</head>
<body>

<h2>Data Buku Perpustakaan</h2>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Kategori</th>
            <th>Jumlah</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        @foreach($buku as $index => $item)
        <tr>
            <td>{{ $index+1 }}</td>
            <td>{{ $item->judul_buku }}</td>
            <td>{{ $item->kategori->nama_kategori }}</td>
            <td>{{ $item->jumlah_buku }}</td>
            <td>{{ $item->status }}</td>
        </tr>
        @endforeach
    </tbody>

</table>

</body>
</html>