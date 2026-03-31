<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Support\Facades\Auth;

class UserPengembalianController extends Controller
{

    public function index()
    {
        $pengembalian = Peminjaman::where('user_id',Auth::id())
                        ->where('status','dikembalikan')
                        ->with(['buku', 'buku.ulasans' => function($query) {
                            $query->where('user_id', Auth::id());
                        }])
                        ->get();

        return view('user.pengembalian',compact('pengembalian'));
    }

    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Cek apakah peminjaman milik user yang login
        if($peminjaman->user_id != Auth::id()) {
            return back()->with('error', 'Tidak memiliki akses');
        }

        // Cek apakah status masih dipinjam
        if($peminjaman->status != 'dipinjam') {
            return back()->with('error', 'Buku tidak dalam status dipinjam');
        }

        // Cek jika sudah menunggu persetujuan
        if($peminjaman->status_pengembalian == 'menunggu') {
            return back()->with('error', 'Permintaan pengembalian sudah dikirim, menunggu persetujuan admin');
        }

        // Update status pengembalian menjadi menunggu persetujuan admin
        $peminjaman->update([
            'status_pengembalian' => 'menunggu'
        ]);

        return back()->with('success', 'Permintaan pengembalian berhasil dikirim, menunggu persetujuan admin');
    }

    public function pengembalian()
    {
        $pengembalian = Peminjaman::where('user_id', auth()->id())
                        ->where('status','dikembalikan')
                        ->with('buku')
                        ->get();

        return view('user.pengembalian', compact('pengembalian'));
    }

    public function printPengembalian($id)
    {
        try {
            $peminjaman = Peminjaman::with('user', 'buku')->find($id);
            
            if(!$peminjaman) {
                return redirect()->route('user.pengembalian')
                    ->with('error', 'Data peminjaman tidak ditemukan');
            }

            // Cek apakah peminjaman milik user yang login
            if($peminjaman->user_id != Auth::id()) {
                return redirect()->route('user.pengembalian')
                    ->with('error', 'Tidak memiliki akses');
            }

            // Cek apakah sudah dikembalikan
            if($peminjaman->status != 'dikembalikan') {
                return redirect()->route('user.pengembalian')
                    ->with('error', 'Buku belum dikembalikan');
            }

            return view('user.print_pengembalian', compact('peminjaman'));
        } catch (\Exception $e) {
            return redirect()->route('user.pengembalian')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}