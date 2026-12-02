<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\BukuController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Route sederhana
Route::get('/halo', function () {
    return 'Halo, selamat datang di Laravel 13!';
});

Route::get('/waktu', fn () => now()->format('d-m-Y H:i:s'));

// 3.2 Route dengan parameter

// Parameter wajib
Route::get('/profil/{nama}', function (string $nama) {
    return "Halo, {$nama}!";
});

// Parameter optional
Route::get('/kategori/{nama?}', function (string $nama = 'semua') {
    return "Menampilkan kategori: {$nama}";
});

// Lebih dari satu parameter
Route::get('/kelas/{kode}/mahasiswa/{nim}', function (string $kode, string $nim) {
    return "Kelas {$kode}, NIM {$nim}";
});

// 3.3 Pembatasan parameter (constraint)

// ID harus berupa angka
Route::get('/artikel/{id}', function (int $id) {
    return "Artikel nomor {$id}";
})->whereNumber('id');

// Username hanya huruf
Route::get('/pengguna/{username}', function (string $username) {
    return "Pengguna: {$username}";
})->whereAlpha('username');

// Kode: 3 lettres majuscules + 2 chiffres
Route::get('/kode/{kode}', function (string $kode) {
    return "Kode: {$kode}";
})->where('kode', '[A-Z]{3}[0-9]{2}');

// 3.4 Route langsung ke View dan Named Route

Route::view('/tentang', 'tentang')->name('tentang');

Route::get('/kontak', function () {
    return view('kontak', [
        'email' => 'info@kampus.ac.id'
    ]);
})->name('kontak');

// 3.5 Route Group dan Prefix

Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', fn () => 'Dashboard Admin')
        ->name('dashboard');

    Route::get('/pengaturan', fn () => 'Pengaturan Admin')
        ->name('pengaturan');

});

// 3.6 Redirect

Route::redirect('/beranda', '/');

// Routes Mahasiswa

Route::get('/profil', [MahasiswaController::class, 'profil'])
    ->name('mahasiswa.profil');

Route::get('/mahasiswa', [MahasiswaController::class, 'daftar'])
    ->name('mahasiswa.index');

Route::get('/mahasiswa/{nim}', [MahasiswaController::class, 'detail'])
    ->name('mahasiswa.detail');

// Routes Jurusan - CORRIGÉ

Route::get('/jurusan', [JurusanController::class, 'index'])
    ->name('jurusan.index');

Route::get('/jurusan/create', [JurusanController::class, 'create'])
    ->name('jurusan.create');

Route::post('/jurusan', [JurusanController::class, 'store'])
    ->name('jurusan.store');

Route::get('/jurusan/{id}/edit', [JurusanController::class, 'edit'])
    ->name('jurusan.edit');

Route::put('/jurusan/{id}', [JurusanController::class, 'update'])
    ->name('jurusan.update');

Route::get('/jurusan/{id}', [JurusanController::class, 'show'])
    ->name('jurusan.show');

// Routes Mata Kuliah

Route::resource('matakuliah', MataKuliahController::class)
    ->only(['index', 'create', 'store', 'show']);

// Routes Buku

Route::get('/buku', [BukuController::class, 'index']);
Route::get('/buku/create', [BukuController::class, 'create']);
Route::post('/buku', [BukuController::class, 'store']);

// Fallback harus menjadi route terakhir - TOUJOURS EN DERNIER

Route::fallback(function () {
    return response('Halaman tidak ditemukan (custom).', 404);
});