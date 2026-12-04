# ANALISA — Landing page Animasipro (desain sebelum redesain)

Ditulis sebelum kode diubah. Rujukan baris memakai berkas apa adanya saat analisa
(salinannya juga ada di `.backup-desain-20261203-1205/`). Angka ukur diambil dari Chrome headless
yang dikendalikan lewat DevTools Protocol (skrip di `/tmp/lptools/cdp.py`), bukan perkiraan.

| Ukuran | 360 px | 1280 px |
|---|---|---|
| Tinggi dokumen | ±13.060 px (≈ 20 layar HP) | 11.182 px |
| Byte saat event `load` | 414 KB (±200 KB di antaranya Meta Pixel) | **1.099 KB** — 684 KB dari tiga MP4 di hero |
| Target ketuk < 44 px | 16 tombol "Putar" (34 px), "Pesan" (42 px), tutup bilah (36 px), semua tautan footer (22 px) | sama |
| Teks kontras < 4,5:1 | semua label `.tc`, `dt`, kode waktu, `gal-note` (2,9–3,2:1) | sama |

---

## 1. Inventaris bagian

| # | Bagian (`resources/views/landing.blade.php`) | Fungsi yang dimaksud | Benar-benar bekerja untuk Lead? |
|---|---|---|---|
| 0 | Header (`partials/header.blade.php:2-10`) | Logo, menu, tombol **Pesan** → `/daftar` | **Tidak.** Tombol paling menonjol di layar pertama justru mengarah ke formulir bayar (`header.blade.php:7`), bersaing langsung dengan tujuan halaman (grup WhatsApp). |
| 1 | Hero `.hero` (17-46) | Janji produk + CTA WA + "reel" tiga video | **Setengah.** Judul dan CTA WA bekerja. "Reel" (32-44) dan lintasan timeline dengan kode waktu `00:00–00:08` (39-43) adalah hiasan: kode waktunya tidak mengukur apa pun, `playhead` berputar tanpa henti (`animasipro.css:92`). Tiga video itu (gaya-1..3) diputar ulang lagi di bagian #gaya (102-104). |
| 2 | `#isi` "Isi paket" (48-62) | Lembar spesifikasi | **Lemah.** Isinya berguna, tapi tiap baris dipaku "angka besar" (`.val`, 55-59; `css:102`) — "10", "MP4", "90+", "16:9", "1×". "MP4" dan "1×" bukan angka yang bermakna; baris "Akses · Sekali bayar, dipakai terus" (59) adalah label harga yang sekarang dilarang. |
| 3 | `#cara` "Cara kerja" (64-77) | Empat langkah | **Ya.** Satu-satunya bagian yang memperlihatkan cara kerja produk: contoh naskah per adegan (72) dan gelembung revisi (74) itu spesifik untuk Animasipro. |
| 4 | `#contoh` "Contoh nyata" (79-92) | 16 video iklan, putar di modal | **Ya, ini bukti utama** — tapi tata letaknya membuatnya mahal: 16 kartu bersudut membulat × (poster + judul + deskripsi + tombol) ≈ 3.000 px di HP. Kelas `ex-grid-3` (86) tidak didefinisikan di CSS mana pun. |
| 5 | `#gaya` "Contoh gaya" (94-113) | 8 gaya, video bisu berputar | **Ya** (membuktikan "90+ gaya"), tapi 3 dari 8 videonya sama persis dengan hero. |
| 6 | `#cocok` "Cocok untuk" (115-127) | Tiga persona | **Tidak.** Tiga kartu seragam dengan label-judul-paragraf; ada karena "biasanya ada". Isinya bisa jadi satu baris. |
| 7 | `#faq` (129-148) | 9 pertanyaan, akordeon | **Isinya ya, bentuknya tidak.** Pertanyaannya nyata dan menjawab keberatan (HP, laptop biasa, klien). Judulnya "…sebelum **pesan**" (133) masih memakai bingkai beli, bukan bingkai tanya. |
| 8 | `#harga` "Langkah berikutnya" (150-169) | Penutup + daftar isi paket | **Setengah.** CTA penutup ada, tapi: (a) kelas & id masih `price`/`harga` padahal tidak ada harga; (b) kalimat "Isi paket ada di **daftar sebelah**" (155) salah di HP — daftarnya ada di *bawah*; (c) daftar `.incl` (160-167) mengulang isi `#isi` untuk kedua kalinya. |
| 9 | Bilah menempel `#sticky-cta` (172-179) | CTA WA di HP | **Bekerja secara fungsi** (CTA selalu dekat jempol), tapi bentuknya bilah template "label + tombol + ×". |
| 10 | Footer (`partials/footer.blade.php`) | Kontak | Ya, kontak benar. |

