<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Favorit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserBukuController extends Controller
{
    public function index()
    {
        $buku = Buku::all();

        $favoritUser = Favorit::where('user_id', Auth::id())
                        ->pluck('buku_id')
                        ->toArray();

        return view('user.buku', compact('buku', 'favoritUser'));
    }

public function toggleFavorit($id)
{
    $user = Auth::id();

    $cek = Favorit::where('user_id',$user)
            ->where('buku_id',$id)
            ->first();

    if($cek){
        $cek->delete();
    }else{
        Favorit::create([
            'user_id'=>$user,
            'buku_id'=>$id
        ]);
    }

    return back();
}

    public function show($id)
{
    $buku = Buku::with('kategori')->findOrFail($id);
    return view('user.detail_buku', compact('buku'));
}

public function favorit()
{
    $favorit = Favorit::where('user_id',Auth::id())
                ->with('buku')
                ->get();

    return view('user.favorit',compact('favorit'));
}
}