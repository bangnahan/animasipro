# CATATAN REDESAIN — Landing page Animasipro

Analisa (ditulis sebelum kode diubah): `ANALISA.md`. Cadangan desain lama: `.backup-desain-20261203-1205/` (tidak disentuh).

## Arah yang dipilih: C — "Naskah per adegan"

Halaman disusun seperti keluaran Langkah 2 produknya sendiri: naskah per adegan.
Tujuh adegan bernomor, masing-masing satu tugas:

| Adegan | id | Isi | Tugas penjualan |
|---|---|---|---|
| 01 Ide | `#ide` | Judul besar + peragaan *brief diketik → keyframe → bingkai video* + CTA WA | Janji + CTA di layar pertama |
| 02 Hasil | `#contoh` | **Lembar kontak** 16 video (poster; video diambil saat Putar) | Bukti utama, dipindah ke urutan ke-2 |
| 03 Naskah | `#cara` | Empat langkah di atas rel keyframe | Cara kerja |
| 04 Gaya | `#gaya` | 8 pratinjau bisu (deret geser di HP, grid 4 di desktop) | Bukti "90+ gaya" |
| 05 Isi kelas | `#isi` | Panel spesifikasi label:nilai + "Dibuat untuk" | Isi paket, tanpa harga |
| 06 Tanya | `#faq` | FAQ sebagai tanya-jawab chat | Mematahkan keberatan |
| 07 Gabung | `#gabung` | Kartu penutup: CTA WA besar, kontak, 1 tautan kecil ke /daftar | Penutup |

**Benang merah visual**: keyframe belah ketupat di atas lintasan berpenggaris (`.cue`). Muncul di kepala tiap
adegan, sebagai rel cara kerja, di peragaan hero, sebagai poin "Dibuat untuk", dan di **bilah transport**
(`#sticky-cta`) yang menggantikan bilah CTA lama: playhead kuning = posisi gulir, keyframe = awal tiap adegan,
label = adegan yang sedang dibaca ("03/07 Naskah").

**Gerak yang punya alasan** (semuanya mati di `prefers-reduced-motion`, dan tanpa JS halaman tampil lengkap/statis):
1. Hero: brief diketik → tiga keyframe menyala → bingkai berubah dari abu-abu ke warna dan bilah kuning terisi →
   video bisu diputar. Memperagakan "chat → video".
2. Keyframe di kepala adegan dan di rel cara kerja terisi setelah dilewati (progres baca).
3. Playhead bilah transport mengikuti gulir.

Palet: kertas `#F4F2EC`, tinta `#121210`, malam `#0E0F12`, brand `#2D5BFF` (keyframe & tombol), kuning playhead
`#FFC83D` (hanya di latar gelap/hiasan). Tanpa gradasi, tanpa bayangan lembut, sudut 4–6 px.

## Berkas yang diubah / ditambah

| Berkas | Perubahan |
|---|---|
| `resources/views/landing.blade.php` | Ditulis ulang (7 adegan, bilah transport). `body_class` = `lp`. |
| `resources/views/contoh.blade.php` | Disamakan dengan LP (lembar kontak gelap, header WA, CTA band). |
| `resources/views/partials/contoh-card.blade.php` | Kartu lembar kontak: nomor, judul, tombol Putar menutupi seluruh kartu (≥44 px), `<picture>` WebP + JPG. |
| `resources/views/partials/header.blade.php` | Parameter baru `waCta` (tombol "Grup WhatsApp" menggantikan "Pesan"); menu "Isi paket → #harga" jadi "Isi kelas → #isi". |
| `resources/views/partials/footer.blade.php` | Logo footer `loading="lazy"` (satu atribut). |
| `resources/views/partials/ikon-wa.blade.php` | **Baru** — ikon gelembung chat SVG inline untuk tombol WA. |
| `public/css/animasipro.css` | Gaya bersama (tombol, header, footer, checkout, pembayaran) disalin apa adanya; gaya LP lama dibuang; gaya LP baru dibatasi `body.lp`. |
| `public/js/animasipro.js` | Ditulis ulang, tetap vanilla: ketikan hero, gerbang video hero, tombol jeda/putar per pratinjau, keyframe adegan & rel, bilah transport. Modal, penerus fbclid/UTM, dan event `Lead` dipertahankan. |
| `public/media/contoh/contoh-{1..16}.webp` | **Baru** — salinan WebP lokal dari poster JPG yang ada (360×640, q74). 261 KB → 125 KB. JPG asli tetap ada dan tetap jadi fallback & poster modal. |
| `tests/Feature/RoundEightGalleryTest.php` | Satu asersi disesuaikan (lihat bawah). |
| `ANALISA.md`, `CATATAN-REDESAIN.md` | Baru. |

