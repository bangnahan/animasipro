<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\MemberWebhook;
use Illuminate\Console\Command;

class MemberSend extends Command
{
    protected $signature = 'member:send {order : merchant_ref atau id} {--force : kirim ulang walau sudah pernah sukses}';

    protected $description = 'Kirim event pembayaran ke panel member area (format webhook Scalev)';

    public function handle(MemberWebhook $webhook): int
    {
        $key = (string) $this->argument('order');

        $order = Order::where('merchant_ref', $key)->orWhere('id', $key)->first();
        if (! $order) {
            $this->error("Order {$key} tidak ditemukan.");

            return self::FAILURE;
        }

        if (! $order->isPaid()) {
            $this->error("Order {$order->merchant_ref} belum lunas (status: {$order->status}).");

            return self::FAILURE;
        }

        $log = $webhook->sendPaid($order, force: (bool) $this->option('force'));

        if (! $log) {
            $this->error('MEMBER_WEBHOOK_URL / MEMBER_WEBHOOK_SECRET belum diisi.');

            return self::FAILURE;
        }

        $this->line("order   : {$order->merchant_ref}");
        $this->line("status  : {$log->status} (HTTP {$log->http_status}, percobaan {$log->attempts})");
        $this->line('respons : '.mb_substr((string) $log->response, 0, 300));

        return $log->status === 'sent' ? self::SUCCESS : self::FAILURE;
    }
}
