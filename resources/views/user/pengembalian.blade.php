<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pengembalian Buku | StrawLibrary</title>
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

.table thead {
    background: #ffe3ea;
}

.table img {
    border-radius: 6px;
}

@media print {
    .no-print {
        display: none;
    }
    body {
        background: white;
    }
    .page-card {
        box-shadow: none;
    }
}
</style>

</head>
<body>

@include('user.partials.navbar')

<div class="container-fluid px-4 py-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h4 style="color:#ff4d6d;font-weight:700;">
            🔄 Data Pengembalian
        </h4>

        <div style="font-size:14px;color:#666;text-align:right;">
            {{ date('l, d F Y') }} <br>
            {{ date('H:i') }} WIB
        </div>

    </div>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <div class="page-card p-3">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                <tr>
                    <th>No</th>
                    <th>Cover</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Batas Kembali</th>
                    <th>Tanggal Dikembalikan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
                </thead>

                <tbody>

                @forelse($pengembalian as $index => $item)

                <tr>

                    <td>{{ $index+1 }}</td>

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
                        @if($item->tanggal_pengembalian)
                            {{ \Carbon\Carbon::parse($item->tanggal_pengembalian)->format('d/m/Y') }}
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>

                    <td>
                        <span class="badge bg-success">Dikembalikan</span>
                    </td>

                    <td>
                        @if($item->buku)
                            @php
                                $sudahUlasan = $item->buku->ulasans->where('user_id', auth()->id())->first();
                            @endphp

                            <div class="d-flex gap-1">
                                @if($sudahUlasan)
                                    <span class="badge bg-secondary">Sudah Diulas</span>
                                @else
                                    <a href="{{ route('user.ulasan.create', $item->buku_id) }}" class="btn btn-warning btn-sm">
                                        ⭐ Beri Ulasan
                                    </a>
                                @endif

                                <button onclick="printPengembalian{{ $item->id }}()" class="btn btn-info btn-sm">
                                    🖨 Cetak
                                </button>
                            </div>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="8" class="text-center">
                        Belum ada data pengembalian
                    </td>
                </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@foreach($pengembalian as $item)
<!-- Hidden Print Section untuk setiap item -->
<div id="printSection{{ $item->id }}" style="display:none;">
    <div style="text-align:center;margin-bottom:30px;">
        <h2 style="color:#ff4d6d;margin-bottom:5px;">🍓 StrawLibrary</h2>
        <h4>Bukti Pengembalian Buku</h4>
        <p>Tanggal Cetak: {{ date('d F Y') }} | {{ date('H:i') }} WIB</p>
        <hr style="border:2px solid #ff4d6d;margin:20px 0;">
    </div>

    <div style="text-align:center;margin:20px 0;">
        @if($item->buku && $item->buku->cover)
        <img src="{{ asset('cover_buku/'.$item->buku->cover) }}" style="max-width:200px;border:2px solid #ddd;border-radius:8px;">
        @endif
    </div>

    <div style="border:2px solid #ff4d6d;padding:25px;border-radius:10px;margin:20px auto;max-width:600px;">
        <table style="width:100%;border-collapse:collapse;">
            <tr>
                <td style="padding:10px;font-weight:bold;width:200px;">Nama Peminjam:</td>
                <td style="padding:10px;">{{ auth()->user()->name }}</td>
            </tr>
            <tr>
                <td style="padding:10px;font-weight:bold;">Judul Buku:</td>
                <td style="padding:10px;">{{ $item->buku ? $item->buku->judul : '-' }}</td>
            </tr>
            <tr>
                <td style="padding:10px;font-weight:bold;">Tanggal Pinjam:</td>
                <td style="padding:10px;">{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d F Y') }}</td>
            </tr>
            <tr>
                <td style="padding:10px;font-weight:bold;">Tanggal Dikembalikan:</td>
                <td style="padding:10px;">{{ $item->tanggal_pengembalian ? \Carbon\Carbon::parse($item->tanggal_pengembalian)->format('d F Y') : '-' }}</td>
            </tr>
        </table>
    </div>

    <div style="background:#d4edda;color:#155724;padding:20px;border-radius:8px;text-align:center;font-weight:bold;font-size:18px;margin:30px auto;max-width:600px;border:2px solid #28a745;">
        ✓ BUKU TELAH DIKEMBALIKAN
    </div>

    <div style="margin-top:60px;text-align:right;max-width:600px;margin-left:auto;margin-right:auto;">
        <p>Mengetahui,</p>
        <br><br><br>
        <p>_____________________</p>
        <p>Petugas Perpustakaan</p>
    </div>
</div>

<script>
function printPengembalian{{ $item->id }}() {
    var printContents = document.getElementById('printSection{{ $item->id }}').innerHTML;
    var originalContents = document.body.innerHTML;
    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
    location.reload();
}
</script>
@endforeach

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
