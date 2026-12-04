<?php

namespace App\Providers;

use App\Models\Product;
use App\Support\Rupiah;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Data brand untuk semua halaman publik (layouts, partials, LP).
        View::composer(['layouts.*', 'partials.*', 'landing', 'contoh', 'daftar', 'pembayaran', 'terima-kasih'], function ($view) {
            static $shared = null;
            if ($shared === null) {
                $product = Product::current();
                $coret = $product->compare_price && $product->compare_price > $product->price ? $product->compare_price : null;
                $shared = [
                    'brand' => 'Animasipro',
                    'product' => $product,
                    'harga' => Rupiah::format($product->price),
                    'hargaCoret' => $coret ? Rupiah::format($coret) : null,
                    'hemat' => $coret ? Rupiah::format($coret - $product->price) : null,
                    // Dipakai event Meta di sisi browser: nominal harus angka, bukan "Rp97.000".
                    'hargaAngka' => (int) $product->price,
                    'produkId' => (string) $product->getKey(),
                    'memberUrl' => $product->memberUrl(),
                    'activationUrl' => (string) config('services.animasipro.member_activation_url'),
                    'waGroupUrl' => (string) config('services.animasipro.wa_group_url'),
                    'contactUrl' => (string) config('services.animasipro.contact_url'),
                      'contactLabel' => (string) config('services.animasipro.contact_label'),
                      'contactEmail' => (string) config('services.animasipro.contact_email'),
                  ];
            }
            foreach ($shared as $k => $v) {
                if (! array_key_exists($k, $view->getData())) {
                    $view->with($k, $v);
                }
            }
        });
    }
}