Tidak disentuh: `routes/web.php`, controller (termasuk `LandingController` — tidak perlu diubah), model, migrasi,
`.env`, view `daftar`/`pembayaran`/`terima-kasih`/`admin`, `layouts/app.blade.php`.

## Teks yang diganti

**Dihapus karena melanggar "tanpa harga"**: "Sekali bayar" (specline hero), baris "Akses · Sekali bayar, dipakai terus"
+ angka "1× bayar", kalimat "Sekali bayar, kelas dan skill-nya dipakai terus…" di FAQ "Ada biaya bulanan?".

| Lama | Baru |
|---|---|
| `<title>` "Animasipro" | "Animasipro · Video animasi lewat chat di Claude" |
| H1 "Tulis idenya di chat, terima video animasinya dalam MP4." | "Tulis idenya di chat. **Terima videonya.**" |
| Eyebrow "Video animasi bernarasi · lewat chat di Claude" + specline 4 butir | Dihapus (diganti penanda adegan "01 Ide") |
| Tombol hero "Lihat contoh hasil" (ke /contoh) | "Tonton 16 contoh ↓" (ke `#contoh`, tetap di halaman). Teks "Lihat contoh hasil" + tautan /contoh pindah ke catatan di bawah lembar kontak. |
| — | Baru: "Contoh brief di chat Claude" + brief "Bikin video 9:16 gaya papan kapur: kenapa Bulan selalu menghadap kita dengan sisi yang sama?" + "MP4 · 9:16 · Chalkboard" |
| "Video iklan yang benar-benar dibuat lewat chat." | "16 video iklan, semuanya dibuat lewat chat." |
| "…Ketuk putar untuk menontonnya bersuara." | "…Ketuk salah satu untuk menontonnya bersuara." |
| — | Sel ke-17 (HP saja): "Video berikutnya: punyamu. — Tanya caranya di grup →" |
| "Video diputar tanpa suara. Ketuk video…" | "Pratinjau diputar tanpa suara. Ketuk video…" |
| Isi paket: 5 baris dengan angka besar | Panel 7 baris: Kelas video / Skill Claude / Katalog / Format / Durasi / Perangkat / Akses ("Tanpa batas waktu … kode aktivasi dikirim ke email") |
| Bagian "Cocok untuk" (3 kartu + H2) | Daftar "Dibuat untuk" di dalam `#isi`, teks persona sama |
| "Yang sering ditanyakan sebelum pesan." + "Masih ada pertanyaan? Hubungi…" | "Yang sering ditanyakan." + "Ketuk pertanyaan untuk membuka jawabannya. Pertanyaanmu tidak ada di sini? Tanyakan di grup, ke …, atau email …" |
| FAQ "Ada biaya bulanan?" | "Tidak ada langganan untuk kelas dan skill-nya; aksesnya tanpa batas waktu beserta versi barunya. Biaya bulanan hanya ada kalau…" |
| Penutup "Langkah berikutnya / Isi paket ada di daftar sebelah. Kalau ada…" | "07 Gabung / Tanya dulu, di grup." + "Kalau ada…" (rujukan "daftar sebelah" yang salah di HP dibuang) |
| Daftar `.incl` 6 butir di penutup | Dihapus — isinya sudah ada di `#isi` (pengulangan kedua) dan 16 contoh sudah tampil |
| Bilah HP "Tanya dulu / Grup WhatsApp / Gabung grup", tutup "Tutup bilah pemesanan" | Bilah transport "NN/07 ‹adegan› / Gabung grup", tutup "Tutup bilah ajakan" |
| Header LP & /contoh: tombol "Pesan" → /daftar | "Grup WhatsApp" (`data-wa`). /daftar sekarang hanya satu tautan kecil di penutup ("Buka formulir pesanan", tetap `data-buy` agar fbclid/UTM ikut terbawa). |
| Menu "Isi paket" → `#harga` | "Isi kelas" → `#isi` (berlaku juga di header /daftar dkk., karena `#harga` tidak ada lagi) |
| /contoh "Enam contoh hasil nyata." + meta "Enam contoh…" | "16 contoh hasil nyata." (dihitung dari data). Tombol "Lihat isi paket" → `#harga` jadi "Lihat isi kelas" → `#isi`. |

