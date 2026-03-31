<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Petugas | StrawLibrary</title>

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

<h4 class="page-title mb-4">➕ Tambah Petugas Baru</h4>

<div class="card p-4 shadow-sm" style="max-width: 600px;">

<form action="{{ route('petugas.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
            value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
            value="{{ old('email') }}" placeholder="email@example.com" required>
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
            placeholder="Minimal 6 karakter" required>
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" class="form-control" 
            placeholder="Ulangi password" required>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-danger">
            💾 Simpan
        </button>
        <a href="{{ route('petugas.index') }}" class="btn btn-secondary">
            ← Kembali
        </a>
    </div>

</form>

</div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
