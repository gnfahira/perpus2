<!DOCTYPE html>
<html>
<head>
    <title>Edit Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#fff5f8">

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 d-flex flex-column p-0"
             style="height:100vh;background:linear-gradient(180deg,#ff6b8a,#ff4d6d);">

            <h5 class="text-white text-center py-4">🍓 StrawLibrary</h5>

            <a href="{{ route('admin.dashboard') }}" 
               class="text-white p-2 text-decoration-none">
               🏠 Dashboard
            </a>

            <a href="{{ route('buku.index') }}" 
               class="text-white p-2 text-decoration-none">
               📚 Data Buku
            </a>

            <!-- Active -->
            <a href="{{ route('kategori.index') }}"
               style="background:white;color:#ff4d6d;font-weight:600;padding:12px 20px;margin:6px 10px;border-radius:8px;text-decoration:none;">
               📂 Data Kategori
            </a>

        </div>

        <!-- Content -->
        <div class="col-md-10 p-5">

            <h4 style="color:#ff4d6d;">✏️ Edit Kategori</h4>

            <div class="card p-4 shadow-sm">

                <form action="{{ route('kategori.update',$kategori->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text"
                               name="nama_kategori"
                               value="{{ $kategori->nama_kategori }}"
                               class="form-control"
                               required>
                    </div>

                    <button type="submit" class="btn btn-danger">
                        Update
                    </button>

                    <a href="{{ route('kategori.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>

                </form>

            </div>

        </div>
    </div>
</div>

</body>
</html>