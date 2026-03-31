<!DOCTYPE html>
<html>
<head>
    <title>Data Kategori</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
body {
    background:#fff5f8;
    font-family:'Poppins', sans-serif;
}

/* SIDEBAR */
.sidebar {
    height:100vh;
    background:linear-gradient(180deg,#ff6b8a,#ff4d6d);
    overflow-y:auto;
}

.sidebar a{
    color:white;
    text-decoration:none;
    display:block;
    padding:12px 20px;
    margin:6px 10px;
    border-radius:8px;
    transition:0.2s;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.25);
}

.sidebar .collapse a{
    font-size:14px;
    padding-left:30px;
}

.active-menu{
    background:white !important;
    color:#ff4d6d !important;
    font-weight:600;
}

.logout-btn{
    background:rgba(255,255,255,0.15);
    border:none;
    width:90%;
    text-align:left;
    color:#fff;
    padding:12px 20px;
    border-radius:8px;
    margin:15px 10px;
}

.logout-btn:hover{
    background:white;
    color:#ff4d6d;
}

.page-title{
    color:#ff4d6d;
    font-weight:600;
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

        <a href="{{ route('admin.dashboard') }}">🏠 Dashboard</a>

        <a href="{{ route('buku.index') }}">📚 Data Buku</a>

        <!-- Dropdown Anggota -->
        <a data-bs-toggle="collapse" href="#anggotaMenu">
            👥 Anggota ▼
        </a>

        <div class="collapse" id="anggotaMenu">
            <a href="{{ route('user.index') }}">• Data User</a>
            <a href="{{ route('petugas.index') }}">• Data Petugas</a>
        </div>

        <!-- ACTIVE -->
        <a href="{{ route('kategori.index') }}" class="active-menu">
            📂 Data Kategori
        </a>

        <a href="{{ route('peminjaman.index') }}">📖 Data Peminjaman</a>

        <a href="{{ route('pengembalian.index') }}">🔄 Data Pengembalian</a>

        <a href="{{ route('ulasan.index') }}">⭐ Data Ulasan</a>

        <a href="{{ route('laporan.index') }}">📊 Laporan</a>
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

    <h4 class="page-title mb-4">📂 Data Kategori</h4>

    <a href="{{ route('kategori.create') }}" class="btn btn-danger mb-3">
        + Tambah Kategori
    </a>

    <div class="card p-4 shadow-sm rounded-4">
        <table class="table table-bordered align-middle">
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th width="200">Aksi</th>
            </tr>

            @foreach($kategori as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->nama_kategori }}</td>
                <td>
                    <a href="{{ route('kategori.edit',$item->id) }}" 
                       class="btn btn-warning btn-sm">
                       Edit
                    </a>

                    <form action="{{ route('kategori.destroy',$item->id) }}" 
                          method="POST" 
                          style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                onclick="return confirm('Yakin hapus kategori?')" 
                                class="btn btn-danger btn-sm">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach

        </table>
    </div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>