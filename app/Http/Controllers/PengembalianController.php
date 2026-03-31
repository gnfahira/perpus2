<?php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index()
    {
        // Tampilkan semua pengembalian yang sudah disetujui dan yang menunggu persetujuan
        $pengembalian = Peminjaman::with('user','buku')
                        ->whereIn('status_pengembalian', ['menunggu', 'disetujui', 'ditolak'])
                        ->orWhere('status', 'dikembalikan')
                        ->orderBy('updated_at', 'desc')
                        ->get();

        return view('admin.pengembalian.index', compact('pengembalian'));
    }

    public function approvePengembalian($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Update status
        $peminjaman->update([
            'status' => 'dikembalikan',
            'status_pengembalian' => 'disetujui',
            'tanggal_pengembalian' => now()
        ]);

        // Tambah stok buku
        $peminjaman->buku->increment('stok');

        // Simpan ke tabel pengembalian
        Pengembalian::create([
            'peminjaman_id' => $peminjaman->id,
            'tanggal_dikembalikan' => now(),
            'denda' => 0
        ]);

        return back()->with('success', 'Pengembalian berhasil disetujui');
    }

    public function tolakPengembalian($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Update status pengembalian menjadi ditolak
        $peminjaman->update([
            'status_pengembalian' => 'ditolak'
        ]);

        return back()->with('success', 'Pengembalian ditolak');
    }

    public function petugasIndex()
{
    $pengembalian = Pengembalian::with('peminjaman.user','peminjaman.buku')->get();
    return view('petugas.pengembalian.index', compact('pengembalian'));
}

public function store($id)
{
    $peminjaman = Peminjaman::findOrFail($id);

    // Tambah stok kembali
    $peminjaman->buku->increment('stok');

    // Update status peminjaman
    $peminjaman->update([
        'status' => 'dikembalikan'
    ]);

    // Simpan ke tabel pengembalian
    Pengembalian::create([
        'peminjaman_id' => $peminjaman->id,
        'tanggal_kembali' => now()
    ]);

    return back()->with('success','Buku berhasil dikembalikan');
}

public function kembalikan($id)
{
    $peminjaman = Peminjaman::findOrFail($id);

    // ubah status
    $peminjaman->status = 'dikembalikan';
    $peminjaman->save();

    // tambah stok buku
    $buku = Buku::find($peminjaman->buku_id);
    $buku->stok = $buku->stok + 1;
    $buku->save();

    return redirect()->back()->with('success','Buku berhasil dikembalikan');
}

public function destroy($id)
{
    $peminjaman = Peminjaman::find($id);

    if(!$peminjaman){
        return back()->with('error','Data tidak ditemukan');
    }

    $peminjaman->delete();

    return back()->with('success','Data pengembalian berhasil dihapus');
}
}