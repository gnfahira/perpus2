<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pengembalian | StrawLibrary</title>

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

        <a href="{{ route('peminjaman.index') }}">
            📖 Data Peminjaman
        </a>

        <!-- ACTIVE -->
        <a href="{{ route('pengembalian.index') }}" class="active-menu">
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

<h4 class="page-title mb-4">🔄 Data Pengembalian</h4>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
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
            <th>Tanggal Dikembalikan</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse($pengembalian as $index => $item)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $item->user ? $item->user->name : 'User Dihapus' }}</td>
            <td>{{ $item->buku ? $item->buku->judul : 'Buku Dihapus' }}</td>
            <td>{{ $item->tanggal_pinjam }}</td>
            <td>{{ $item->tanggal_kembali }}</td>
            <td>{{ $item->updated_at }}</td>

            <td>
                @if($item->status_pengembalian == 'menunggu')
                    <span class="badge bg-warning text-dark">Menunggu Persetujuan</span>
                @elseif($item->status_pengembalian == 'disetujui')
                    <span class="badge bg-success">Disetujui</span>
                @elseif($item->status_pengembalian == 'ditolak')
                    <span class="badge bg-danger">Ditolak</span>
                @else
                    <span class="badge bg-success">Dikembalikan</span>
                @endif
            </td>

            <td>
                @if($item->status_pengembalian == 'menunggu')
                    <div class="d-flex gap-1">
                        <form action="{{ route('pengembalian.approve', $item->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-success btn-sm" onclick="return confirm('Setujui pengembalian buku ini?')">
                                ✓ Setuju
                            </button>
                        </form>
                        <form action="{{ route('pengembalian.tolak', $item->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Tolak pengembalian buku ini?')">
                                ✗ Tolak
                            </button>
                        </form>
                    </div>
                @elseif($item->status_pengembalian == 'disetujui' || $item->status == 'dikembalikan')
                    <form action="{{ route('pengembalian.destroy', $item->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-dark btn-sm"
                        onclick="return confirm('Yakin ingin menghapus data pengembalian ini?')">
                        🗑 Hapus
                        </button>
                    </form>
                @else
                    <span class="text-muted">-</span>
                @endif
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>