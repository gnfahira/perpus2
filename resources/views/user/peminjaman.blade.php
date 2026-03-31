<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Peminjaman Saya | StrawLibrary</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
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

    <h4 class="mb-4 text-danger">Peminjaman Saya</h4>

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

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead class="table-danger">
                <tr>
                    <th>No</th>
                    <th>Cover</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Aksi</th>
                    <th>Status</th>
                </tr>
                </thead>

                <tbody>

                @forelse($peminjaman as $index => $item)

                <tr>

                    <td>{{ $index + 1 }}</td>

                    <td>
                        @if($item->buku && $item->buku->cover)
                        <img src="{{ asset('cover_buku/'.$item->buku->cover) }}" width="60">
                        @else
                        <span class="text-muted">Tidak ada</span>
                        @endif
                    </td>

                    <td>{{ $item->buku ? $item->buku->judul : 'Buku Dihapus' }}</td>

                    <td>{{ $item->tanggal_pinjam }}</td>

                    <td>{{ $item->tanggal_kembali }}</td>

                    <td>
                        @if($item->status_pengembalian == 'menunggu')
                            <span class="badge bg-warning text-dark">Menunggu Persetujuan</span>
                        @elseif($item->status_pengembalian == 'ditolak')
                            <form action="{{ route('user.kembalikan',$item->id) }}" method="POST">
                                @csrf
                                <button class="btn btn-danger btn-sm">
                                    Kembalikan Lagi
                                </button>
                            </form>
                        @elseif($item->status == 'ditolak')
                            <span class="text-muted">-</span>
                        @else
                            <form action="{{ route('user.kembalikan',$item->id) }}" method="POST">
                                @csrf
                                <button class="btn btn-danger btn-sm">
                                    Kembalikan
                                </button>
                            </form>
                        @endif
                    </td>

                    <td>
                        @if($item->status == 'ditolak')
                            <span class="badge bg-danger">Ditolak Admin</span>
                        @elseif($item->status_pengembalian == 'menunggu')
                            <span class="badge bg-warning">Menunggu Persetujuan</span>
                        @elseif($item->status_pengembalian == 'ditolak')
                            <span class="badge bg-danger">Ditolak</span>
                        @else
                            <span class="badge bg-success">Dipinjam</span>
                        @endif
                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="7" class="text-center">
                        Belum ada buku yang dipinjam
                    </td>
                </tr>

                @endforelse

                </tbody>

            </table>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
