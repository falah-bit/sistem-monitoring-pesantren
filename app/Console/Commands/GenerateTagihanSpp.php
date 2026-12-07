<?php

namespace App\Console\Commands;

use App\Models\DataSPP;
use Illuminate\Console\Command;

class GenerateTagihanSpp extends Command
{
    protected $signature = 'spp:generate-tagihan {bulan? : Bulan tagihan (YYYY-MM), default bulan ini}';

    protected $description = 'Buat tagihan SPP otomatis untuk seluruh santri aktif';

    public function handle(): int
    {
        $bulan = $this->argument('bulan') ?: now()->format('Y-m');

        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', (string) $bulan)) {
            $this->error('Format bulan harus YYYY-MM, misalnya 2026-11.');

            return self::FAILURE;
        }

        $jumlah = DataSPP::generateTagihan($bulan);
        $this->info("Tagihan SPP {$bulan} dibuat untuk {$jumlah} santri.");

        return self::SUCCESS;
    }
}
