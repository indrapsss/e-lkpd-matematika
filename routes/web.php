<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LKPDController;

/*
|--------------------------------------------------------------------------
| E-LKPD Matematika Kelas 3 SD - Routes
|--------------------------------------------------------------------------
*/

// Halaman Sampul & Identitas Siswa
Route::get('/', [LKPDController::class, 'home'])->name('home');
Route::post('/mulai', [LKPDController::class, 'mulai'])->name('mulai');
Route::post('/logout', [LKPDController::class, 'logout'])->name('logout');

// Middleware group: harus sudah isi identitas
Route::middleware('siswa.session')->group(function () {

    // Menu Utama
    Route::get('/menu', [LKPDController::class, 'menu'])->name('menu');

    // Petunjuk E-LKPD
    Route::get('/petunjuk', [LKPDController::class, 'petunjuk'])->name('petunjuk');

    // CP & TP (Capaian Pembelajaran & Tujuan Pembelajaran)
    Route::get('/tujuan', [LKPDController::class, 'tujuan'])->name('tujuan');

    // Materi Pembelajaran
    Route::get('/materi', [LKPDController::class, 'materi'])->name('materi');

    // Latihan Soal
    Route::get('/latihan', [LKPDController::class, 'latihan'])->name('latihan');
    Route::post('/latihan/nilai', [LKPDController::class, 'nilaiLatihan'])->name('latihan.nilai');

    // Refleksi
    Route::get('/refleksi', [LKPDController::class, 'refleksi'])->name('refleksi');
    Route::post('/refleksi/simpan', [LKPDController::class, 'simpanRefleksi'])->name('refleksi.simpan');

    // Identitas Pengembang
    Route::get('/pengembang', [LKPDController::class, 'pengembang'])->name('pengembang');
});
