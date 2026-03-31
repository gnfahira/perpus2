<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Lengkap | StrawLibrary</title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; background: white; font-size: 12px; }
.header { text-align: center; margin-bottom: 20px; }
.header h2 { color: #ff4d6d; margin-bottom: 5px; }
.header p { margin: 3px 0; color: #666; }
hr { border: 2px solid #ff4d6d; margin: 15px 0; }
h5 { color: #ff4d6d; margin: 20px 0 8px 0; font-size: 14px; border-bottom: 1px solid #ff4d6d; padding-bottom: 5px; }
table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
table th, table td { border: 1px solid #ddd; padding: 7px 10px; text-align: left; }
table th { background: #ffe3ea; font-weight: 600; }
table tr:nth-child(even) { background: #f9f9f9; }
.badge { padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: 600; }
.badge-warning { background: #fff3cd; color: #856404; }
.badge-info { background: #d1ecf1; color: #0c5460; }
.badge-success { background: #d4edda; color: #155724; }
.badge-danger { background: #f8d7da; color: #721c24; }
.btn-print { background: #ff4d6d; color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; margin-bottom: 20px; }
.btn-back { background: #6c757d; color: white; padding: 10px 20px; border: none; border-radius: 8px; text-decoration: none; display: inline-block; margin-left: 10px; font-size: 14px; }
@media print {
    .no-print { display: none; }
    body { margin: 0; }
    @page { margin: 1cm; }
}
</style>
</head>
<body>

<div class="no-print">
    <button onclick="window.print()" class="btn-print">🖨 Print</button>
    <a href="{{ route('laporan.index') }}" class="btn-back">← Kembali</a>
</div>

<div class="header">
    <h2>🍓 StrawLibrary</h2>
    <h3 style="margin:5px 0;">Laporan Lengkap Perpustakaan</h3>
    <p>Tanggal Cetak: {{ date('d F Y') }} | Waktu: {{ date('H:i') }} WIB</p>
</div>

<hr>

<!-- DATA BUKU -->
<h5>📚 Data Buku</h5>
<table>
<thead>
<tr><th>No</th><th>Judul</th><th>Penulis</th><th>Penerbit</th><th>Stok</th></tr>
</thead>
<tbody>
@forelse($buku as $i => $item)
<tr>
    <td>{{ $i+1 }}</td>
    <td>{{ $item->judul }}</td>
    <td>{{ $item->penulis }}</td>
    <td>{{ $item->penerbit }}</td>
    <td>{{ $item->stok }}</td>
</tr>
@empty
<tr><td colspan="5" style="text-align:center;">Belum ada data</td></tr>
@endforelse
</tbody>
</table>

<!-- DATA PETUGAS -->
<h5>👮 Data Petugas</h5>
<table>
<thead>
<tr><th>No</th><th>Nama</th><th>Email</th><th>Terakhir Login</th></tr>
</thead>
<tbody>
@forelse($petugas as $i => $item)
<tr>
    <td>{{ $i+1 }}</td>
    <td>{{ $item->name }}</td>
    <td>{{ $item->email }}</td>
    <td>{{ $item->last_login_at ? \Carbon\Carbon::parse($item->last_login_at)->format('d-m-Y H:i') : 'Belum pernah login' }}</td>
</tr>
@empty
<tr><td colspan="4" style="text-align:center;">Belum ada data</td></tr>
@endforelse
</tbody>
</table>

<!-- DATA USER -->
<h5>👥 Data User</h5>
<table>
<thead>
<tr><th>No</th><th>Nama</th><th>Email</th><th>Terakhir Login</th></tr>
</thead>
<tbody>
@forelse($users as $i => $item)
<tr>
    <td>{{ $i+1 }}</td>
    <td>{{ $item->name }}</td>
    <td>{{ $item->email }}</td>
    <td>{{ $item->last_login_at ? \Carbon\Carbon::parse($item->last_login_at)->format('d-m-Y H:i') : 'Belum pernah login' }}</td>
</tr>
@empty
<tr><td colspan="4" style="text-align:center;">Belum ada data</td></tr>
@endforelse
</tbody>
</table>

<!-- DATA PEMINJAMAN -->
<h5>📖 Data Peminjaman</h5>
<table>
<thead>
<tr><th>No</th><th>Nama User</th><th>Judul Buku</th><th>Tanggal Pinjam</th><th>Tanggal Kembali</th><th>Status</th></tr>
</thead>
<tbody>
@forelse($peminjaman as $i => $item)
<tr>
    <td>{{ $i+1 }}</td>
    <td>{{ $item->user ? $item->user->name : 'User Dihapus' }}</td>
    <td>{{ $item->buku ? $item->buku->judul : 'Buku Dihapus' }}</td>
    <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') }}</td>
    <td>{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y') }}</td>
    <td>
        @if($item->status == 'pending') <span class="badge badge-warning">Pending</span>
        @elseif($item->status == 'dipinjam') <span class="badge badge-info">Dipinjam</span>
        @elseif($item->status == 'dikembalikan') <span class="badge badge-success">Dikembalikan</span>
        @else <span class="badge badge-danger">Ditolak</span>
        @endif
    </td>
</tr>
@empty
<tr><td colspan="6" style="text-align:center;">Belum ada data</td></tr>
@endforelse
</tbody>
</table>

<!-- DATA PENGEMBALIAN -->
<h5>🔄 Data Pengembalian</h5>
<table>
<thead>
<tr><th>No</th><th>Nama User</th><th>Judul Buku</th><th>Tanggal Pinjam</th><th>Tanggal Dikembalikan</th></tr>
</thead>
<tbody>
@forelse($pengembalian as $i => $item)
<tr>
    <td>{{ $i+1 }}</td>
    <td>{{ $item->user ? $item->user->name : 'User Dihapus' }}</td>
    <td>{{ $item->buku ? $item->buku->judul : 'Buku Dihapus' }}</td>
    <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') }}</td>
    <td>{{ $item->tanggal_pengembalian ? \Carbon\Carbon::parse($item->tanggal_pengembalian)->format('d-m-Y') : '-' }}</td>
</tr>
@empty
<tr><td colspan="5" style="text-align:center;">Belum ada data</td></tr>
@endforelse
</tbody>
</table>

<div style="margin-top:40px;text-align:right;">
    <p>Mengetahui,</p>
    <br><br><br>
    <p>_____________________</p>
    <p>Admin StrawLibrary</p>
</div>

</body>
</html>
