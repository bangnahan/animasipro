<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoundEightGalleryTest extends TestCase
{
    use RefreshDatabase;

    public function test_contoh_page_returns_200_and_shows_all_six_titles_and_captions(): void
    {
        $res = $this->get('/contoh');

        $res->assertOk();
        $res->assertSee('Semua contoh di halaman ini dibuat dengan cara yang diajarkan di kelas.');
        $res->assertSee('chat.whatsapp.com');
        // LP tidak lagi punya bagian harga (#harga); tautan balik /contoh kini menuju bagian isi kelas.
        $res->assertSee('#isi');

        $expected = [
            ['Sebelum / Sesudah', 'Rp1,5 juta dan tiga hari, jadi hitungan menit.'],
            ['Chat jadi video', 'Perintah lewat chat, videonya keluar sendiri.'],
            ['Angka turun', 'Biaya produksi yang jatuh angkanya.'],
            ['Warung naik kelas', 'Warung kopi yang akhirnya punya video.'],
            ['Isi kelas', 'Apa saja yang kamu dapat di dalamnya.'],
            ['Tanpa bakat desain', 'Tanpa After Effects, tanpa bisa menggambar.'],
        ];

        foreach ($expected as [$title, $desc]) {
            $res->assertSee($title);
            $res->assertSee($desc);
        }
    }

    public function test_all_six_contoh_mp4_and_jpg_assets_exist_and_are_non_empty(): void
    {
        foreach (range(1, 6) as $i) {
            $mp4 = public_path("media/contoh/contoh-$i.mp4");
            $jpg = public_path("media/contoh/contoh-$i.jpg");

            $this->assertFileExists($mp4);
            $this->assertFileExists($jpg);
            $this->assertGreaterThan(0, filesize($mp4));
            $this->assertGreaterThan(0, filesize($jpg));
        }
    }

    public function test_contoh_page_does_not_mount_video_src_in_initial_html(): void
    {
        $html = $this->get('/contoh')->assertOk()->getContent();

        $this->assertDoesNotMatchRegularExpression('/<video\b[^>]*\bsrc\s*=/i', $html);
        $this->assertDoesNotMatchRegularExpression('/<video\b[^>]*\bautoplay\b/i', $html);
        $this->assertStringContainsString('preload="none"', $html);

        foreach (range(1, 6) as $i) {
            $this->assertStringContainsString("/media/contoh/contoh-$i.jpg", $html);
            $this->assertStringContainsString("data-video-src=\"", $html);
        }
    }

    public function test_landing_has_contoh_link_three_posters_hero_copy_faq_and_package_points(): void
    {
        $res = $this->get('/');
        $html = $res->assertOk()->getContent();

        $res->assertSee('Lihat contoh hasil');
        $res->assertSee('Contoh video di halaman ini dibuat dengan skill yang sama yang kamu pelajari.');
        $this->assertStringContainsString('href="'.route('contoh').'"', $html);

        // Semua contoh kini tampil di halaman depan — pengunjung tidak perlu klik "lihat semua".
        foreach (range(1, 16) as $i) {
            $this->assertStringContainsString("/media/contoh/contoh-$i.jpg", $html);
        }
        // Poster setelah dua kartu pertama dimuat lambat supaya muat awal tetap ringan.
        $this->assertGreaterThanOrEqual(13, substr_count($html, 'loading="lazy"'));

        $res->assertSee('Laptop saya biasa saja, cukup?');
        $res->assertSee('Boleh dipakai untuk video klien?');
        $res->assertSee('Kalau saya tertinggal, apakah bisa diulang?');
        $res->assertSee('kode aktivasi');
        $res->assertSee('id="sticky-cta"', false);
    }

    public function test_public_html_has_no_external_urls_when_meta_pixel_is_empty(): void
    {
        config(['services.meta.pixel_id' => null]);

        $appHost = parse_url(url('/'), PHP_URL_HOST);
        $allowedAnchorHosts = array_filter([
            $appHost,
            parse_url((string) config('services.animasipro.member_url'), PHP_URL_HOST),
            parse_url((string) config('services.animasipro.contact_url'), PHP_URL_HOST),
            // Tautan ajakan sekarang menuju grup WhatsApp, bukan halaman pemesanan.
            parse_url((string) config('services.animasipro.wa_group_url'), PHP_URL_HOST),
        ]);

        foreach (['/', '/contoh'] as $path) {
            $html = $this->get($path)->assertOk()->getContent();

            $this->assertStringNotContainsString('connect.facebook.net', $html);
            $this->assertDoesNotMatchRegularExpression('/\b(render|merender|dirender|pipeline|workflow)\b/i', strip_tags($html));

            // Tidak ada URL http(s) eksternal di aset maupun atribut sumber.
            preg_match_all('/(?:src|data-src|data-video-src|data-video-poster)=["\'](https?:\/\/[^"\']+)["\']/i', $html, $assetUrls);
            foreach ($assetUrls[1] as $u) {
                $this->assertSame($appHost, parse_url($u, PHP_URL_HOST), "Unexpected external asset URL on $path: $u");
            }

            // Semua URL http(s) dalam HTML hanya domain aplikasi atau tautan kontak/member yang dikonfigurasi.
            preg_match_all('/https?:\/\/[^\s"\'<>]+/i', $html, $allUrls);
            foreach ($allUrls[0] as $u) {
                $host = parse_url($u, PHP_URL_HOST);
                $this->assertContains($host, $allowedAnchorHosts, "Unexpected external URL on $path: $u");
            }
        }
    }
}
