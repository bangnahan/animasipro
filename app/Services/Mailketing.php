<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class Mailketing
{
    /**
     * Kirim email lewat API Mailketing. Mengembalikan message id (bila ada) atau null.
     *
     * @throws RuntimeException bila konfigurasi kosong atau API menolak.
     */
    public function send(string $to, string $subject, string $html): ?string
    {
        $token = config('services.mailketing.api_token');
        $from = config('services.mailketing.from_email');
        if (blank($token) || blank($from)) {
            throw new RuntimeException('MAILKETING_API_TOKEN / MAILKETING_FROM_EMAIL belum diisi');
        }

        // Mailketing v2 menolak body form-encoded: balasannya "Validation failed"
        // untuk semua field. Permintaan harus dikirim sebagai JSON.
        $res = Http::withHeaders(['X-Api-Token' => $token])
            ->timeout(20)
            ->post(config('services.mailketing.endpoint'), [
                'from_name' => config('services.mailketing.from_name'),
                'from_email' => $from,
                'recipient' => $to,
                'subject' => $subject,
                'content' => $html,
            ]);

        // Bentuk balasan: {"success": true|false, "data": {...}|null, "message": "...", "errors": {...}}
        // Tidak ada field "status". Cek "success" dan baca message_id di dalam data.
        if (! $res->successful() || $res->json('success') !== true) {
            throw new RuntimeException('Mailketing gagal: HTTP '.$res->status().' '.mb_substr($res->body(), 0, 500));
        }

        $id = $res->json('data.message_id');

        return $id !== null ? (string) $id : null;
    }
}
