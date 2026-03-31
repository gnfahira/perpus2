<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Buku | StrawLibrary</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #fff5f8;
}
</style>
</head>
<body>

@include('user.partials.navbar')

<div class="container-fluid px-4 py-4">

    <a href="{{ route('user.buku') }}" class="btn btn-secondary mb-4">
        ← Kembali
    </a>

    <div class="card shadow p-4">

        <div class="row">

            <div class="col-md-4">
                <img src="{{ asset('cover_buku/'.$buku->cover) }}"
                     class="img-fluid rounded"
                     style="height:300px; object-fit:cover;">
            </div>

            <div class="col-md-8">

                <h3 class="mb-3">{{ $buku->judul }}</h3>

                <p><strong>Penulis:</strong> {{ $buku->penulis }}</p>
                <p><strong>Penerbit:</strong> {{ $buku->penerbit }}</p>
                <p><strong>Tahun Terbit:</strong> {{ $buku->tahun_terbit }}</p>

                <p>
                    <strong>Kategori:</strong>
                    {{ $buku->kategori->nama_kategori ?? '-' }}
                </p>

                <p>
                    <strong>Stok:</strong>

                    @if($buku->stok > 0)
                    <span class="badge bg-success">Tersedia</span>
                    @else
                    <span class="badge bg-danger">Tidak Tersedia</span>
                    @endif
                </p>

                <hr>

                @if($buku->stok > 0)

                <form action="{{ route('user.pinjam',$buku->id) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">
                            📅 Tanggal Pinjam
                        </label>
                        <input type="date"
                               name="tanggal_pinjam"
                               class="form-control"
                               id="tanggal_pinjam"
                               required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            ⏳ Batas Pengembalian
                        </label>
                        <input type="date"
                               name="tanggal_kembali"
                               class="form-control"
                               id="tanggal_kembali"
                               readonly>
                    </div>

                    <button class="btn btn-primary">
                        📚 Pinjam Buku
                    </button>

                </form>

                @else

                <button class="btn btn-secondary" disabled>
                    Stok Habis
                </button>

                @endif

                @if(session('success'))
                <div class="alert alert-warning mt-3">
                    {{ session('success') }}
                </div>
                @endif

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('tanggal_pinjam').addEventListener('change', function(){
    let pinjam = new Date(this.value);
    pinjam.setDate(pinjam.getDate() + 7);
    let kembali = pinjam.toISOString().split('T')[0];
    document.getElementById('tanggal_kembali').value = kembali;
});
</script>

</body>
</html>
