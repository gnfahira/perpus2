<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Petugas | StrawLibrary</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #fff5f8;
            font-family: 'Poppins', sans-serif;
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
            background: #fff;
            color: #ff4d6d;
        }

        .page-title {
            color: #ff4d6d;
            font-weight: 600;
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

        <!-- Anggota Dropdown (Active) -->
        <a data-bs-toggle="collapse" href="#anggotaMenu" role="button">
            👥 Anggota ▼
        </a>

        <div class="collapse show" id="anggotaMenu">
            <a href="{{ route('petugas.index') }}" class="active-menu">
                • Data Petugas
            </a>
            <a href="{{ route('user.index') }}">
                • Data User
            </a>
        </div>

        <a href="{{ route('kategori.index') }}">
            📂 Data Kategori
        </a>

        <a href="{{ route('peminjaman.index') }}">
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

<h4 class="page-title mb-4">👩‍💼 Data Petugas</h4>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="mb-3">
    <a href="{{ route('petugas.create') }}" class="btn btn-danger">
        ➕ Tambah Petugas
    </a>
</div>

<div class="card p-4 shadow-sm">
<table class="table table-bordered align-middle">

<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Status Login</th>
</tr>

@forelse($petugas as $index => $item)
<tr>
    <td>{{ $index + 1 }}</td>
    <td>{{ $item->name }}</td>
    <td>{{ $item->email }}</td>
    <td>
        @if($item->last_login_at)
            <span class="badge bg-success">
                Petugas Login ke Website
            </span>
        @else
            <span class="badge bg-secondary">
                Belum Pernah Login
            </span>
        @endif
    </td>
</tr>
@empty
<tr>
    <td colspan="4" class="text-center">
        Tidak ada data petugas
    </td>
</tr>
@endforelse

</table>
</div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>