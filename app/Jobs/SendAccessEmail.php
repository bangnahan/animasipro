<?php

namespace App\Jobs;

use App\Models\EmailLog;
use App\Models\Order;
use App\Services\Mailketing;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Email "akses kelas" setelah lunas. Kegagalan dicatat di email_logs dan TIDAK menyentuh status order.
 */
class SendAccessEmail implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public array $backoff = [60, 300];

    public function __construct(public int $orderId, public int $emailLogId) {}

    public function handle(Mailketing $mailketing): void
    {
        $log = EmailLog::find($this->emailLogId);
        $order = Order::with('product')->find($this->orderId);
        if (! $log || ! $order || $log->status === 'sent') {
            return;
        }

        $html = view('emails.akses-kelas', [
            'order' => $order,
            'memberUrl' => $order->product->memberUrl(),
            'activationUrl' => (string) config('services.animasipro.member_activation_url'),
            'logoUrl' => rtrim((string) config('app.url'), '/').'/media/brand/logo-email.png',
        ])->render();

        try {
            $messageId = $mailketing->send($log->to_email, $log->subject, $html);
            $log->update(['status' => 'sent', 'message_id' => $messageId, 'error' => null]);
        } catch (\Throwable $e) {
            $log->update(['status' => 'failed', 'error' => mb_substr($e->getMessage(), 0, 2000)]);
            // Tidak dilempar ulang: status lunas tidak boleh terpengaruh. Dicoba ulang lewat release().
            if ($this->job && $this->attempts() < $this->tries) {
                $this->release($this->backoff[$this->attempts() - 1] ?? 300);
            }
        }
    }
}
