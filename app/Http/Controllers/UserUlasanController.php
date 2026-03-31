<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ulasan;
use App\Models\Buku;
use Illuminate\Support\Facades\Auth;

class UserUlasanController extends Controller
{
    public function create($buku_id)
    {
        $buku = Buku::findOrFail($buku_id);
        
        // Cek apakah user sudah pernah memberi ulasan untuk buku ini
        $existingUlasan = Ulasan::where('user_id', Auth::id())
                                ->where('buku_id', $buku_id)
                                ->first();
        
        if($existingUlasan) {
            return redirect()->route('user.pengembalian')
                ->with('error', 'Anda sudah memberikan ulasan untuk buku ini');
        }
        
        return view('user.ulasan', compact('buku'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|min:10'
        ]);
        
        // Cek apakah user sudah pernah memberi ulasan untuk buku ini
        $existingUlasan = Ulasan::where('user_id', Auth::id())
                                ->where('buku_id', $request->buku_id)
                                ->first();
        
        if($existingUlasan) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk buku ini');
        }
        
        Ulasan::create([
            'user_id' => Auth::id(),
            'buku_id' => $request->buku_id,
            'rating' => $request->rating,
            'komentar' => $request->komentar
        ]);
        
        return redirect()->route('user.pengembalian')
            ->with('success', 'Ulasan berhasil dikirim');
    }
}
