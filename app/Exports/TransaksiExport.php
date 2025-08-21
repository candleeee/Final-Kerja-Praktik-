<?php

namespace App\Exports;

use App\Models\Transaksi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TransaksiExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Transaksi::select(
            'id_transaksi',
            'kasir_id',
            'tempat_tugas',
            'tanggal_transaksi',
            'nama_pelanggan',
            'telepon_pelanggan',
            'nomor_injeksi',
            'addon_perdana',
            'aktivasi_tanggal',
            'produk_id',
            'merchandise',
            'harga',
            'metode_pembayaran',
            'is_setor',
            'is_paid'
        )->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Kasir',
            'Tempat Bertugas',
            'Tanggal',
            'Nama',
            'Telepon',
            'No. Injeksi',
            'Addon Perdana',
            'Aktivasi Tanggal',
            'Jenis Paket',
            'Merchandise',
            'Harga',
            'Pembayaran',
            'Setor',
            'Status'
        ];
    }
}
