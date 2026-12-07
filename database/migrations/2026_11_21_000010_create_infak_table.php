<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('infak', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')->constrained('santri')->cascadeOnDelete();
            $table->integer('nominal');
            $table->date('tanggal_infak');
            $table->text('catatan')->nullable();
            $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
            $table->string('no_kuitansi')->unique();
            $table->timestamps();

            $table->index(['santri_id', 'tanggal_infak']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('infak');
    }
};
