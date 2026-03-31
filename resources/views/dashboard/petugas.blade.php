<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Petugas | StrawLibrary</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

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

        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            margin: 6px 10px;
            border-radius: 8px;
            transition: 0.2s;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.25);
        }

        .active-menu {
            background: white !important;
            color: #ff4d6d !important;
            font-weight: 600;
        }

        .logout-btn {
            background: rgba(255,255,255,0.15);
            border: none;
            width: 90%;
            text-align: left;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 15px 10px;
        }

        .logout-btn:hover {
            background: white;
            color: #ff4d6d;
        }

        .page-title {
            font-weight: 600;
            color: #ff4d6d;
        }

        .stat-card {
            border: none;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 10px 25px rgba(255,77,109,0.15);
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
            box-shadow: 0 8px 18px rgba(255,77,109,0.25);
        }

        .stat-hover {
            transition: 0.3s ease;
        }

        .stat-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(255,77,109,0.25);
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar d-flex flex-column p-0">

            <div>
                <h5 class="text-white text-center py-4">🍓 StrawLibrary</h5>

                <a href="{{ route('petugas.dashboard') }}"
   class="{{ request()->routeIs('petugas.dashboard') ? 'active-menu' : '' }}">
   🏠 Dashboard
</a>

<a href="{{ route('petugas.buku.index') }}"
   class="{{ request()->routeIs('petugas.buku.index') ? 'active-menu' : '' }}">
   📚 Data Buku
</a>

<a href="{{ route('petugas.peminjaman.index') }}"
   class="{{ request()->routeIs('peminjaman.*') ? 'active-menu' : '' }}">
   📖 Data Peminjaman
</a>

<a href="{{ route('petugas.pengembalian.index') }}"
   class="{{ request()->routeIs('pengembalian.*') ? 'active-menu' : '' }}">
   🔄 Data Pengembalian
</a>

<a href="{{ route('petugas.laporan') }}"
   class="{{ request()->routeIs('petugas.laporan.*') ? 'active-menu' : '' }}">
   📊 Laporan
</a>

            </div>

            <!-- Logout -->
            <div class="mt-auto pt-3 border-top border-light">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">
                        🚪 Logout
                    </button>
                </form>
            </div>

        </div>

        <!-- CONTENT -->
        <div class="col-md-10 p-5">

        <h4 class="page-title">Selamat Datang, Petugas 👋</h4>

<div class="d-flex justify-content-between align-items-center mt-2 mb-4">
    <div>
        <small class="text-muted">Hari & Tanggal</small>
        <div id="tanggal" class="fw-semibold"></div>
    </div>
    <div class="text-end">
        <small class="text-muted">Jam Sekarang</small>
        <div id="jam" class="fw-semibold text-danger"></div>
    </div>
</div>
            <div class="row g-4">

                <!-- Total Buku -->
                <div class="col-md-4">
                    <div class="card stat-card p-4 text-center stat-hover">
                        <div class="icon-circle mb-3">📚</div>
                        <h6>Total Buku</h6>
                        <h3>{{ $totalBuku }}</h3>
                    </div>
                </div>

                <!-- Total Anggota -->
                <div class="col-md-4">
                    <div class="card stat-card p-4 text-center stat-hover">
                        <div class="icon-circle mb-3">👥</div>
                        <h6>Total Anggota</h6>
                        <h3>{{ $totalAnggota }}</h3>
                    </div>
                </div>

                <!-- Buku Dipinjam -->
                <div class="col-md-4">
                    <div class="card stat-card p-4 text-center stat-hover">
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
<script>
function updateJam() {
    const now = new Date();

    const options = { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    };

    document.getElementById('tanggal').innerHTML =
        now.toLocaleDateString('id-ID', options);

    document.getElementById('jam').innerHTML =
        now.toLocaleTimeString('id-ID');
}

setInterval(updateJam, 1000);
updateJam();
</script>
</body>
</html>