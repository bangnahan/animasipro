<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Panel admin minimal: daftar transaksi, cari, lihat detail, kirim ulang email, ekspor CSV.
 * Tanpa ini semua pertanyaan "pesanan saya bagaimana" harus dijawab dari basis data.
 */
class OrderAdminController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $orders = Order::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('merchant_ref', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('name', 'like', "%{$q}%")
                        ->orWhere('access_code', 'like', "%{$q}%");
                });
            })
            ->when(in_array($status, [Order::PENDING, Order::PAID, Order::EXPIRED, Order::FAILED], true),
                fn ($query) => $query->where('status', $status))
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        $ringkas = [
            'total' => Order::count(),
            'paid' => Order::where('status', Order::PAID)->count(),
            'pending' => Order::where('status', Order::PENDING)->count(),
            'omzet' => (int) Order::where('status', Order::PAID)->sum('amount'),
            'hari_ini' => Order::where('status', Order::PAID)->whereDate('paid_at', now()->toDateString())->count(),
        ];

        return view('admin.pesanan', compact('orders', 'ringkas', 'q', 'status'));
    }

    public function show(Order $order): View
    {
        $order->load(['product', 'emailLogs', 'capiEvents']);

        return view('admin.pesanan-detail', compact('order'));
    }

    public function resend(Order $order)
    {
        if (! $order->isPaid()) {
            return back()->with('galat', 'Email akses hanya dikirim untuk pesanan yang sudah lunas.');
        }

        if (! $order->access_code) {
            return back()->with('galat', 'Pesanan ini belum punya kode aktivasi.');
        }

        $log = $order->emailLogs()->create([
            'to_email' => $order->email,
            'subject' => 'Akses kelas Animasipro — '.$order->access_code,
            'status' => 'queued',
        ]);

        \App\Jobs\SendAccessEmail::dispatch($order->id, $log->id);

        return back()->with('ok', 'Email akses dimasukkan ke antrean untuk '.$order->email.'.');
    }

    public function export(Request $request)
    {
        $status = (string) $request->query('status', Order::PAID);
        $rows = Order::query()
            ->when(in_array($status, [Order::PAID, Order::PENDING], true), fn ($q) => $q->where('status', $status))
            ->orderBy('id')
            ->get(['merchant_ref', 'name', 'email', 'amount', 'status', 'paid_at', 'access_code']);

        $name = 'pesanan-'.$status.'-'.now()->format('Ymd-His').'.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$name}\"",
        ];

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM supaya Excel membaca UTF-8
            fputcsv($out, ['referensi', 'nama', 'email', 'nominal', 'status', 'dibayar_pada', 'kode_aktivasi']);
            foreach ($rows as $r) {
                fputcsv($out, [
                    $r->merchant_ref,
                    $r->name,
                    $r->email,
                    $r->amount,
                    $r->status,
                    optional($r->paid_at)->format('Y-m-d H:i'),
                    $r->access_code,
                ]);
            }
            fclose($out);
        }, $name, $headers);
    }
}
