<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index']);
    Route::get('/simrs', [App\Http\Controllers\SimrsDashboardController::class, 'index'])->name('simrs.dashboard');

    Route::middleware('role:admin,farmasi,dokter')->group(function () {
        Route::get('/master-items', [App\Http\Controllers\MasterItemsController::class, 'index']);
        Route::get('/master-items/search', [App\Http\Controllers\MasterItemsController::class, 'search']);
        Route::get('/master-items/pdf', [App\Http\Controllers\MasterItemsController::class, 'exportPdf']);
        Route::get('/master-items/excel', [App\Http\Controllers\MasterItemsController::class, 'exportExcel']);
        Route::get('/master-items/pdf/{kode}', [App\Http\Controllers\MasterItemsController::class, 'exportSinglePdf']);
        Route::get('/master-items/view/{kode}', [App\Http\Controllers\MasterItemsController::class, 'singleView']);
    });

    Route::middleware('role:admin,farmasi')->group(function () {
        Route::get('/master-items/form/{method}/{id?}', [App\Http\Controllers\MasterItemsController::class, 'formView']);
        Route::post('/master-items/form/{method}/{id?}', [App\Http\Controllers\MasterItemsController::class, 'formSubmit']);
        Route::get('/master-items/delete/{id}', [App\Http\Controllers\MasterItemsController::class, 'delete']);
        Route::get('/master-items/update-random-data', [App\Http\Controllers\MasterItemsController::class, 'updateRandomData']);

        Route::get('/kategori-items', [App\Http\Controllers\KategoriItemsController::class, 'index']);
        Route::get('/kategori-items/search', [App\Http\Controllers\KategoriItemsController::class, 'search']);
        Route::get('/kategori-items/pdf/{kode}', [App\Http\Controllers\KategoriItemsController::class, 'exportPdf']);
        Route::get('/kategori-items/form/{method}/{id?}', [App\Http\Controllers\KategoriItemsController::class, 'formView']);
        Route::post('/kategori-items/form/{method}/{id?}', [App\Http\Controllers\KategoriItemsController::class, 'formSubmit']);
        Route::get('/kategori-items/view/{kode}', [App\Http\Controllers\KategoriItemsController::class, 'singleView']);
        Route::get('/kategori-items/delete/{id}', [App\Http\Controllers\KategoriItemsController::class, 'delete']);
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('polis', App\Http\Controllers\PoliController::class)->except(['show']);
        Route::resource('dokters', App\Http\Controllers\DokterController::class)->except(['show']);
    });

    Route::middleware('role:admin,pendaftaran,dokter,kasir')->group(function () {
        Route::resource('pasiens', App\Http\Controllers\PasienController::class);
    });

    Route::middleware('role:admin,pendaftaran,dokter,farmasi')->group(function () {
        Route::resource('kunjungans', App\Http\Controllers\KunjunganController::class)->except(['edit', 'update']);
        Route::post('/kunjungans/{kunjungan}/rekam-medis', [App\Http\Controllers\KunjunganController::class, 'updateRekamMedis'])->name('kunjungans.rekam_medis');
        Route::post('/kunjungans/{kunjungan}/resep', [App\Http\Controllers\KunjunganController::class, 'addResep'])->name('kunjungans.resep.add');
        Route::delete('/kunjungans/{kunjungan}/resep/{resep}', [App\Http\Controllers\KunjunganController::class, 'deleteResep'])->name('kunjungans.resep.delete');
        Route::get('/kunjungans/{kunjungan}/pdf', [App\Http\Controllers\KunjunganController::class, 'exportPdf'])->name('kunjungans.pdf');
    });

    Route::middleware('role:admin,kasir')->group(function () {
        Route::get('/billings', [App\Http\Controllers\BillingController::class, 'index'])->name('billings.index');
        Route::post('/billings/generate/{kunjungan}', [App\Http\Controllers\BillingController::class, 'generate'])->name('billings.generate');
        Route::get('/billings/{billing}', [App\Http\Controllers\BillingController::class, 'show'])->name('billings.show');
        Route::post('/billings/{billing}/pay', [App\Http\Controllers\BillingController::class, 'pay'])->name('billings.pay');
        Route::get('/billings/{billing}/pdf', [App\Http\Controllers\BillingController::class, 'exportPdf'])->name('billings.pdf');
    });
});