Ringkasnya: yang menjual adalah **hero (judul + CTA), cara kerja, 16 contoh, 8 gaya, FAQ, dan CTA penutup**. Sisanya (reel hero, angka besar, cocok-untuk, daftar `.incl` kedua, tombol Pesan di header) menambah gulir tanpa menambah alasan untuk masuk grup.

## 2. Ciri template generik (konkret)

1. **Hero dua kolom teks-kiri / visual-kanan** — `css:72` `grid-template-columns:1fr 1fr`. Kolom kanan: tiga kartu 9:16 di dalam kartu putih bersudut 22 px dengan bayangan lembut (`css:80`). Persis susunan "hero SaaS + mockup".
2. **Eyebrow mono di atas setiap judul** — `<p class="tc">` muncul 8 kali (20, 51, 67, 82, 97, 118, 132, 153) dengan pola yang sama: label kecil abu-abu → H2 → lead. Ritme ini membuat semua bagian terasa sama berat.
3. **Angka besar sebagai hiasan** — `.spec .val` (`css:102`) dan `.price-now` (`css:153`, sisa dari blok harga).
4. **Grid kartu seragam** — `.cocok > div` (`css:129`), `.ex-card` (`css:286`), `.incl` (`css:156`): semua border 1 px + radius 18–20 px + latar putih/gelap. Tiga kolom fitur di `#cocok` (`css:128`).
5. **Akordeon FAQ dengan ikon "+"** (`css:139-142`) — komponen FAQ paling umum di template.
6. **Blok harga gelap di akhir** (`css:146-159`) yang tetap dipertahankan walau harganya sudah dihapus — bentuk tanpa isi.
7. **Bilah CTA menempel** (`css:332`) dan **sorotan stabilo pada kata kunci judul** (`.h1 span`, `css:75`).
8. **Latar grid kotak-kotak tipis di hero** (`css:71`) — tekstur "blueprint" yang dipakai banyak template.
9. **Bagian berganti putih/abu** (`.sec-alt`, `css:45`) sebagai satu-satunya cara memisahkan bagian.

Yang **sudah** spesifik dan sayang dibuang: keyframe belah ketupat (`.step::before`, `css:109`), contoh naskah per adegan (72), gelembung revisi (74). Ini benih gagasan "halaman sebagai timeline" — hanya saja di desain lama ia cuma muncul sebagai ornamen, tidak sebagai struktur.

## 3. Masalah nyata di layar HP (360–430 px)

