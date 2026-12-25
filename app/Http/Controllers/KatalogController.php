<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $kategoriList = Kategori::orderBy('nama')->get();

        $query = Buku::with('kategori')->latest();

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->integer('kategori'));
        }

        if ($request->filled('q')) {
            $kataKunci = trim($request->string('q'));
            $query->where(function ($q) use ($kataKunci) {
                $q->where('judul', 'like', "%{$kataKunci}%")
                    ->orWhere('penulis', 'like', "%{$kataKunci}%");
            });
        }

        $bukuList = $query->paginate(9)->withQueryString();

        $favoritIds = auth()->check()
            ? auth()->user()->favorit()->pluck('buku.id')->all()
            : [];

        return view('katalog.index', compact('bukuList', 'kategoriList', 'favoritIds'));
    }

    public function show(Buku $buku)
    {
        $buku->load('kategori');

        $isFavorit = auth()->check()
            ? auth()->user()->favorit()->where('buku.id', $buku->id)->exists()
            : false;

        return view('katalog.show', compact('buku', 'isFavorit'));
    }
}
