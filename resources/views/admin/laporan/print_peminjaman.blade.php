<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Peminjaman | StrawLibrary</title>

<style>
body {
    font-family: 'Arial', sans-serif;
    margin: 20px;
    background: white;
}

.header {
    text-align: center;
    margin-bottom: 30px;
}

.header h2 {
    color: #ff4d6d;
    margin-bottom: 5px;
}

.header h4 {
    margin: 10px 0;
}

.header p {
    margin: 5px 0;
    color: #666;
}

hr {
    border: 2px solid #ff4d6d;
    margin: 20px 0;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table th, table td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: left;
}

table th {
    background: #ffe3ea;
    color: #333;
    font-weight: 600;
}

table tr:nth-child(even) {
    background: #f9f9f9;
}

.badge {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
}

.badge-warning {
    background: #fff3cd;
    color: #856404;
}

.badge-info {
    background: #d1ecf1;
    color: #0c5460;
}

.badge-success {
    background: #d4edda;
    color: #155724;
}

.badge-danger {
    background: #f8d7da;
    color: #721c24;
}

.btn-print {
    background: #ff4d6d;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    margin-bottom: 20px;
}

.btn-print:hover {
    background: #d12f5e;
}

.btn-back {
    background: #6c757d;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    margin-bottom: 20px;
    margin-left: 10px;
    text-decoration: none;
    display: inline-block;
}

.btn-back:hover {
    background: #5a6268;
}

@media print {
    .no-print {
        display: none;
    }
}
</style>

</head>
<body>

<div class="no-print">
    <button onclick="window.print()" class="btn-print">
        🖨 Print Laporan
    </button>
    <a href="{{ route('laporan.index') }}" class="btn-back">
        ← Kembali
    </a>
</div>

<div class="header">
    <h2>🍓 StrawLibrary</h2>
    <h4>Laporan Data Peminjaman</h4>
    <p>Tanggal Cetak: {{ date('d F Y') }}</p>
    <p>Waktu: {{ date('H:i') }} WIB</p>
</div>

<hr>

<table>
<thead>
<tr>
    <th>No</th>
    <th>Nama User</th>
    <th>Judul Buku</th>
    <th>Tanggal Pinjam</th>
    <th>Tanggal Kembali</th>
    <th>Status</th>
</tr>
</thead>
<tbody>
@forelse($peminjaman as $index => $item)
<tr>
    <td>{{ $index+1 }}</td>
    <td>{{ $item->user ? $item->user->name : 'User Dihapus' }}</td>
    <td>{{ $item->buku ? $item->buku->judul : 'Buku Dihapus' }}</td>
    <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') }}</td>
    <td>{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d-m-Y') }}</td>
    <td>
        @if($item->status == 'pending')
            <span class="badge badge-warning">Pending</span>
        @elseif($item->status == 'dipinjam')
            <span class="badge badge-info">Dipinjam</span>
        @elseif($item->status == 'dikembalikan')
            <span class="badge badge-success">Dikembalikan</span>
        @else
            <span class="badge badge-danger">Ditolak</span>
        @endif
    </td>
</tr>
@empty
<tr>
    <td colspan="6" style="text-align: center;">Belum ada data peminjaman</td>
</tr>
@endforelse
</tbody>
</table>

<div style="margin-top: 50px;">
    <p><strong>Total Peminjaman: {{ $peminjaman->count() }}</strong></p>
    <p><strong>Pending: {{ $peminjaman->where('status', 'pending')->count() }}</strong></p>
    <p><strong>Dipinjam: {{ $peminjaman->where('status', 'dipinjam')->count() }}</strong></p>
    <p><strong>Dikembalikan: {{ $peminjaman->where('status', 'dikembalikan')->count() }}</strong></p>
    <p><strong>Ditolak: {{ $peminjaman->where('status', 'ditolak')->count() }}</strong></p>
</div>

<div style="margin-top: 80px; text-align: right;">
    <p>Mengetahui,</p>
    <br><br><br>
    <p>_____________________</p>
    <p>Admin StrawLibrary</p>
</div>

</body>
</html>
