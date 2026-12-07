<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jadikan kolom nilai opsional (nullable) pada tabel setoran_hafalan.
     */
    public function up(): void
    {
        if (Schema::hasColumn('setoran_hafalan', 'nilai')) {
            Schema::table('setoran_hafalan', function (Blueprint $table) {
                $table->unsignedSmallInteger('nilai')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('setoran_hafalan', 'nilai')) {
            Schema::table('setoran_hafalan', function (Blueprint $table) {
                $table->unsignedSmallInteger('nilai')->nullable(false)->change();
            });
        }
    }
};
