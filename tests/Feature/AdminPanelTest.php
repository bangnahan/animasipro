<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Panel admin minimal: hanya untuk pemilik. Yang diuji di sini: tamu ditolak,
 * pemilik bisa melihat transaksi, mencari, membuka detail, dan mengekspor CSV.
 */
class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'Pemilik',
            'email' => 'pemilik@animasipro.test',
            'password' => bcrypt('rahasia-panel'),
        ]);
    }

    private function order(array $ubah = []): Order
    {
        return Order::create(array_merge([
            'merchant_ref' => 'AP-TEST-0001',
            'product_id' => \App\Models\Product::first()?->id,
            'name' => 'Pembeli Uji',
            'email' => 'pembeli@animasipro.test',
            'phone' => '081200000000',
            'amount' => 97000,
            'status' => Order::PAID,
            'paid_at' => now(),
        ], $ubah));
    }

    public function test_tamu_diarahkan_ke_halaman_masuk(): void
    {
        $this->get('/admin')->assertRedirect(route('masuk'));
        $this->get('/admin/ekspor')->assertRedirect(route('masuk'));
    }

    public function test_halaman_masuk_tampil(): void
    {
        $this->get('/masuk')->assertOk()->assertSee('Panel transaksi');
    }

    public function test_kata_sandi_salah_ditolak(): void
    {
        $this->admin();

        $this->post('/masuk', ['email' => 'pemilik@animasipro.test', 'password' => 'salah'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_pemilik_bisa_masuk_dan_melihat_daftar_pesanan(): void
    {
        $admin = $this->admin();
        $this->order();

        $this->post('/masuk', ['email' => $admin->email, 'password' => 'rahasia-panel'])
            ->assertRedirect(route('admin.pesanan'));

        $this->actingAs($admin)->get('/admin')
            ->assertOk()
            ->assertSee('AP-TEST-0001')
            ->assertSee('Pembeli Uji')
            ->assertSee('Omzet lunas');
    }

    public function test_pencarian_dan_filter_status(): void
    {
        $admin = $this->admin();
        $this->order();
        $this->order(['merchant_ref' => 'AP-TEST-0002', 'email' => 'lain@animasipro.test', 'status' => Order::PENDING, 'paid_at' => null]);

        $this->actingAs($admin)->get('/admin?q=lain@animasipro.test')
            ->assertOk()->assertSee('AP-TEST-0002')->assertDontSee('AP-TEST-0001');

        $this->actingAs($admin)->get('/admin?status=pending')
            ->assertOk()->assertSee('AP-TEST-0002')->assertDontSee('AP-TEST-0001');
    }

    public function test_detail_menampilkan_kode_aktivasi(): void
    {
        $admin = $this->admin();
        $order = $this->order(['access_code' => 'MPPP-ZXFN']);

        $this->actingAs($admin)->get('/admin/pesanan/'.$order->merchant_ref)
            ->assertOk()->assertSee('MPPP-ZXFN')->assertSee('pembeli@animasipro.test');
    }

    public function test_ekspor_csv_hanya_pesanan_lunas(): void
    {
        $admin = $this->admin();
        $this->order(['access_code' => 'AAAA-BBBB']);
        $this->order(['merchant_ref' => 'AP-TEST-0003', 'status' => Order::PENDING, 'paid_at' => null]);

        $res = $this->actingAs($admin)->get('/admin/ekspor');
        $res->assertOk();
        $csv = $res->streamedContent();

        $this->assertStringContainsString('referensi,nama,email', $csv);
        $this->assertStringContainsString('AP-TEST-0001', $csv);
        $this->assertStringContainsString('AAAA-BBBB', $csv);
        $this->assertStringNotContainsString('AP-TEST-0003', $csv);
    }

    public function test_kirim_ulang_ditolak_untuk_pesanan_belum_lunas(): void
    {
        $admin = $this->admin();
        $order = $this->order(['status' => Order::PENDING, 'paid_at' => null, 'access_code' => null]);

        $this->actingAs($admin)->post('/admin/pesanan/'.$order->merchant_ref.'/kirim-ulang')
            ->assertSessionHas('galat');
    }

    public function test_keluar_mengakhiri_sesi(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/keluar')->assertRedirect(route('masuk'));
        $this->assertGuest();
    }
}
