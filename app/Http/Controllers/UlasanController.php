<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;

class UlasanController extends Controller
{
    public function index()
    {
        $ulasan = Ulasan::with('user','buku')->latest()->get();
        return view('admin.ulasan.index', compact('ulasan'));
    }
}