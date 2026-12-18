<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\CekStatusController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/registrasi', [PendaftaranController::class, 'start'])->name('registrasi.start');
    Route::get('/registrasi/step/{step}', [PendaftaranController::class, 'show'])
        ->whereNumber('step')->name('registrasi.step');
    Route::post('/registrasi/step/{step}', [PendaftaranController::class, 'store'])
        ->whereNumber('step')->name('registrasi.store');
    Route::get('/registrasi/sukses', [PendaftaranController::class, 'success'])->name('registrasi.sukses');
    Route::get('/registrasi/bukti/{nomor}', [PendaftaranController::class, 'bukti'])->name('registrasi.bukti');

    Route::get('/cek-status', [CekStatusController::class, 'index'])->name('cek-status.index');
    Route::post('/cek-status', [CekStatusController::class, 'cek'])->name('cek-status.cek');