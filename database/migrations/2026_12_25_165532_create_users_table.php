<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nama_pengguna')->unique()->after('name');
            $table->string('peran')->default('anggota')->after('email');
            $table->string('telepon')->nullable()->after('peran');
            $table->string('alamat')->nullable()->after('telepon');
            $table->string('foto')->nullable()->after('alamat');
            $table->string('ktm')->nullable()->after('foto');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nama_pengguna', 'peran', 'telepon', 'alamat', 'foto', 'ktm']);
        });
    }
};
