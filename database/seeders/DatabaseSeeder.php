<?php

namespace Database\Seeders;

use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([PenggunaSeeder::class, BukuSeeder::class]);

        User::factory()->count(5)->create();
        Peminjaman::factory()->count(10)->create();

        // satu sedang dipinjam
        Peminjaman::factory()->create([
            'buku_id' => 1,
            'tanggal_pinjam' => now(),
            'jatuh_tempo' => now()->addDays(7),
            'tanggal_kembali' => null,
        ]);

        // satu terlambat
        Peminjaman::factory()->create([
            'buku_id' => 2,
            'tanggal_kembali' => null,
        ]);
    }
}
