   <!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi</title>
    <style>
    @page {
        size: A4 landscape;
        margin: 10px;
    }
    body {
        font-family: sans-serif;
        font-size: 9px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    th, td {
        border: 1px solid #000;
        padding: 3px;
        text-align: center;
    }
</style>

</head>
<body>
    <h2>Laporan Transaksi</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kasir</th>
                <th>Tempat</th>
                <th>Tanggal</th>
                <th>Nama</th>
                <th>Telepon</th>
                <th>No. Injeksi</th>
                <th>Aktivasi</th>
                <th>Paket</th>
                <th>Merchandise</th>
                <th>Harga</th>
                <th>Pembayaran</th>
                <th>Status</th>
                <th>Bayar?</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $i => $row)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $row->kasir }}</td>
                <td>{{ $row->tempat_bertugas }}</td>
                <td>{{ $row->tanggal }}</td>
                <td>{{ $row->nama }}</td>
                <td>{{ $row->telepon }}</td>
                <td>{{ $row->no_injeksi }}</td>
                <td>{{ $row->aktivasi_tanggal }}</td>
                <td>{{ $row->jenis_paket }}</td>
                <td>{{ $row->merchandise }}</td>
                <td>{{ number_format($row->harga,0,',','.') }}</td>
                <td>{{ $row->pembayaran }}</td>
                <td>{{ $row->status }}</td>
                <td>{{ $row->bayar }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
