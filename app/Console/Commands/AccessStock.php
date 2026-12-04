<?php

namespace App\Console\Commands;

use App\Services\AccessCodes;
use Illuminate\Console\Command;

class AccessStock extends Command
{
    protected $signature = 'access:stock';

    protected $description = 'Tampilkan sisa kode aktivasi';

    public function handle(AccessCodes $codes): int
    {
        $s = $codes->stock();
        $this->line("  total   : {$s['total']}");
        $this->line("  terpakai: {$s['terpakai']}");
        $this->line("  sisa    : {$s['sisa']}");

        if ($s['sisa'] === 0) {
            $this->warn('  PERINGATAN: persediaan kode habis — pembeli baru tidak akan menerima kode.');
        } elseif ($s['total'] > 0 && $s['sisa'] / $s['total'] < 0.2) {
            $this->warn('  PERINGATAN: sisa kode di bawah 20% — siapkan batch baru.');
        }

        return self::SUCCESS;
    }
}
