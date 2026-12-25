<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['Fiksi', 'Sejarah', 'Pengembangan Diri'] as $nama) {
            DB::table('kategori')->insert(['nama' => $nama]);
        }

        $daftarBuku = [
            [1, 'Laskar Pelangi', 'Andrea Hirata', 3, 'Perjuangan sepuluh anak Belitung untuk tetap bersekolah.'],
            [2, 'Bumi Manusia', 'Pramoedya Ananta Toer', 2, 'Kisah Minke menghadapi cinta dan ketidakadilan kolonial.'],
            [3, 'Filosofi Teras', 'Henry Manampiring', 3, 'Pengantar Stoisisme untuk kehidupan sehari-hari.'],
            [1, 'Laut Bercerita', 'Leila S. Chudori', 2, 'Kisah aktivis mahasiswa dan keluarga yang mencari jawaban.'],
            [3, 'Atomic Habits', 'James Clear', 4, 'Cara membangun kebiasaan baik lewat perubahan kecil.'],
            [1, 'Pulang', 'Tere Liye', 0, 'Perjalanan Bujang mencari makna pulang.'],
        ];

        foreach ($daftarBuku as [$kategori, $judul, $penulis, $stok, $sinopsis]) {
            DB::table('buku')->insert([
                'kategori_id' => $kategori,
                'judul' => $judul,
                'penulis' => $penulis,
                'stok' => $stok,
                'sinopsis' => $sinopsis,
            ]);
        }
    }
}
