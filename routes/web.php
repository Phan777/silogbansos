<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\StokMasukController;
use App\Http\Controllers\DistribusiController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PenerimaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StatusBatchController;
use App\Http\Controllers\PetaController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
         ->name('dashboard');

    // Monitoring
    Route::get('/monitoring', [MonitoringController::class, 'index'])
         ->name('monitoring');

    // Peta
    Route::get('/peta', [PetaController::class, 'index'])
         ->name('peta.index');

    // Logistik
    Route::resource('stok-masuk', StokMasukController::class);
    Route::resource('distribusi', DistribusiController::class);
    Route::post('distribusi/preview-fifo', [DistribusiController::class, 'previewFifo'])
         ->name('distribusi.preview-fifo');

    // Data Master
    Route::resource('barang', BarangController::class);

    // Ambil daftar batch per barang (untuk modal hapus)
    Route::get('/barang/{barang}/batches', [BarangController::class, 'getBatches'])
         ->name('barang.batches');

    Route::resource('kategori', KategoriController::class)
         ->except(['create', 'edit', 'show']);
    Route::resource('penerima', PenerimaController::class)
         ->except(['create', 'edit', 'show']);

    // Status Batch
    Route::get('/status-batch', [StatusBatchController::class, 'index'])
         ->name('status-batch.index');
    Route::patch('/status-batch/{detail}', [StatusBatchController::class, 'update'])
         ->name('status-batch.update');
    Route::delete('/status-batch/{detail}', [StatusBatchController::class, 'destroy'])
         ->name('status-batch.destroy');

    // Admin only
    Route::resource('users', UserController::class)
         ->except(['create', 'edit', 'show']);

    // Notifikasi
    Route::get('/notifikasi', [NotifikasiController::class, 'index'])
         ->name('notifikasi.index');
    Route::patch('/notifikasi/{notifikasi}/read', [NotifikasiController::class, 'markRead'])
         ->name('notifikasi.read');
    Route::post('/notifikasi/read-all', [NotifikasiController::class, 'markAllRead'])
         ->name('notifikasi.read-all');

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])
         ->name('laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])
         ->name('laporan.pdf');
    Route::get('/export/powerbi', [LaporanController::class, 'exportPowerBI'])
         ->name('export.powerbi');

});

require __DIR__.'/auth.php';
