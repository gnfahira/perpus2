<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengembalian;

class LaporanController extends Controller
{
    public function index()
    {
        $buku = Buku::all();
        $petugas = User::where('role', 'petugas')->get();
        $users = User::where('role', 'user')->get();
        $peminjaman = Peminjaman::with('user','buku')->get();
        $pengembalian = Peminjaman::with('user','buku')
                        ->where('status', 'dikembalikan')
                        ->get();

        return view('admin.laporan.index', compact(
            'buku',
            'petugas',
            'users',
            'peminjaman',
            'pengembalian'
        ));
    }

    public function printPeminjaman()
    {
        $peminjaman = Peminjaman::with('user','buku')->get();
        return view('admin.laporan.print_peminjaman', compact('peminjaman'));
    }

    public function printSemua()
    {
        $buku = Buku::all();
        $petugas = User::where('role', 'petugas')->get();
        $users = User::where('role', 'user')->get();
        $peminjaman = Peminjaman::with('user','buku')->get();
        $pengembalian = Peminjaman::with('user','buku')->where('status','dikembalikan')->get();

        return view('admin.laporan.print_semua', compact('buku','petugas','users','peminjaman','pengembalian'));
    }
}