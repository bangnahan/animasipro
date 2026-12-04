<?php

use App\Http\Controllers\Admin\OrderAdminController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TripayCallbackController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('home');
Route::get('/contoh', [LandingController::class, 'contoh'])->name('contoh');

Route::get('/daftar', [CheckoutController::class, 'create'])->name('daftar');
Route::post('/daftar', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('daftar.store');

Route::get('/pembayaran/{order}', [PaymentController::class, 'show'])->name('pembayaran');
Route::post('/pembayaran/{order}/cek', [PaymentController::class, 'cek'])->middleware('throttle:12,1')->name('pembayaran.cek');
Route::get('/terima-kasih/{order}', [PaymentController::class, 'terimaKasih'])->name('terima-kasih');

// Webhook Tripay — dikecualikan dari CSRF di bootstrap/app.php
Route::post('/tripay/callback', TripayCallbackController::class)->name('tripay.callback');

// ── Panel admin (login satu akun) ────────────────────────────────────────────
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [OrderAdminController::class, 'index'])->name('pesanan');
    Route::get('/pesanan/{order}', [OrderAdminController::class, 'show'])->name('pesanan.detail');
    Route::post('/pesanan/{order}/kirim-ulang', [OrderAdminController::class, 'resend'])->name('pesanan.resend');
    Route::get('/ekspor', [OrderAdminController::class, 'export'])->name('ekspor');
});

Route::get('/masuk', fn () => view('admin.masuk'))->middleware('guest')->name('masuk');
Route::post('/masuk', function (\Illuminate\Http\Request $r) {
    $data = $r->validate(['email' => ['required', 'email'], 'password' => ['required']]);
    if (\Illuminate\Support\Facades\Auth::attempt($data, $r->boolean('ingat'))) {
        $r->session()->regenerate();
        return redirect()->intended(route('admin.pesanan'));
    }
    return back()->withErrors(['email' => 'Email atau kata sandi tidak cocok.'])->onlyInput('email');
})->middleware(['guest', 'throttle:6,1'])->name('masuk.kirim');
Route::post('/keluar', function (\Illuminate\Http\Request $r) {
    \Illuminate\Support\Facades\Auth::logout();
    $r->session()->invalidate();
    $r->session()->regenerateToken();
    return redirect()->route('masuk');
})->middleware('auth')->name('keluar');
