<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\WebhookEvent;
use App\Services\PaymentProcessor;
use App\Services\TripayClient;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TripayCallbackController extends Controller
{
    public function __invoke(Request $request, TripayClient $tripay, PaymentProcessor $processor)
    {
        $raw = $request->getContent();

        if (! $tripay->verifyCallback($raw, $request->header('X-Callback-Signature'))) {
            Log::warning('Tripay callback: signature tidak valid', ['ip' => $request->ip()]);

            return response()->json(['success' => false, 'message' => 'Invalid signature'], 403);
        }

        $event = $request->header('X-Callback-Event');
        if ($event && $event !== 'payment_status') {
            return response()->json(['success' => true, 'message' => 'Event diabaikan']);
        }

        $data = json_decode($raw, true);
        if (! is_array($data) || empty($data['reference']) || empty($data['status'])) {
            return response()->json(['success' => false, 'message' => 'Payload tidak valid'], 400);
        }

        // Simpan dulu sebelum diproses (unik reference + status).
        try {
            $hook = WebhookEvent::create([
                'provider' => 'tripay',
                'reference' => (string) $data['reference'],
                'merchant_ref' => $data['merchant_ref'] ?? null,
                'status' => strtoupper((string) $data['status']),
                'payload' => $raw,
            ]);
            $duplicate = false;
        } catch (UniqueConstraintViolationException) {
            $hook = WebhookEvent::where('reference', (string) $data['reference'])
                ->where('status', strtoupper((string) $data['status']))->firstOrFail();
            $duplicate = true;
        }

        $order = Order::where('merchant_ref', (string) ($data['merchant_ref'] ?? ''))->first();
        if (! $order || ($order->tripay_reference && $order->tripay_reference !== $data['reference'])) {
            $hook->update(['result' => 'order_not_found', 'processed_at' => now()]);

            return response()->json(['success' => false, 'message' => 'Order tidak ditemukan'], 404);
        }

        // Pemrosesan idempoten; callback ganda aman diproses ulang (tidak memicu email/CAPI lagi).
        $result = $processor->apply(
            $order,
            (string) $data['status'],
            (int) ($data['total_amount'] ?? 0),
            isset($data['paid_at']) && is_numeric($data['paid_at']) ? (int) $data['paid_at'] : null,
            'webhook'
        );

        $hook->update(['result' => ($duplicate ? 'duplicate:' : '').$result, 'processed_at' => now()]);

        return response()->json(['success' => true]);
    }
}
