<?php

namespace App\Services;

use App\Models\CapiEvent;
use App\Models\Order;
use App\Support\Phone;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Meta Conversions API — HANYA dipanggil oleh PaymentProcessor setelah order berubah pending → paid,
 * atau manual lewat `php artisan capi:retry {order}`.
 */
class MetaCapi
{
    public static function hash(string $value): string
    {
        return hash('sha256', $value);
    }

    public function endpoint(): string
    {
        return sprintf(
            'https://graph.facebook.com/%s/%s/events',
            config('services.meta.graph_version', 'v21.0'),
            config('services.meta.pixel_id')
        );
    }

    public function buildPurchasePayload(Order $order): array
    {
        $order->loadMissing('product');

        $userData = array_filter([
            'em' => [self::hash(mb_strtolower(trim($order->email)))],
            'ph' => [self::hash(Phone::normalize($order->phone))],
            'client_ip_address' => $order->ip,
            'client_user_agent' => $order->user_agent,
            'fbp' => $order->fbp,
            'fbc' => $order->fbc,
        ], fn ($v) => filled($v));

        $event = [
            'event_name' => 'Purchase',
            'event_time' => ($order->paid_at ?? now())->timestamp,
            'event_id' => $order->purchaseEventId(),
            'action_source' => 'website',
            'event_source_url' => rtrim(config('app.url'), '/').'/daftar',
            'user_data' => $userData,
            'custom_data' => [
                'value' => $order->amount,
                'currency' => 'IDR',
                'order_id' => $order->merchant_ref,
                'content_ids' => [$order->product->sku],
                'content_type' => 'product',
            ],
        ];

        $payload = ['data' => [$event]];
        if ($code = config('services.meta.test_event_code')) {
            $payload['test_event_code'] = $code;
        }

        return $payload;
    }

    /**
     * Kirim Purchase. Tanpa $force, event_id yang sudah tercatat tidak dikirim lagi (idempoten).
     */
    public function sendPurchase(Order $order, bool $force = false): CapiEvent
    {
        $eventId = $order->purchaseEventId();
        $payload = $this->buildPurchasePayload($order);

        try {
            $event = CapiEvent::create([
                'order_id' => $order->id,
                'event_id' => $eventId,
                'event_name' => 'Purchase',
                'payload' => $payload,
                'status' => 'pending',
                'test_event_code' => $payload['test_event_code'] ?? null,
            ]);
        } catch (UniqueConstraintViolationException) {
            $event = CapiEvent::where('event_id', $eventId)->firstOrFail();
            if (! $force) {
                return $event;
            }
            $event->update([
                'payload' => $payload,
                'test_event_code' => $payload['test_event_code'] ?? null,
            ]);
        }

        if (blank(config('services.meta.pixel_id')) || blank(config('services.meta.capi_token'))) {
            $event->update(['status' => 'skipped', 'response' => 'META_PIXEL_ID / META_CAPI_TOKEN kosong']);

            return $event;
        }

        $event->increment('attempts');

        try {
            $res = Http::asJson()->timeout(15)
                ->post($this->endpoint(), $payload + ['access_token' => (string) config('services.meta.capi_token')]);

            $event->update([
                'status' => $res->successful() ? 'sent' : 'failed',
                'http_status' => $res->status(),
                'response' => $res->body(),
                'sent_at' => $res->successful() ? now() : $event->sent_at,
            ]);
        } catch (\Throwable $e) {
            Log::error('CAPI Purchase gagal', ['order' => $order->merchant_ref, 'error' => $e->getMessage()]);
            $event->update(['status' => 'failed', 'response' => $e->getMessage()]);
        }

        return $event->refresh();
    }
}
