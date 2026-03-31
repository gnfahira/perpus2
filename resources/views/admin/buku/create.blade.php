<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku | StrawLibrary</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #fff5f8;
        }

        .sidebar {
            height: 100vh;
            background: linear-gradient(180deg, #ff6b8a, #ff4d6d);
        }

        .sidebar a {
            color: white;
            display: block;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 8px;
            margin: 6px 10px;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.25);
        }

        .card-custom {
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(255, 77, 109, 0.15);
            border: none;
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
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar sama -->
        <div class="col-md-2 sidebar p-0">
            <h5 class="text-white text-center py-4">🍓 StrawLibrary</h5>
            <a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a>
            <a href="{{ route('buku.index') }}" style="background:white;color:#ff4d6d;font-weight:600;">
                📚 Data Buku
            </a>
        </div>

        <!-- Content -->
        <div class="col-md-10 p-5">

            <h4 class="mb-4" style="color:#ff4d6d;">➕ Tambah Buku</h4>

            <div class="card card-custom p-4">

                <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label>Judul Buku</label>
                        <input type="text" name="judul" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Penulis</label>
                        <input type="text" name="penulis" class="form-control" required>
                    </div>

                    <div class="mb-3">
    <label>Penerbit</label>
    <input type="text" name="penerbit" class="form-control" required>
</div>

<div class="mb-3">
    <label>Tahun Terbit</label>
    <input type="text" name="tahun_terbit" class="form-control" required>
</div>

                    <div class="mb-3">
    <label>Kategori</label>
    <select name="kategori_id" class="form-control" required>
        <option value="">-- Pilih Kategori --</option>

        @foreach($kategori as $item)
            <option value="{{ $item->id }}">
                {{ $item->nama_kategori }}
            </option>
        @endforeach

    </select>
</div>

                    <div class="mb-3">
                        <label>Stok</label>
                        <input type="number" name="stok" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Cover Buku</label>
                        <input type="file" name="cover" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-pink">
                        Simpan
                    </button>

                    <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>

                </form>

            </div>

        </div>
    </div>
</div>

</body>
</html>
