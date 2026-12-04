<?php

namespace Tests\Feature;

use App\Jobs\SendAccessEmail;
use App\Models\CapiEvent;
use App\Models\EmailLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\WebhookEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class AnimasiproFlowTest extends TestCase
{
    use RefreshDatabase;

    private const MERCHANT = 'T12345';
    private const PRIVATE_KEY = 'priv-key-test';
    private const API_KEY = 'api-key-test';
    private const TRIPAY = 'https://tripay.co.id/api-sandbox';
    private const GRAPH = 'graph.facebook.com';
    private const MAILKETING = 'api.mailketing.co.id';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'app.url' => 'https://animasipro.test',
            'services.tripay.mode' => 'sandbox',
            'services.tripay.merchant_code' => self::MERCHANT,
            'services.tripay.api_key' => self::API_KEY,
            'services.tripay.private_key' => self::PRIVATE_KEY,
            'services.meta.pixel_id' => '1234567890',
            'services.meta.capi_token' => 'capi-token-test',
            'services.meta.test_event_code' => null,
            'services.mailketing.api_token' => 'mk-token-test',
            'services.mailketing.from_email' => 'halo@animasipro.com',
        ]);

        $this->fakeHttp();
    }

    private function fakeHttp(array $overrides = []): void
    {
        // Stub Http::fake pertama yang cocok yang menang, jadi pasang factory baru agar override berlaku.
        Http::swap(new \Illuminate\Http\Client\Factory);
        Http::preventStrayRequests();
        Http::fake($overrides + [
            self::TRIPAY.'/merchant/payment-channel*' => Http::response(['success' => true, 'data' => [
                ['code' => 'QRIS', 'name' => 'QRIS', 'group' => 'E-Wallet', 'active' => true],
                ['code' => 'BRIVA', 'name' => 'BRI Virtual Account', 'group' => 'Virtual Account', 'active' => true],
                ['code' => 'OFFLINE', 'name' => 'Nonaktif', 'group' => 'Retail', 'active' => false],
            ]]),
            self::TRIPAY.'/transaction/create' => function (HttpRequest $r) {
                return Http::response(['success' => true, 'data' => [
                    'reference' => 'DEV-T1234500001',
                    'merchant_ref' => $r['merchant_ref'],
                    'payment_method' => $r['method'],
                    'payment_name' => 'QRIS',
                    'amount' => $r['amount'],
                    'pay_code' => null,
                    'pay_url' => null,
                    'checkout_url' => 'https://tripay.co.id/checkout/DEV-T1234500001',
                    'qr_string' => '00020101021226670016COM.NOBUBANK.WWW0118936005030000049995',
                    'expired_time' => now()->addDay()->timestamp,
                    'instructions' => [['title' => 'Pembayaran via QRIS', 'steps' => ['Buka aplikasi', 'Pindai QR']]],
                ]]);
            },
            self::TRIPAY.'/transaction/detail*' => Http::response(['success' => true, 'data' => [
                'reference' => 'DEV-T1234500001', 'merchant_ref' => 'X', 'status' => 'UNPAID', 'amount' => 97000,
            ]]),
            self::GRAPH.'/*' => Http::response(['events_received' => 1, 'fbtrace_id' => 'TRACE']),
            self::MAILKETING.'/*' => Http::response([
                  'success' => true,
                  'data' => ['message_id' => '<test-123@animasipro.com>'],
                  'message' => 'Email queued successfully',
              ]),
        ]);
    }

    private function makeOrder(array $attrs = []): Order
    {
        return Order::create($attrs + [
            'merchant_ref' => 'AP-20261201-AB12',
            'product_id' => Product::current()->id,
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '6281234567890',
            'amount' => 97000,
            'status' => Order::PENDING,
            'tripay_reference' => 'DEV-T1234500001',
            'payment_method' => 'QRIS',
            'ip' => '203.0.113.7',
            'user_agent' => 'Mozilla/5.0 Test',
            'fbp' => 'fb.1.1700000000000.111',
            'fbc' => 'fb.1.1700000000000.ABC',
        ]);
    }

    private function sendCallback(array $data, ?string $signature = null)
    {
        $raw = json_encode($data);
        $sig = $signature ?? hash_hmac('sha256', $raw, self::PRIVATE_KEY);

        return $this->call('POST', '/tripay/callback', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_ACCEPT' => 'application/json',
            'HTTP_X_CALLBACK_SIGNATURE' => $sig,
            'HTTP_X_CALLBACK_EVENT' => 'payment_status',
        ], $raw);
    }

    private function paidPayload(Order $order, array $over = []): array
    {
        return $over + [
            'reference' => $order->tripay_reference,
            'merchant_ref' => $order->merchant_ref,
            'payment_method' => 'QRIS',
            'payment_method_code' => 'QRIS',
            'total_amount' => 97000,
            'fee_merchant' => 1500,
            'fee_customer' => 0,
            'total_fee' => 1500,
            'amount_received' => 95500,
            'is_closed_payment' => 1,
            'status' => 'PAID',
            'paid_at' => 1796100000,
            'note' => null,
        ];
    }

    private function capiRequests()
    {
        return Http::recorded(fn (HttpRequest $r) => str_contains($r->url(), self::GRAPH));
    }

    private function mailRequests()
    {
        return Http::recorded(fn (HttpRequest $r) => str_contains($r->url(), self::MAILKETING));
    }

    private function validForm(array $over = []): array
    {
        return $over + [
            'name' => 'Budi Santoso',
            'email' => 'Budi@Example.com',
            'whatsapp' => '0812-3456-7890',
            'terms' => '1',
            'method' => 'QRIS',
        ];
    }

    // 1
    public function test_landing_page_shows_eight_styles_and_buy_buttons_go_to_daftar(): void
    {
        $res = $this->get('/');

        $res->assertOk()->assertSee('Animasipro')->assertSee('chat.whatsapp.com');
        // Fokus LP sekarang mengumpulkan Lead: harga hanya muncul di halaman /daftar.
        $res->assertDontSee('Rp97.000')->assertDontSee('Rp299.000');
        $html = $res->getContent();
        $this->assertSame(8, substr_count($html, 'class="tile"'));
        foreach (range(1, 8) as $i) {
            $this->assertStringContainsString("/media/gaya-$i.webp", $html);
            $this->assertStringContainsString("/media/gaya-$i.mp4", $html);
            $this->assertFileExists(public_path("media/gaya-$i.webp"));
            $this->assertFileExists(public_path("media/gaya-$i.mp4"));
        }
        // CTA utama sekarang menuju grup WhatsApp; formulir pesanan jadi jalur kedua.
        preg_match_all('/<a[^>]*data-wa[^>]*>/', $html, $m);
        $this->assertGreaterThanOrEqual(3, count($m[0]));
        foreach ($m[0] as $a) {
            $this->assertStringContainsString('chat.whatsapp.com', $a);
        }
        preg_match_all('/<a[^>]*data-buy[^>]*>/', $html, $b);
        foreach ($b[0] as $a) {
            $this->assertStringContainsString('href="'.route('daftar').'"', $a);
        }
        $this->assertStringNotContainsString('fonts.googleapis.com', $html);
        $this->assertDoesNotMatchRegularExpression('/\{\{[A-Z_]+\}\}/', $html);
    }

    // 2
    public function test_form_validation_rejects_bad_email_empty_whatsapp_and_unchecked_terms(): void
    {
        $this->from('/daftar')->post('/daftar', $this->validForm(['email' => 'bukan-email']))
            ->assertRedirect('/daftar')->assertSessionHasErrors('email');

        $this->from('/daftar')->post('/daftar', $this->validForm(['whatsapp' => '']))
            ->assertRedirect('/daftar')->assertSessionHasErrors('whatsapp');

        $form = $this->validForm();
        unset($form['terms']);
        $this->from('/daftar')->post('/daftar', $form)
            ->assertRedirect('/daftar')->assertSessionHasErrors('terms');

        $this->from('/daftar')->post('/daftar', $this->validForm(['whatsapp' => '12']))
            ->assertSessionHasErrors('whatsapp');

        $this->assertSame(0, Order::count());
        Http::assertNotSent(fn (HttpRequest $r) => str_contains($r->url(), '/transaction/create'));
    }

    public function test_form_page_shows_price_and_only_active_channels(): void
    {
        $this->get('/daftar')->assertOk()
            ->assertSee('Rp97.000')->assertSee('Rp299.000')
            ->assertSee('BRI Virtual Account')->assertDontSee('Nonaktif')
            ->assertSee('name="terms"', false);
    }

    // 3
    public function test_order_created_and_tripay_called_with_correct_signature(): void
    {
        $res = $this->withUnencryptedCookies(['_fbp' => 'fb.1.1700000000000.999', '_fbc' => 'fb.1.1700000000000.CLICK'])
            ->withHeader('User-Agent', 'UA-Test/1.0')
            ->post('/daftar', $this->validForm());

        $order = Order::sole();
        $res->assertRedirect(route('pembayaran', $order));

        $this->assertMatchesRegularExpression('/^AP-\d{8}-[A-Z0-9]{4}$/', $order->merchant_ref);
        $this->assertSame(97000, $order->amount);
        $this->assertSame('budi@example.com', $order->email);
        $this->assertSame('6281234567890', $order->phone);
        $this->assertSame('DEV-T1234500001', $order->tripay_reference);
        $this->assertSame('pending', $order->status);
        $this->assertNotNull($order->qr_string);
        $this->assertSame('fb.1.1700000000000.999', $order->fbp);
        $this->assertSame('fb.1.1700000000000.CLICK', $order->fbc);
        $this->assertSame('UA-Test/1.0', $order->user_agent);

        $expectedSig = hash_hmac('sha256', self::MERCHANT.$order->merchant_ref.'97000', self::PRIVATE_KEY);

        Http::assertSent(function (HttpRequest $r) use ($order, $expectedSig) {
            return $r->url() === self::TRIPAY.'/transaction/create'
                && $r->method() === 'POST'
                && $r->hasHeader('Authorization', 'Bearer '.self::API_KEY)
                && $r['signature'] === $expectedSig
                && $r['merchant_ref'] === $order->merchant_ref
                && (int) $r['amount'] === 97000
                && $r['method'] === 'QRIS'
                && $r['callback_url'] === 'https://animasipro.test/tripay/callback'
                && $r['return_url'] === 'https://animasipro.test/terima-kasih/'.$order->merchant_ref;
        });

        $this->get(route('pembayaran', $order))->assertOk()
            ->assertSee($order->merchant_ref)->assertSee('<svg', false)->assertSee('cek status');
    }

    public function test_tripay_failure_keeps_order_unpaid_and_shows_error(): void
    {
        $this->fakeHttp([self::TRIPAY.'/transaction/create' => Http::response(['success' => false, 'message' => 'Invalid signature'], 400)]);

        $this->from('/daftar')->post('/daftar', $this->validForm())
            ->assertRedirect('/daftar')->assertSessionHasErrors('payment');

        $this->assertSame('error', Order::sole()->status);
    }

    // 4
    public function test_webhook_with_wrong_signature_returns_403_and_order_stays_pending(): void
    {
        $order = $this->makeOrder();

        $this->sendCallback($this->paidPayload($order), 'salah')->assertStatus(403);
        $this->sendCallback($this->paidPayload($order), '')->assertStatus(403);

        $this->assertSame('pending', $order->fresh()->status);
        $this->assertSame(0, WebhookEvent::count());
        $this->assertCount(0, $this->capiRequests());
        $this->assertSame(0, EmailLog::count());
    }

    // 5
    public function test_webhook_paid_marks_order_paid_sends_one_email_and_one_capi(): void
    {
        $order = $this->makeOrder();

        $this->sendCallback($this->paidPayload($order))->assertOk()->assertExactJson(['success' => true]);

        $order->refresh();
        $this->assertSame('paid', $order->status);
        $this->assertSame(1796100000, $order->paid_at->timestamp);
        $this->assertFalse($order->needs_review);

        $this->assertSame(1, WebhookEvent::count());
        $this->assertSame('paid', WebhookEvent::first()->result);

        $this->assertCount(1, $this->mailRequests());
        $log = EmailLog::sole();
        $this->assertSame('sent', $log->status);
        $this->assertSame('budi@example.com', $log->to_email);
        [$mailReq] = $this->mailRequests()[0];
        $this->assertSame('budi@example.com', $mailReq['recipient']);
        $this->assertStringContainsString($order->merchant_ref, $mailReq['content']);
        $this->assertStringContainsString('https://member.animasipro.com', $mailReq['content']);

        $this->assertCount(1, $this->capiRequests());
        $this->assertSame('sent', CapiEvent::sole()->status);
    }

    public function test_webhook_paid_dispatches_email_job_exactly_once(): void
    {
        Queue::fake();
        $order = $this->makeOrder();

        $this->sendCallback($this->paidPayload($order))->assertOk();
        $this->sendCallback($this->paidPayload($order))->assertOk();

        Queue::assertPushed(SendAccessEmail::class, 1);
        $this->assertCount(1, $this->capiRequests());
    }

    // 6
    public function test_duplicate_paid_webhook_does_not_resend_email_or_capi(): void
    {
        $order = $this->makeOrder();

        $this->sendCallback($this->paidPayload($order))->assertOk();
        $this->sendCallback($this->paidPayload($order))->assertOk()->assertExactJson(['success' => true]);
        $this->sendCallback($this->paidPayload($order))->assertOk();

        $this->assertSame('paid', $order->fresh()->status);
        $this->assertSame(1, WebhookEvent::count());
        $this->assertSame('duplicate:already_paid', WebhookEvent::first()->result);
        $this->assertSame(1, EmailLog::count());
        $this->assertCount(1, $this->mailRequests());
        $this->assertSame(1, CapiEvent::count());
        $this->assertCount(1, $this->capiRequests());
    }

    // 7
    public function test_paid_webhook_with_different_amount_flags_review_without_capi(): void
    {
        $order = $this->makeOrder();

        $this->sendCallback($this->paidPayload($order, ['total_amount' => 1000]))->assertOk();

        $order->refresh();
        $this->assertNotSame('paid', $order->status);
        $this->assertSame('pending', $order->status);
        $this->assertTrue($order->needs_review);
        $this->assertNull($order->paid_at);
        $this->assertCount(0, $this->capiRequests());
        $this->assertSame(0, CapiEvent::count());
        $this->assertSame(0, EmailLog::count());
        $this->assertCount(0, $this->mailRequests());
    }

    // 8
    public function test_expired_webhook_updates_status_without_capi_or_email(): void
    {
        $order = $this->makeOrder();

        $this->sendCallback($this->paidPayload($order, ['status' => 'EXPIRED', 'paid_at' => null]))->assertOk();

        $this->assertSame('expired', $order->fresh()->status);
        $this->assertCount(0, $this->capiRequests());
        $this->assertCount(0, $this->mailRequests());
        $this->assertSame(0, EmailLog::count());
        $this->assertSame(0, CapiEvent::count());
    }

    public function test_failed_and_unpaid_webhooks_never_trigger_side_effects_and_never_downgrade_paid(): void
    {
        $order = $this->makeOrder();
        $this->sendCallback($this->paidPayload($order, ['status' => 'FAILED']))->assertOk();
        $this->assertSame('failed', $order->fresh()->status);

        $paid = $this->makeOrder(['merchant_ref' => 'AP-20261201-ZZ99', 'tripay_reference' => 'DEV-2', 'status' => 'paid', 'paid_at' => now()]);
        $this->sendCallback($this->paidPayload($paid, ['status' => 'EXPIRED']))->assertOk();
        $this->assertSame('paid', $paid->fresh()->status);

        $this->assertCount(0, $this->capiRequests());
        $this->assertSame(0, EmailLog::count());
    }

    // 9
    public function test_public_pages_never_call_capi_endpoint(): void
    {
        $this->get('/')->assertOk();
        $this->get('/daftar')->assertOk();
        $this->post('/daftar', $this->validForm())->assertRedirect();
        $order = Order::sole();
        $this->get(route('pembayaran', $order))->assertOk();
        $this->postJson(route('pembayaran.cek', $order))->assertOk()->assertJson(['status' => 'pending', 'redirect' => null]);
        $this->get(route('terima-kasih', $order))->assertOk()->assertSee('belum kami terima');

        $this->assertCount(0, $this->capiRequests());
        $this->assertSame(0, CapiEvent::count());

        // Pemeriksaan statis: kode LP/form/pembayaran tidak menyentuh MetaCapi secara langsung.
        foreach (['LandingController', 'CheckoutController', 'PaymentController'] as $c) {
            $src = file_get_contents(app_path("Http/Controllers/$c.php"));
            $this->assertStringNotContainsString('MetaCapi', $src, $c);
            $this->assertStringNotContainsString('graph.facebook.com', $src, $c);
        }
        foreach (glob(resource_path('views/*.blade.php')) as $v) {
            $this->assertStringNotContainsString('graph.facebook.com', file_get_contents($v), $v);
        }
    }

    // 10
    public function test_capi_payload_contents(): void
    {
        $order = $this->makeOrder(['email' => '  Budi@Example.COM ', 'phone' => '081234567890']);

        $this->sendCallback($this->paidPayload($order))->assertOk();

        Http::assertSent(function (HttpRequest $r) use ($order) {
            if (! str_contains($r->url(), self::GRAPH)) {
                return false;
            }
            $this->assertSame('https://graph.facebook.com/v21.0/1234567890/events', $r->url());
            $e = $r['data'][0];
            $this->assertSame('Purchase', $e['event_name']);
            $this->assertSame('purchase-'.$order->merchant_ref, $e['event_id']);
            $this->assertSame('website', $e['action_source']);
            $this->assertSame(1796100000, $e['event_time']);
            $this->assertSame('IDR', $e['custom_data']['currency']);
            $this->assertSame(97000, $e['custom_data']['value']);
            $this->assertSame($order->merchant_ref, $e['custom_data']['order_id']);
            $this->assertSame('product', $e['custom_data']['content_type']);
            $this->assertSame(['ANIMASIPRO-KELAS'], $e['custom_data']['content_ids']);
            $this->assertSame([hash('sha256', 'budi@example.com')], $e['user_data']['em']);
            $this->assertSame([hash('sha256', '6281234567890')], $e['user_data']['ph']);
            $this->assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $e['user_data']['em'][0]);
            $this->assertSame('203.0.113.7', $e['user_data']['client_ip_address']);
            $this->assertSame('Mozilla/5.0 Test', $e['user_data']['client_user_agent']);
            $this->assertSame('fb.1.1700000000000.111', $e['user_data']['fbp']);
            $this->assertSame('fb.1.1700000000000.ABC', $e['user_data']['fbc']);
            $this->assertSame('capi-token-test', $r['access_token']);

            return true;
        });

        $ev = CapiEvent::sole();
        $this->assertSame('purchase-'.$order->merchant_ref, $ev->event_id);
        $this->assertStringContainsString('events_received', $ev->response);
        $this->assertSame(200, $ev->http_status);
    }

    public function test_capi_includes_test_event_code_when_configured(): void
    {
        config(['services.meta.test_event_code' => 'TEST123']);
        $order = $this->makeOrder();

        $this->sendCallback($this->paidPayload($order))->assertOk();

        Http::assertSent(fn (HttpRequest $r) => str_contains($r->url(), self::GRAPH) && $r['test_event_code'] === 'TEST123');
        $this->assertSame('TEST123', CapiEvent::sole()->test_event_code);
    }

    public function test_check_status_marks_paid_via_tripay_detail(): void
    {
        $order = $this->makeOrder();
        $this->fakeHttp([self::TRIPAY.'/transaction/detail*' => Http::response(['success' => true, 'data' => [
            'reference' => $order->tripay_reference, 'merchant_ref' => $order->merchant_ref,
            'status' => 'PAID', 'amount' => 97000, 'paid_at' => 1796100000,
        ]])]);

        $this->postJson(route('pembayaran.cek', $order))->assertOk()
            ->assertJson(['status' => 'paid', 'redirect' => route('terima-kasih', $order)]);
        $this->postJson(route('pembayaran.cek', $order))->assertOk();

        Http::assertSent(fn (HttpRequest $r) => str_starts_with($r->url(), self::TRIPAY.'/transaction/detail')
            && $r['reference'] === $order->tripay_reference);
        $this->assertSame('paid', $order->fresh()->status);
        $this->assertCount(1, $this->capiRequests());
        $this->assertCount(1, $this->mailRequests());

        $this->get(route('terima-kasih', $order))->assertOk()
            ->assertSee('Masuk area member')->assertSee($order->merchant_ref);
    }

    public function test_viewing_payment_page_never_marks_paid(): void
    {
        $order = $this->makeOrder();
        $this->get(route('pembayaran', $order))->assertOk();
        $this->get(route('terima-kasih', $order))->assertOk();

        $this->assertSame('pending', $order->fresh()->status);
        Http::assertNothingSent();
    }

    public function test_email_failure_does_not_revert_paid_status(): void
    {
        $this->fakeHttp([self::MAILKETING.'/*' => Http::response(['status' => 'failed', 'response' => 'Invalid token'], 200)]);
        $order = $this->makeOrder();

        $this->sendCallback($this->paidPayload($order))->assertOk();

        $this->assertSame('paid', $order->fresh()->status);
        $log = EmailLog::sole();
        $this->assertSame('failed', $log->status);
        $this->assertStringContainsString('Invalid token', $log->error);
        $this->assertCount(1, $this->capiRequests());
    }

    public function test_capi_retry_command_resends_for_paid_order_only(): void
    {
        $order = $this->makeOrder();
        $this->artisan('capi:retry', ['order' => $order->merchant_ref])->assertFailed();
        $this->assertCount(0, $this->capiRequests());

        $this->sendCallback($this->paidPayload($order))->assertOk();
        $this->artisan('capi:retry', ['order' => $order->merchant_ref])->assertSuccessful();

        $this->assertCount(2, $this->capiRequests());
        $ev = CapiEvent::sole();
        $this->assertSame(2, $ev->attempts);
    }
}
