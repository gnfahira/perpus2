<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Beri Ulasan | StrawLibrary</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #fff5f8;
}

.page-card {
    background: white;
    border-radius: 18px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
}

.rating-stars {
    font-size: 2rem;
    cursor: pointer;
}

.rating-stars .star {
    color: #ddd;
    transition: color 0.2s;
}

.rating-stars .star.active,
.rating-stars .star:hover {
    color: #ffc107;
}
</style>

</head>
<body>

@include('user.partials.navbar')

<div class="container-fluid px-4 py-4">

    <h4 style="color:#ff4d6d;font-weight:700;" class="mb-4">
        ⭐ Beri Ulasan untuk Buku
    </h4>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif

    <div class="page-card p-4">

        <div class="row">
            <div class="col-md-3 text-center">
                @if($buku->cover)
                <img src="{{ asset('cover_buku/'.$buku->cover) }}" class="img-fluid rounded" style="max-height: 300px;">
                @endif
            </div>

            <div class="col-md-9">
                <h5 class="mb-3">{{ $buku->judul }}</h5>
                <p class="text-muted">{{ $buku->penulis }}</p>

                <form action="{{ route('user.ulasan.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="buku_id" value="{{ $buku->id }}">

                    <div class="mb-3">
                        <label class="form-label">Rating</label>
                        <div class="rating-stars" id="rating-stars">
                            <span class="star" data-value="1">★</span>
                            <span class="star" data-value="2">★</span>
                            <span class="star" data-value="3">★</span>
                            <span class="star" data-value="4">★</span>
                            <span class="star" data-value="5">★</span>
                        </div>
                        <input type="hidden" name="rating" id="rating-input" required>
                        <small class="text-danger">@error('rating') {{ $message }} @enderror</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ulasan</label>
                        <textarea name="komentar" class="form-control" rows="5" placeholder="Tulis ulasan Anda tentang buku ini..." required>{{ old('komentar') }}</textarea>
                        <small class="text-danger">@error('komentar') {{ $message }} @enderror</small>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-danger">
                            Kirim Ulasan
                        </button>
                        <a href="{{ route('user.pengembalian') }}" class="btn btn-secondary">
                            Kembali
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Rating stars functionality
const stars = document.querySelectorAll('.star');
const ratingInput = document.getElementById('rating-input');

stars.forEach(star => {
    star.addEventListener('click', function() {
        const value = this.getAttribute('data-value');
        ratingInput.value = value;

        stars.forEach(s => {
            if(s.getAttribute('data-value') <= value) {
                s.classList.add('active');
            } else {
                s.classList.remove('active');
            }
        });
    });

    star.addEventListener('mouseover', function() {
        const value = this.getAttribute('data-value');
        stars.forEach(s => {
            if(s.getAttribute('data-value') <= value) {
                s.style.color = '#ffc107';
            } else {
                s.style.color = '#ddd';
            }
        });
    });
});

document.querySelector('.rating-stars').addEventListener('mouseout', function() {
    const currentValue = ratingInput.value;
    stars.forEach(s => {
        if(currentValue && s.getAttribute('data-value') <= currentValue) {
            s.style.color = '#ffc107';
        } else {
            s.style.color = '#ddd';
        }
    });
});
</script>

</body>
</html>
