@php($home = request()->routeIs('home') ? '' : route('home'))
<header class="top" id="top">
  <div class="wrap">
    <a class="logo" href="{{ $home }}#top" aria-label="{{ $brand }}, ke atas"><img class="logo-img" src="{{ asset('media/brand/logo-420.png') }}" srcset="{{ asset('media/brand/logo-420.png') }} 1x, {{ asset('media/brand/logo.png') }} 2x" alt="{{ $brand }}" width="180" height="26"><span class="logo-txt">{{ $brand }}</span></a>
    <nav class="nav" aria-label="Menu"><a href="{{ $home }}#contoh">Contoh</a><a href="{{ $home }}#cara">Cara kerja</a><a href="{{ $home }}#isi">Isi kelas</a><a href="{{ $home }}#faq">FAQ</a></nav>
    @if($waCta ?? false)
    <a class="btn btn-primary top-wa" href="{{ $waGroupUrl }}" target="_blank" rel="noopener" data-wa="grup">Grup WhatsApp</a>
    @elseif(! ($hideBuy ?? false))
    <a class="btn btn-primary" href="{{ route('daftar') }}" data-buy="">Pesan</a>
    @endif
  </div>
</header>
