<?php

namespace App\Services;

use App\Models\MemberWebhookLog;
use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Mengirim event "pembeli sudah membayar" ke panel member area
 * (kelas.sulapmotion.com) memakai format webhook Scalev.
 *
 * Panel itu memverifikasi tanda tangan Base64 HMAC-SHA256 atas body mentah
 * di header X-Scalev-Hmac-Sha256, lalu mencocokkan nama produk dengan kata
 * kunci "animasipro" dan hanya menghitung pesanan berstatus paid/settled.
 */
class MemberWebhook
{
    public const EVENT = 'payment.received';

    public function sendPaid(Order $order, bool $force = false): ?MemberWebhookLog
    {
        $url = (string) config('services.member_webhook.url');
        $secret = (string) config('services.member_webhook.secret');

        if ($url === '' || $secret === '') {
            return null;
        }

        $log = MemberWebhookLog::firstOrCreate(
            ['order_id' => $order->id, 'event' => self::EVENT],
            ['status' => 'pending', 'attempts' => 0],
        );

        if (! $force && $log->status === 'sent') {
            return $log;
        }

        $payload = $this->payload($order);
        $raw = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $signature = base64_encode(hash_hmac('sha256', $raw, $secret, true));

        $log->increment('attempts');

        try {
            $res = Http::withHeaders([
                'X-Scalev-Hmac-Sha256' => $signature,
                'X-Scalev-Event' => self::EVENT,
                'Accept' => 'application/json',
            ])->withBody($raw, 'application/json')->timeout(20)->post($url);

            $log->update([
                'http_status' => $res->status(),
                'response' => Str::limit($res->body(), 2000),
                'status' => $res->successful() ? 'sent' : 'failed',
                'sent_at' => $res->successful() ? now() : null,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Webhook member gagal', ['order' => $order->merchant_ref, 'error' => $e->getMessage()]);
            $log->update(['status' => 'failed', 'response' => Str::limit($e->getMessage(), 2000)]);
        }

        return $log->fresh();
    }

    /** Bentuk payload mengikuti contoh resmi Scalev (event payment.received). */
    public function payload(Order $order): array
    {
        $paidAt = ($order->paid_at ?? now())->toIso8601ZuluString();
        $productName = (string) config('services.member_webhook.product_name', 'Animasipro');

        return [
            'event' => self::EVENT,
            'data' => [
                'id' => (string) Str::uuid(),
                'unique_id' => (string) Str::uuid(),
                // Panel member tampaknya memakai order_id numerik sebagai kunci;
                // merchant_ref berhuruf (AP-...) bisa terbaca 0 dan dianggap duplikat.
                'order_id' => $this->numericOrderId($order),
                'payment_status' => 'paid',
                'status' => 'confirmed',
                'payment_method' => $this->paymentMethod($order),
                'paid_time' => $paidAt,
                'created_at' => $order->created_at?->toIso8601ZuluString(),
                'last_updated_at' => $paidAt,
                'business' => [
                    'username' => 'animasipro',
                ],
                'store' => [
                    'name' => 'Animasipro',
                ],
                'customer_id' => $order->id,
                // Beberapa pembaca webhook mengambil data pembeli dari objek
                // "customer", bukan "destination_address". Kirim keduanya.
                // Beberapa pembaca memakai field datar ini, bukan objek bersarang.
                'customer_email' => $order->email,
                'customer_name' => $order->name,
                'customer_phone' => $this->phone($order->whatsapp),
                'customer' => [
                    'id' => $order->id,
                    'name' => $order->name,
                    'phone' => $this->phone($order->whatsapp),
                    'email' => $order->email,
                ],
                'destination_address' => [
                    'name' => $order->name,
                    'phone' => $this->phone($order->whatsapp),
                    'email' => $order->email,
                ],
                'final_variants' => [
                    $productName => 1,
                ],
                'total_quantity' => 1,
                'gross_revenue' => number_format((float) $order->amount, 2, '.', ''),
                'net_revenue' => number_format((float) $order->amount, 2, '.', ''),
                'product_price' => number_format((float) $order->amount, 2, '.', ''),
                'payment_fee' => '0.00',
            ],
        ];
    }

    private function numericOrderId(Order $order): string
    {
        return $order->created_at->format('ymd').str_pad((string) $order->id, 5, '0', STR_PAD_LEFT);
    }

    private function paymentMethod(Order $order): string
    {
        $kode = strtoupper((string) $order->payment_method);

        return match (true) {
            str_contains($kode, 'QRIS') => 'qris',
            str_contains($kode, 'VA') => 'va_'.strtolower(str_replace('VA', '', $kode)),
            default => strtolower($kode) ?: 'bank_transfer',
        };
    }

    private function phone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone) ?? '';

        return str_starts_with($digits, '0') ? '62'.substr($digits, 1) : $digits;
    }
}
