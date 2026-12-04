# BRIEF — Analisa & redesain Landing Page Animasipro

Kerjakan sampai selesai. Jangan bertanya. Keputusan yang tidak diatur di sini ambil sendiri dan catat di `CATATAN-REDESAIN.md`.

## Latar

Ini landing page untuk **Animasipro** — kelas online membuat video animasi lewat chat dengan Claude.
Pemilik merasa desainnya sekarang **generik**: pola "hero kiri teks + tombol, kanan tiga kartu video", bagian fitur berderet, FAQ akordeon, dan blok harga — itu susunan yang dipakai ribuan template SaaS. Tujuannya bukan sekadar "lebih cantik", tapi **terasa seperti dibuat khusus untuk produk ini**, bukan template yang bisa dipakai produk apa pun.

## Tugas 1 — Analisa (tulis ke `ANALISA.md`)

Baca kode yang ada, lalu tulis analisa jujur. Bukan pujian. Minimal mencakup:

1. **Inventaris bagian**: daftar section di `resources/views/landing.blade.php` beserta fungsinya, dan mana yang benar-benar bekerja untuk penjualan, mana yang cuma ada karena "biasanya ada".
2. **Ciri template generik**: sebutkan konkret — pola tata letak mana, komponen mana, dan kebiasaan desain mana yang membuat halaman ini terasa seperti template (mis. hero dua kolom, grid kartu seragam, angka besar sebagai hiasan, akordeon FAQ, bilah CTA menempel).
3. **Masalah nyata di layar HP** (mayoritas trafik iklan Meta): hierarki, panjang gulir, ukuran ketuk, teks yang terlalu kecil/terlalu panjang, elemen yang saling menutupi.
4. **Yang harus dipertahankan** karena sudah bekerja: sebut alasannya.
5. **Tiga arah redesain** yang berbeda secara konsep, bukan sekadar beda warna. Untuk masing-masing: ide inti, kenapa cocok untuk produk video animasi, dan risikonya. Lalu **pilih satu** dan sebutkan alasannya.

Tulis analisa **sebelum** mengubah kode. Analisa harus merujuk nama berkas dan baris nyata, bukan kesan umum.

## Tugas 2 — Redesain

Ubah desainnya mengikuti arah yang kamu pilih. Ketentuan keras:

### Batasan yang tidak boleh dilanggar
- **Fokus halaman: mengumpulkan Lead ke grup WhatsApp.** Tidak ada harga di halaman ini sama sekali (Rp97.000 / Rp299.000 / "Hemat" / "Sekali bayar" sebagai label harga). Satu tautan kecil ke `/daftar` boleh ada di dekat penutup.
- **Semua 16 video contoh tetap tampil di halaman ini** (tidak boleh dipindah ke halaman lain, tidak boleh dikurangi). Yang tampil adalah poster; video baru diambil saat pengunjung menekan Putar.
- **Tanpa aset eksternal**: tidak ada Google Fonts, CDN, atau gambar dari internet. Font yang tersedia: `public/fonts/{unbounded,figtree,jetbrainsmono}-latin.woff2`. Semua ilustrasi/ikon digambar dengan SVG inline atau CSS.
- **Tanpa pustaka JS baru.** JavaScript yang ada (`public/js/animasipro.js`) boleh diubah, tapi harus tetap vanilla, tanpa dependensi.
- **Jangan menyentuh**: `routes/web.php`, controller selain `LandingController`, model, migrasi, `.env`, halaman `daftar`/`pembayaran`/`terima-kasih`/`admin`. Fokus hanya LP (dan `contoh` kalau perlu konsistensi).
- **Jangan mengarang** testimoni, jumlah pembeli, rating, atau statistik.
- **Kontak yang benar**: grup WhatsApp lewat `$waGroupUrl`, email `hi@animasipro.com`, WhatsApp `+62 819-1644-4458` (`$contactUrl`).

### Target rasa
Halaman harus terasa **seperti alat untuk membuat video**, bukan seperti halaman penjualan kelas. Berani: tipografi besar dan tegas, ruang kosong yang disengaja, satu gagasan visual yang berulang sebagai benang merah, dan gerak yang punya alasan (bukan animasi demi animasi). Hindari: gradasi ungu-biru, kartu bersudut membulat seragam dengan bayangan lembut, ikon garis generik, tiga kolom fitur, "trusted by", angka besar tanpa makna.

### Syarat teknis
- **Cepat**: muat awal LP di bawah 500 KB. Poster setelah dua kartu pertama pakai `loading="lazy"`. Video `preload="none"`.
- **Aksesibel**: kontras teks minimal 4.5:1, `alt` bermakna, fokus keyboard terlihat, `prefers-reduced-motion` dihormati, target ketuk minimal 44×44 px.
- **Tanpa pergeseran tata letak** saat gambar masuk (sebut `width`/`height` atau `aspect-ratio`).
- Layar 360 px harus rapi. Uji sendiri di lebar 360, 430, dan 1280.
- Semua 37 tes yang ada harus tetap lulus. Kalau teks yang diuji berubah, **sesuaikan tesnya** dan sebutkan di catatan. Jangan menghapus tes.

## Keluaran wajib

1. `ANALISA.md` — analisa seperti di Tugas 1, ditulis sebelum perubahan kode.
2. `CATATAN-REDESAIN.md` — arah yang dipilih, daftar berkas yang diubah, teks yang diganti, tes yang disesuaikan beserta alasannya, dan hal yang kamu putuskan sendiri.
3. Kode yang sudah berubah di `resources/views/landing.blade.php`, `public/css/animasipro.css`, `public/js/animasipro.js` (+ partial bila perlu).
4. Bukti: jalankan `~/php/bin/php artisan test` dan tempel hasil akhirnya (jumlah lulus/gagal) di `CATATAN-REDESAIN.md`. Semua tes harus lulus sebelum kamu selesai.

## Cara memeriksa hasil sendiri

Layanan sudah berjalan di `http://127.0.0.1:8092`. Setelah mengubah, jalankan:

```bash
cd ~/animasipro && ~/php/bin/php artisan view:clear && systemctl --user restart animasipro-web.service
```

Lalu periksa dengan curl (`curl -s http://127.0.0.1:8092/ | head -50`) dan, kalau perlu, tangkap layar dengan Chrome:

```bash
export LD_LIBRARY_PATH=$HOME/chromedeps/root/usr/lib/x86_64-linux-gnu
~/.hermes/tools/chromium-1248/chrome-linux64/chrome --headless=new --no-sandbox --disable-gpu \
  --hide-scrollbars --window-size=430,2400 --virtual-time-budget=8000 \
  --screenshot=/tmp/lp-baru.png http://127.0.0.1:8092/
```

Lihat hasil tangkapan itu sebelum menyatakan selesai — jangan menilai desain dari kode saja. Periksa juga `http://127.0.0.1:8092/contoh`.

Cadangan desain lama ada di `.backup-desain-*/` — jangan diubah, hanya untuk rujukan.