1. **Panjang gulir ±13.060 px di 360 px** (≈ 20 layar). Pengunjung iklan Meta harus melewati 16 kartu besar (≈ 3.000 px) dan 8 kartu gaya (≈ 1.900 px) sebelum sampai FAQ.
2. **Bukti datang terlambat.** Di 360×640 layar pertama berisi judul 5 baris + paragraf 5 baris + 2 tombol; reel hero baru mulai di ±790 px — tidak ada satu pun video yang terlihat sebelum menggulir.
3. **Hierarki CTA terbalik di layar pertama**: tombol header "Pesan" (biru, ke /daftar) muncul *di atas* "Tanya di grup WhatsApp". Dua tombol biru dengan tujuan berbeda.
4. **Teks terlalu kecil & pucat**: label `.tc` 12 px warna `#8790A3` di putih = **3,21:1**, di `#F2F4F7` = **2,91:1** (gagal 4,5:1). Kode waktu 11 px, `.cat` 11 px, `.scenes` 12,5 px, `.ex-desc` 13 px (`css:328`), `hero-proof` 13,5 px.
5. **Target ketuk kecil**: `.ex-btn` "Putar" 85×34 px (memang ada `::after` yang melebarkan area ke seluruh kartu, tapi yang *terlihat* sebagai tombol tetap 34 px dan ada ikon putar kedua di poster — dua penanda untuk satu aksi, `contoh-card.blade.php:4-6` dan `:11-22`); tombol tutup bilah 36×36 (`css:337`); tombol header 42 px (`css:68`); tautan footer 22 px tinggi tanpa padding (`css:214`).
6. **Bilah menempel menutupi konten**: muncul begitu `#cara` lewat (`animasipro.js:66-67`), tepat saat pengunjung berada di grid 16 contoh; tingginya ±64 px dan tidak ada `padding-bottom` pada body, jadi baris "Putar" terbawah tertutup saat menggulir. `scroll-padding-bottom` (`css:331`) hanya berlaku untuk lompatan anchor.
7. **Label gaya di reel hero disembunyikan di HP** (`.frame-tag{display:none}`, `css:239`) — reel tinggal tiga gambar tanpa keterangan.
8. **Kalimat yang salah di HP**: "Isi paket ada di daftar sebelah" (155).
9. **Berat muat di desktop 1.099 KB**: IntersectionObserver (`animasipro.js:40-44`) langsung memuat dan memutar tiga MP4 hero (684 KB) begitu terlihat — di desktop itu berarti saat halaman dibuka. Batas brief 500 KB.

## 4. Yang harus dipertahankan

- **Pola poster-dulu + modal `<dialog>`** (`contoh-modal.blade.php`, `animasipro.js:84-122`): video `preload="none"`, `src` baru dipasang saat Putar, suara menyala, fokus kembali ke tombol pemicu. Benar secara teknis dan aksesibilitas.
- **Lazy-load video gaya lewat IntersectionObserver** + jeda saat keluar layar + `prefers-reduced-motion` (`animasipro.js:32-51`) — hanya pemicunya yang perlu ditunda di hero.
- **Event `Lead` Meta saat klik tautan WA** (`animasipro.js:129-134`) dan **penerus `fbclid`/UTM ke /daftar** (`:122-127`) — ini sinyal konversi iklan; jangan sampai hilang.
- **Isi "Cara kerja"** (71-74): brief → naskah per adegan → digarap → revisi lewat chat. Ini cerita produknya; justru harus jadi tulang punggung desain.
- **Isi FAQ** (137-145): semua pertanyaan menjawab keberatan nyata (HP saja, laptop biasa, video klien, tertinggal kelas).
- **Kalimat bukti** "Contoh video di halaman ini dibuat dengan skill yang sama yang kamu pelajari." (27) — jujur dan spesifik.
- **Font lokal** (Unbounded/Figtree/JetBrains Mono) dan warna brand `#2D5BFF` (dipakai juga oleh halaman /daftar dan logo).
- **Bilah CTA di HP sebagai fungsi** — trafik Meta kebanyakan HP; CTA dekat jempol tetap perlu, bentuknya yang harus diganti.

## 5. Tiga arah redesain

### A. "Ruang sunting" — halaman sebagai antarmuka editor video
- **Ide inti**: seluruh halaman tampil gelap seperti aplikasi penyunting: panel pratinjau besar di atas, trek-trek video/audio sebagai pemisah bagian, inspektor properti untuk isi kelas.
- **Kenapa cocok**: produk ini *memang* alat membuat video; pengunjung langsung paham kategorinya.
- **Risiko**: jadi kostum UI — tombol-tombol palsu yang tidak bisa ditekan membingungkan di HP; antarmuka editor itu padat dan butuh layar lebar; mudah terlihat seperti *mockup* aplikasi lain (bukan Animasipro yang kerjanya lewat chat, bukan lewat timeline manual). Malah bisa menakut-nakuti pemula: "ternyata harus pakai software editing".

