<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Hapus kolom nilai dan rata_rata_nilai dari database.
     */
    public function up(): void
    {
        if (Schema::hasColumn('setoran_hafalan', 'nilai')) {
            Schema::table('setoran_hafalan', function (Blueprint $table) {
                $table->dropColumn('nilai');
            });
        }

        if (Schema::hasColumn('rekap_hafalan', 'rata_rata_nilai')) {
            Schema::table('rekap_hafalan', function (Blueprint $table) {
                $table->dropColumn('rata_rata_nilai');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('setoran_hafalan', 'nilai')) {
            Schema::table('setoran_hafalan', function (Blueprint $table) {
                $table->unsignedSmallInteger('nilai')->nullable()->after('ayat_selesai');
            });
        }

        if (! Schema::hasColumn('rekap_hafalan', 'rata_rata_nilai')) {
            Schema::table('rekap_hafalan', function (Blueprint $table) {
                $table->decimal('rata_rata_nilai', 5, 2)->default(0)->after('total_ayat');
            });
        }
    }
};
