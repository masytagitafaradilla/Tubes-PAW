<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'Admin',
            'nama_pengguna' => 'admin',
            'email' => 'admin@admin',
            'password' => bcrypt('adminadmin'),
            'peran' => 'admin',
            'status_verifikasi' => 'terverifikasi',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