### B. "Transkrip chat" — halaman sebagai satu percakapan
- **Ide inti**: seluruh halaman berupa utas chat: pengunjung "bertanya", balasannya berupa video, daftar, jawaban FAQ; ditutup dengan undangan grup WA.
- **Kenapa cocok**: produknya bekerja lewat chat dan CTA-nya grup chat — konsisten dari awal sampai akhir.
- **Risiko**: gelembung chat adalah bahasa visual *semua* produk AI saat ini — justru generik di kategori ini; percakapan panjang di HP terasa seperti membaca log; sulit memberi bobot visual berbeda ke 16 video; tipografi besar dan tegas hampir mustahil di dalam gelembung.

### C. "Naskah per adegan" — halaman sebagai naskah video yang sedang dibuat ✅
- **Ide inti**: halaman disusun persis seperti keluaran Langkah 2 produk ini: **naskah per adegan**. Tiap bagian adalah satu adegan bernomor (`01 Ide → 02 Hasil → 03 Naskah → 04 Gaya → 05 Isi kelas → 06 Tanya → 07 Gabung`) yang ditandai **keyframe belah ketupat di atas satu lintasan (track)**. Lintasan + keyframe adalah benang merah: muncul sebagai kepala setiap adegan, sebagai rel langkah cara kerja, sebagai pemisah kontak, dan sebagai **bilah transport** di bawah layar HP yang playhead-nya bergerak sesuai posisi gulir dan menyebut adegan yang sedang dibaca. Hero memperagakan sebab-akibat produk: brief diketik → keyframe → bingkai video. 16 contoh tampil sebagai **lembar kontak** (contact sheet) yang rapat, bukan kartu. Isi kelas tampil seperti **panel pengaturan ekspor** (label: nilai), bukan kartu fitur. FAQ menjadi tanya-jawab bergaya chat (sebab produknya memang lewat chat) tanpa ikon "+".
- **Kenapa cocok**: pengunjung *mengalami* model mental produknya sebelum membeli — "ide dipecah jadi adegan, tiap adegan punya keyframe". Keyframe belah ketupat dan rel timeline sudah ada di desain lama sebagai benih, jadi identitasnya tumbuh dari yang ada, bukan ditempel. Gerakan punya alasan: playhead = posisi baca; keyframe menyala = adegan sudah dilewati; ketikan brief = asal-usul video.
- **Risiko**: (1) nomor adegan dan kode waktu bisa jatuh jadi "angka hiasan" — mitigasi: tidak ada kode waktu palsu; nomor adegan dipakai sebagai navigasi nyata (bilah transport dan menu). (2) Metafora bisa terlalu "dalam" untuk pengunjung awam — mitigasi: label adegan ditulis dengan kata biasa ("Hasil", "Tanya"), bukan istilah produksi. (3) Bilah transport bisa mengganggu — mitigasi: bisa ditutup, menyediakan ruang di bawah konten, hilang saat adegan penutup terlihat.

### Pilihan: **C — Naskah per adegan**
Alasannya: (1) satu-satunya arah yang menyatukan *cara produk bekerja* dengan *cara halaman dibaca* — A meniru software yang justru tidak dipakai pembeli, B meniru bahasa visual semua chatbot; (2) memaksa pemangkasan: setiap bagian harus jadi satu adegan dengan satu tugas, sehingga #cocok, `.incl` ganda, dan reel hero yang dobel hilang dengan sendirinya; (3) aman di HP — lintasan vertikal dan lembar kontak 3 kolom memendekkan gulir drastis tanpa membuang satu pun dari 16 video; (4) gagasannya tidak bisa dipindahkan ke produk lain tanpa kehilangan makna — itulah lawan dari template.
