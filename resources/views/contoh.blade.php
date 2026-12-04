@extends('layouts.app')

@section('title', 'Contoh hasil · ' . $brand)
@section('body_class', 'lp lp-contoh')

@section('meta')
<meta name="description" content="{{ count($contohList) }} contoh video iklan yang dibuat dengan {{ $brand }}. Semua contoh di halaman ini dibuat dengan cara yang diajarkan di kelas.">
<meta property="og:type" content="website">
<meta property="og:title" content="Contoh hasil · {{ $brand }}">
<meta property="og:description" content="Semua contoh di halaman ini dibuat dengan cara yang diajarkan di kelas.">
<meta property="og:image" content="{{ asset('media/contoh/contoh-1.jpg') }}">
@endsection

@section('body')
@include('partials.header', ['hideBuy' => true, 'waCta' => true])

<main class="app-main">
  <section class="scene scene-night" aria-labelledby="galeri-judul">
    <div class="wrap">
      <p class="cue"><span class="cue-k" aria-hidden="true"></span><span class="cue-n">{{ count($contohList) }}</span><span class="cue-t">Contoh hasil</span></p>
      <div class="scene-head">
        <h1 class="h2" id="galeri-judul">{{ count($contohList) }} contoh hasil nyata.</h1>
        <p class="lead">Semua contoh di halaman ini dibuat dengan cara yang diajarkan di kelas. Ketuk salah satu untuk menontonnya bersuara.</p>
      </div>
      <div class="sheet sheet-lg">
        @foreach($contohList as $item)
          @include('partials.contoh-card', ['item' => $item, 'eager' => $loop->index < 2])
        @endforeach
      </div>
      <div class="ex-cta-band">
        <div class="ex-cta-copy">
          <h2>Mau bikin yang seperti ini? Tanya dulu di grup.</h2>
          <p class="lead">{{ $brand }} · kelas singkat dan skill untuk Claude. Akses lewat kode aktivasi.</p>
        </div>
        <div class="ex-cta-actions">
          <a class="btn btn-primary btn-wa-go" href="{{ $waGroupUrl }}" target="_blank" rel="noopener" data-wa="grup">@include('partials.ikon-wa')Tanya di grup WhatsApp</a>
          <a class="btn btn-ghost" href="{{ route('home') }}#isi">Lihat isi kelas</a>
        </div>
      </div>
    </div>
  </section>
</main>

@include('partials.contoh-modal')
@include('partials.footer')
@endsection

@push('scripts')
<script src="{{ asset('js/animasipro.js') }}?v={{ filemtime(public_path('js/animasipro.js')) }}"></script>
@endpush
