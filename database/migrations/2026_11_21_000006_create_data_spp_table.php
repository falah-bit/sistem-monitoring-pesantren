<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_spp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')->constrained('santri')->cascadeOnDelete();
            $table->string('bulan_tagihan', 7);
            $table->integer('nominal_tagihan');
            $table->integer('total_dibayar')->default(0);
            $table->string('status', 20)->default('BELUM_BAYAR');
            $table->timestamps();

            $table->unique(['santri_id', 'bulan_tagihan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_spp');
    }
};
