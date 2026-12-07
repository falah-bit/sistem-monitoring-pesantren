<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('data_spp_id')->constrained('data_spp')->cascadeOnDelete();
            $table->integer('nominal_bayar');
            $table->date('tanggal_bayar');
            $table->string('jenis', 20);
            $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
            $table->string('no_kuitansi')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
