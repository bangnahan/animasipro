<?php

namespace App\Console\Commands;

use App\Models\AccessCode;
use Illuminate\Console\Command;

/**
 * Impor kode aktivasi hasil unduhan panel (CSV "kode yang belum dipakai").
 * Menerima satu kolom maupun CSV berkolom, dengan atau tanpa baris judul.
 */
class AccessImport extends Command
{
    protected $signature = 'access:import {file : path CSV dari panel}';

    protected $description = 'Impor kode aktivasi ke persediaan';

    public function handle(): int
    {
        $path = (string) $this->argument('file');
        if (! is_file($path)) {
            $this->error("Berkas tidak ditemukan: {$path}");

            return self::FAILURE;
        }

        $fh = fopen($path, 'r');
        $baru = 0;
        $lewat = 0;
        $batch = now()->format('Ymd-His');

        while (($row = fgetcsv($fh)) !== false) {
            $kandidat = trim((string) ($row[0] ?? ''));
            if ($kandidat === '' || preg_match('/^(kode|code|activation)/i', $kandidat)) {
                continue;
            }
            // Beberapa ekspor memuat kolom tambahan; ambil token pertama yang menyerupai kode.
            if (! preg_match('/^[A-Za-z0-9][A-Za-z0-9\-_]{3,63}$/', $kandidat)) {
                continue;
            }

            $ada = AccessCode::where('code', $kandidat)->exists();
            if ($ada) {
                $lewat++;

                continue;
            }

            AccessCode::create(['code' => $kandidat, 'batch' => $batch]);
            $baru++;
        }
        fclose($fh);

        $s = app(\App\Services\AccessCodes::class)->stock();
        $this->line("  baru masuk : {$baru}");
        $this->line("  dilewati   : {$lewat} (sudah ada)");
        $this->line("  persediaan : {$s['sisa']} sisa dari {$s['total']}");

        return self::SUCCESS;
    }
}
