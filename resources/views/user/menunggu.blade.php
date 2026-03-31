<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Menunggu Konfirmasi | StrawLibrary</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #fff5f8;
}

.page-card {
    background: white;
    border-radius: 18px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
}

.book-cover {
    height: 180px;
    object-fit: cover;
    border-radius: 10px;
}

.table thead {
    background: #ffe3ea;
}

.table td {
    vertical-align: middle;
}

.page-title {
    color: #ff4d6d;
    font-weight: 700;
}

@media print {
    .btn {
        display: none;
    }
    .alert {
        display: none;
    }
    .no-print {
        display: none;
    }
    .print-header {
        display: block !important;
    }
    body {
        background: white;
        font-size: 11px;
    }
    .page-card {
        box-shadow: none;
        border: 1px solid #ddd;
        page-break-inside: avoid;
        padding: 10px !important;
        margin-bottom: 10px !important;
    }
    h5 {
        color: #ff4d6d;
        margin-top: 10px !important;
        margin-bottom: 8px !important;
        font-size: 14px;
    }
    .book-cover {
        height: 100px !important;
    }
    .page-card p {
        margin-bottom: 5px;
        font-size: 11px;
    }
    .table {
        font-size: 10px;
    }
    .table th, .table td {
        padding: 5px !important;
    }
    .print-header h2 {
        font-size: 20px;
        margin-bottom: 5px !important;
    }
    .print-header h4 {
        font-size: 16px;
        margin-bottom: 10px !important;
    }
    .print-header p {
        font-size: 11px;
        margin: 2px 0 !important;
    }
    .print-header hr {
        margin: 10px 0 !important;
    }
    @page {
        margin: 1cm;
    }
}
</style>

</head>
<body>

@include('user.partials.navbar')

<div class="container-fluid px-4 py-4">

    <!-- Header untuk Print -->
    <div style="display: none;" class="print-header">
        <div style="text-align: center; margin-bottom: 30px;">
            <h2 style="color: #ff4d6d; margin-bottom: 5px;">🍓 StrawLibrary</h2>
            <h4 style="margin-bottom: 20px;">Laporan Peminjaman - Menunggu Konfirmasi</h4>
            <p style="margin: 0;">Tanggal Cetak: {{ date('d F Y') }}</p>
            <p style="margin: 0;">Waktu: {{ date('H:i') }} WIB</p>
            <hr style="border: 2px solid #ff4d6d; margin: 20px 0;">
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4 no-print">

        <h4 class="page-title">
            ⏳ Menunggu Persetujuan
        </h4>

        <button onclick="window.print()" class="btn btn-danger btn-sm">
            🖨 Print Laporan
        </button>

    </div>

    <div class="alert alert-warning">
        Buku yang kamu pinjam sedang menunggu persetujuan admin / petugas.
    </div>

    <!-- INFORMASI -->
    <div class="alert alert-info">

        <strong>Informasi Penting:</strong>

        <ul class="mb-0">
            <li>Permintaan peminjaman harus disetujui admin.</li>
            <li>Jika disetujui, buku akan masuk ke halaman <b>Peminjaman</b>.</li>
            <li>Simpan laporan peminjaman sebagai bukti.</li>
        </ul>

    </div>

    <!-- DETAIL PEMINJAMAN -->
    <h5 class="mb-3">📖 Detail Peminjaman</h5>

    @foreach($menunggu as $item)

    <div class="page-card p-3 mb-3">

        <div class="row align-items-center">

            <div class="col-md-2 text-center">
                <img src="{{ asset('cover_buku/'.$item->buku->cover) }}" class="book-cover w-100">
            </div>

            <div class="col-md-10">

                <div class="row">

                    <div class="col-md-4">
                        <p><strong>Judul:</strong> {{ $item->buku->judul }}</p>
                        <p><strong>Penulis:</strong> {{ $item->buku->penulis }}</p>
                    </div>

                    <div class="col-md-4">
                        <p><strong>Penerbit:</strong> {{ $item->buku->penerbit }}</p>
                        <p><strong>Tahun:</strong> {{ $item->buku->tahun_terbit }}</p>
                    </div>

                    <div class="col-md-4">
                        <p><strong>Tanggal Pinjam:</strong> {{ $item->tanggal_pinjam }}</p>
                        <p><strong>Batas Waktu:</strong> {{ $item->tanggal_kembali }}</p>
                    </div>

                </div>

                <span class="badge bg-warning text-dark">
                    Menunggu Persetujuan
                </span>

            </div>

        </div>

    </div>

    @endforeach

    <!-- LAPORAN PEMINJAMAN -->
    <h5 class="mt-4 mb-3">📑 Laporan Peminjaman</h5>

    <div class="page-card p-3">

        <div class="table-responsive">

            <table class="table table-hover">

                <thead>
                <tr>
                    <th>ID</th>
                    <th>ID User</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Batas</th>
                    <th>Status</th>
                </tr>
                </thead>

                <tbody>

                @forelse($menunggu as $item)

                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->user->id }}</td>
                    <td>{{ $item->user->name }}</td>
                    <td>{{ $item->user->email }}</td>
                    <td>{{ $item->buku->judul }}</td>
                    <td>{{ $item->tanggal_pinjam }}</td>
                    <td>{{ $item->tanggal_kembali }}</td>
                    <td>
                        <span class="badge bg-warning text-dark">
                            Menunggu
                        </span>
                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="8" class="text-center">
                        Belum ada peminjaman
                    </td>
                </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
