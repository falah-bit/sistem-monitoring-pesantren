<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('santri', function (Blueprint $table) {
            $table->id();
            $table->string('nis')->unique();
            $table->string('nama_lengkap');
            $table->foreignId('kelas_id')->constrained('kelas')->cascadeOnDelete();
            $table->string('status', 20)->default('AKTIF');
            $table->foreignId('wali_id')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['nis', 'nama_lengkap']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('santri');
    }
};
