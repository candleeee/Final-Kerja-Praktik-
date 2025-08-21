@php
    $layout = Auth::user()->hasRole('kasir') ? 'Kasir.KasirLayouts' : 'Supvis.SupvisLayouts';
@endphp

<x-dynamic-component :component="$layout">
    <div class="container mt-4">
        <h2 class="mb-4">Daftar Transaksi</h2>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        {{-- Card Info --}}
        <div class="container d-flex justify-content-center align-items-center mt-3">
            <div class="row w-100">
                <div class="col-md-6">
                    <div class="card text-center shadow-sm">
                        <div class="card-body">
                            <h3 class="card-title text-success">Kasir</h3>
                            <p class="card-text fw-bold">{{ Auth::user()->name }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card text-center shadow-sm">
                        <div class="card-body">
                            <h3 class="card-title text-primary">Total Transaksimu</h3>
                            <p class="card-text fw-bold">Rp {{ number_format($totalPenjualan, 0, ',', '.') }},-</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel --}}
        <div class="table-responsive mt-3">
            <table id="transactionTable" class="table table-bordered table-striped">
                <thead class="table-dark">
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
                        <th>Bayar?</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="transaksi-body"></tbody>
            </table>
        </div>

        {{-- Form untuk Unlunas --}}
        <form id="unlunasForm" method="POST" style="display: none;">
            @csrf
            @method('PUT')
        </form>
    </div>

    {{-- Styles --}}
    @push('styles')
        <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    @endpush

    {{-- Scripts --}}
    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            $(document).ready(function () {

                function formatDateTime(dateString) {
                    if (!dateString) return '';
                    const date = new Date(dateString);
                    const pad = (n) => n.toString().padStart(2, '0');
                    return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}
                            ${pad(date.getHours())}:${pad(date.getMinutes())}:${pad(date.getSeconds())}`;
                }

                const currentUser = {
                    is_superuser: {{ Auth::user()->is_superuser ? 'true' : 'false' }},
                    name: @json(Auth::user()->name)
                };

                let table = $('#transactionTable').DataTable({
                    language: {
                        search: "Cari:",
                        zeroRecords: "Loading.. >3 sec -> Tidak ada data ditemukan"
                    },
                    paging: false,
                    info: false,
                    lengthChange: false,
                    dom: '<"d-flex justify-content-between align-items-center mb-2"fB>t',
                    buttons: [
                        {
                            extend: 'excelHtml5',
                            text: 'Export Excel',
                            className: 'btn btn-success btn-sm me-2',
                            title: 'Daftar Transaksi',
                            filename: 'daftar-transaksi',
                            exportOptions: {
                                columns: ':visible:not(:last-child)'
                            }
                        },
                        {

                            extend: 'pdfHtml5',
                            text: 'Export PDF',
                            className: 'btn btn-danger btn-sm btn-export-fixed',
                            title: 'Daftar Transaksi',
                            filename: 'daftar-transaksi',
                            messageTop: 'Dicetak pada: ' + new Date().toLocaleString(),
                            exportOptions: {
                                columns: ':visible:not(:last-child)'
                            },
                            customize: function (doc) {
                                doc.pageOrientation = 'landscape';

                                // Atur margin: [left, top, right, bottom]
                                doc.pageMargins = [30, 30, 30, 30]; // kiri lebih besar biar gak mepet

                                doc.styles.tableHeader.alignment = 'left';
                                doc.styles.tableHeader.fontSize = 6;
                                doc.defaultStyle.fontSize = 8;
                            }


                        }
                    ]
                });

                // 🔄 Refresh data
                function loadTransactionData() {
                    $.ajax({
                        url: '/programhaji/supvis/approvetransaksi/refresh',
                        type: 'GET',
                        dataType: 'json',
                        success: function (response) {
                            table.clear();
                            response.transaksi.forEach(function (item) {
                                table.row.add([
                                    item.id_transaksi,
                                    item.supervisor?.name ?? '',
                                    item.sales?.tempat_tugas ?? '-',
                                    formatDateTime(item.tanggal_transaksi ?? ''),
                                    item.nama_pelanggan ?? '',
                                    item.telepon_pelanggan ?? '',
                                    item.nomor_injeksi ?? '',
                                    item.addon_perdana ? '✓' : '✗',
                                    item.aktivasi_tanggal ?? '',
                                    item.produk?.produk_nama ?? 'Tidak ditemukan',
                                    item.merchandise ?? '',
                                    item.produk?.produk_harga_akhir ?? 0,
                                    item.metode_pembayaran ?? '',
                                    item.is_setor ? 'Sudah' : 'Belum',
                                    item.is_paid
                                        ? '<span class="badge bg-success">Lunas</span>'
                                        : '<span class="badge bg-warning text-dark">Belum</span>',
                                    item.is_paid
                                        ? '✔'
                                        : `<input type="checkbox" class="checkbox-bayar" data-id="${item.id_transaksi}" data-nama="${item.nama_pelanggan}">`,
                                    (function () {
                                        let btns = '';
                                        if (currentUser.is_superuser) {
                                            btns += `<a href="/programhaji/supvis/transaksi/${item.id_transaksi}/edit" class="btn btn-warning btn-sm">Edit</a> `;
                                            btns += `<a href="#" class="btn btn-danger btn-sm btn-delete" data-id="${item.id_transaksi}" data-nama="${item.nama_pelanggan}">Delete</a> `;
                                        }
                                        if (item.is_paid) {
                                            btns += `
                                                <a href="/programhaji/supvis/transaksi/kwitansi/print/${item.id_transaksi}" class="btn btn-success btn-sm" target="_blank">Print</a>
                                                ${currentUser.is_superuser
                                                    ? `<a href="#" class="btn btn-warning btn-sm btn-unlunas" data-id="${item.id_transaksi}">Un-Lunas</a>`
                                                    : ''}`;
                                        }
                                        return btns;
                                    })()
                                ]);
                            });
                            table.draw();
                        },
                        error: function (err) {
                            console.error('AJAX error:', err);
                        }
                    });
                }

                loadTransactionData();
                setInterval(loadTransactionData, 3000);

                // ✅ Checkbox Bayar
                $(document).on('change', '.checkbox-bayar', function () {
                    const id = $(this).data('id');
                    const nama = $(this).data('nama');
                    const checkbox = $(this);

                    Swal.fire({
                        title: 'Konfirmasi Pembayaran',
                        text: `Apakah Anda ingin memproses pembayaran untuk ${nama}?`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Lanjutkan',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        checkbox.prop('checked', false);
                        if (result.isConfirmed) {
                            window.location.href = `/programhaji/supvis/transaksi/${id}/bayar`;
                        }
                    });
                });

                // ✅ Button Unlunas
                $(document).on('click', '.btn-unlunas', function (e) {
                    e.preventDefault();
                    const transaksiId = $(this).data('id');
                    const actionUrl = `/programhaji/supvis/transaksi/kwitansi/unlunas/${transaksiId}`;

                    Swal.fire({
                        title: 'Yakin ubah status menjadi belum lunas?',
                        text: "Transaksi ini akan dianggap belum dibayar.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, ubah!',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const form = $('#unlunasForm');
                            form.attr('action', actionUrl);
                            form.submit();
                        }
                    });
                });

                // ✅ Delete
                $(document).on('click', '.btn-delete', function (e) {
                    e.preventDefault();
                    const id = $(this).data('id');
                    const nama = $(this).data('nama');

                    if (confirm(`Are you sure you want to permanently delete transaction for ${nama}?`)) {
                        $.ajax({
                            url: `/programhaji/supvis/transaksi/${id}/forcedelete`,
                            type: 'DELETE',
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function () {
                                alert('Transaction has been permanently deleted');
                                loadTransactionData();
                            },
                            error: function (err) {
                                console.error('Delete error:', err);
                                alert('Failed to delete transaction');
                            }
                        });
                    }
                });

            });
        </script>
    @endpush
</x-dynamic-component>

@stack('scripts')
