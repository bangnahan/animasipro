<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\PaymentProcessor;
use App\Services\TripayClient;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Halaman pembayaran TIDAK PERNAH menandai lunas sendiri. Hanya cek() yang mengambil status
 * langsung dari API Tripay lalu menyerahkannya ke PaymentProcessor.
 */
class PaymentController extends Controller
{
    public function show(Order $order)
    {
        $qrSvg = null;
        if ($order->status === Order::PENDING && $order->qr_string) {
            $writer = new Writer(new ImageRenderer(new RendererStyle(280, 1), new SvgImageBackEnd));
            $qrSvg = preg_replace('/^<\?xml[^>]*>\s*/', '', $writer->writeString($order->qr_string));
        }

        return view('pembayaran', ['order' => $order, 'qrSvg' => $qrSvg]);
    }

    public function cek(Request $request, Order $order, TripayClient $tripay, PaymentProcessor $processor)
    {
        $message = 'Pembayaran belum kami terima. Kalau baru saja membayar, tunggu 1–2 menit lalu cek lagi.';

        if (! $order->isPaid() && $order->tripay_reference) {
            try {
                $detail = $tripay->transactionDetail($order->tripay_reference);
                if (($detail['merchant_ref'] ?? $order->merchant_ref) === $order->merchant_ref) {
                    $processor->apply(
                        $order,
                        (string) ($detail['status'] ?? ''),
                        (int) ($detail['amount'] ?? 0),
                        isset($detail['paid_at']) && is_numeric($detail['paid_at']) ? (int) $detail['paid_at'] : null,
                        'cek-status'
                    );
                }
            } catch (\Throwable $e) {
                Log::warning('Cek status Tripay gagal', ['order' => $order->merchant_ref, 'error' => $e->getMessage()]);
                $message = 'Status belum bisa dicek saat ini. Coba lagi sebentar.';
            }
            $order->refresh();
        }

        $redirect = null;
        if ($order->isPaid()) {
            $redirect = route('terima-kasih', $order);
        } elseif ($order->status !== Order::PENDING) {
            $message = 'Status pesanan: '.$order->status.'.';
        } elseif ($order->needs_review) {
            $message = 'Pembayaranmu sedang kami tinjau. Tim kami akan menghubungimu.';
        }

        if ($request->expectsJson()) {
            return response()->json(['status' => $order->status, 'redirect' => $redirect, 'message' => $redirect ? null : $message]);
        }

        return $redirect ? redirect($redirect) : redirect()->route('pembayaran', $order)->with('cek', $message);
    }

    public function terimaKasih(Order $order)
    {
        $order->loadMissing('product');

        return view('terima-kasih', ['order' => $order]);
    }
}