## Tes yang disesuaikan

- `tests/Feature/RoundEightGalleryTest.php::test_contoh_page_returns_200_and_shows_all_six_titles_and_captions`:
  `assertSee('#harga')` → `assertSee('#isi')`. **Alasan**: LP tidak lagi punya bagian harga, jadi tautan balik
  dari /contoh ke `#harga` akan mati; sekarang menuju bagian isi kelas. Asersi lain di tes itu tidak berubah.
- Tidak ada tes yang dihapus. Asersi lain (8 `class="tile"`, 16 poster, ≥13 `loading="lazy"`, `id="sticky-cta"`,
  "Lihat contoh hasil", kalimat bukti, tiga pertanyaan FAQ, "kode aktivasi", semua `data-wa` ke chat.whatsapp.com,
  semua `data-buy` ke /daftar, tanpa URL eksternal, tanpa kata render/pipeline/workflow) lulus tanpa diubah.

## Keputusan yang saya ambil sendiri

1. **Laravel Boost tidak dipasang**, walau `CLAUDE.md` memintanya: brief membatasi perubahan ke LP, dan memasang
   paket composer baru mengubah `composer.json`/`vendor` di luar lingkup. Sama dengan keputusan di `CATATAN.md` #15.
2. **Satu duplikat video yang disengaja**: hero memakai `gaya-7` (Chalkboard, 5 KB poster / 72 KB MP4 — yang paling
   ringan) yang juga ada di adegan Gaya. Dipilih karena posternya memperlihatkan teks yang sama dengan brief, jadi
   hubungan brief → hasil bisa dilihat. **Brief di hero adalah ilustrasi** yang disusun dari keterangan video itu,
   diberi label "Contoh brief", bukan prompt asli yang dipakai membuatnya.
3. **Video hero menunggu**: baru diambil setelah brief selesai diketik *dan* event `load`, tidak saat Save-Data,
   tidak saat reduced-motion (bisa diputar manual lewat tombol di bingkai).
4. **Tombol jeda/putar per pratinjau** disuntik oleh JS ke tiap bingkai video bisu (dulu hanya klik mouse pada
   `figure`, tidak bisa dari keyboard). Tombol menutupi bingkai, label "Jeda/Putar pratinjau ‹nama›".
5. **Lembar kontak tanpa deskripsi di LP** (judul 2 baris + nomor); deskripsi tetap ada di `alt`, di modal, dan
   tampil penuh di /contoh. Alasannya: 3 kolom di HP memotong panjang gulir bagian ini dari ±3.000 px ke ±1.400 px.
6. **Sel ke-17** di lembar 3 kolom: 16 tidak habis dibagi 3, jadi baris terakhir diisi ajakan, bukan dibiarkan bolong.
   Disembunyikan di ≥700 px (4 dan 8 kolom pas).
