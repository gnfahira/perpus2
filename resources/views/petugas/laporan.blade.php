<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Petugas | StrawLibrary</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #fff5f8;
}

.sidebar {
    height: 100vh;
    background: linear-gradient(180deg,#ff6b8a,#ff4d6d);
    overflow-y: auto;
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

.logout-btn {
    background: rgba(255,255,255,0.15);
    border: none;
    width: 90%;
    text-align: left;
    color: white;
    padding: 12px 20px;
    border-radius: 8px;
    margin: 15px 10px;
}

.logout-btn:hover {
    background: white;
    color: #ff4d6d;
}

.page-title {
    color: #ff4d6d;
    font-weight: 600;
}

.card-custom {
    border: none;
    border-radius: 18px;
    box-shadow: 0 10px 25px rgba(255,77,109,0.15);
}

@media print {
    .sidebar, .btn-print {
        display: none;
    }
}
</style>
</head>

<body>
<div class="container-fluid">
<div class="row">

<!-- SIDEBAR -->
<div class="col-md-2 sidebar d-flex flex-column p-0">

    <div>
        <h5 class="text-white text-center py-4">🍓 StrawLibrary</h5>

        <a href="{{ route('petugas.dashboard') }}">Dashboard</a>
        <a href="{{ route('petugas.buku.index') }}">Data Buku</a>
        <a href="{{ route('petugas.peminjaman.index') }}">Data Peminjaman</a>
        <a href="{{ route('petugas.pengembalian.index') }}">Data Pengembalian</a>

        <a href="{{ route('petugas.laporan') }}" class="active-menu">
            📊 Laporan
        </a>
    </div>

    <div class="mt-auto pt-3 border-top border-light">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">
                🚪 Logout
            </button>
        </form>
    </div>

</div>

<!-- CONTENT -->
<div class="col-md-10 p-5">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="page-title">📊 Laporan Petugas</h4>
    <button onclick="window.print()" class="btn btn-danger btn-print">
        🖨 Print Laporan
    </button>
</div>

<!-- DATA BUKU -->
<div class="card card-custom p-4 mb-4">
<h5>📚 Data Buku</h5>
<table class="table table-bordered">
<tr>
    <th>No</th>
    <th>Judul</th>
    <th>Penulis</th>
    <th>Stok</th>
</tr>

@foreach($buku as $index => $item)
<tr>
    <td>{{ $index+1 }}</td>
    <td>{{ $item->judul }}</td>
    <td>{{ $item->penulis }}</td>
    <td>{{ $item->stok }}</td>
</tr>
@endforeach

</table>
</div>

<!-- DATA PEMINJAMAN -->
<div class="card card-custom p-4 mb-4">
<h5>📖 Data Peminjaman</h5>
<table class="table table-bordered">
<tr>
    <th>No</th>
    <th>Nama User</th>
    <th>Judul Buku</th>
    <th>Tanggal Pinjam</th>
    <th>Status</th>
</tr>

@foreach($peminjaman as $index => $item)
<tr>
    <td>{{ $index+1 }}</td>
    <td>{{ $item->user ? $item->user->name : 'User Dihapus' }}</td>
    <td>{{ $item->buku ? $item->buku->judul : 'Buku Dihapus' }}</td>
    <td>{{ $item->tanggal_pinjam }}</td>
    <td>
        @if($item->status == 'pending')
            <span class="badge bg-warning text-dark">Pending</span>
        @elseif($item->status == 'dipinjam')
            <span class="badge bg-info">Dipinjam</span>
        @elseif($item->status == 'dikembalikan')
            <span class="badge bg-success">Dikembalikan</span>
        @else
            <span class="badge bg-danger">Ditolak</span>
        @endif
    </td>
</tr>
@endforeach

</table>
</div>

<!-- DATA PENGEMBALIAN -->
<div class="card card-custom p-4">
<h5>🔄 Data Pengembalian</h5>
<table class="table table-bordered">
<tr>
    <th>No</th>
    <th>Nama User</th>
    <th>Judul Buku</th>
    <th>Tanggal Pinjam</th>
    <th>Tanggal Dikembalikan</th>
</tr>

@foreach($pengembalian as $index => $item)
<tr>
    <td>{{ $index+1 }}</td>
    <td>{{ $item->user ? $item->user->name : 'User Dihapus' }}</td>
    <td>{{ $item->buku ? $item->buku->judul : 'Buku Dihapus' }}</td>
    <td>{{ $item->tanggal_pinjam }}</td>
    <td>{{ $item->tanggal_pengembalian ? \Carbon\Carbon::parse($item->tanggal_pengembalian)->format('d-m-Y') : '-' }}</td>
</tr>
@endforeach

</table>
</div>

</div>
</div>
</div>

</body>
</html>