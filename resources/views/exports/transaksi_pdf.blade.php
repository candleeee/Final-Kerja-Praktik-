<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 10px; }
        p { font-size: 11px; margin-bottom: 5px; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
            font-size: 11px;
        }
        th {
            background: #2c3e50;
            color: white;
        }
    </style>
</head>
<body>
    <h2>Daftar Transaksi</h2>
    <p>Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Kasir</th>
                <th>Tempat Bertugas</th>
                <th>Tanggal</th>
                <th>Nama</th>
                <th>Telepon</th>
                <th>No. Injeksi</th>
                <th>Addon Perdana</th>
                <th>Aktivasi Tanggal</th>
                <th>Jenis Paket</th>
                <th>Merchandise</th>
                <th>Harga</th>
                <th>Pembayaran</th>
                <th>Setor</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)
            <tr>
                <td>{{ $row->id_transaksi }}</td>
                <td>{{ $row->kasir_id }}</td>
                <td>{{ $row->tempat_tugas }}</td>
                <td>{{ $row->tanggal_transaksi }}</td>
                <td>{{ $row->nama_pelanggan }}</td>
                <td>{{ $row->telepon_pelanggan }}</td>
                <td>{{ $row->nomor_injeksi }}</td>
                <td>{{ $row->addon_perdana }}</td>
                <td>{{ $row->aktivasi_tanggal }}</td>
                <td>{{ $row->produk_id }}</td>
                <td>{{ $row->merchandise }}</td>
                <td>{{ $row->harga }}</td>
                <td>{{ $row->metode_pembayaran }}</td>
                <td>{{ $row->is_setor }}</td>
                <td>{{ $row->is_paid }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
