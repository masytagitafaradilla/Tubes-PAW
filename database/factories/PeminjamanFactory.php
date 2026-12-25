<?php

namespace Database\Factories;

use App\Models\Buku;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PeminjamanFactory extends Factory
{
    public function definition(): array
    {
        $pinjam = now()->subDays(fake()->numberBetween(15, 60));

        return [
            'user_id' => User::where('peran', 'anggota')->inRandomOrder()->value('id'),
            'buku_id' => Buku::inRandomOrder()->value('id'),
            'tanggal_pinjam' => $pinjam,
            'jatuh_tempo' => $pinjam->copy()->addDays(7),
            'tanggal_kembali' => $pinjam->copy()->addDays(fake()->numberBetween(1, 10)),
        ];
    }
}
