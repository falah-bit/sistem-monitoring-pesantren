<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom surah_mulai dan surah_selesai ke tabel setoran_hafalan.
     */
    public function up(): void
    {
        Schema::table('setoran_hafalan', function (Blueprint $table) {
            if (! Schema::hasColumn('setoran_hafalan', 'surah_mulai')) {
                $table->string('surah_mulai')->nullable()->after('surah');
            }
            if (! Schema::hasColumn('setoran_hafalan', 'surah_selesai')) {
                $table->string('surah_selesai')->nullable()->after('surah_mulai');
            }
        });
    }

    public function down(): void
    {
        Schema::table('setoran_hafalan', function (Blueprint $table) {
            if (Schema::hasColumn('setoran_hafalan', 'surah_selesai')) {
                $table->dropColumn('surah_selesai');
            }
            if (Schema::hasColumn('setoran_hafalan', 'surah_mulai')) {
                $table->dropColumn('surah_mulai');
            }
        });
    }
};
