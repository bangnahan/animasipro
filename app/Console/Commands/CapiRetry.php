<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\MetaCapi;
use Illuminate\Console\Command;

class CapiRetry extends Command
{
    protected $signature = 'capi:retry {order : merchant_ref (AP-...) atau id order}';

    protected $description = 'Kirim ulang event Purchase Meta CAPI untuk order yang sudah lunas';

    public function handle(MetaCapi $capi): int
    {
        $key = (string) $this->argument('order');
        $order = Order::where('merchant_ref', $key)->orWhere('id', ctype_digit($key) ? (int) $key : 0)->first();

        if (! $order) {
            $this->error("Order {$key} tidak ditemukan.");

            return self::FAILURE;
        }
        if (! $order->isPaid()) {
            $this->error("Order {$order->merchant_ref} belum lunas (status: {$order->status}). CAPI hanya untuk order lunas.");

            return self::FAILURE;
        }

        $event = $capi->sendPurchase($order, force: true);
        $this->line("event_id : {$event->event_id}");
        $this->line("status   : {$event->status} (HTTP {$event->http_status}, percobaan {$event->attempts})");
        $this->line('respons  : '.mb_substr((string) $event->response, 0, 500));

        return $event->status === 'sent' ? self::SUCCESS : self::FAILURE;
    }
}
