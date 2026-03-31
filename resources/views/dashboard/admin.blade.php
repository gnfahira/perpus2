<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin | StrawLibrary</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #fff5f8;
        }

        .sidebar {
            height: 100vh;
            background: linear-gradient(180deg, #ff6b8a, #ff4d6d);
            overflow-y: auto;
        }

        .sidebar h5 {
            font-weight: 600;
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
            color: #fff !important;
            font-weight: 500;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 15px 10px;
        }

        .logout-btn:hover {
            background: #ffffff;
            color: #ff4d6d !important;
        }

        .dashboard-title {
            font-weight: 600;
            color: #ff4d6d;
        }

        .stat-card {
            border: none;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 10px 25px rgba(255, 77, 109, 0.15);
        }

        .stat-card h6 {
            font-size: 14px;
            color: #888;
        }

        .stat-card h3 {
            font-weight: 600;
            color: #ff4d6d;
        }

        .icon-circle {
            width: 55px;
            height: 55px;
            background: linear-gradient(135deg, #ff6b8a, #ff4d6d);
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin: 0 auto;
            box-shadow: 0 8px 18px rgba(255, 77, 109, 0.25);
        }

        .stat-hover {
            transition: 0.3s ease;
        }

        .stat-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(255, 77, 109, 0.25);
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 sidebar d-flex flex-column p-0">

            <div>
                <h5 class="text-white text-center py-4">🍓 StrawLibrary</h5>

                <a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a>
                <a href="{{ route('buku.index') }}">📚 Data Buku</a>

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

            <div class="mt-auto pt-3 border-top border-light">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">
                        🚪 Logout
                    </button>
                </form>
            </div>

        </div>

        <!-- Content -->
        <div class="col-md-10 p-5">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="dashboard-title mb-0">
                    Selamat Datang, Admin 👋
                </h4>

                <!-- Tanggal & Jam -->
                <div class="text-end">
                    <div class="fw-semibold text-muted" id="tanggal"></div>
                    <small class="text-muted" id="jam"></small>
                </div>
            </div>

            <div class="row g-4">

                <div class="col-md-3">
                    <div class="card stat-card p-4 text-center h-100 stat-hover">
                        <div class="icon-circle mb-3">📚</div>
                        <h6>Total Buku</h6>
                        <h3>{{ $totalBuku }}</h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card stat-card p-4 text-center h-100 stat-hover">
                        <div class="icon-circle mb-3">👥</div>
                        <h6>Total Anggota</h6>
                        <h3>{{ $totalAnggota }}</h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card stat-card p-4 text-center h-100 stat-hover">
                        <div class="icon-circle mb-3">🗂️</div>
                        <h6>Total Kategori</h6>
                        <h3>{{ $totalKategori }}</h3>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card stat-card p-4 text-center h-100 stat-hover">
                        <div class="icon-circle mb-3">📖</div>
                        <h6>Sedang Dipinjam</h6>
                        <h3>{{ $sedangDipinjam }}</h3>
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Script Tanggal & Jam -->
<script>
function updateTanggalJam() {
    const sekarang = new Date();

    const optionsTanggal = {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    };

    const tanggal = sekarang.toLocaleDateString('id-ID', optionsTanggal);
    const jam = sekarang.toLocaleTimeString('id-ID') + ' WIB';

    document.getElementById('tanggal').innerHTML = tanggal;
    document.getElementById('jam').innerHTML = jam;
}

updateTanggalJam();
setInterval(updateTanggalJam, 1000);
</script>

</body>
</html>