7. **FAQ tidak lagi eksklusif** (`name="faq"` dihapus) — beberapa jawaban boleh terbuka seperti utas chat.
8. **Poster WebP**: salinan lokal yang dibuat dari JPG yang sudah ada (bukan aset luar). Dipasang lewat `<picture>`
   hanya bila berkas `.webp` ada, jadi aman bila suatu saat poster baru hanya berupa JPG.
9. Gaya LP dibatasi `body.lp`; `/daftar`, `/pembayaran`, `/terima-kasih` tetap memakai tampilan lama (sudah dicek
   dengan tangkapan layar /daftar di 360 px). Aturan CSS lama yang hanya dipakai LP (hero/reel/spec/steps/gallery/
   cocok/price/incl/sticky/ex-*) dihapus.
10. Bilah transport tampil di semua lebar (di desktop maksimal 560 px di tengah), muncul setelah hero lewat, hilang
    saat adegan 07 terlihat, saat modal terbuka, atau setelah ditutup.

## Bukti pemeriksaan

Diukur dengan Chrome headless lewat DevTools Protocol (cache dimatikan). "Saat load" = byte yang selesai diunduh
sampai event `load`. Meta Pixel aktif di `.env` server ini dan menyumbang ±200 KB (fbevents.js 99,5 KB + konfigurasi
100,1 KB) — skrip pihak ketiga dari layout bersama, di luar kendali LP.

| | Lama 360 | **Baru 360×740** | **Baru 430×932** | Lama 1280 | **Baru 1280×800** |
|---|---|---|---|---|---|
| Tinggi dokumen | ±13.060 px | **8.707 px** | **8.772 px** | 11.182 px | **7.436 px** |
| Byte saat load (termasuk Pixel) | 414 KB | **408 KB** | **407 KB** | 1.099 KB | **461 KB** |
| …tanpa Pixel (first-party) | ±214 KB | **±208 KB** | **±207 KB** | ±899 KB | **±261 KB** |
| +4 detik (video hero 72 KB ikut) | — | 484 KB | 483 KB | — | 537 KB |
| Overflow horizontal | tidak | tidak | tidak | tidak | tidak |
| Teks < 13 px | 30+ | **0** | **0** | 30+ | **0** |
| Teks kontras < 4,5:1 | 24 | **0** | **0** | 24 | **0** |
| Gambar tanpa width/height | 0 | 0 | 0 | 0 | 0 |
| `<video>` dengan `src` di HTML awal | 0 | 0 | 0 | 0 | 0 |

- Target ketuk < 44 px yang tersisa: tautan logo (154×22 — logo, bukan aksi utama) dan tautan *inline* di dalam
  paragraf FAQ (email, member area) yang dikecualikan WCAG 2.5.8 karena berada di dalam kalimat. Semua tombol,
  "Putar", tutup bilah (44×44), tautan kontak, dan tautan footer ≥ 44 px.
- `prefers-reduced-motion` dicek dengan emulasi: hero langsung tampil selesai, kursor ketik disembunyikan, video
  hero tidak diambil (`src` null), semua keyframe langsung terisi.
- Tangkapan layar yang dilihat: LP 360/430/1280 (halaman penuh + gulir dengan bilah transport di tiap adegan,
  FAQ terbuka, modal pemutar), /contoh 360, /daftar 360.
- Batasan: satu tautan ke /daftar di halaman; tidak ada "Rp97.000", "Rp299.000", "Hemat", "Sekali bayar";
  tidak ada Google Fonts/CDN; semua ikon SVG inline; kontak: grup WA (`$waGroupUrl`), `hi@animasipro.com`,
  `+62 819-1644-4458` (`$contactUrl`).

## Hasil `~/php/bin/php artisan test`

```
{"tool":"phpunit","result":"passed","tests":37,"passed":37,"assertions":672,"duration_ms":2712}
```
**37 lulus, 0 gagal.**
