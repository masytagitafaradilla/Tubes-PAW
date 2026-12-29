<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach (['ktm_asli', 'ktm_acak'] as $kolom) {
            if (! Schema::hasColumn('users', $kolom)) {
                Schema::table('users', fn (Blueprint $table) => $table->string($kolom)->nullable());
            }
        }
    }

    public function down(): void
    {
        //
    }
};
