# CATATAN — asumsi & keputusan (Animasipro)

Menjalankan: `~/php/bin/php artisan serve --host=0.0.0.0 --port=8092` · tes: `~/php/bin/php artisan test`
Worker queue (email): `~/php/bin/php artisan queue:work` (QUEUE_CONNECTION=database di .env).

## Asumsi
1. **Path daftar kanal**: brief menyebut `GET /payment/channel`; dokumentasi Tripay terbaru memakai
   `/merchant/payment-channel`. Dibuat bisa diatur lewat `TRIPAY_CHANNEL_PATH` (default sesuai brief).
   Respons di-cache 1 jam, hanya kanal `active=true`, ikon kanal (gambar dari Tripay) tidak ditampilkan (tanpa aset eksternal).
2. **Pembanding nominal**: `total_amount` callback (dan `amount` di cek-status) harus sama persis dengan
   `orders.amount`. Artinya **biaya kanal harus ditanggung merchant** di dashboard Tripay. Bila biaya
   dibebankan ke pembeli, semua pembayaran akan masuk `needs_review`.
3. PAID yang datang saat order sudah `expired/failed/error` → tidak lunas otomatis, ditandai `needs_review`.
   Status lunas tidak pernah diturunkan oleh EXPIRED/FAILED/UNPAID (REFUND hanya mengubah status).
4. CAPI dikirim **setelah commit** transaksi DB yang mengubah `pending → paid` (via `DB::afterCommit`),
   bukan dari dalam transaksi terbuka, agar HTTP lambat tidak mengunci SQLite. Hanya cabang transisi itu
   yang memicunya; `capi_events.event_id` unik menjamin 1x. Tanpa `META_PIXEL_ID`/`META_CAPI_TOKEN`,
   event dicatat `skipped`.
5. `access_token` CAPI dikirim di body POST (bukan query string) supaya tidak terekam di log URL.
6. **Meta Pixel browser** (`connect.facebook.net`) hanya dirender bila `META_PIXEL_ID` diisi; event
   `Purchase` browser di `/terima-kasih` memakai `eventID = purchase-{merchant_ref}` untuk deduplikasi.
   Ini satu-satunya skrip pihak ketiga; kosongkan `META_PIXEL_ID` kalau mau 100% tanpa skrip eksternal.
7. **Font** Unbounded/Figtree/JetBrains Mono (OFL) diunduh sekali dari Google Fonts dan di-host di
   `public/fonts/` (subset latin) — tidak ada CDN saat runtime. CSS kit dipindah ke `public/css/animasipro.css`,
   skrip kit ke `public/js/animasipro.js`. Media kit disalin ke `public/media/`.
8. Mailketing: `POST https://api.mailketing.co.id/api/v1/send` (form: api_token, from_name, from_email,
   recipient, subject, content); sukses bila `status=success`. Endpoint bisa diubah lewat `MAILKETING_ENDPOINT`.
   Gagal → `email_logs.status=failed` + error, dicoba ulang (3x) lewat release(); status lunas tidak tersentuh.
9. Form wajib memilih metode bayar (CLOSED PAYMENT butuh `method`). Bila Tripay belum dikonfigurasi/gagal,
   order tetap tersimpan dengan status `error` (sebagai lead) dan pengguna melihat pesan kesalahan.
10. WhatsApp dinormalisasi ke `62…` (08… / 8… / +62…) dan harus cocok `^628\d{7,12}$`.
11. `fbp`/`fbc` dibaca dari cookie `_fbp`/`_fbc` (dikecualikan dari enkripsi cookie Laravel). Bila `_fbc`
    tidak ada tapi URL membawa `fbclid` (diteruskan dari LP ke /daftar), `fbc` dibentuk `fb.1.{ms}.{fbclid}`.
12. `trustProxies('*')` aktif agar IP pembeli benar di balik reverse proxy/Cloudflare. Jika server langsung
    terekspos tanpa proxy, persempit daftar proxy di `bootstrap/app.php`.
13. Produk default (ANIMASIPRO-KELAS, Rp97.000 / coret Rp299.000) disisipkan oleh migrasi. `member_url`
    kosong → pakai `MEMBER_AREA_URL`. Kontak di LP/FAQ dari `CONTACT_LABEL`/`CONTACT_URL` (masih placeholder).
14. Zona waktu aplikasi `Asia/Jakarta` (`APP_TIMEZONE`). Timestamp unix Tripay dikonversi eksplisit ke zona ini.
15. Laravel Boost (disarankan oleh CLAUDE.md bawaan installer) tidak dipasang — tidak dibutuhkan.
16. Belum ada git repo; `.env` sudah ada di `.gitignore`.

## Perlu diisi sebelum produksi
`TRIPAY_*` (+ set `TRIPAY_MODE=production`), callback URL di dashboard Tripay = `{APP_URL}/tripay/callback`,
`META_*`, `MAILKETING_*`, `MEMBER_AREA_URL`, `CONTACT_*`, `APP_URL` (https), `APP_DEBUG=false`.

## Putaran 8
- `#contoh` di `/` diganti dengan 3 contoh iklan nyata (`contoh-1`, `contoh-2`, `contoh-4`) memakai pola
  poster-dulu + modal pemutar `<dialog>` (`preload="none"`, `src` dipasang saat klik, audio menyala,
  menjeda video lain saat diputar). Delapan pratinjau gaya (`gaya-1..8`) dipindahkan ke bagian `#gaya`
  agar fitur katalog gaya tetap tampil di landing dan seluruh 19 tes awal (`AnimasiproFlowTest`) tetap
  lulus tanpa mengubah asersi yang ada.
- Tombol kedua di hero diganti menjadi `"Lihat contoh hasil"` ke `/contoh` (disertai baris bukti), dan di
  `/contoh` tombol bawah mengarah ke `/daftar` serta `/#harga`.
- Bilah ajakan khusus HP (`#sticky-cta`) tampil lewat JS saat `caraRect.bottom <= 120` dan bersembunyi saat
  `hargaRect.top <= viewportHeight - 24` atau saat ditutup pengguna / modal terbuka.
- Teks "render/merender/dirender" di copy landing (termasuk poin `#harga`) diganti menjadi istilah biasa
  ("ekspor video MP4", "dijadikan file MP4", "proses pembuatan videonya").

Keluaran `~/php/bin/php artisan test`:
```
{"tool":"phpunit","result":"passed","tests":24,"passed":24,"assertions":427,"duration_ms":665}
```
