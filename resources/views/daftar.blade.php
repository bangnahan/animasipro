@extends('layouts.app')

@section('title', 'Daftar · '.$brand)
@section('body_class', 'app-page')

@section('body')
@include('partials.header', ['hideBuy' => true])

<main class="sec sec-alt app-main">
  <div class="wrap">
    <div class="sec-head">
      <p class="tc">Formulir pemesanan</p>
      <h1 class="h2">Pesan {{ $brand }}</h1>
      <p class="lead">Isi data di bawah. Link akses kelas dikirim ke email setelah pembayaran diterima.</p>
    </div>

    <form class="co" method="POST" action="{{ route('daftar.store') }}" novalidate id="form-daftar">
      @csrf
      <input type="hidden" name="fbclid" value="{{ old('fbclid', request('fbclid')) }}">

      <div class="co-col">
        @if ($errors->has('payment'))
          <p class="co-err" role="alert">{{ $errors->first('payment') }}</p>
        @endif

        <fieldset class="co-step">
          <legend><span class="co-n">1</span>Data pemesan</legend>

          <label class="co-f">
            <span>Nama lengkap</span>
            <input type="text" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="100" required
                   @error('name') aria-invalid="true" aria-describedby="err-name" @enderror>
            @error('name')<small class="co-ferr" id="err-name">{{ $message }}</small>@enderror
          </label>

          <label class="co-f">
            <span>Email <small>link akses dikirim ke sini</small></span>
            <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" inputmode="email" maxlength="150" required
                   @error('email') aria-invalid="true" aria-describedby="err-email" @enderror>
            @error('email')<small class="co-ferr" id="err-email">{{ $message }}</small>@enderror
          </label>

          <label class="co-f">
            <span>Nomor WhatsApp <small>contoh 0812 3456 7890</small></span>
            <input type="tel" name="whatsapp" value="{{ old('whatsapp') }}" autocomplete="tel" inputmode="tel" maxlength="20" required
                   @error('whatsapp') aria-invalid="true" aria-describedby="err-wa" @enderror>
            @error('whatsapp')<small class="co-ferr" id="err-wa">{{ $message }}</small>@enderror
          </label>
        </fieldset>

        <fieldset class="co-step">
          <legend><span class="co-n">2</span>Metode pembayaran</legend>
          @if (count($channels))
            <div class="co-pay" role="radiogroup">
              @foreach ($channels as $ch)
                <label class="co-pm {{ old('method', $channels[0]['code']) === $ch['code'] ? 'on' : '' }}">
                  <input type="radio" name="method" value="{{ $ch['code'] }}" @checked(old('method', $channels[0]['code']) === $ch['code'])>
                  <span class="co-pm-name">{{ $ch['name'] }}</span>
                </label>
              @endforeach
            </div>
          @else
            <p class="co-note">Daftar metode pembayaran sedang tidak tersedia. Kamu tetap bisa mengirim formulir; bila pembayaran belum aktif, pesan kesalahan akan tampil.</p>
            <input type="hidden" name="method" value="QRIS">
          @endif
          @error('method')<small class="co-ferr">{{ $message }}</small>@enderror
        </fieldset>
      </div>

      <div class="co-col">
        <fieldset class="co-step">
          <legend><span class="co-n">3</span>Ringkasan</legend>
          <div class="co-opt on">
            <span></span>
            <span><span class="co-opt-name">{{ $product->name }}</span><span class="co-opt-note">Sekali bayar · akses tanpa batas waktu</span></span>
            <span class="co-opt-price">@if($hargaCoret)<s>{{ $hargaCoret }}</s>@endif<b>{{ $harga }}</b></span>
            @if($hemat)<span class="co-opt-save">Hemat {{ $hemat }}</span>@endif
          </div>
          <dl class="co-sum">
            <dt>Harga normal</dt><dd>@if($hargaCoret)<s>{{ $hargaCoret }}</s>@else{{ $harga }}@endif</dd>
            <dt class="tot">Total bayar</dt><dd class="tot">{{ $harga }}</dd>
          </dl>

          <label class="co-terms">
            <input type="checkbox" name="terms" value="1" @checked(old('terms')) required
                   @error('terms') aria-invalid="true" @enderror>
            <span>Saya setuju dengan syarat &amp; ketentuan: produk digital, akses dikirim ke email setelah pembayaran diterima, dan pembayaran tidak dapat dikembalikan setelah akses dikirim.</span>
          </label>
          @error('terms')<small class="co-ferr">{{ $message }}</small>@enderror

          <button class="btn co-submit" type="submit">Lanjut ke pembayaran · {{ $harga }}</button>
          <p class="co-note"><svg aria-hidden="true"><use href="#i-lock"/></svg>Pembayaran diproses oleh Tripay. Data kamu hanya dipakai untuk pesanan ini.</p>
        </fieldset>
      </div>
    </form>
  </div>
</main>

@include('partials.footer')
@endsection

@push('pixel')
<script>
  if (window.fbq) fbq('track', 'AddToCart', {
    content_ids: [@json($produkId)],
    content_name: @json($brand),
    content_type: 'product',
    value: {{ (int) $hargaAngka }},
    currency: 'IDR'
  });
</script>
@endpush

@push('scripts')
<script>
(function () {
  var f = document.getElementById('form-daftar');
  f.querySelectorAll('.co-pm input').forEach(function (r) {
    r.addEventListener('change', function () {
      f.querySelectorAll('.co-pm').forEach(function (l) { l.classList.toggle('on', l.contains(r) && r.checked); });
    });
  });
  var terkirim = false;
  f.addEventListener('submit', function () {
    var b = f.querySelector('.co-submit');
    // Hanya kirim bila isian wajib sudah terisi; formulir ini novalidate, jadi diperiksa sendiri.
    var isi = ['name', 'email', 'whatsapp'].every(function (n) {
      var el = f.querySelector('[name="' + n + '"]');
      return el && el.value.trim().length > 1;
    });
    var setuju = f.querySelector('[name="terms"]');
    var metode = f.querySelector('.co-pm input:checked');
    var sah = isi && setuju && setuju.checked && !!metode;

    // AddPaymentInfo dikirim sekali, tepat saat pembeli menekan "Lanjut ke pembayaran".
    if (sah && !terkirim && window.fbq) {
      terkirim = true;
      fbq('track', 'AddPaymentInfo', {
        content_ids: [@json($produkId)],
        content_name: @json($brand),
        content_type: 'product',
        value: {{ (int) $hargaAngka }},
        currency: 'IDR'
      });
    }
    setTimeout(function () { b.disabled = true; b.textContent = 'Memproses…'; }, 0);
  });
})();
</script>
@endpush
