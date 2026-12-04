@extends('layouts.app')

@section('title', $brand . ' · Video animasi lewat chat di Claude')
@section('body_class', 'lp')

@section('meta')
<meta name="description" content="Kelas video singkat dan skill untuk Claude: tulis ide di chat, terima video animasi bernarasi dalam MP4. 90+ gaya animasi, bisa dari HP. Tanya apa saja di grup WhatsApp.">
<meta property="og:type" content="website">
<meta property="og:title" content="{{ $brand }} · Video animasi lewat chat di Claude">
<meta property="og:description" content="Kelas video singkat dan skill untuk Claude: tulis ide di chat, terima video animasi bernarasi dalam MP4. 90+ gaya animasi, bisa dari HP. Tanya apa saja di grup WhatsApp.">
<meta property="og:image" content="{{ asset('media/gaya-1.webp') }}">
@endsection

{{--
  Tata letak "naskah per adegan": tiap bagian adalah satu adegan bernomor (data-scene) yang ditandai
  keyframe di atas lintasan (.cue). Bilah transport (#sticky-cta) membaca adegan-adegan ini.
--}}
@php($m = asset('media'))
@section('body')
@include('partials.header', ['hideBuy' => true, 'waCta' => true])

<main>
{{-- 01 · Ide --}}
<section class="scene hero" id="ide" data-scene="Ide" aria-labelledby="judul">
  <div class="wrap">
    <p class="cue"><span class="cue-k" aria-hidden="true"></span><span class="cue-n">01</span><span class="cue-t">Ide</span></p>
    <h1 class="h1" id="judul">Tulis idenya di chat. <em>Terima videonya.</em></h1>

    <div class="hero-grid">
      <div class="demo" aria-label="Contoh: dari brief di chat menjadi video" role="group">
        <figure class="brief">
          <figcaption class="brief-cap">Contoh brief di chat Claude</figcaption>
          <p class="brief-msg"><span class="sr-only">Bikin video 9:16 gaya papan kapur: kenapa Bulan selalu menghadap kita dengan sisi yang sama?</span><span class="brief-txt" aria-hidden="true" data-type>Bikin video 9:16 gaya papan kapur: kenapa Bulan selalu menghadap kita dengan sisi yang sama?</span><span class="caret" aria-hidden="true"></span></p>
        </figure>
        <div class="demo-track" aria-hidden="true"><i></i><i></i><i></i><b></b></div>
        <figure class="demo-out">
          <div class="frame"><img src="{{ $m }}/gaya-7.webp" alt="Cuplikan hasil: papan kapur hijau bertuliskan “Kenapa Bulan selalu menghadap kita?” dengan tangan memegang penunjuk dan tokoh kecil di depannya" width="304" height="540" fetchpriority="high"><video muted loop playsinline preload="none" aria-hidden="true" data-src="{{ $m }}/gaya-7.mp4" data-hero></video></div>
          <figcaption class="demo-cap">MP4 · 9:16 · Chalkboard</figcaption>
        </figure>
      </div>

      <div class="hero-txt">
        <p class="lead">{{ $brand }} berisi kelas video singkat dan skill untuk Claude. Kamu menulis brief dan menyetujui naskahnya. Skill menggarap animasi, narasi, dan efek suaranya sampai jadi file MP4.</p>
        <div class="hero-cta">
          <a class="btn btn-primary btn-wa-go" href="{{ $waGroupUrl }}" target="_blank" rel="noopener" data-wa="grup">@include('partials.ikon-wa')Tanya di grup WhatsApp</a>
          <a class="btn-text" href="#contoh">Tonton 16 contoh <span aria-hidden="true">↓</span></a>
        </div>
        <p class="hero-proof">Contoh video di halaman ini dibuat dengan skill yang sama yang kamu pelajari.</p>
      </div>
    </div>
  </div>
</section>

{{-- 02 · Hasil: lembar kontak 16 video --}}
<section class="scene scene-night" id="contoh" data-scene="Hasil" aria-labelledby="contoh-judul">
  <div class="wrap">
    <p class="cue"><span class="cue-k" aria-hidden="true"></span><span class="cue-n">02</span><span class="cue-t">Hasil</span></p>
    <div class="scene-head">
      <h2 class="h2" id="contoh-judul">16 video iklan, semuanya dibuat lewat chat.</h2>
      <p class="lead">Semua contoh di halaman ini dibuat dengan cara yang diajarkan di kelas. Ketuk salah satu untuk menontonnya bersuara.</p>
    </div>
    <div class="sheet">
      @foreach($featuredContoh as $item)
        @include('partials.contoh-card', ['item' => $item, 'eager' => $loop->index < 2])
      @endforeach
      <div class="sheet-next"><span class="ex-n">17</span><p>Video berikutnya: punyamu.</p><a href="{{ $waGroupUrl }}" target="_blank" rel="noopener" data-wa="grup">Tanya caranya di grup <span aria-hidden="true">→</span></a></div>
    </div>
    <p class="sheet-note">Mau mengirim semua contoh ini ke teman? <a class="link" href="{{ route('contoh') }}">Lihat contoh hasil</a> di satu halaman tersendiri.</p>
  </div>
</section>

{{-- 03 · Naskah: cara kerja --}}
<section class="scene" id="cara" data-scene="Naskah" aria-labelledby="cara-judul">
  <div class="wrap">
    <p class="cue"><span class="cue-k" aria-hidden="true"></span><span class="cue-n">03</span><span class="cue-t">Naskah</span></p>
    <div class="scene-head">
      <h2 class="h2" id="cara-judul">Empat langkah dari ide sampai file MP4.</h2>
    </div>
    <ol class="rail">
      <li class="key"><span class="key-n">Langkah 1</span><h3>Tulis brief</h3><p>Sebut topik, durasi, rasio, dan gaya yang kamu pilih dari katalog. Satu kalimat ide juga cukup.</p></li>
      <li class="key"><span class="key-n">Langkah 2</span><h3>Setujui naskah</h3><p>Claude memecah idemu jadi adegan lengkap dengan durasinya. Kamu cek dulu, baru dianimasikan.</p>
        <ol class="scenes" aria-label="Contoh naskah per adegan"><li><b>01 Kucing terpeleset</b><span>0:00</span></li><li><b>02 Membalik badan</b><span>0:16</span></li><li><b>03 Mendarat empuk</b><span>0:38</span></li></ol></li>
      <li class="key"><span class="key-n">Langkah 3</span><h3>Skill menggarap</h3><p>Animasi dibuat per adegan, narasi dan efek suara diletakkan pas di gerakannya, lalu dijadikan file MP4.</p></li>
      <li class="key"><span class="key-n">Langkah 4</span><h3>Revisi lewat chat</h3><p>Tunjuk bagian yang kurang pas. Bagian itu saja yang diubah, sisanya tetap.</p><p class="bubble">adegan 3 kelamaan, dipercepat ya</p></li>
    </ol>
  </div>
</section>

{{-- 04 · Gaya: delapan pratinjau bisu --}}
<section class="scene scene-alt" id="gaya" data-scene="Gaya" aria-labelledby="gaya-judul">
  <div class="wrap">
    <p class="cue"><span class="cue-k" aria-hidden="true"></span><span class="cue-n">04</span><span class="cue-t">Gaya</span></p>
    <div class="scene-head">
      <h2 class="h2" id="gaya-judul">Satu skill, puluhan gaya animasi.</h2>
      <p class="lead">Delapan contoh dari 90+ gaya di katalog. Tiap video dibuat dari satu ide dengan skill yang sama.</p>
    </div>
    <div class="gallery" role="region" tabindex="0" aria-label="Delapan contoh gaya">
      <figure class="tile"><div class="frame"><img src="{{ $m }}/gaya-1.webp" alt="Contoh gaya Roblox" width="304" height="540" loading="lazy"><video muted loop playsinline preload="none" aria-hidden="true" data-src="{{ $m }}/gaya-1.mp4"></video></div><figcaption><span class="cat">Gim</span><b>Roblox</b><small>Di kota ini, teriakan cuma bisa dipakai sekali</small></figcaption></figure>
      <figure class="tile"><div class="frame"><img src="{{ $m }}/gaya-2.webp" alt="Contoh gaya Minecraft Style" width="304" height="540" loading="lazy"><video muted loop playsinline preload="none" aria-hidden="true" data-src="{{ $m }}/gaya-2.mp4"></video></div><figcaption><span class="cat">Gim</span><b>Minecraft Style</b><small>Microwave ditemukan gara-gara cokelat meleleh di saku</small></figcaption></figure>
      <figure class="tile"><div class="frame"><img src="{{ $m }}/gaya-3.webp" alt="Contoh gaya Mainan kayu 3D" width="304" height="540" loading="lazy"><video muted loop playsinline preload="none" aria-hidden="true" data-src="{{ $m }}/gaya-3.mp4"></video></div><figcaption><span class="cat">3D</span><b>Mainan kayu 3D</b><small>Gurita punya berapa lengan? Yuk hitung bareng!</small></figcaption></figure>
      <figure class="tile"><div class="frame"><img src="{{ $m }}/gaya-4.webp" alt="Contoh gaya Manga page" width="304" height="540" loading="lazy"><video muted loop playsinline preload="none" aria-hidden="true" data-src="{{ $m }}/gaya-4.mp4"></video></div><figcaption><span class="cat">Ilustrasi</span><b>Manga page</b><small>Sushi dulu cara mengawetkan ikan, nasinya dibuang</small></figcaption></figure>
      <figure class="tile"><div class="frame"><img src="{{ $m }}/gaya-5.webp" alt="Contoh gaya 3D explainer" width="304" height="540" loading="lazy"><video muted loop playsinline preload="none" aria-hidden="true" data-src="{{ $m }}/gaya-5.mp4"></video></div><figcaption><span class="cat">3D</span><b>3D explainer</b><small>Baju astronot sebenarnya pesawat antariksa mini</small></figcaption></figure>
      <figure class="tile"><div class="frame"><img src="{{ $m }}/gaya-6.webp" alt="Contoh gaya Lego" width="304" height="540" loading="lazy"><video muted loop playsinline preload="none" aria-hidden="true" data-src="{{ $m }}/gaya-6.mp4"></video></div><figcaption><span class="cat">3D</span><b>Lego</b><small>Borobudur disusun dari dua juta batu tanpa semen</small></figcaption></figure>
      <figure class="tile"><div class="frame"><img src="{{ $m }}/gaya-7.webp" alt="Contoh gaya Chalkboard Style" width="304" height="540" loading="lazy"><video muted loop playsinline preload="none" aria-hidden="true" data-src="{{ $m }}/gaya-7.mp4"></video></div><figcaption><span class="cat">Ilustrasi</span><b>Chalkboard Style</b><small>Kenapa Bulan selalu menghadap kita dengan sisi yang sama?</small></figcaption></figure>
      <figure class="tile"><div class="frame"><img src="{{ $m }}/gaya-8.webp" alt="Contoh gaya Grafik balap" width="304" height="540" loading="lazy"><video muted loop playsinline preload="none" aria-hidden="true" data-src="{{ $m }}/gaya-8.mp4"></video></div><figcaption><span class="cat">Data</span><b>Grafik balap</b><small>Jakarta salip Tokyo: kota terbesar dunia 1975–2050</small></figcaption></figure>
    </div>
    <p class="gal-note">Pratinjau diputar tanpa suara. Ketuk video untuk menjeda atau memutarnya.</p>
  </div>
</section>

{{-- 05 · Isi kelas: panel spesifikasi, bukan kartu fitur --}}
<section class="scene" id="isi" data-scene="Isi kelas" aria-labelledby="isi-judul">
  <div class="wrap">
    <p class="cue"><span class="cue-k" aria-hidden="true"></span><span class="cue-n">05</span><span class="cue-t">Isi kelas</span></p>
    <div class="scene-head">
      <h2 class="h2" id="isi-judul">Kelas, skill, dan katalog gaya dalam satu paket.</h2>
    </div>
    <div class="isi">
      <dl class="panel">
        <div><dt>Kelas video</dt><dd><b>10 modul, 1–2 menit per modul</b>Dari memasang skill sampai video pertama, ditambah tutorial meniru gaya animasi dan meracik prompt sendiri. Tiap modul ada tugas kecil yang langsung dicoba.</dd></div>
        <div><dt>Skill Claude</dt><dd><b>Yang mengerjakan videonya</b>Dipasang sekali di Claude. Skill ini memecah idemu jadi naskah per adegan, membuat animasinya, memasang narasi dan efek suara, lalu menyimpannya menjadi file MP4.</dd></div>
        <div><dt>Katalog</dt><dd><b>90+ gaya, prompt tersusun sendiri</b>3D, gim, ilustrasi, sampai grafik data. Pilih jenis video, gaya, durasi, dan audio di katalog, lalu tempel prompt-nya ke chat.</dd></div>
        <div><dt>Format</dt><dd><b>16:9 · 9:16 · 1:1</b>Mendatar untuk YouTube, tegak untuk Reels dan TikTok, kotak untuk feed.</dd></div>
        <div><dt>Durasi</dt><dd><b>15 detik sampai 10 menit</b>Dari Reels pendek sampai explainer YouTube.</dd></div>
        <div><dt>Perangkat</dt><dd><b>HP atau laptop</b>Lewat claude.ai di browser. Perangkatmu tidak perlu spesifikasi tinggi.</dd></div>
        <div><dt>Akses</dt><dd><b>Tanpa batas waktu</b>Versi baru skill dan materi kelas ikut kamu terima. Link masuk dan kode aktivasi dikirim ke email.</dd></div>
      </dl>
      <div class="untuk">
        <h3>Dibuat untuk</h3>
        <ul>
          <li><b>Kreator konten</b>Fakta unik, sejarah, atau sains jadi video bernarasi untuk Reels, TikTok, dan YouTube, tanpa merekam wajah.</li>
          <li><b>Guru &amp; pengajar</b>Topik yang susah dijelaskan di papan tulis jadi animasi pendek untuk kelas atau channel belajar.</li>
          <li><b>Pemula</b>Kamu tidak menggerakkan objek satu per satu. Yang dipelajari cara memberi brief dan merevisi lewat chat.</li>
        </ul>
      </div>
    </div>
  </div>
</section>

{{-- 06 · Tanya: FAQ sebagai tanya-jawab chat --}}
<section class="scene scene-alt" id="faq" data-scene="Tanya" aria-labelledby="faq-judul">
  <div class="wrap">
    <p class="cue"><span class="cue-k" aria-hidden="true"></span><span class="cue-n">06</span><span class="cue-t">Tanya</span></p>
    <div class="qa-wrap">
    <div class="scene-head">
      <h2 class="h2" id="faq-judul">Yang sering ditanyakan.</h2>
      <p class="lead">Ketuk pertanyaan untuk membuka jawabannya. Pertanyaanmu tidak ada di sini? Tanyakan di grup, ke <a class="link" href="{{ $contactUrl }}" target="_blank" rel="noopener">{{ $contactLabel }}</a>, atau email <a class="link" href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>.</p>
    </div>
    <div class="qa">
      <details><summary>Harus pakai Claude berbayar?</summary><p>Tidak harus. Skill-nya bisa dipakai dengan Claude paket gratis lewat claude.ai, lalu MP4-nya kamu unduh dari chat. Claude Pro disarankan kalau kamu mau rutin bikin video, karena lewat Claude Code di komputer proses pembuatan videonya jalan di perangkatmu dan batas pemakaiannya lebih longgar.</p></details>
      <details><summary>Harus punya laptop?</summary><p>Tidak. Dengan paket gratis, skill dipakai lewat claude.ai di HP atau laptop.</p></details>
      <details><summary>Laptop saya biasa saja, cukup?</summary><p>Cukup, karena yang bekerja adalah layanan AI di browser. Perangkatmu tidak perlu spesifikasi tinggi — bahkan bisa dibuka dari HP.</p></details>
      <details><summary>Boleh dipakai untuk video klien?</summary><p>Boleh, hasilnya milik kamu sepenuhnya, termasuk untuk kebutuhan promosi usaha sendiri maupun proyek klien.</p></details>
      <details><summary>Kalau saya tertinggal, apakah bisa diulang?</summary><p>Bisa. Materinya tersimpan di member area, jadi kelas bisa dibuka ulang kapan saja sesuai waktumu.</p></details>
      <details><summary>Belum pernah bikin animasi, bisa ikut?</summary><p>Bisa. Aturan gerak kamera dan transisinya sudah ada di skill, dan kode animasinya dikerjakan Claude. Bagianmu menentukan cerita dan tampilannya.</p></details>
      <details><summary>Video jenis apa yang bisa dibuat?</summary><p>Umumnya explainer 1–10 menit dan Reels atau story 30–60 detik, dengan rasio 16:9, 9:16, atau 1:1. ElevenLabs untuk narasi dan efek suara sifatnya opsional.</p></details>
      <details><summary>Ada biaya bulanan?</summary><p>Tidak ada langganan untuk kelas dan skill-nya; aksesnya tanpa batas waktu beserta versi barunya. Biaya bulanan hanya ada kalau kamu memilih Claude Pro atau paket berbayar ElevenLabs.</p></details>
      <details><summary>Aksesnya dikirim ke mana?</summary><p>Link akses dan kode aktivasi dikirim ke email yang kamu isi saat memesan, setelah pembayaranmu diterima. Kelasnya ditonton di <a class="link" href="{{ $memberUrl }}" target="_blank" rel="noopener">member area</a>.</p></details>
    </div>
    </div>
  </div>
</section>

{{-- 07 · Gabung: kartu penutup --}}
<section class="scene scene-night end" id="gabung" data-scene="Gabung" aria-labelledby="gabung-judul">
  <div class="wrap">
    <p class="cue"><span class="cue-k" aria-hidden="true"></span><span class="cue-n">07</span><span class="cue-t">Gabung</span></p>
    <h2 class="end-h" id="gabung-judul">Tanya dulu, di grup.</h2>
    <div class="end-grid">
      <div class="end-txt">
        <p>Kalau ada yang belum jelas — cara pakainya, cocok atau tidak untuk pekerjaanmu, sampai berapa lama sampai bisa bikin sendiri — tanyakan langsung di grup.</p>
        <p><b>Kami jawab satu per satu di sana.</b> Tidak perlu daftar apa pun untuk masuk.</p>
      </div>
      <div class="end-act">
        <a class="btn btn-primary btn-wa-go btn-xl" href="{{ $waGroupUrl }}" target="_blank" rel="noopener" data-wa="grup">@include('partials.ikon-wa')Gabung grup WhatsApp</a>
        <ul class="contact" aria-label="Kontak lain">
          <li><span>WhatsApp admin</span><a href="{{ $contactUrl }}" target="_blank" rel="noopener">{{ preg_replace('/^WhatsApp\s*/i', '', $contactLabel) }}</a></li>
          <li><span>Email</span><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></li>
        </ul>
        <p class="end-buy">Sudah yakin dan mau langsung pesan? <a class="link" href="{{ route('daftar') }}" data-buy="">Buka formulir pesanan</a>.</p>
      </div>
    </div>
  </div>
</section>
</main>

{{-- Bilah transport: playhead mengikuti posisi gulir, keyframe = adegan. Diisi oleh animasipro.js. --}}
<div class="transport" id="sticky-cta" role="region" aria-label="Posisi di halaman dan ajakan gabung grup" hidden>
  <div class="transport-track" aria-hidden="true"><span class="transport-fill"></span><span class="transport-keys"></span></div>
  <p class="transport-now"><span class="transport-n" id="transport-n">02/07</span><span class="transport-t" id="transport-t">Hasil</span></p>
  <a class="btn btn-primary transport-btn" href="{{ $waGroupUrl }}" target="_blank" rel="noopener" data-wa="grup">Gabung grup</a>
  <button type="button" class="transport-close" id="sticky-cta-close" aria-label="Tutup bilah ajakan"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6 6 18" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg></button>
</div>

@include('partials.contoh-modal')
@include('partials.footer')
@endsection

@push('scripts')
<script src="{{ asset('js/animasipro.js') }}?v={{ filemtime(public_path('js/animasipro.js')) }}"></script>
@endpush
