<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PendudukController;
use App\Http\Controllers\SuratMenyuratController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\ProgramDesaController;
use App\Http\Controllers\PengaturanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('dashboard');
});

//auth
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard route, hanya bisa diakses user yg sudah login
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

//data penduduk
Route::resource('penduduk', PendudukController::class);

//surat menyurat
Route::middleware('auth')->group(function () {
    Route::get('/surat_menyurat/create', [SuratMenyuratController::class, 'create'])->name('surat_menyurat.create');
    Route::post('/surat_menyurat', [SuratMenyuratController::class, 'store'])->name('surat_menyurat.store');
    Route::get('/surat_menyurat', [SuratMenyuratController::class, 'index'])->name('surat_menyurat.index');

});

Route::middleware('auth')->group(function () {
    // Route lain...

    Route::delete('/surat_menyurat/{id}', [SuratMenyuratController::class, 'destroy'])->name('surat_menyurat.destroy');
});

//keuangan
Route::middleware('auth')->group(function () {
    Route::get('/keuangan', [KeuanganController::class, 'index'])->name('keuangan.index');
    Route::get('/keuangan/create', [KeuanganController::class, 'create'])->name('keuangan.create');
    Route::post('/keuangan', [KeuanganController::class, 'store'])->name('keuangan.store');
    // (opsional edit, delete nanti)
});

Route::middleware('auth')->group(function () {
    // Route lain...

    Route::get('/keuangan/{id}/edit', [KeuanganController::class, 'edit'])->name('keuangan.edit');
    Route::put('/keuangan/{id}', [KeuanganController::class, 'update'])->name('keuangan.update');
});

//berita
Route::middleware('auth')->group(function () {
    Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
    Route::get('/berita/create', [BeritaController::class, 'create'])->name('berita.create');
    Route::post('/berita', [BeritaController::class, 'store'])->name('berita.store');
    Route::get('/berita/{id}/edit', [BeritaController::class, 'edit'])->name('berita.edit');
    Route::put('/berita/{id}', [BeritaController::class, 'update'])->name('berita.update');
    Route::delete('/berita/{id}', [BeritaController::class, 'destroy'])->name('berita.destroy');
});

// Route publik untuk lihat berita per detail (slug)
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');

//PROGRAM DESA
Route::middleware('auth')->group(function () {
    Route::get('/program_desa', [ProgramDesaController::class, 'index'])->name('program_desa.index');
    Route::get('/program_desa/create', [ProgramDesaController::class, 'create'])->name('program_desa.create');
    Route::post('/program_desa', [ProgramDesaController::class, 'store'])->name('program_desa.store');
    Route::get('/program_desa/{id}/edit', [ProgramDesaController::class, 'edit'])->name('program_desa.edit');
    Route::put('/program_desa/{id}', [ProgramDesaController::class, 'update'])->name('program_desa.update');
    Route::delete('/program_desa/{id}', [ProgramDesaController::class, 'destroy'])->name('program_desa.destroy');
});

//PENGATURAN
Route::middleware('auth')->group(function () {
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::post('/pengaturan/profil', [PengaturanController::class, 'updateProfil'])->name('pengaturan.profil.update');
});
