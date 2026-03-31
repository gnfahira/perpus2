<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Buku | Petugas</title>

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

        .table thead {
            background: #ffe3ea;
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
        <a href="{{ route('petugas.buku.index') }}" class="active-menu">📚 Data Buku</a>
        <a href="{{ route('petugas.peminjaman.index') }}">📖 Data Peminjaman</a>
        <a href="{{ route('petugas.pengembalian.index') }}">🔄 Data Pengembalian</a>
        <a href="{{ route('petugas.laporan') }}">📊 Laporan</a> 
    </div>

    <!-- Content -->
    <div class="col-md-10 p-5">

        <h4 class="page-title mb-4">Data Buku</h4>

        <div class="card shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
                <table class="table table-bordered align-middle text-center">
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
        </tr>
    </thead>
    <tbody>
        @foreach($buku as $index => $item)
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
                </span>
            </td>
        </tr>
        @endforeach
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