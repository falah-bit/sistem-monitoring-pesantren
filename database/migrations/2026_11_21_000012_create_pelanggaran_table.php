<?php

use App\Enums\StatusTindakLanjut;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelanggaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')->constrained('santri')->cascadeOnDelete();
            $table->foreignId('pengampu_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('kategori', 100);
            $table->string('tingkat', 20);
            $table->text('deskripsi');
            $table->text('tindak_lanjut')->nullable();
            $table->string('status', 20)->default(StatusTindakLanjut::Dilaporkan->value);
            $table->timestamps();

            $table->index(['tanggal', 'santri_id']);
            $table->index(['status', 'tingkat']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelanggaran');
    }
};
