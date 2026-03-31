<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku | StrawLibrary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background:#fff5f8; font-family:'Poppins',sans-serif; }

        .sidebar {
            height:100vh;
            background:linear-gradient(180deg,#ff6b8a,#ff4d6d);
        }

        .sidebar a {
            color:white;
            text-decoration:none;
            display:block;
            padding:12px 20px;
            margin:6px 10px;
            border-radius:8px;
        }

        .sidebar a:hover {
            background:rgba(255,255,255,0.25);
        }

        .page-title {
            color:#ff4d6d;
            font-weight:600;
        }

        .card-custom {
            border:none;
            border-radius:18px;
            box-shadow:0 10px 25px rgba(255,77,109,0.15);
        }

        .btn-pink {
            background:#ff4d6d;
            color:white;
        }

        .btn-pink:hover {
            background:#e63e5c;
            color:white;
        }
    </style>
</head>

<body>

<div class="container-fluid">
<div class="row">

    <!-- Sidebar -->
    <div class="col-md-2 sidebar p-0">
        <h5 class="text-white text-center py-4">🍓 StrawLibrary</h5>
        <a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a>
        <a href="{{ route('buku.index') }}" style="background:white;color:#ff4d6d;font-weight:600;">
            📚 Data Buku
        </a>
    </div>

    <!-- Content -->
    <div class="col-md-10 p-5">

        <h4 class="page-title mb-4">✏ Edit Buku</h4>

        <div class="card card-custom p-4">
            <form action="{{ route('buku.update',$buku->id) }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row mb-3">
                    <div class="col">
                        <label>Judul</label>
                        <input type="text" name="judul"
                               class="form-control"
                               value="{{ $buku->judul }}">
                    </div>

                    <div class="col">
                        <label>Penulis</label>
                        <input type="text" name="penulis"
                               class="form-control"
                               value="{{ $buku->penulis }}">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col">
                        <label>Penerbit</label>
                        <input type="text" name="penerbit"
                               class="form-control"
                               value="{{ $buku->penerbit }}">
                    </div>

                    <div class="col">
                        <label>Tahun Terbit</label>
                        <input type="text" name="tahun_terbit"
                               class="form-control"
                               value="{{ $buku->tahun_terbit }}">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col">
                        <label>Kategori</label>
                        <select name="kategori_id" class="form-control">
                            @foreach($kategori as $item)
                                <option value="{{ $item->id }}"
                                    {{ $buku->kategori_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col">
                        <label>Stok</label>
                        <input type="number" name="stok"
                               class="form-control"
                               value="{{ $buku->stok }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label>Cover</label><br>

                    @if($buku->cover)
                        <img src="{{ asset('cover_buku/'.$buku->cover) }}"
                             width="100"
                             class="mb-2"
                             style="border-radius:10px;">
                    @endif

                    <input type="file" name="cover" class="form-control">
                </div>

                <button type="submit" class="btn btn-pink">
                    Update Buku
                </button>

            </form>
        </div>

    </div>

</div>
</div>

</body>
</html>