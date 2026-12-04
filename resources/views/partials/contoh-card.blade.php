{{-- Satu bingkai di lembar kontak. Tombol Putar menutupi seluruh kartu; video baru diambil saat ditekan (modal). --}}
<article class="ex-card">
@php($webp = preg_replace('/\.jpg$/', '.webp', $item['poster']))
  <div class="ex-thumb">
    @if($webp !== $item['poster'] && is_file(public_path($webp)))<picture><source srcset="{{ asset($webp) }}" type="image/webp">@endif
    <img src="{{ asset($item['poster']) }}" alt="Poster contoh video {{ $item['title'] }} — {{ $item['desc'] }}" width="360" height="640"@if(!($eager ?? false)) loading="lazy"@endif>@if($webp !== $item['poster'] && is_file(public_path($webp)))</picture>@endif
    <span class="ex-play" aria-hidden="true"><svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor" focusable="false"><path d="M7 4.5v15l12.5-7.5z"/></svg>Putar</span>
  </div>
  <div class="ex-body">
    <span class="ex-n" aria-hidden="true">{{ sprintf('%02d', $item['id']) }}</span>
    <h3 class="ex-title">{{ $item['title'] }}</h3>
    <p class="ex-desc">{{ $item['desc'] }}</p>
  </div>
  <button
    type="button"
    class="ex-btn"
    data-video-open=""
    data-video-src="{{ asset($item['video']) }}"
    data-video-poster="{{ asset($item['poster']) }}"
    data-video-title="{{ $item['title'] }}"
    data-video-desc="{{ $item['desc'] }}"
    aria-label="Putar video: {{ $item['title'] }}"></button>
</article>
