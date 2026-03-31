<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data User | StrawLibrary</title>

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

        .card-custom {
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(255, 77, 109, 0.15);
        }

        .table thead {
            background: #ffe3ea;
        }

        .badge-pink {
            background: #ff4d6d;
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

            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('buku.index') }}">Data Buku</a>

            <!-- Dropdown Anggota -->
            <a data-bs-toggle="collapse" href="#anggotaMenu" role="button">
                Anggota ▼
            </a>

            <div class="collapse show" id="anggotaMenu">
                <a href="{{ route('user.index') }}" class="active-menu">
                    • Data User
                </a>
                <a href="{{ route('petugas.index') }}">
                    • Data Petugas
                </a>
            </div>

            <a href="{{ route('kategori.index') }}">Data Kategori</a>
            <a href="{{ route('peminjaman.index') }}">Data Peminjaman</a>
            <a href="{{ route('pengembalian.index') }}">Data Pengembalian</a>
            <a href="{{ route('ulasan.index') }}">Data Ulasan</a>
            <a href="{{ route('laporan.index') }}">Laporan</a>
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

        <h4 class="page-title mb-4">👤 Data User</h4>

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

        <div class="card card-custom p-4">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Terakhir Login</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($user as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->email }}</td>
                        <td>
                            @if($item->last_login_at)
                                <span class="badge badge-pink">
                                    {{ $item->last_login_at }}
                                </span>
                            @else
                                Belum pernah login
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('user.destroy', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" 
                                    onclick="return confirm('Yakin ingin menghapus user {{ $item->name }}? Semua data terkait akan ikut terhapus.')">
                                    🗑 Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            Belum ada data user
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