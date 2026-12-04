<footer class="foot">
  <div class="wrap">
    <img class="logo-img foot-logo" src="{{ asset('media/brand/logo-264.png') }}" alt="{{ $brand }}" width="132" height="19" loading="lazy">
    <span>© {{ $brand }} · Video animasi lewat chat di Claude</span>
    <nav aria-label="Tautan">
      <a href="{{ $memberUrl }}" target="_blank" rel="noopener">Member area</a>
      <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>
      <a href="{{ $contactUrl }}" target="_blank" rel="noopener">{{ $contactLabel }}</a>
    </nav>
  </div>
</footer>
