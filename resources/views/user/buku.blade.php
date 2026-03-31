<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Buku | StrawLibrary</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #fff5f8;
}

.book-card {
    border-radius: 18px;
    overflow: hidden;
    background: white;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
    transition: 0.3s;
}

.book-card:hover {
    transform: translateY(-5px);
}

.book-img {
    height: 250px;
    object-fit: cover;
}

.book-title {
    font-size: 15px;
    font-weight: 600;
}

.book-badge {
    font-size: 11px;
}
</style>

</head>

<body>

@include('user.partials.navbar')

<div class="container-fluid px-4 py-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h3 style="color:#ff4d6d;font-weight:700;">
            📚 Daftar Buku
        </h3>

        <div style="font-size:14px;color:#666;text-align:right;">
            {{ date('l, d F Y') }} <br>
            {{ date('H:i') }} WIB
        </div>

    </div>

    <div class="row">

        @foreach($buku as $item)

        <div class="col-md-3 mb-4">

            <div class="book-card">

                <a href="{{ route('user.buku.detail', $item->id) }}">
                    <img src="{{ asset('cover_buku/'.$item->cover) }}" class="w-100 book-img">
                </a>

                <div class="p-3 text-center">

                    <div class="book-title mb-2">
                        {{ $item->judul }}
                    </div>

                    <form action="{{ route('user.favorit',$item->id) }}" method="POST">
                        @csrf

                        <button type="submit" style="border:none;background:none;">

                            @if(in_array($item->id, $favoritUser))
                            <i class="bi bi-heart-fill" style="color:red;font-size:20px;"></i>
                            @else
                            <i class="bi bi-heart" style="color:gray;font-size:20px;"></i>
                            @endif

                            <span class="badge bg-success book-badge">
                                Tersedia
                            </span>

                        </button>

                    </form>

                </div>

            </div>

        </div>

        @endforeach

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
