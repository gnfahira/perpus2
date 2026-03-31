<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan | StrawLibrary</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
body {
    background:#fff5f8;
    font-family:'Poppins', sans-serif;
}

.sidebar {
    height:100vh;
    background:linear-gradient(180deg,#ff6b8a,#ff4d6d);
    overflow-y:auto;
}

.sidebar a{
    color:white;
    text-decoration:none;
    display:block;
    padding:12px 20px;
    margin:6px 10px;
    border-radius:8px;
    transition:0.2s;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.25);
}

.sidebar .collapse a{
    font-size:14px;
    padding-left:30px;
}

.active-menu{
    background:white !important;
    color:#ff4d6d !important;
    font-weight:600;
}

.logout-btn{
    background:rgba(255,255,255,0.15);
    border:none;
    width:90%;
    text-align:left;
    color:#fff;
    padding:12px 20px;
    border-radius:8px;
    margin:15px 10px;
}

.logout-btn:hover{
    background:white;
    color:#ff4d6d;
}

.card-box{
    background:white;
    padding:20px;
    border-radius:18px;
    text-align:center;
    box-shadow:0 10px 25px rgba(255, 77, 109, 0.15);
}

@media print {
    .sidebar {
        display: none;
    }
    .btn {
        display: none;
    }
    .no-print {
        display: none;
    }
    .page-title {
        display: none;
    }
    .print-header {
        display: block !important;
    }
    body {
        background: white;
    }
    .card {
        box-shadow: none;
        border: none;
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

        <a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a>

        <a href="{{ route('buku.index') }}">📚 Data Buku</a>

        <!-- Anggota Dropdown -->
        <a data-bs-toggle="collapse" href="#anggotaMenu">
            👥 Anggota ▼
        </a>

        <div class="collapse" id="anggotaMenu">
            <a href="{{ route('petugas.index') }}">• Data Petugas</a>
            <a href="{{ route('user.index') }}">• Data User</a>
        </div>

        <a href="{{ route('kategori.index') }}">📂 Data Kategori</a>

        <a href="{{ route('peminjaman.index') }}">📖 Data Peminjaman</a>

        <a href="{{ route('pengembalian.index') }}">🔄 Data Pengembalian</a>

        <a href="{{ route('ulasan.index') }}">⭐ Data Ulasan</a>

        <!-- ACTIVE -->
        <a href="{{ route('laporan.index') }}" class="active-menu">
            📊 Laporan
        </a>
    </div>

    <!-- Logout -->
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
    <h4 style="color:#ff4d6d;font-weight:600;">📊 Laporan Admin</h4>
    <a href="{{ route('laporan.print.semua') }}" target="_blank" class="btn btn-danger">
        🖨 Print Semua Laporan
    </a>
</div>

<!-- DATA BUKU -->
<div class="card p-4 shadow-sm rounded-4 mb-4">
<h5 class="mb-3">📚 Data Buku</h5>
<table class="table table-bordered align-middle">
<thead class="table-light">
<tr>
    <th>No</th>
    <th>Judul</th>
    <th>Penulis</th>
    <th>Penerbit</th>
    <th>Stok</th>
</tr>
</thead>
<tbody>
@forelse($buku as $index => $item)
<tr>
    <td>{{ $index+1 }}</td>
    <td>{{ $item->judul }}</td>
    <td>{{ $item->penulis }}</td>
    <td>{{ $item->penerbit }}</td>
    <td>{{ $item->stok }}</td>
</tr>
@empty
<tr>
    <td colspan="5" class="text-center">Belum ada data buku</td>
</tr>
@endforelse
</tbody>
</table>
</div>

<!-- DATA PETUGAS -->
<div class="card p-4 shadow-sm rounded-4 mb-4">
<h5 class="mb-3">👮 Data Petugas</h5>
<table class="table table-bordered align-middle">
<thead class="table-light">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Terakhir Login</th>
</tr>
</thead>
<tbody>
@forelse($petugas as $index => $item)
<tr>
    <td>{{ $index+1 }}</td>
    <td>{{ $item->name }}</td>
    <td>{{ $item->email }}</td>
    <td>{{ $item->last_login_at ? \Carbon\Carbon::parse($item->last_login_at)->format('d-m-Y H:i') : 'Belum pernah login' }}</td>
</tr>
@empty
<tr>
    <td colspan="4" class="text-center">Belum ada data petugas</td>
</tr>
@endforelse
</tbody>
</table>
</div>

<!-- DATA USER -->
<div class="card p-4 shadow-sm rounded-4 mb-4">
<h5 class="mb-3">👥 Data User</h5>
<table class="table table-bordered align-middle">
<thead class="table-light">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Terakhir Login</th>
</tr>
</thead>
<tbody>
@forelse($users as $index => $item)
<tr>
    <td>{{ $index+1 }}</td>
    <td>{{ $item->name }}</td>
    <td>{{ $item->email }}</td>
    <td>{{ $item->last_login_at ? \Carbon\Carbon::parse($item->last_login_at)->format('d-m-Y H:i') : 'Belum pernah login' }}</td>
</tr>
@empty
<tr>
    <td colspan="4" class="text-center">Belum ada data user</td>
</tr>
@endforelse
</tbody>
</table>
</div>

<!-- DATA PEMINJAMAN -->
<div class="card p-4 shadow-sm rounded-4 mb-4">
<h5 class="mb-3">📖 Data Peminjaman</h5>
<table class="table table-bordered align-middle">
<thead class="table-light">
<tr>
    <th>No</th>
    <th>Nama User</th>
    <th>Judul Buku</th>
    <th>Tanggal Pinjam</th>
    <th>Status</th>
</tr>
</thead>
<tbody>
@forelse($peminjaman as $index => $item)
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
@empty
<tr>
    <td colspan="5" class="text-center">Belum ada data peminjaman</td>
</tr>
@endforelse
</tbody>
</table>
</div>

<!-- DATA PENGEMBALIAN -->
<div class="card p-4 shadow-sm rounded-4">
<h5 class="mb-3">🔄 Data Pengembalian</h5>
<table class="table table-bordered align-middle">
<thead class="table-light">
<tr>
    <th>No</th>
    <th>Nama User</th>
    <th>Judul Buku</th>
    <th>Tanggal Pinjam</th>
    <th>Tanggal Dikembalikan</th>
</tr>
</thead>
<tbody>
@forelse($pengembalian as $index => $item)
<tr>
    <td>{{ $index+1 }}</td>
    <td>{{ $item->user ? $item->user->name : 'User Dihapus' }}</td>
    <td>{{ $item->buku ? $item->buku->judul : 'Buku Dihapus' }}</td>
    <td>{{ $item->tanggal_pinjam }}</td>
    <td>{{ $item->tanggal_pengembalian ? \Carbon\Carbon::parse($item->tanggal_pengembalian)->format('d-m-Y') : '-' }}</td>
</tr>
@empty
<tr>
    <td colspan="5" class="text-center">Belum ada data pengembalian</td>
</tr>
@endforelse
</tbody>
</table>
</div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>