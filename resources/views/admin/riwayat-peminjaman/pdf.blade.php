<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Peminjaman</title>
    <style>
        body{font-family:sans-serif;}
        table{width:100%; border-collapse:collapse;}
        th,td{border:1px solid black; padding:6px;}
        th{background:#f2f2f2;}
    </style>
</head>
<body>

<h2>Riwayat Peminjaman Buku</h2>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Peminjam</th>
            <th>Judul Buku</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        @foreach($peminjaman as $index => $item)
        <tr>
            <td>{{ $index+1 }}</td>
            <td>{{ $item->peminjam->nama }}</td>
            <td>{{ $item->buku->judul_buku }}</td>

            <td>
                {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') }}
            </td>

            <td>
                {{ $item->tanggal_kembali ? \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y') : '-' }}
            </td>

            <td>
                {{ $item->tanggal_kembali ? 'Dikembalikan' : 'Dipinjam' }}
            </td>

        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>