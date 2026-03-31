<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Peminjaman | StrawLibrary</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #fff5f8;
        }

        .sidebar {
            height: 100vh;
            background: linear-gradient(180deg, #ff6b8a, #ff4d6d);
            overflow-y: auto;
        }

        .sidebar a {
            color: #fff;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 6px 10px;
            transition: 0.2s;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.25);
        }

        .sidebar .collapse a {
            font-size: 14px;
            padding-left: 30px;
        }

        .active-menu {
            background: #fff !important;
            color: #ff4d6d !important;
            font-weight: 600;
        }

        .logout-btn {
            background: rgba(255,255,255,0.15);
            border: none;
            width: 90%;
            text-align: left;
            color: #fff;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 15px 10px;
        }

        .logout-btn:hover {
            background: white;
            color: #ff4d6d;
        }

        .page-title {
            font-weight: 600;
            color: #ff4d6d;
        }

        .card-custom {
            border: none;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 10px 25px rgba(255, 77, 109, 0.15);
        }

        .table thead {
            background: #ffe3ea;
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

        <a href="{{ route('admin.dashboard') }}">
            🏠 Dashboard
        </a>

        <a href="{{ route('buku.index') }}">
            📚 Data Buku
        </a>

        <!-- Anggota Dropdown -->
        <a data-bs-toggle="collapse" href="#anggotaMenu" role="button">
            👥 Anggota ▼
        </a>

        <div class="collapse" id="anggotaMenu">
            <a href="{{ route('petugas.index') }}">
                • Data Petugas
            </a>
            <a href="{{ route('user.index') }}">
                • Data User
            </a>
        </div>

        <a href="{{ route('kategori.index') }}">
            📂 Data Kategori
        </a>

        <!-- ACTIVE -->
        <a href="{{ route('peminjaman.index') }}" class="active-menu">
            📖 Data Peminjaman
        </a>

        <a href="{{ route('pengembalian.index') }}">
            🔄 Data Pengembalian
        </a>

        <a href="{{ route('ulasan.index') }}">
            💬 Data Ulasan
        </a>

        <a href="{{ route('laporan.index') }}">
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

<h4 class="page-title mb-4">📖 Data Peminjaman</h4>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif

<div class="card card-custom p-4">

<table class="table align-middle">

<thead>
<tr>
    <th>No</th>
    <th>Nama User</th>
    <th>Judul Buku</th>
    <th>Tanggal Pinjam</th>
    <th>Tanggal Kembali</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

@foreach($peminjaman as $index => $item)

<tr>

<td>{{ $index + 1 }}</td>
<td>{{ $item->user->name }}</td>
<td>{{ $item->buku->judul }}</td>
<td>{{ $item->tanggal_pinjam }}</td>
<td>{{ $item->tanggal_kembali }}</td>

<!-- STATUS -->
<td>
@if($item->status == 'pending')
<span class="badge bg-warning">Pending</span>

@elseif($item->status == 'dipinjam')
<span class="badge bg-success">Dipinjam</span>

@elseif($item->status == 'disetujui')
<span class="badge bg-success">Dipinjam</span>

@elseif($item->status == 'ditolak')
<span class="badge bg-danger">Ditolak</span>

@elseif($item->status == 'dikembalikan')
<span class="badge bg-secondary">Dikembalikan</span>
@endif
</td>

<!-- AKSI -->
<td>

@if($item->status == 'pending')

<form action="{{ route('peminjaman.approve', $item->id) }}" method="POST" class="d-inline">
@csrf
<button class="btn btn-success btn-sm">✅ Setujui</button>
</form>

<form action="{{ route('peminjaman.tolak', $item->id) }}" method="POST" class="d-inline">
@csrf
<button class="btn btn-danger btn-sm">❌ Tolak</button>
</form>

@endif

<form action="{{ route('peminjaman.destroy', $item->id) }}" method="POST" class="d-inline">
@csrf
@method('DELETE')
<button class="btn btn-dark btn-sm"
onclick="return confirm('Yakin ingin menghapus data peminjaman ini?')">
🗑 Hapus
</button>
</form>

</td>

</tr>

@endforeach

</tbody>
</table>

</div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>