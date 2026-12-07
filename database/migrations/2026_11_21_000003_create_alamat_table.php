<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alamat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')->unique()->constrained('santri')->cascadeOnDelete();
            $table->string('jalan');
            $table->string('desa');
            $table->string('kecamatan');
            $table->string('kabupaten');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alamat');
    }
};
