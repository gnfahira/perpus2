<?php

namespace App\Http\Controllers;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BukuController extends Controller
{
    public function index()
{
    if(Auth::user()->role != 'admin'){
        abort(403, 'Hanya admin yang bisa mengakses halaman ini');
    }

    $buku = Buku::with('kategori')->get();
    return view('admin.buku.index', compact('buku'));
}

public function create()
{
    if(Auth::user()->role != 'admin'){
        abort(403);
    }

    $kategori = Kategori::all();
    return view('admin.buku.create', compact('kategori'));
}

public function store(Request $request)
{
    $request->validate([
        'judul' => 'required',
        'penulis' => 'required',
        'penerbit' => 'required',
        'tahun_terbit' => 'required',
        'kategori_id' => 'required',
        'stok' => 'required',
        'cover' => 'image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $data = $request->all();

    if ($request->hasFile('cover')) {
        $file = $request->file('cover');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('cover_buku'), $filename);
        $data['cover'] = $filename;
    }

    Buku::create($data);

    return redirect()->route('buku.index')
                     ->with('success','Buku berhasil ditambahkan');
dd('Data berhasil masuk');

}

public function edit($id)
{
    if(Auth::user()->role != 'admin'){
        abort(403);
    }

    $buku = Buku::findOrFail($id);
    $kategori = Kategori::all();

    return view('admin.buku.edit', compact('buku','kategori'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'judul' => 'required',
        'penulis' => 'required',
        'penerbit' => 'required',
        'tahun_terbit' => 'required',
        'kategori_id' => 'required',
        'stok' => 'required',
        'cover' => 'image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $buku = Buku::findOrFail($id);
    $data = $request->all();

    if ($request->hasFile('cover')) {

        // hapus cover lama jika ada
        if($buku->cover && file_exists(public_path('cover_buku/'.$buku->cover))){
            unlink(public_path('cover_buku/'.$buku->cover));
        }

        $file = $request->file('cover');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('cover_buku'), $filename);
        $data['cover'] = $filename;
    }

    $buku->update($data);

    return redirect()->route('buku.index')
                     ->with('success','Buku berhasil diupdate');
}

public function destroy($id)
{
    if(Auth::user()->role != 'admin'){
        abort(403);
    }

    $buku = Buku::findOrFail($id);

    // Hapus cover kalau ada
    if($buku->cover && file_exists(public_path('cover_buku/'.$buku->cover))){
        unlink(public_path('cover_buku/'.$buku->cover));
    }

    $buku->delete();

    return redirect()->route('buku.index')
                     ->with('success','Buku berhasil dihapus');
}
}