<?php

use App\Http\Controllers\Admin\AkunController;
use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InformasiController as AdminInformasiController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\LayananController as AdminLayananController;
use App\Http\Controllers\Admin\PengembalianController;
use App\Http\Controllers\Admin\PeminjamanController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Admin\PustakawanController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\CekPeminjamanController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InformasiController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\LayananController;
use Illuminate\Support\Facades\Route;

// ---------- Public site ----------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [HomeController::class, 'tentang'])->name('tentang');
Route::get('/kontak', [HomeController::class, 'kontak'])->name('kontak');

Route::get('/informasi', [InformasiController::class, 'index'])->name('informasi.index');
Route::get('/informasi/{informasi}', [InformasiController::class, 'show'])->name('informasi.show');

Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{berita:slug}', [BeritaController::class, 'show'])->name('berita.show');

Route::get('/layanan', [LayananController::class, 'index'])->name('layanan.index');

Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/katalog/kategori/{kategori:slug}', [KatalogController::class, 'kategori'])->name('katalog.kategori');
Route::get('/katalog/{buku}', [KatalogController::class, 'show'])->name('katalog.show');

Route::get('/cek-peminjaman', [CekPeminjamanController::class, 'index'])->name('cek-peminjaman.index');
Route::post('/cek-peminjaman', [CekPeminjamanController::class, 'cari'])->name('cek-peminjaman.cari');

// ---------- Admin auth ----------
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ---------- Admin panel ----------
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('kategori', KategoriController::class)->except('show');
    Route::resource('buku', BukuController::class);
    Route::resource('anggota', AnggotaController::class);
    Route::resource('pustakawan', PustakawanController::class)->except('show');

    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/baru', [PeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('/peminjaman/cari-anggota', [PeminjamanController::class, 'cariAnggota'])->name('peminjaman.cari-anggota');
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('/peminjaman/{peminjaman}', [PeminjamanController::class, 'show'])->name('peminjaman.show');

    Route::get('/pengembalian', [PengembalianController::class, 'index'])->name('pengembalian.index');
    Route::post('/pengembalian/cari-anggota', [PengembalianController::class, 'cariAnggota'])->name('pengembalian.cari-anggota');
    Route::post('/pengembalian/{detailPeminjaman}', [PengembalianController::class, 'store'])->name('pengembalian.store');

    Route::resource('berita', AdminBeritaController::class);
    Route::resource('informasi', AdminInformasiController::class)->except('show');
    Route::resource('layanan', AdminLayananController::class)->except('show');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

    Route::get('/akun', [AkunController::class, 'edit'])->name('akun.edit');
    Route::put('/akun', [AkunController::class, 'update'])->name('akun.update');
});
