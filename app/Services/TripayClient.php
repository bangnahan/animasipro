<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class TripayClient
{
    public function baseUrl(): string
    {
        $mode = config('services.tripay.mode') === 'production' ? 'production' : 'sandbox';

        return config("services.tripay.base_urls.$mode");
    }

    public function isConfigured(): bool
    {
        return filled(config('services.tripay.merchant_code'))
            && filled(config('services.tripay.api_key'))
            && filled(config('services.tripay.private_key'));
    }

    /** Signature transaksi CLOSED PAYMENT: HMAC-SHA256(merchant_code . merchant_ref . amount, private_key). */
    public function transactionSignature(string $merchantRef, int $amount): string
    {
        return hash_hmac(
            'sha256',
            config('services.tripay.merchant_code').$merchantRef.$amount,
            (string) config('services.tripay.private_key')
        );
    }

    /** Signature callback: HMAC-SHA256(raw_body, private_key). */
    public function callbackSignature(string $rawBody): string
    {
        return hash_hmac('sha256', $rawBody, (string) config('services.tripay.private_key'));
    }

    public function verifyCallback(string $rawBody, ?string $signature): bool
    {
        if (blank(config('services.tripay.private_key')) || blank($signature)) {
            return false;
        }

        return hash_equals($this->callbackSignature($rawBody), (string) $signature);
    }

    /**
     * Kanal pembayaran aktif (cache 1 jam). Kosong bila kredensial belum diisi atau API gagal.
     *
     * @return array<int, array{code:string,name:string,group:?string,icon_url:?string}>
     */
    public function channels(): array
    {
        if (! $this->isConfigured()) {
            return [];
        }

        $cacheKey = 'tripay.channels.'.config('services.tripay.mode');
        if ($cached = Cache::get($cacheKey)) {
            return $cached;
        }

        try {
            $res = $this->http()->get(config('services.tripay.channel_path'));
        } catch (\Throwable $e) {
            Log::warning('Tripay channel gagal', ['error' => $e->getMessage()]);

            return [];
        }

        if (! $res->successful() || ! $res->json('success')) {
            Log::warning('Tripay channel gagal', ['status' => $res->status(), 'body' => $res->body()]);

            return [];
        }

        $channels = collect($res->json('data', []))
            ->filter(fn ($c) => (bool) ($c['active'] ?? false))
            ->map(fn ($c) => [
                'code' => (string) $c['code'],
                'name' => (string) ($c['name'] ?? $c['code']),
                'group' => $c['group'] ?? null,
                'icon_url' => $c['icon_url'] ?? null,
            ])
            ->values()
            ->all();

        // Urutan tampil di formulir: QRIS paling atas (paling cepat untuk
        // produk digital), lalu dompet digital, transfer virtual account,
        // gerai retail, sisanya.
        $urutan = function (array $c): int {
            $kode = strtoupper($c['code']);
            $nama = strtoupper($c['name']);
            $grup = strtoupper((string) ($c['group'] ?? ''));

            if (str_contains($kode, 'QRIS') || str_contains($nama, 'QRIS')) {
                return 0;
            }
            if (in_array($kode, ['DANA', 'OVO', 'SHOPEEPAY', 'LINKAJA', 'GOPAY'], true)
                || str_contains($grup, 'WALLET')) {
                return 1;
            }
            if (str_contains($grup, 'VIRTUAL ACCOUNT') || str_contains($nama, 'VIRTUAL ACCOUNT')) {
                return 2;
            }
            if (str_contains($grup, 'RETAIL') || str_contains($nama, 'ALFAMART') || str_contains($nama, 'INDOMARET')) {
                return 3;
            }

            return 4;
        };

        usort($channels, function (array $a, array $b) use ($urutan): int {
            return [$urutan($a), strtoupper($a['name'])] <=> [$urutan($b), strtoupper($b['name'])];
        });

        Cache::put($cacheKey, $channels, now()->addHour());

        return $channels;
    }

    /** Membuat transaksi; mengembalikan `data` dari respons Tripay. */
    public function createTransaction(Order $order, string $method): array
    {
        $product = $order->product;
        $payload = [
            'method' => $method,
            'merchant_ref' => $order->merchant_ref,
            'amount' => $order->amount,
            'customer_name' => $order->name,
            'customer_email' => $order->email,
            'customer_phone' => $order->phone,
            'order_items' => [[
                'sku' => $product->sku,
                'name' => $product->name,
                'price' => $order->amount,
                'quantity' => 1,
            ]],
            'callback_url' => rtrim(config('app.url'), '/').'/tripay/callback',
            'return_url' => rtrim(config('app.url'), '/').'/terima-kasih/'.$order->merchant_ref,
            'expired_time' => now()->addHours(config('services.tripay.expiry_hours', 24))->timestamp,
            'signature' => $this->transactionSignature($order->merchant_ref, $order->amount),
        ];

        $res = $this->http()->asForm()->post('/transaction/create', $payload);

        if (! $res->successful() || ! $res->json('success')) {
            throw new RuntimeException('Tripay transaction/create gagal: '.($res->json('message') ?? $res->status()));
        }

        return (array) $res->json('data');
    }

    /** Detail transaksi untuk cek status. */
    public function transactionDetail(string $reference): array
    {
        $res = $this->http()->get('/transaction/detail', ['reference' => $reference]);

        if (! $res->successful() || ! $res->json('success')) {
            throw new RuntimeException('Tripay transaction/detail gagal: '.($res->json('message') ?? $res->status()));
        }

        return (array) $res->json('data');
    }

    protected function http(): PendingRequest
    {
        return Http::baseUrl($this->baseUrl())
            ->withToken((string) config('services.tripay.api_key'))
            ->acceptJson()
            ->timeout(20);
    }
}
