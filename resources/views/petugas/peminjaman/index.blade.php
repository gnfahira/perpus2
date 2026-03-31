<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Peminjaman | Petugas</title>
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
<a href="{{ route('petugas.peminjaman.index') }}" class="active-menu">📖 Data Peminjaman</a>
<a href="{{ route('petugas.pengembalian.index') }}">🔄 Data Pengembalian</a>
<a href="{{ route('petugas.laporan') }}">📊 Laporan</a>

</div>

<!-- Content -->
<div class="col-md-10 p-5">

<h4 class="page-title mb-4">Data Peminjaman</h4>

<div class="card shadow-sm">
<div class="card-body">

<div class="table-responsive">

<table class="table table-bordered align-middle">

<thead class="table-danger">
<tr>
<th>No</th>
<th>Nama User</th>
<th>Judul Buku</th>
<th>Tanggal Pinjam</th>
<th>Tanggal Kembali</th>
<th>Status</th>
</tr>
</thead>

<tbody>

@forelse($peminjaman as $index => $item)

<tr>

<td>{{ $index + 1 }}</td>
<td>{{ $item->user ? $item->user->name : 'User Dihapus' }}</td>
<td>{{ $item->buku ? $item->buku->judul : 'Buku Dihapus' }}</td>
<td>{{ $item->tanggal_pinjam ?? '-' }}</td>
<td>{{ $item->tanggal_kembali ?? '-' }}</td>

<td>
@if($item->status == 'pending')
<span class="badge bg-warning text-dark">Menunggu</span>
@elseif($item->status == 'dipinjam')
<span class="badge bg-success">Dipinjam</span>
@elseif($item->status == 'ditolak')
<span class="badge bg-danger">Ditolak</span>
@endif
</td>

</tr>

@empty
<tr>
<td colspan="6" class="text-center">Tidak ada data peminjaman aktif</td>
</tr>
@endforelse

</tbody>

</table>

</div>
</div>
</div>

</div>

</div>
</div>

</body>
</html>