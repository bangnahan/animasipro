<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Services\TripayClient;
use App\Support\Phone;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    public function __construct(protected TripayClient $tripay) {}

    public function create()
    {
        return view('daftar', ['channels' => $this->tripay->channels()]);
    }

    public function store(Request $request)
    {
        $channels = $this->tripay->channels();
        $codes = array_column($channels, 'code');

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'string', 'email:rfc,filter', 'max:150'],
            'whatsapp' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s().]+$/'],
            'terms' => ['accepted'],
            'method' => array_filter(['required', 'string', 'max:30', $codes ? Rule::in($codes) : null]),
            'fbclid' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'whatsapp.regex' => 'Nomor WhatsApp hanya boleh berisi angka.',
            'terms.accepted' => 'Kamu perlu menyetujui syarat & ketentuan.',
            'method.required' => 'Pilih metode pembayaran.',
            'method.in' => 'Metode pembayaran tidak tersedia.',
        ]);

        $phone = Phone::normalize($data['whatsapp']);
        if (! preg_match('/^628\d{7,12}$/', $phone)) {
            return back()->withInput()->withErrors(['whatsapp' => 'Nomor WhatsApp tidak valid. Contoh: 0812 3456 7890.']);
        }

        $product = Product::current();

        $order = Order::create([
            'merchant_ref' => Order::generateMerchantRef(),
            'product_id' => $product->id,
            'name' => trim($data['name']),
            'email' => mb_strtolower(trim($data['email'])),
            'phone' => $phone,
            'amount' => $product->price,
            'status' => Order::PENDING,
            'payment_method' => $data['method'],
            'ip' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 1000),
            'fbp' => $this->cookie($request, '_fbp'),
            'fbc' => $this->cookie($request, '_fbc') ?: $this->fbcFromClickId($data['fbclid'] ?? null),
        ]);

        try {
            if (! $this->tripay->isConfigured()) {
                throw new \RuntimeException('Kredensial Tripay belum diisi');
            }
            $trx = $this->tripay->createTransaction($order, $data['method']);
        } catch (\Throwable $e) {
            Log::error('Gagal membuat transaksi Tripay', ['order' => $order->merchant_ref, 'error' => $e->getMessage()]);
            $order->update(['status' => Order::ERROR]);

            return back()->withInput()->withErrors([
                'payment' => 'Pembayaran belum bisa dibuat saat ini. Coba lagi beberapa saat lagi atau pilih metode lain.',
            ]);
        }

        $order->update([
            'tripay_reference' => $trx['reference'] ?? null,
            'payment_method' => $trx['payment_method'] ?? $data['method'],
            'payment_name' => $trx['payment_name'] ?? null,
            'pay_code' => $trx['pay_code'] ?? null,
            'pay_url' => $trx['pay_url'] ?? null,
            'checkout_url' => $trx['checkout_url'] ?? null,
            'qr_string' => $trx['qr_string'] ?? null,
            'instructions' => $trx['instructions'] ?? null,
            'expires_at' => isset($trx['expired_time']) ? Carbon::createFromTimestamp((int) $trx['expired_time'], config('app.timezone')) : null,
        ]);

        return redirect()->route('pembayaran', $order);
    }

    protected function cookie(Request $request, string $name): ?string
    {
        $v = $request->cookies->get($name);

        return is_string($v) && $v !== '' ? mb_substr($v, 0, 255) : null;
    }

    protected function fbcFromClickId(?string $fbclid): ?string
    {
        return filled($fbclid) ? 'fb.1.'.((int) (microtime(true) * 1000)).'.'.$fbclid : null;
    }
}
