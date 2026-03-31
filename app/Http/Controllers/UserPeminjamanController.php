<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Support\Facades\Auth;

class UserPeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::where('user_id', auth()->id())
                        ->whereIn('status', ['dipinjam', 'ditolak'])
                        ->with('buku')
                        ->get();

        return view('user.peminjaman', compact('peminjaman'));
    }

public function store($id)
{
    $peminjaman = new Peminjaman();
    $peminjaman->user_id = auth()->id();
    $peminjaman->buku_id = $id;
    $peminjaman->tanggal_pinjam = now();
    $peminjaman->tanggal_kembali = now()->addDays(7);
    $peminjaman->status = 'pending';
    $peminjaman->save();

    return redirect()->route('user.menunggu');
}

    public function menunggu()
{
    $menunggu = Peminjaman::where('user_id', auth()->id())
                ->where('status','pending')
                ->with('buku')
                ->get();

    return view('user.menunggu', compact('menunggu'));
}
}