<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KartuKeluargaController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\KematianController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PernikahanController;
use App\Http\Controllers\KelahiranController;
use App\Http\Controllers\PendudukController;
use App\Http\Controllers\DomisiliController;
use App\Http\Controllers\SidController;

Route::get('/', function () {
    return view('landing.index');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // DashboardController untuk halaman dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/kartu-keluarga', [DashboardController::class, 'kartuKeluarga'])->name('dashboard.kartu_keluarga');
    Route::get('/dashboard/penduduk', [DashboardController::class, 'penduduk'])->name('dashboard.penduduk');

    Route::prefix('dashboard/surat')->group(function () {
        Route::get('/kematian', [DashboardController::class, 'formKematian'])->name('dashboard.surat.kematian');
        Route::get('/kelahiran', [DashboardController::class, 'formKelahiran'])->name('dashboard.surat.kelahiran');
        Route::get('/domisili', [DashboardController::class, 'formDomisili'])->name('dashboard.surat.domisili');
        Route::get('/pernikahan', [DashboardController::class, 'formPernikahan'])->name('dashboard.surat.pernikahan');
        Route::get('/update', [DashboardController::class, 'formUpdate'])->name('dashboard.surat.update');
    });

    Route::get('/surat/{jenis}', [SuratController::class, 'form'])->name('surat.form');
    Route::post('/surat/preview', [SuratController::class, 'preview'])->name('surat.preview');
    Route::post('/surat/download/{jenis}', [SuratController::class, 'download'])->name('surat.download');

    Route::post('/surat/preview/kelahiran', [KelahiranController::class, 'preview'])->name('surat.preview.kelahiran');

    Route::get('/kartu-keluarga', [KartuKeluargaController::class, 'index'])->name('kk.index');
    Route::get('/kartu-keluarga/{no_kk}', [KartuKeluargaController::class, 'show'])->name('kk.show');

    // Form Surat Pernikahan
    Route::get('/dashboard/surat/pernikahan', [PernikahanController::class, 'form'])->name('dashboard.surat.pernikahan');

    // API untuk autofill berdasarkan NIK
    Route::get('/api/pernikahan/penduduk/{nik}', [PernikahanController::class, 'cariPenduduk'])->name('api.pernikahan.cariPenduduk');

    Route::get('/kelahiran/cari/{nik}', [KelahiranController::class, 'cariPenduduk']);
    Route::get('/kematian/cari/{nik}', [KematianController::class, 'cariPenduduk']);
    // API untuk auto-fill berdasarkan NIK
    Route::get('/api/penduduk/{nik}', [KematianController::class, 'cariPenduduk']);
    // Route::get('/api/penduduk/{nik}', [DashboardController::class, 'cariPenduduk']);

    Route::resource('penduduk', PendudukController::class);
    Route::resource('sid', SidController::class);

});

require __DIR__.'/auth.php';
