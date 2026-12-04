<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;

/**
 * Cadangan bila webhook panel tidak menerima event kita:
 * hasilkan CSV berisi email pembeli lunas, untuk diimpor lewat menu Pembeli → Impor CSV.
 */
class MemberExport extends Command
{
    protected $signature = 'member:export {--all : sertakan yang sudah pernah diekspor} {--out=storage/app/member-import.csv}';

    protected $description = 'Ekspor email pembeli lunas ke CSV (kolom: email, name)';

    public function handle(): int
    {
        $query = Order::query()->where('status', Order::PAID)->orderBy('id');
        if (! $this->option('all')) {
            $query->whereNull('member_exported_at');
        }

        $orders = $query->get();
        if ($orders->isEmpty()) {
            $this->info('Tidak ada pembeli lunas baru untuk diekspor.');

            return self::SUCCESS;
        }

        $path = base_path($this->option('out'));
        @mkdir(dirname($path), 0775, true);

        $fh = fopen($path, 'w');
        fputcsv($fh, ['email', 'name']);
        foreach ($orders as $order) {
            fputcsv($fh, [$order->email, $order->name]);
        }
        fclose($fh);

        Order::whereIn('id', $orders->pluck('id'))->update(['member_exported_at' => now()]);

        $this->info(count($orders).' pembeli diekspor ke '.$path);

        return self::SUCCESS;
    }
}
