<?php

use App\Http\Controllers\adminController;
use App\Http\Controllers\penerimaController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('admin-dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

Route::get('/', [penerimaController::class, 'index'])->name('penerima.index');
Route::get('/create', [PenerimaController::class, 'create'])->name('penerima.create');
Route::post('/store', [PenerimaController::class, 'store'])->name('penerima.store');
Route::get('/verify/{kode}', [PenerimaController::class, 'verify'])->name('penerima.verify');

Route::get('/scan', [PenerimaController::class, 'scan'])->name('penerima.scan');
Route::post('/scan/upload', [PenerimaController::class, 'scanUpload'])->name('penerima.scan.upload');
Route::post('/import', [PenerimaController::class, 'import'])->name('penerima.import');

Route::post('/penerima/{id}/sendwa', [PenerimaController::class, 'sendWhatsApp'])->name('penerima.sendwa');
Route::get('/send-whatsapp-download/{id}', [PenerimaController::class, 'sendWhatsAppWithDownload'])->name('send.whatsapp.download');
Route::get('/check-storage-setup', [PenerimaController::class, 'checkStorageSetup']);
Route::get('/send-whatsapp-document/{id}', [PenerimaController::class, 'sendWhatsAppWithDocument'])->name('send.whatsapp.document');
Route::get('/print-qr/{id}', [PenerimaController::class, 'printQr'])->name('print.qr');
Route::post('/print-multiple-qr', [PenerimaController::class, 'printMultipleQr'])->name('print.multiple.qr');
Route::post('/print-multiple-qr-backup', [PenerimaController::class, 'printMultipleQrBackup'])->name('print.multiple.qr.backup');
Route::get('/print-all-qr', [PenerimaController::class, 'printAllQr'])->name('print.all.qr');