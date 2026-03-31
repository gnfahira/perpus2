<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Pengembalian | Petugas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #fff5f8;
    font-family: 'Poppins', sans-serif;
}

.sidebar {
    height: 100vh;
    background: linear-gradient(180deg, #ff6b8a, #ff4d6d);
}

.sidebar a {
    color: white;
    text-decoration: none;
    display: block;
    padding: 12px 20px;
    margin: 6px 10px;
    border-radius: 8px;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.25);
}

.active-menu {
    background: white !important;
    color: #ff4d6d !important;
    font-weight: 600;
}

.page-title {
    color: #ff4d6d;
    font-weight: 600;
}
</style>

</head>
<body>

<div class="container-fluid">
<div class="row">

<!-- Sidebar -->
<div class="col-md-2 sidebar p-0">

<h5 class="text-white text-center py-4">🍓 StrawLibrary</h5>

<a href="{{ route('petugas.dashboard') }}">🏠 Dashboard</a>
<a href="{{ route('petugas.buku.index') }}">📚 Data Buku</a>
<a href="{{ route('petugas.peminjaman.index') }}">📖 Data Peminjaman</a>
<a href="{{ route('petugas.pengembalian.index') }}" class="active-menu">🔄 Data Pengembalian</a>
<a href="{{ route('petugas.laporan') }}">📊 Laporan</a>

</div>

<!-- Content -->
<div class="col-md-10 p-5">

<h4 class="page-title mb-4">Data Pengembalian</h4>

@if(session('success'))
<div class="alert alert-success">
{{ session('success') }}
</div>
@endif

<div class="card shadow-sm">
<div class="card-body">

<table class="table table-bordered align-middle">

<thead class="table-danger">
<tr>
<th>No</th>
<th>Nama User</th>
<th>Judul Buku</th>
<th>Tanggal Pinjam</th>
<th>Batas Pengembalian</th>
<th>Tanggal Dikembalikan</th>
<th>Status</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

@forelse($pengembalian as $index => $item)

<tr>

<td>{{ $index + 1 }}</td>
<td>{{ $item->peminjaman && $item->peminjaman->user ? $item->peminjaman->user->name : 'User Dihapus' }}</td>
<td>{{ $item->peminjaman && $item->peminjaman->buku ? $item->peminjaman->buku->judul : 'Buku Dihapus' }}</td>
<td>{{ $item->peminjaman ? $item->peminjaman->tanggal_pinjam : '-' }}</td>
<td>{{ $item->peminjaman ? $item->peminjaman->tanggal_kembali : '-' }}</td>

<td>
@if($item->tanggal_dikembalikan)
{{ $item->tanggal_dikembalikan }}
@else
-
@endif
</td>

<td>
<span class="badge bg-success">
Dikembalikan
</span>
</td>

<td>
<span class="text-muted">-</span>
</td>

</tr>

@empty

<tr>
<td colspan="8" class="text-center">
Belum ada data pengembalian
</td>
</tr>

@endforelse

</tbody>

</table>

</div>
</div>

</div>
</div>
</div>

</body>
</html>