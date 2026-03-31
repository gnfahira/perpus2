<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $user = User::where('role', 'user')->get();
        return view('admin.user.index', compact('user'));
    }

    public function petugasIndex()
{
    $petugas = \App\Models\User::where('role', 'petugas')->get();

    return view('admin.petugas.index', compact('petugas'));
}

public function dashboard()
{
    $userId = Auth::id();

    $dipinjam = Peminjaman::where('user_id', $userId)->where('status', 'dipinjam')->count();
    $jatuhTempo = Peminjaman::where('user_id', $userId)->where('status', 'dipinjam')->whereDate('tanggal_kembali', '<=', now()->addDays(3))->count();
    $ditolak = Peminjaman::where('user_id', $userId)->where('status', 'ditolak')->count();
    $totalFavorit = \App\Models\Favorit::where('user_id', $userId)->count();
    $favorit = Peminjaman::where('user_id', $userId)->selectRaw('buku_id, COUNT(*) as total')->groupBy('buku_id')->orderByDesc('total')->with('buku')->first();

    return view('dashboard.user', compact('dipinjam', 'jatuhTempo', 'ditolak', 'favorit', 'totalFavorit'));
}

public function profile()
{
    $user = Auth::user();
    return view('user.profile', compact('user'));
}

public function updateProfile(Request $request)
{
    $user = Auth::user();

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'password' => 'nullable|min:6',
    ]);

    $user->name = $request->name;
    $user->email = $request->email;

    if ($request->password) {
        $user->password = Hash::make($request->password);
    }

    $user->save();

    // 🔥 Redirect ke dashboard user
    return redirect()->route('user.dashboard')
                     ->with('success', 'Profil berhasil diperbarui');
}

public function destroy($id)
{
    $user = User::find($id);

    if(!$user) {
        return back()->with('error', 'User tidak ditemukan');
    }

    // Cek apakah user yang akan dihapus adalah admin
    if($user->role == 'admin') {
        return back()->with('error', 'Tidak dapat menghapus akun admin');
    }

    // Cek apakah user sedang login
    if($user->id == Auth::id()) {
        return back()->with('error', 'Tidak dapat menghapus akun yang sedang login');
    }

    $user->delete();

    return back()->with('success', 'User berhasil dihapus');
}
}