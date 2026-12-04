@extends('layouts.app')

@section('title', 'Terima kasih · '.$brand)
@section('body_class', 'app-page')
@section('meta')<meta name="robots" content="noindex">@endsection

@if ($order->isPaid())
@push('pixel')
fbq('track', 'Purchase', {value: {{ (int) $order->amount }}, currency: 'IDR', content_ids: @json([$order->product->sku]), content_type: 'product'}, {eventID: @json($order->purchaseEventId())});
@endpush
@endif

@section('body')
@include('partials.header', ['hideBuy' => true])

<main class="sec sec-alt app-main">
  <div class="wrap pay-wrap">
    @if ($order->isPaid())
      <div class="co-done thanks">
        <p class="tc">Pesanan {{ $order->merchant_ref }} · lunas</p>
        <h1 class="h2">Terima kasih, {{ $order->name }}! Pembayaranmu sudah kami terima.</h1>
        <p class="lead">Link akses juga kami kirim ke <b>{{ $order->email }}</b>. Simpan nomor pesanan <b>{{ $order->merchant_ref }}</b> untuk keperluan bantuan.</p>
        @if ($order->access_code)
          <div style="margin:22px 0 18px;padding:18px 20px;border:1px dashed #B9C7F5;border-radius:12px;background:#F4F7FF;text-align:center">
            <p style="margin:0 0 6px;font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:#5A6B95">Kode aktivasi kamu</p>
            <p style="margin:0;font-family:'Courier New',monospace;font-size:24px;font-weight:bold;letter-spacing:.14em;color:#1D3FBF">{{ $order->access_code }}</p>
          </div>
          <p class="lead">Buka <a class="link" href="{{ $activationUrl }}" target="_blank" rel="noopener">halaman aktivasi</a>, masukkan kode di atas, kelas langsung terbuka.</p>
        @endif
        <a class="btn btn-primary" href="{{ $memberUrl }}" target="_blank" rel="noopener">Masuk area member</a>
        <p class="co-note">Email belum masuk dalam 10 menit? Cek folder spam/promosi atau hubungi <a class="link" href="{{ $contactUrl }}">{{ $contactLabel }}</a>.</p>
      </div>
    @else
      <div class="co-done thanks">
        <p class="tc">Pesanan {{ $order->merchant_ref }}</p>
        <h1 class="h2">Pembayaran belum kami terima.</h1>
        <p class="lead">Kalau kamu baru saja membayar, tunggu sebentar lalu cek status di halaman pembayaran.</p>
        <a class="btn btn-primary" href="{{ route('pembayaran', $order) }}">Ke halaman pembayaran</a>
      </div>
    @endif
  </div>
</main>

@include('partials.footer')
@endsection
