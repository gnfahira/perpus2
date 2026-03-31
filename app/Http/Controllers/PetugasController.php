<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Hash;

class PetugasController extends Controller
{
    public function dashboard()
    {
        $totalBuku = Buku::count();
        $totalAnggota = User::where('role', 'user')->count();
        $totalPeminjaman = Peminjaman::count();
        $sedangDipinjam = Peminjaman::where('status', 'dipinjam')->count();
        $sudahDikembalikan = Peminjaman::where('status', 'dikembalikan')->count();

        return view('dashboard.petugas', compact(
            'totalBuku',
            'totalAnggota',
            'totalPeminjaman',
            'sedangDipinjam',
            'sudahDikembalikan'
        ));
    }

    public function bukuIndex()
    {
        $buku = Buku::all();
        return view('petugas.buku.index', compact('buku'));
    }

    public function peminjamanIndex()
    {
        $peminjaman = Peminjaman::with('user', 'buku')
                        ->whereIn('status', ['pending', 'dipinjam', 'ditolak'])
                        ->get();
        return view('petugas.peminjaman.index', compact('peminjaman'));
    }

    public function laporan()
    {
        $buku = Buku::all();
        $peminjaman = Peminjaman::with('user', 'buku')->get();
        $pengembalian = Peminjaman::with('user', 'buku')
                        ->where('status', 'dikembalikan')
                        ->get();

        return view('petugas.laporan', compact('buku', 'peminjaman', 'pengembalian'));
    }

    public function create()
    {
        return view('admin.petugas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'petugas'
        ]);

        return redirect()->route('petugas.index')
            ->with('success', 'Petugas berhasil ditambahkan');
    }
}
