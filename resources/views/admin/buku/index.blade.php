<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Buku | StrawLibrary</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #fff5f8;
        }

        /* Sidebar */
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
            padding-left: 25px;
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
            background: #ffffff;
            color: #ff4d6d;
        }

        /* Content */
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

        .btn-pink {
            background: #ff4d6d;
            color: white;
            border-radius: 10px;
        }

        .btn-pink:hover {
            background: #e63e5c;
            color: white;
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

        <!-- SIDEBAR SAMA PERSIS -->
        <div class="col-md-2 sidebar d-flex flex-column p-0">

            <div>
                <h5 class="text-white text-center py-4">🍓 StrawLibrary</h5>

                <a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a>

                <!-- Active menu -->
                <a href="{{ route('buku.index') }}" style="background:white; color:#ff4d6d; font-weight:600;">
                    📚 Data Buku
                </a>

                <!-- Anggota -->
                <a data-bs-toggle="collapse" href="#anggotaMenu" role="button">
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
                <a href="{{ route('laporan.index') }}">📊 Laporan</a>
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
                <h4 class="page-title">📚 Data Buku</h4>

                <a href="{{ route('buku.create') }}" class="btn btn-pink">
                    + Tambah Buku
                </a>
            </div>

            <div class="card card-custom p-4">
    <div class="table-responsive">
        <table class="table align-middle table-bordered">

            <thead>
                <tr>
                    <th>Cover</th>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun Terbit</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($buku as $index => $item)
                <tr>

                    <td>
                        @if($item->cover)
                            <img src="{{ asset('cover_buku/'.$item->cover) }}"
                                 width="60"
                                 class="img-thumbnail"
                                 style="border-radius:8px;">
                        @else
                            -
                        @endif
                    </td>

                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>{{ $item->penulis }}</td>
                    <td>{{ $item->penerbit }}</td>
                    <td>{{ $item->tahun_terbit }}</td>

                    <td>
                        <span class="badge bg-danger">
                            {{ optional($item->kategori)->nama_kategori ?? '-' }}
                        </span>
                    </td>

                    <td>{{ $item->stok }}</td>

                    <td>
                        <a href="{{ route('buku.edit',$item->id) }}"
                           class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        <form action="{{ route('buku.destroy',$item->id) }}"
                              method="POST"
                              class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Yakin hapus buku?')">
                                Hapus
                            </button>
                        </form>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center">
                        Belum ada data buku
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

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
