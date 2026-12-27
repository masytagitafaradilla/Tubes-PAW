<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            BukuSeeder::class,
        ]);

        User::factory()->create([
            'name' => 'Anggota',
            'nama_pengguna' => 'anggota',
            'email' => 'anggota@anggota',
            'password' => bcrypt('anggota123'),
        ]);

        User::factory()->count(5)->create();

        $bukuPertama = Buku::query()->orderBy('id')->first();
        $bukuKedua = Buku::query()->orderBy('id')->skip(1)->first() ?? $bukuPertama;

        if ($bukuPertama) {
            Peminjaman::factory()->count(10)->create();

            // satu sedang dipinjam
            Peminjaman::factory()->create([
                'buku_id' => $bukuPertama->id,
                'tanggal_pinjam' => now(),
                'jatuh_tempo' => now()->addDays(7),
                'tanggal_kembali' => null,
            ]);

            // satu terlambat
            Peminjaman::factory()->create([
                'buku_id' => $bukuKedua->id,
                'tanggal_pinjam' => now()->subDays(14),
                'jatuh_tempo' => now()->subDays(7),
                'tanggal_kembali' => null,
            ]);
        }
    }
}
