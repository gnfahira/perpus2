<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    // ===============================
    // ADMIN - lihat semua peminjaman
    // ===============================
    public function index()
    {
        $peminjaman = Peminjaman::where('status','!=','dikembalikan')
                ->with(['user','buku'])
                ->get();

        return view('admin.peminjaman.index', compact('peminjaman'));
    }

    // ===============================
    // USER - pinjam buku
    // ===============================
    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required',
            'tanggal_kembali' => 'required'
        ]);

        Peminjaman::create([
            'user_id' => Auth::id(),
            'buku_id' => $request->buku_id,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'pending'
        ]);

        return back()->with('success','Menunggu persetujuan petugas');
    }

    public function approve($id)
{
    $peminjaman = Peminjaman::findOrFail($id);

    // ubah status
    $peminjaman->status = 'dipinjam';
    $peminjaman->save();

    // kurangi stok buku
    $buku = Buku::find($peminjaman->buku_id);
    if($buku->stok <= 0){
        return redirect()->back()->with('error','Stok buku habis');
    }
    if($buku->stok > 0){
        $buku->stok = $buku->stok - 1;
        $buku->save();
    }

    return redirect()->back()->with('success','Peminjaman berhasil disetujui');
}
public function tolak($id)
{
    $peminjaman = Peminjaman::findOrFail($id);
    $peminjaman->status = 'ditolak';
    $peminjaman->save();

    return redirect()->back()->with('error', 'Peminjaman ditolak');
}

public function destroy($id)
{
    $peminjaman = Peminjaman::findOrFail($id);
    $peminjaman->delete();

    return back()->with('success','Data peminjaman berhasil dihapus');
}
}