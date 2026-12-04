# BRIEF-8 — Animasipro: bukti nyata di landing page

Kamu berjalan **non-interaktif**. Jangan bertanya. Kalau ada yang tidak diatur di sini, ambil keputusan
yang paling masuk akal, catat di `CATATAN.md`, lanjut. Jangan menyentuh proyek lain di luar direktori ini.

## Keadaan sekarang (jangan dibangun ulang dari nol)
- Aplikasi Laravel di `~/animasipro`, jalan di `:8092` lewat FrankenPHP (`systemctl --user status animasipro-web`).
- **19 tes lulus, 217 assertion** — semua harus tetap hijau di akhir.
- Sudah ada: landing (`/`), formulir (`/daftar`), pembayaran (`/pembayaran/{ref}`), terima kasih, webhook Tripay,
  email akses, CAPI, kode aktivasi, dan katalog metode bayar dengan QRIS paling atas.
- Jangan mengubah alur pembayaran, webhook, email, atau kode aktivasi. Pekerjaan ini **hanya** soal halaman publik.

## Tugas
Landing page sekarang hanya bercerita. Calon pembeli tidak punya bukti bahwa hasilnya nyata. Enam video iklan
sudah jadi dan **sudah tersedia sebagai aset lokal** — tugasmu menampilkannya dengan cara yang meyakinkan
tanpa memperlambat halaman.

### Aset yang sudah disiapkan (JANGAN diubah, JANGAN dirender ulang)
Di `public/media/contoh/`:
- `contoh-1.mp4` … `contoh-6.mp4` — 720×1280, H.264 + AAC, 0,9–2,8 MB tiap berkas
- `contoh-1.jpg` … `contoh-6.jpg` — poster 360×640

Judul dan keterangan yang harus dipakai (tulis persis, jangan dikarang ulang):

| # | Judul | Keterangan |
|---|---|---|
| 1 | Sebelum / Sesudah | Rp1,5 juta dan tiga hari, jadi hitungan menit. |
| 2 | Chat jadi video | Perintah lewat chat, videonya keluar sendiri. |
| 3 | Angka turun | Biaya produksi yang jatuh angkanya. |
| 4 | Warung naik kelas | Warung kopi yang akhirnya punya video. |
| 5 | Isi kelas | Apa saja yang kamu dapat di dalamnya. |
| 6 | Tanpa bakat desain | Tanpa After Effects, tanpa bisa menggambar. |

### 1. Halaman galeri `/contoh`
- Grid 2 kolom di HP, 3 kolom di desktop.
- Tiap kartu: poster sebagai gambar awal (bukan video), judul, satu baris keterangan, tombol putar.
- Video **baru dimuat setelah diklik** (`preload="none"`, `src` dipasang saat diklik). Jangan ada satu pun
  video yang autoplay atau memuat otomatis saat halaman dibuka.
- Saat diputar: tampil besar, ada tombol tutup, audio menyala, video lain yang sedang jalan berhenti.
- Di atas galeri satu kalimat: "Semua contoh di halaman ini dibuat dengan cara yang diajarkan di kelas."
- Tombol ajakan di bawah: ke `/daftar` dan ke `#harga`.

### 2. Landing page
- Bagian `#contoh` yang sekarang: ganti isinya dengan **tiga** video (nomor 1, 2, dan 4) memakai pola yang
  sama (poster dulu, klik untuk memuat), lalu tautan "Lihat keenam contoh" ke `/contoh`.
- Bagian hero: tambah tombol kedua "Lihat contoh hasil" ke `/contoh`, dan satu baris bukti kecil:
  "Contoh video di halaman ini dibuat dengan skill yang sama yang kamu pelajari."
- **Bilah ajakan menempel di bawah (khusus HP)**: muncul setelah pembaca melewati bagian `#cara`, berisi
  harga dan tombol ke `/daftar`. Harus bisa ditutup, tidak menutupi tombol lain, dan hilang lagi saat
  mencapai bagian `#harga`.
- Bagian `#harga`: daftar isi paket yang jelas dalam bentuk poin — panduan langkah demi langkah, prompt
  siap pakai, contoh video, cara render sendiri, akses langsung setelah bayar lewat kode aktivasi.
- FAQ: tambah tiga pertanyaan dan jawaban jujur (tanpa mengarang angka):
  1. "Laptop saya biasa saja, cukup?" — cukup, karena yang bekerja adalah layanan AI di browser.
  2. "Boleh dipakai untuk video klien?" — boleh, hasilnya milik kamu.
  3. "Kalau saya tertinggal, apakah bisa diulang?" — kelas bisa dibuka ulang kapan saja.

### 3. Teknis
- **Tanpa CDN, tanpa font eksternal, tanpa skrip pihak ketiga baru.** Semua CSS/JS lokal seperti sekarang.
- Halaman `/contoh` tanpa video terunduh harus tetap ringan (target < 250 KB termasuk gambar poster).
- Aksesibilitas: `alt` pada poster, tombol punya label terbaca, fokus keyboard terlihat, `prefers-reduced-motion`
  dihormati (jangan memaksa animasi).
- Jangan memakai kata "render", "pipeline", "workflow" di teks yang dibaca pembeli.

## Tes
Tambahkan `tests/Feature/RoundEightGalleryTest.php` yang membuktikan:
1. `/contoh` merespons 200 dan memuat keenam judul.
2. Keenam berkas `public/media/contoh/contoh-{1..6}.mp4` dan `.jpg` benar-benar ada dan tidak kosong.
3. Halaman `/contoh` **tidak** memuat `<video` dengan `src` terpasang di HTML awal (bukti lazy load).
4. Landing memuat tautan ke `/contoh` dan tiga poster contoh.
5. HTML yang disajikan tidak memuat `http://` atau `https://` ke domain eksternal (selain pixel Meta bila
   `META_PIXEL_ID` diisi — dalam tes, kosongkan).

Jalankan seluruh suite: `~/php/bin/php artisan test` dan tempel keluaran aslinya (jumlah tes + assertion) ke
`CATATAN.md` bagian "Putaran 8".

## Verifikasi sendiri sebelum melapor
- `curl -s localhost:8092/contoh | wc -c` — laporkan ukurannya.
- `curl -s localhost:8092/ | grep -c 'contoh-'` — pastikan tiga poster muncul.
- Simpan tangkapan layar 430×932 ke `public/__lp8.png`? **Jangan** — taruh di `/tmp/lp8.png` (jangan di `public/`).
- Hapus berkas uji sementara apa pun dari `public/`.

## Laporan akhir (maksimal 20 baris)
Sebutkan: berkas yang dibuat/diubah, hasil angka tes yang kamu jalankan sendiri, ukuran `/contoh`,
dan apa pun yang tidak selesai beserta alasannya. Jangan menyanjung pekerjaan sendiri.
