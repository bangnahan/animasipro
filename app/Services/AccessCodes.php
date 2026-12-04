<?php

namespace App\Services;

use App\Models\AccessCode;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

/**
 * Persediaan kode aktivasi dari panel member area (menu Kode aktivasi).
 * Satu kode dipakai tepat satu pembeli; kode diambil dengan lock agar dua
 * pembayaran yang masuk bersamaan tidak pernah mendapat kode yang sama.
 */
class AccessCodes
{
    public function assign(Order $order): ?AccessCode
    {
        if ($order->access_code) {
            return AccessCode::where('code', $order->access_code)->first();
        }

        return DB::transaction(function () use ($order) {
            $code = AccessCode::whereNull('order_id')
                ->orderBy('id')
                ->lockForUpdate()
                ->first();

            if (! $code) {
                return null;
            }

            $code->update(['order_id' => $order->id, 'assigned_at' => now()]);
            $order->update(['access_code' => $code->code]);

            return $code;
        });
    }

    /** @return array{total:int, terpakai:int, sisa:int} */
    public function stock(): array
    {
        $total = AccessCode::count();
        $used = AccessCode::whereNotNull('order_id')->count();

        return ['total' => $total, 'terpakai' => $used, 'sisa' => $total - $used];
    }
}
