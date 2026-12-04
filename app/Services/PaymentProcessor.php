<?php

namespace App\Services;

use App\Jobs\SendAccessEmail;
use App\Models\EmailLog;
use App\Models\Order;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Satu-satunya tempat status order diubah berdasarkan status Tripay.
 * Dipanggil oleh webhook (signature valid) dan oleh endpoint cek-status (data langsung dari API Tripay).
 */
class PaymentProcessor
{
    public const RESULT_PAID = 'paid';
    public const RESULT_ALREADY_PAID = 'already_paid';
    public const RESULT_AMOUNT_MISMATCH = 'amount_mismatch';
    public const RESULT_STATUS_UPDATED = 'status_updated';
    public const RESULT_IGNORED = 'ignored';
    public const RESULT_NEEDS_REVIEW = 'needs_review';

    public function __construct(
        protected MetaCapi $capi,
        protected MemberWebhook $member,
        protected AccessCodes $codes,
    ) {}

    public function apply(Order $order, string $tripayStatus, int $paidAmount, ?int $paidAtTimestamp, string $source): string
    {
        $tripayStatus = strtoupper(trim($tripayStatus));

        if ($tripayStatus === 'PAID') {
            return $this->markPaid($order, $paidAmount, $paidAtTimestamp, $source);
        }

        $map = ['EXPIRED' => Order::EXPIRED, 'FAILED' => Order::FAILED, 'UNPAID' => Order::PENDING, 'REFUND' => Order::REFUND];
        if (! isset($map[$tripayStatus])) {
            return self::RESULT_IGNORED;
        }

        return DB::transaction(function () use ($order, $map, $tripayStatus) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->first();
            // Status lunas tidak pernah diturunkan otomatis, kecuali REFUND (hanya status, tanpa efek lain).
            if ($locked->isPaid() && $tripayStatus !== 'REFUND') {
                return self::RESULT_IGNORED;
            }
            $locked->update(['status' => $map[$tripayStatus]]);

            return self::RESULT_STATUS_UPDATED;
        });
    }

    protected function markPaid(Order $order, int $paidAmount, ?int $paidAtTimestamp, string $source): string
    {
        return DB::transaction(function () use ($order, $paidAmount, $paidAtTimestamp, $source) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->first();

            if ($locked->isPaid()) {
                return self::RESULT_ALREADY_PAID;
            }

            if ($paidAmount !== (int) $locked->amount) {
                $locked->update([
                    'needs_review' => true,
                    'review_note' => sprintf('[%s] PAID dengan nominal %d, seharusnya %d (%s)', now(), $paidAmount, $locked->amount, $source),
                ]);
                Log::warning('Nominal PAID tidak cocok', ['order' => $locked->merchant_ref, 'paid' => $paidAmount, 'amount' => $locked->amount]);

                return self::RESULT_AMOUNT_MISMATCH;
            }

            if ($locked->status !== Order::PENDING) {
                // mis. sudah EXPIRED lalu datang PAID: jangan otomatis lunas, minta ditinjau.
                $locked->update([
                    'needs_review' => true,
                    'review_note' => sprintf('[%s] PAID diterima saat status %s (%s)', now(), $locked->status, $source),
                ]);

                return self::RESULT_NEEDS_REVIEW;
            }

            // Transisi pending → paid. Hanya di cabang ini email & CAPI dipicu.
            $locked->update([
                'status' => Order::PAID,
                'paid_at' => $paidAtTimestamp ? Carbon::createFromTimestamp($paidAtTimestamp, config('app.timezone')) : now(),
            ]);

            // Ambil satu kode aktivasi dari persediaan. Kalau kosong, order tetap lunas
            // dan email terkirim tanpa kode; kode bisa disusulkan dari panel admin.
            try {
                $this->codes->assign($locked);
            } catch (\Throwable $e) {
                Log::error('Gagal mengambil kode aktivasi', ['order' => $locked->merchant_ref, 'error' => $e->getMessage()]);
            }

            $log = EmailLog::create([
                'order_id' => $locked->id,
                'to_email' => $locked->email,
                'subject' => 'Akses kelas Animasipro · '.$locked->merchant_ref,
                'status' => 'queued',
            ]);

            SendAccessEmail::dispatch($locked->id, $log->id)->afterCommit();

            DB::afterCommit(function () use ($locked) {
                try {
                    $this->capi->sendPurchase($locked->fresh());
                } catch (\Throwable $e) {
                    Log::error('CAPI gagal setelah lunas', ['order' => $locked->merchant_ref, 'error' => $e->getMessage()]);
                }

                // Daftarkan pembeli ke panel member area (format webhook Scalev).
                try {
                    $this->member->sendPaid($locked->fresh());
                } catch (\Throwable $e) {
                    Log::error('Webhook member gagal setelah lunas', ['order' => $locked->merchant_ref, 'error' => $e->getMessage()]);
                }
            });

            return self::RESULT_PAID;
        });
    }
}
