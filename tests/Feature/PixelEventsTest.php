<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Event pixel browser per halaman funnel:
 *  /daftar      → AddToCart (saat muat) + AddPaymentInfo (saat tombol ditekan)
 *  /pembayaran  → InitiateCheckout
 * Harga dikirim sebagai angka, bukan "Rp97.000".
 */
class PixelEventsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.meta.pixel_id' => '1513665196894722']);
        Product::create([
            'sku' => 'ANIMASIPRO',
            'name' => 'Animasipro',
            'price' => 97000,
            'compare_price' => 299000,
            'is_active' => true,
        ]);
    }

    public function test_daftar_mengirim_add_to_cart_dan_add_payment_info(): void
    {
        $html = $this->get('/daftar')->assertOk()->getContent();

        $this->assertStringContainsString("fbq('track', 'AddToCart'", $html);
        $this->assertStringContainsString('AddPaymentInfo', $html);
        $this->assertStringContainsString('value: 97000', $html);
        $this->assertStringContainsString("currency: 'IDR'", $html);
        // Nominal tidak boleh berupa string berformat rupiah.
        $this->assertStringNotContainsString("value: 'Rp", $html);
    }

    public function test_stack_pixel_tidak_bersarang_di_dalam_script(): void
    {
        $html = $this->get('/daftar')->assertOk()->getContent();

        // Blok AddToCart harus berada di antara <script> dan </script> miliknya sendiri.
        $pos = strpos($html, "fbq('track', 'AddToCart'");
        $this->assertNotFalse($pos);

        $sebelum = substr($html, 0, $pos);
        $this->assertSame(1, substr_count($sebelum, '<script>') - substr_count($sebelum, '</script>'),
            'Blok pixel harus dibuka tepat satu <script> yang belum ditutup.');
    }

    public function test_pembayaran_mengirim_initiate_checkout(): void
    {
        $order = Order::create([
            'merchant_ref' => 'AP-PIXEL-0001',
            'product_id' => Product::first()->id,
            'name' => 'Pembeli Uji',
            'email' => 'pixel@animasipro.test',
            'phone' => '081200000000',
            'amount' => 97000,
            'status' => Order::PENDING,
        ]);

        $html = $this->get('/pembayaran/'.$order->merchant_ref)->assertOk()->getContent();

        $this->assertStringContainsString("fbq('track', 'InitiateCheckout'", $html);
        $this->assertStringContainsString('value: 97000', $html);
        $this->assertStringNotContainsString("fbq('track', 'AddToCart'", $html);
    }

    public function test_tanpa_pixel_id_tidak_ada_script_facebook(): void
    {
        config(['services.meta.pixel_id' => null]);

        $html = $this->get('/daftar')->assertOk()->getContent();

        $this->assertStringNotContainsString('connect.facebook.net', $html);
        $this->assertStringNotContainsString("'AddToCart'", $html);
    }
}
