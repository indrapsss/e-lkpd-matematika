<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LKPDController extends Controller
{
    /**
     * Halaman Sampul & Identitas Siswa
     */
    public function home()
    {
        // Jika sudah ada session, langsung ke menu
        if (session()->has('nama_siswa')) {
            return redirect()->route('menu');
        }
        return view('pages.home');
    }

    /**
     * Proses simpan identitas siswa ke session
     */
    public function mulai(Request $request)
    {
        $request->validate([
            'nama'  => 'required|string|max:100|min:2',
            'kelas' => 'required|string|max:20',
        ], [
            'nama.required'  => 'Nama tidak boleh kosong!',
            'nama.min'       => 'Nama minimal 2 karakter!',
            'kelas.required' => 'Kelas tidak boleh kosong!',
        ]);

        session([
            'nama_siswa'  => ucwords(strtolower($request->nama)),
            'kelas_siswa' => $request->kelas,
            'mulai_at'    => now()->toDateTimeString(),
            'progress'    => [],
            'nilai'       => null,
        ]);

        return redirect()->route('menu')->with('success', 'Selamat datang, ' . session('nama_siswa') . '!');
    }

    /**
     * Logout / reset session
     */
    public function logout()
    {
        Session::flush();
        return redirect()->route('home')->with('info', 'Sampai jumpa! Data kamu telah dihapus.');
    }

    /**
     * Halaman Menu Utama
     */
    public function menu()
    {
        $menus = [
            [
                'title'       => 'Petunjuk E-LKPD',
                'route'       => 'petunjuk',
                'icon'        => '📋',
                'description' => 'Cara menggunakan E-LKPD ini',
                'color'       => 'from-orange-400 to-orange-500',
                'bg'          => 'bg-orange-50',
            ],
            [
                'title'       => 'CP dan TP',
                'route'       => 'tujuan',
                'icon'        => '🎯',
                'description' => 'Capaian & Tujuan Pembelajaran',
                'color'       => 'from-yellow-400 to-orange-400',
                'bg'          => 'bg-yellow-50',
            ],
            [
                'title'       => 'Materi Pembelajaran',
                'route'       => 'materi',
                'icon'        => '📚',
                'description' => 'Konsep perkalian sebagai penjumlahan berulang',
                'color'       => 'from-amber-400 to-orange-500',
                'bg'          => 'bg-amber-50',
            ],
            [
                'title'       => 'Latihan Soal',
                'route'       => 'latihan',
                'icon'        => '✏️',
                'description' => 'Kerjakan soal-soal seru di sini!',
                'color'       => 'from-orange-500 to-red-400',
                'bg'          => 'bg-orange-50',
            ],
            [
                'title'       => 'Refleksi',
                'route'       => 'refleksi',
                'icon'        => '💭',
                'description' => 'Ceritakan pengalaman belajarmu',
                'color'       => 'from-rose-400 to-orange-400',
                'bg'          => 'bg-rose-50',
            ],
            [
                'title'       => 'Identitas Pengembang',
                'route'       => 'pengembang',
                'icon'        => '👩‍🏫',
                'description' => 'Tentang pembuat E-LKPD ini',
                'color'       => 'from-orange-300 to-amber-400',
                'bg'          => 'bg-orange-50',
            ],
        ];

        return view('pages.menu', compact('menus'));
    }

    /**
     * Halaman Petunjuk
     */
    public function petunjuk()
    {
        $petunjuk = [
            ['icon' => '👀', 'teks' => 'Bacalah setiap soal dan instruksi dengan teliti dan seksama.'],
            ['icon' => '✏️', 'teks' => 'Kerjakan setiap latihan soal secara mandiri terlebih dahulu.'],
            ['icon' => '🖱️', 'teks' => 'Pilih jawaban yang benar pada soal interaktif drag and drop.'],
            ['icon' => '📝', 'teks' => 'Isi titik-titik pada soal isian dengan jawaban yang tepat.'],
            ['icon' => '🎬', 'teks' => 'Tonton video pembelajaran untuk memahami konsep lebih dalam.'],
            ['icon' => '🏆', 'teks' => 'Setelah selesai semua latihan, jangan lupa isi refleksi!'],
            ['icon' => '🙋', 'teks' => 'Jika ada yang tidak dimengerti, tanyakan pada guru atau orang tua.'],
            ['icon' => '😊', 'teks' => 'Kerjakan dengan semangat dan jangan takut mencoba!'],
        ];

        return view('pages.petunjuk', compact('petunjuk'));
    }

    /**
     * Halaman CP & TP
     */
    public function tujuan()
    {
        $cp = [
            'kode'    => 'B.7.4',
            'elemen'  => 'Bilangan',
            'fase'    => 'Fase B (Kelas 3-4 SD)',
            'deskripsi' => 'Peserta didik dapat melakukan operasi perkalian dan pembagian bilangan cacah sampai 100, memahami hubungan operasi keduanya, serta menggunakannya dalam konteks kehidupan sehari-hari.',
        ];

        $tp = [
            [
                'nomor' => 1,
                'teks'  => 'Peserta didik dapat menjelaskan konsep perkalian sebagai penjumlahan berulang dengan benar.',
                'level' => 'C2 - Memahami',
            ],
            [
                'nomor' => 2,
                'teks'  => 'Peserta didik dapat mengubah bentuk penjumlahan berulang menjadi bentuk perkalian.',
                'level' => 'C3 - Mengaplikasikan',
            ],
            [
                'nomor' => 3,
                'teks'  => 'Peserta didik dapat menyelesaikan soal perkalian bilangan 1–10 dengan hasil maksimal 100.',
                'level' => 'C3 - Mengaplikasikan',
            ],
            [
                'nomor' => 4,
                'teks'  => 'Peserta didik dapat menyajikan perkalian dalam bentuk kalimat matematika yang benar.',
                'level' => 'C3 - Mengaplikasikan',
            ],
        ];

        return view('pages.tujuan', compact('cp', 'tp'));
    }

    /**
     * Halaman Materi Pembelajaran
     */
    public function materi()
    {
        $contohMateri = [
            [
                'judul'       => 'Contoh 1',
                'teks'        => 'Ada 4 kelompok, setiap kelompok ada 3 apel.',
                'penjumlahan' => '3 + 3 + 3 + 3 = 12',
                'perkalian'   => '4 × 3 = 12',
                'hasil'       => 12,
                'emoji'       => '🍎',
                'kelompok'    => 4,
                'isi'         => 3,
                'warna'       => 'blue',
            ],
            [
                'judul'       => 'Contoh 2',
                'teks'        => 'Ada 5 kelompok, setiap kelompok ada 2 bintang.',
                'penjumlahan' => '2 + 2 + 2 + 2 + 2 = 10',
                'perkalian'   => '5 × 2 = 10',
                'hasil'       => 10,
                'emoji'       => '⭐',
                'kelompok'    => 5,
                'isi'         => 2,
                'warna'       => 'green',
            ],
        ];

        $videoId = 'dBqXBRSBnlA'; // YouTube video ID tentang penjumlahan berulang

        return view('pages.materi', compact('contohMateri', 'videoId'));
    }

    /**
     * Halaman Latihan Soal
     */
    public function latihan()
    {
        // Section 1: Fill in the blanks (Visual Isian)
        $soalIsian = [
            [
                'id'          => 1,
                'nama'        => 'Semangka',
                'emoji'       => '🍉',
                'kelompok'    => 3,
                'isi'         => 2,
                'hasil'       => 6,
                'hint'        => '2 semangka dijumlahkan sebanyak 3 kali',
                'is_contoh'   => true
            ],
            [
                'id'          => 2,
                'nama'        => 'Stroberi',
                'emoji'       => '🍓',
                'kelompok'    => 2,
                'isi'         => 3,
                'hasil'       => 6,
                'hint'        => '3 stroberi dijumlahkan sebanyak 2 kali',
                'is_contoh'   => false
            ],
            [
                'id'          => 3,
                'nama'        => 'Mangga',
                'emoji'       => '🥭',
                'kelompok'    => 5,
                'isi'         => 4,
                'hasil'       => 20,
                'hint'        => '4 mangga dijumlahkan sebanyak 5 kali',
                'is_contoh'   => false
            ],
            [
                'id'          => 4,
                'nama'        => 'Nanas',
                'emoji'       => '🍍',
                'kelompok'    => 4,
                'isi'         => 1,
                'hasil'       => 4,
                'hint'        => '1 nanas dijumlahkan sebanyak 4 kali',
                'is_contoh'   => false
            ],
            [
                'id'          => 5,
                'nama'        => 'Apel Hijau',
                'emoji'       => '🍏',
                'kelompok'    => 3,
                'isi'         => 6,
                'hasil'       => 18,
                'hint'        => '6 apel hijau dijumlahkan sebanyak 3 kali',
                'is_contoh'   => false
            ],
            [
                'id'          => 6,
                'nama'        => 'Jeruk',
                'emoji'       => '🍊',
                'kelompok'    => 2,
                'isi'         => 2,
                'hasil'       => 4,
                'hint'        => '2 jeruk dijumlahkan sebanyak 2 kali',
                'is_contoh'   => false
            ],
        ];

        // Section 2: Tabel Interaktif
        $soalTabel = [
            [
                'id'              => 1,
                'penjumlahan'     => '3 + 3 + 3',
                'banyak_benda'    => 3,
                'notasi'          => '3 x 3',
                'kalimat'         => '3 x 3 = 9',
                'emoji'           => '⭐',
                'is_contoh'       => true
            ],
            [
                'id'              => 2,
                'penjumlahan'     => '4 + 4',
                'banyak_benda'    => 2,
                'notasi'          => '2 x 4',
                'kalimat'         => '2 x 4 = 8',
                'emoji'           => '🔺',
                'is_contoh'       => false
            ],
            [
                'id'              => 3,
                'penjumlahan'     => '1 + 1 + 1 + 1',
                'banyak_benda'    => 4,
                'notasi'          => '4 x 1',
                'kalimat'         => '4 x 1 = 4',
                'emoji'           => '❤️',
                'is_contoh'       => false
            ],
            [
                'id'              => 4,
                'penjumlahan'     => '6 + 6 + 6',
                'banyak_benda'    => 3,
                'notasi'          => '3 x 6',
                'kalimat'         => '3 x 6 = 18',
                'emoji'           => '🌸',
                'is_contoh'       => false
            ],
            [
                'id'              => 5,
                'penjumlahan'     => '2 + 2 + 2 + 2',
                'banyak_benda'    => 4,
                'notasi'          => '4 x 2',
                'kalimat'         => '4 x 2 = 8',
                'emoji'           => '💎',
                'is_contoh'       => false
            ],
            [
                'id'              => 6,
                'penjumlahan'     => '6 + 6',
                'banyak_benda'    => 2,
                'notasi'          => '2 x 6',
                'kalimat'         => '2 x 6 = 12',
                'emoji'           => '🟩',
                'is_contoh'       => false
            ],
            [
                'id'              => 7,
                'penjumlahan'     => '2 + 2 + 2 + 2 + 2',
                'banyak_benda'    => 5,
                'notasi'          => '5 x 2',
                'kalimat'         => '5 x 2 = 10',
                'emoji'           => '🔵',
                'is_contoh'       => false
            ],
            [
                'id'              => 8,
                'penjumlahan'     => '1 + 1',
                'banyak_benda'    => 2,
                'notasi'          => '2 x 1',
                'kalimat'         => '2 x 1 = 2',
                'emoji'           => '✨',
                'is_contoh'       => false
            ],
            [
                'id'              => 9,
                'penjumlahan'     => '8 + 8 + 8',
                'banyak_benda'    => 3,
                'notasi'          => '3 x 8',
                'kalimat'         => '3 x 8 = 24',
                'emoji'           => '☀️',
                'is_contoh'       => false
            ],
            [
                'id'              => 10,
                'penjumlahan'     => '3 + 3 + 3 + 3',
                'banyak_benda'    => 4,
                'notasi'          => '4 x 3',
                'kalimat'         => '4 x 3 = 12',
                'emoji'           => '🍬',
                'is_contoh'       => false
            ],
        ];

        // Section 3: Drag & Drop
        $soalDragDrop = [
            [
                'id'       => 'dd1',
                'emoji'    => '🍍',
                'kelompok' => 4,
                'isi'      => 2,
                'jawaban'  => '4 x 2',
                'label'    => '4 kelompok x 2 nanas',
            ],
            [
                'id'       => 'dd2',
                'emoji'    => '🍐',
                'kelompok' => 3,
                'isi'      => 3,
                'jawaban'  => '3 x 3',
                'label'    => '3 kelompok x 3 pir',
            ],
            [
                'id'       => 'dd3',
                'emoji'    => '🍎',
                'kelompok' => 2,
                'isi'      => 3,
                'jawaban'  => '2 x 3',
                'label'    => '2 kelompok x 3 apel',
            ],
        ];

        return view('pages.latihan', compact('soalIsian', 'soalTabel', 'soalDragDrop'));
    }

    /**
     * Hitung nilai latihan (AJAX)
     */
    public function nilaiLatihan(Request $request)
    {
        $nilai = (int)$request->input('nilai', 0);
        session(['nilai' => $nilai]);

        return response()->json([
            'nilai' => $nilai,
            'pesan' => $nilai >= 80 ? '🏆 Luar biasa! Kamu hebat!' : ($nilai >= 60 ? '👍 Bagus! Terus berlatih ya!' : '💪 Semangat! Coba lagi ya!'),
        ]);
    }

    /**
     * Halaman Refleksi
     */
    public function refleksi()
    {
        $pertanyaan = [
            ['id' => 'q1', 'teks' => 'Materi apa yang kamu pelajari hari ini?'],
            ['id' => 'q2', 'teks' => 'Bagian mana yang paling kamu sukai?'],
            ['id' => 'q3', 'teks' => 'Apakah ada bagian yang masih sulit dipahami?'],
            ['id' => 'q4', 'teks' => 'Bagaimana perasaanmu setelah belajar hari ini?'],
        ];

        $emojiMood = [
            ['emoji' => '😄', 'label' => 'Sangat Senang'],
            ['emoji' => '😊', 'label' => 'Senang'],
            ['emoji' => '😐', 'label' => 'Biasa Saja'],
            ['emoji' => '😕', 'label' => 'Bingung'],
            ['emoji' => '😢', 'label' => 'Kesulitan'],
        ];

        return view('pages.refleksi', compact('pertanyaan', 'emojiMood'));
    }

    /**
     * Simpan data refleksi
     */
    public function simpanRefleksi(Request $request)
    {
        $request->validate([
            'mood' => 'required',
        ], ['mood.required' => 'Pilih ekspresi perasaanmu dulu ya!']);

        session([
            'refleksi' => [
                'mood'    => $request->mood,
                'q1'      => $request->q1,
                'q2'      => $request->q2,
                'q3'      => $request->q3,
                'q4'      => $request->q4,
                'waktu'   => now()->toDateTimeString(),
            ]
        ]);

        return redirect()->route('menu')->with('success', 'Refleksi kamu sudah tersimpan! Terima kasih 🌟');
    }

    /**
     * Halaman Identitas Pengembang
     */
    public function pengembang()
    {
        $pengembang = [
            'anggota' => [
                'Margaretha Dona Pitria (2405116007)',
                'Efilin (2405116112)',
                'Halifa Ramadani (2405116126)',
                'Amelia Nur Safitri Lamanci (2405116150)',
                'Moudy Elgha Bresiq Aprilia (2405116151)',
                'Gregorius Lujuk (2205116156)',
            ],
            'info' => [
                'Program Studi' => 'PGSD',
                'Fakultas' => 'Keguruan Dan Ilmu Pendidikan',
                'Universitas' => 'Mulawarman',
                'Mata Pelajaran' => 'Pembelajaran Matematika Di SD',
                'Materi' => 'Perkalian',
                'Sasaran' => 'Siswa Kelas 3 SD',
                'Tahun' => '2026',
            ]
        ];

        return view('pages.pengembang', compact('pengembang'));
    }
}
