<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pondok tidak memakai predikat nilai; kolom lama dihapus bila masih ada.
     */
    public function up(): void
    {
        if (Schema::hasColumn('setoran_hafalan', 'predikat')) {
            Schema::table('setoran_hafalan', function (Blueprint $table) {
                $table->dropColumn('predikat');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('setoran_hafalan', 'predikat')) {
            Schema::table('setoran_hafalan', function (Blueprint $table) {
                $table->string('predikat', 20)->after('nilai');
            });
        }
    }
};
