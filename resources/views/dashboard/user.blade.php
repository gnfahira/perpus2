<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard | StrawLibrary</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #fff5f8;
}

.stat-card {
    background: white;
    border-radius: 16px;
    padding: 24px 20px;
    box-shadow: 0 4px 20px rgba(255,77,109,0.1);
    transition: 0.3s;
    border: none;
    height: 100%;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(255,77,109,0.2);
}

.stat-icon {
    width: 55px;
    height: 55px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    margin-bottom: 15px;
}

.stat-number {
    font-size: 32px;
    font-weight: 700;
    line-height: 1;
    margin-bottom: 5px;
}

.stat-label {
    font-size: 13px;
    color: #888;
    font-weight: 500;
}

.icon-pink { background: #ffe3ea; }
.icon-orange { background: #fff3e0; }
.icon-red { background: #fde8e8; }
.icon-purple { background: #ede7f6; }

.text-pink { color: #ff4d6d; }
.text-orange { color: #ff9800; }
.text-red { color: #e53935; }
.text-purple { color: #7c4dff; }
</style>
</head>

<body>

@include('user.partials.navbar')

<div class="container-fluid px-4 py-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 style="color:#ff4d6d;font-weight:700;margin-bottom:2px;">
                Selamat Datang, {{ Auth::user()->name }} 👋
            </h4>
            <small class="text-muted">Berikut ringkasan aktivitas peminjaman kamu</small>
        </div>
        <div style="color:#888;font-size:13px;text-align:right;">
            <div id="tanggal"></div>
            <div id="jam" style="color:#ff4d6d;font-weight:600;font-size:16px;"></div>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show py-2">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- STAT CARDS -->
    <div class="row g-3">

        <!-- Sedang Dipinjam -->
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon icon-pink">📚</div>
                <div class="stat-number text-pink">{{ $dipinjam }}</div>
                <div class="stat-label">Sedang Dipinjam</div>
            </div>
        </div>

        <!-- Jatuh Tempo -->
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon icon-orange">⏳</div>
                <div class="stat-number text-orange">{{ $jatuhTempo }}</div>
                <div class="stat-label">Akan Jatuh Tempo</div>
            </div>
        </div>

        <!-- Ditolak -->
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon icon-red">❌</div>
                <div class="stat-number text-red">{{ $ditolak }}</div>
                <div class="stat-label">Peminjaman Ditolak</div>
            </div>
        </div>

        <!-- Favorit -->
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon icon-purple">❤️</div>
                <div class="stat-number text-purple">{{ $totalFavorit }}</div>
                <div class="stat-label">Buku Difavoritkan</div>
            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function updateWaktu() {
    const now = new Date();
    document.getElementById('tanggal').innerText = now.toLocaleDateString('id-ID', { weekday:'long', day:'numeric', month:'long', year:'numeric' });
    document.getElementById('jam').innerText = now.toLocaleTimeString('id-ID');
}
setInterval(updateWaktu, 1000);
updateWaktu();
</script>

</body>
</html>
