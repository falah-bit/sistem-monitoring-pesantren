<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')->constrained('santri')->cascadeOnDelete();
            $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('status', 20);
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['santri_id', 'tanggal']);
            $table->index(['tanggal', 'santri_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};
