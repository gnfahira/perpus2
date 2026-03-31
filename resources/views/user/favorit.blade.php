<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Buku Favorit | StrawLibrary</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #fff5f8;
}

.favorit-card {
    border-radius: 18px;
    overflow: hidden;
    background: white;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
    transition: 0.3s;
}

.favorit-card:hover {
    transform: translateY(-5px);
}

.favorit-img {
    height: 250px;
    object-fit: cover;
}

.page-title {
    color: #ff4d6d;
    font-weight: 700;
}
</style>

</head>

<body>

@include('user.partials.navbar')

<div class="container-fluid px-4 py-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 class="page-title">
            ❤️ Buku Favorit Saya
        </h3>

        <div style="font-size:14px;color:#666;text-align:right;">
            {{ date('l, d F Y') }} <br>
            {{ date('H:i') }} WIB
        </div>

    </div>

    <div class="row">

        @forelse($favorit as $item)

        <div class="col-md-3 mb-4">

            <div class="favorit-card">

                <a href="{{ route('user.buku.detail',$item->buku->id) }}">
                    <img src="{{ asset('cover_buku/'.$item->buku->cover) }}" class="w-100 favorit-img">
                </a>

                <div class="p-3 text-center">

                    <h6 class="fw-bold">
                        {{ $item->buku->judul }}
                    </h6>

                    <p class="text-muted" style="font-size:13px;">
                        {{ $item->buku->penulis ?? 'Penulis tidak tersedia' }}
                    </p>

                    <form action="{{ route('user.favorit',$item->buku->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="bi bi-heart-fill"></i> Hapus Favorit
                        </button>
                    </form>

                </div>

            </div>

        </div>

        @empty

        <div class="text-center mt-5">

            <i class="bi bi-heart" style="font-size:80px;color:#ff9fb2;"></i>

            <h5 class="mt-3 text-muted">
                Belum ada buku favorit
            </h5>

            <p class="text-muted">
                Klik ❤️ pada buku untuk menambahkannya ke favorit
            </p>

        </div>

        @endforelse

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
