<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;

class AuthController extends Controller
{
    public function landing()
    {
        return view('landing');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email','password');

        if(Auth::attempt($credentials)){

            $user = Auth::user();

            $user->update([
                'last_login_at' => now()
            ]);

            if($user->role == 'admin'){
                return redirect()->route('admin.dashboard');
            }elseif($user->role == 'petugas'){
                return redirect()->route('petugas.dashboard');
            }else{
                return redirect()->route('user.dashboard');
            }
        }

        return back()->withErrors(['email'=>'Email atau password salah']);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('landing');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed|min:6'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user'
        ]);

        // Auto login setelah register
        Auth::login($user);

        return redirect()->route('user.dashboard')
            ->with('success','Akun berhasil dibuat dan Anda telah login');
    }

    public function adminDashboard()
    {
        if(auth()->user()->role != 'admin'){
            abort(403);
        }

        $totalBuku = Buku::count();
        $totalAnggota = User::where('role', 'user')->count();
        $totalKategori = Kategori::count();
        $sedangDipinjam = Peminjaman::where('status', 'dipinjam')->count();

        return view('dashboard.admin', compact(
            'totalBuku',
            'totalAnggota',
            'totalKategori',
            'sedangDipinjam'
        ));
    }
}