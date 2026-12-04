@extends('layouts.app')

@section('title', 'Pembayaran '.$order->merchant_ref.' · '.$brand)
@section('body_class', 'app-page')
@section('meta')<meta name="robots" content="noindex">@endsection

@section('body')
@include('partials.header', ['hideBuy' => true])

@php
  $statusLabel = [
    'pending' => 'Menunggu pembayaran',
    'paid' => 'Lunas',
    'expired' => 'Kedaluwarsa',
    'failed' => 'Gagal',
    'refund' => 'Dikembalikan',
    'error' => 'Transaksi belum dibuat',
  ][$order->status] ?? $order->status;
@endphp

<main class="sec sec-alt app-main">
  <div class="wrap pay-wrap">
    <div class="sec-head">
      <p class="tc">Pesanan {{ $order->merchant_ref }}</p>
      <h1 class="h2">Selesaikan pembayaran</h1>
    </div>

    <div class="co">
      <div class="co-col">
        <section class="co-step" aria-labelledby="ins-judul">
          <h2 class="pay-h" id="ins-judul">
            {{ $order->payment_name ?: $order->payment_method }}
            <span class="badge badge-{{ $order->status }}" id="status-badge">{{ $statusLabel }}</span>
          </h2>

          @if ($order->status === 'pending')
            @if ($order->qr_string)
              <p>Pindai kode QR berikut dengan aplikasi e-wallet atau mobile banking yang mendukung QRIS.</p>
              <div class="pay-qr" role="img" aria-label="Kode QR pembayaran">{!! $qrSvg !!}</div>
            @elseif ($order->pay_code)
              <p>Transfer ke nomor berikut (Virtual Account / kode bayar):</p>
              <div class="pay-code">
                <code id="pay-code">{{ $order->pay_code }}</code>
                <button type="button" class="btn" data-copy="#pay-code">Salin</button>
              </div>
            @elseif ($order->pay_url)
              <p>Lanjutkan pembayaran di halaman penyedia pembayaran.</p>
            @endif

            @if ($order->pay_url)
              <a class="btn btn-primary" href="{{ $order->pay_url }}" target="_blank" rel="noopener">Buka halaman bayar</a>
            @elseif ($order->checkout_url && !$order->qr_string && !$order->pay_code)
              <a class="btn btn-primary" href="{{ $order->checkout_url }}" target="_blank" rel="noopener">Buka halaman bayar</a>
            @endif

            @if ($order->expires_at)
              <p class="pay-timer">Bayar sebelum <b>{{ $order->expires_at->timezone(config('app.timezone'))->translatedFormat('d M Y, H:i') }} WIB</b>
                · sisa <b id="countdown" data-expires="{{ $order->expires_at->timestamp }}">–</b></p>
            @endif

            @if (!empty($order->instructions))
              <div class="faq pay-ins">
                @foreach ($order->instructions as $ins)
                  <details @if($loop->first) open @endif><summary>{{ $ins['title'] ?? 'Cara bayar' }}</summary>
                    <ol>@foreach (($ins['steps'] ?? []) as $step)<li>{!! strip_tags($step, '<b><strong><i><em>') !!}</li>@endforeach</ol>
                  </details>
                @endforeach
              </div>
            @endif
          @elseif ($order->status === 'paid')
            <p>Pembayaran sudah diterima. <a class="link" href="{{ route('terima-kasih', $order) }}">Lihat konfirmasi &amp; akses kelas</a>.</p>
          @elseif ($order->status === 'error')
            <p>Transaksi pembayaran belum berhasil dibuat. Silakan <a class="link" href="{{ route('daftar') }}">ulangi pemesanan</a> atau hubungi <a class="link" href="{{ $contactUrl }}">{{ $contactLabel }}</a>.</p>
          @else
            <p>Pesanan ini sudah {{ strtolower($statusLabel) }}. Silakan <a class="link" href="{{ route('daftar') }}">buat pesanan baru</a>.</p>
          @endif
        </section>
      </div>

      <div class="co-col">
        <section class="co-step">
          <dl class="co-sum">
            <dt>Nomor pesanan</dt><dd>{{ $order->merchant_ref }}</dd>
            <dt>Nama</dt><dd>{{ $order->name }}</dd>
            <dt>Email</dt><dd>{{ $order->email }}</dd>
            <dt class="tot">Total</dt><dd class="tot">{{ \App\Support\Rupiah::format($order->amount) }}</dd>
          </dl>

          @if ($order->status === 'pending' && $order->tripay_reference)
            <form method="POST" action="{{ route('pembayaran.cek', $order) }}" id="cek-form">
              @csrf
              <button class="btn co-submit" type="submit">Saya sudah bayar · cek status</button>
            </form>
            <p class="pay-msg" id="cek-msg" role="status" aria-live="polite">@if(session('cek')){{ session('cek') }}@endif</p>
          @endif
        </section>
      </div>
    </div>
  </div>
</main>

@include('partials.footer')
@endsection

@push('pixel')
<script>
  if (window.fbq) fbq('track', 'InitiateCheckout', {
    content_ids: [@json((string) $order->product_id)],
    content_name: @json($brand),
    content_type: 'product',
    value: {{ (int) $order->amount }},
    currency: 'IDR',
    num_items: 1
  });
</script>
@endpush

@push('scripts')
<script>
(function () {
  var d = document;
  d.querySelectorAll('[data-copy]').forEach(function (b) {
    b.addEventListener('click', function () {
      var t = d.querySelector(b.getAttribute('data-copy')).textContent.trim();
      var done = function () { b.textContent = 'Tersalin'; setTimeout(function () { b.textContent = 'Salin'; }, 1800); };
      if (navigator.clipboard) navigator.clipboard.writeText(t).then(done, function () {}); else { var r = d.createRange(); r.selectNodeContents(d.querySelector(b.getAttribute('data-copy'))); getSelection().removeAllRanges(); getSelection().addRange(r); d.execCommand('copy'); done(); }
    });
  });

  var c = d.getElementById('countdown');
  if (c) {
    var end = parseInt(c.getAttribute('data-expires'), 10) * 1000;
    var pad = function (n) { return (n < 10 ? '0' : '') + n; };
    var tick = function () {
      var s = Math.max(0, Math.floor((end - Date.now()) / 1000));
      c.textContent = pad(Math.floor(s / 3600)) + ':' + pad(Math.floor(s % 3600 / 60)) + ':' + pad(s % 60);
      if (s === 0) { c.textContent = 'kedaluwarsa'; clearInterval(iv); }
    };
    var iv = setInterval(tick, 1000); tick();
  }

  var f = d.getElementById('cek-form');
  if (f && window.fetch) {
    f.addEventListener('submit', function (e) {
      e.preventDefault();
      var b = f.querySelector('button'), m = d.getElementById('cek-msg');
      b.disabled = true; m.textContent = 'Mengecek status…';
      fetch(f.action, { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': f.querySelector('[name=_token]').value } })
        .then(function (r) { return r.json(); })
        .then(function (j) {
          if (j.redirect) { location.href = j.redirect; return; }
          m.textContent = j.message || 'Belum ada pembayaran masuk.';
        })
        .catch(function () { m.textContent = 'Gagal mengecek status. Coba lagi sebentar.'; })
        .finally(function () { b.disabled = false; });
    });
  }
})();
</script>
@endpush
