<?php

namespace App\Http\Controllers;

class LandingController extends Controller
{
    /**
     * Daftar enam contoh video iklan lokal beserta metadata persisnya.
     *
     * @return array<int, array{id:int, title:string, desc:string, poster:string, video:string}>
     */
    private static function contohItems(): array
    {
        return [
            1 => [
                'id' => 1,
                'title' => 'Sebelum / Sesudah',
                'desc' => 'Rp1,5 juta dan tiga hari, jadi hitungan menit.',
                'poster' => 'media/contoh/contoh-1.jpg',
                'video' => 'media/contoh/contoh-1.mp4',
            ],
            2 => [
                'id' => 2,
                'title' => 'Chat jadi video',
                'desc' => 'Perintah lewat chat, videonya keluar sendiri.',
                'poster' => 'media/contoh/contoh-2.jpg',
                'video' => 'media/contoh/contoh-2.mp4',
            ],
            3 => [
                'id' => 3,
                'title' => 'Angka turun',
                'desc' => 'Biaya produksi yang jatuh angkanya.',
                'poster' => 'media/contoh/contoh-3.jpg',
                'video' => 'media/contoh/contoh-3.mp4',
            ],
            4 => [
                'id' => 4,
                'title' => 'Warung naik kelas',
                'desc' => 'Warung kopi yang akhirnya punya video.',
                'poster' => 'media/contoh/contoh-4.jpg',
                'video' => 'media/contoh/contoh-4.mp4',
            ],
            5 => [
                'id' => 5,
                'title' => 'Isi kelas',
                'desc' => 'Apa saja yang kamu dapat di dalamnya.',
                'poster' => 'media/contoh/contoh-5.jpg',
                'video' => 'media/contoh/contoh-5.mp4',
            ],
            6 => [
                'id' => 6,
                'title' => 'Tanpa bakat desain',
                'desc' => 'Tanpa After Effects, tanpa bisa menggambar.',
                'poster' => 'media/contoh/contoh-6.jpg',
                'video' => 'media/contoh/contoh-6.mp4',
            ],
            7 => [
                'id' => 7,
                'title' => 'Tebak yang mana',
                'desc' => 'Empat animasi, satu dibuat empat menit.',
                'poster' => 'media/contoh/contoh-7.jpg',
                'video' => 'media/contoh/contoh-7.mp4',
            ],
            8 => [
                'id' => 8,
                'title' => 'Ide bagus, tangan tak bisa gambar',
                'desc' => 'Kadang ide mati bukan karena idenya.',
                'poster' => 'media/contoh/contoh-8.jpg',
                'video' => 'media/contoh/contoh-8.mp4',
            ],
            9 => [
                'id' => 9,
                'title' => 'Rumus tiga kata',
                'desc' => 'Subjek, aksi, gaya. Itu saja.',
                'poster' => 'media/contoh/contoh-9.jpg',
                'video' => 'media/contoh/contoh-9.mp4',
            ],
            10 => [
                'id' => 10,
                'title' => 'Bukan algoritma',
                'desc' => 'Tiga sebab video sepi yang bisa diperbaiki.',
                'poster' => 'media/contoh/contoh-10.jpg',
                'video' => 'media/contoh/contoh-10.mp4',
            ],
            11 => [
                'id' => 11,
                'title' => 'Lima gaya, satu alat',
                'desc' => 'Kertas, chibi, kinetik, neon, isometrik.',
                'poster' => 'media/contoh/contoh-11.jpg',
                'video' => 'media/contoh/contoh-11.mp4',
            ],
            12 => [
                'id' => 12,
                'title' => 'Ide dari komentar',
                'desc' => 'Satu ide penonton, jadi video tiap Jumat.',
                'poster' => 'media/contoh/contoh-12.jpg',
                'video' => 'media/contoh/contoh-12.mp4',
            ],
            13 => [
                'id' => 13,
                'title' => 'Kalau pekerjaanmu jadi animasi',
                'desc' => 'Guru, penjual kue, admin media sosial.',
                'poster' => 'media/contoh/contoh-13.jpg',
                'video' => 'media/contoh/contoh-13.mp4',
            ],
            14 => [
                'id' => 14,
                'title' => 'Empat menit',
                'desc' => 'Dari satu kalimat sampai video jadi.',
                'poster' => 'media/contoh/contoh-14.jpg',
                'video' => 'media/contoh/contoh-14.mp4',
            ],
            15 => [
                'id' => 15,
                'title' => 'Tebak alatnya',
                'desc' => 'After Effects, Canva, kode, atau kamera?',
                'poster' => 'media/contoh/contoh-15.jpg',
                'video' => 'media/contoh/contoh-15.mp4',
            ],
            16 => [
                'id' => 16,
                'title' => 'Menyambung',
                'desc' => 'Putar sekali lagi, ada yang berubah.',
                'poster' => 'media/contoh/contoh-16.jpg',
                'video' => 'media/contoh/contoh-16.mp4',
            ],
        ];
    }

    public function __invoke()
    {
        $all = self::contohItems();

        return view('landing', [
            // Semua contoh tampil di halaman depan. Poster dimuat lambat; video baru diambil saat diklik.
            'featuredContoh' => array_values($all),
        ]);
    }

    public function contoh()
    {
        return view('contoh', [
            'contohList' => array_values(self::contohItems()),
        ]);
    }
}
