<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $cari = $request->query('q');
        $kategori = $request->query('kategori');

        $daftarBuku = Buku::query()
            ->withCount(['peminjaman as dipinjam' => fn ($q) => $q->whereNull('tanggal_kembali')])
            ->when($cari, fn ($q) => $q->where(fn ($s) => $s
                ->where('judul', 'like', "%$cari%")
                ->orWhere('penulis', 'like', "%$cari%")))
            ->when($kategori, fn ($q) => $q->where('kategori_id', $kategori))
            ->get();

        $statistik = [];
        if ($request->user()) {
            $milik = fn () => Peminjaman::where('user_id', $request->user()->id);
            $statistik = [
                ['Total Peminjaman', $milik()->count(), 'book'],
                ['Sedang Dipinjam', $milik()->whereNull('tanggal_kembali')->count(), 'bookmark'],
                ['Sudah Dikembalikan', $milik()->whereNotNull('tanggal_kembali')->count(), 'check-circle'],
                ['Terlambat', $milik()->whereNull('tanggal_kembali')->whereDate('jatuh_tempo', '<', today())->count(), 'exclamation-triangle'],
            ];
        }

        return view('beranda', compact('daftarBuku', 'statistik', 'cari', 'kategori'));
    }
}
