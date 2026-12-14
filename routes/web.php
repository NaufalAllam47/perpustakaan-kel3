<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\DendaController;
use App\Http\Controllers\EksemplarController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\PeminjamanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');

// 9.1 CRUD
Route::resource('anggota', AnggotaController::class)->except(['show']);
Route::get('anggota/{id}/riwayat', [AnggotaController::class, 'riwayat'])->name('anggota.riwayat');
Route::resource('buku', BukuController::class)->except(['show']);
Route::get('eksemplar', [EksemplarController::class, 'index'])->name('eksemplar.index');
Route::get('eksemplar/create', [EksemplarController::class, 'create'])->name('eksemplar.create');
Route::post('eksemplar', [EksemplarController::class, 'store'])->name('eksemplar.store');

// 9.2 Transaction dan Function
Route::get('peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
Route::get('peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
Route::post('peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
Route::post('peminjaman/kembali/{id}', [PeminjamanController::class, 'kembali'])->name('peminjaman.kembali');
Route::get('denda', [DendaController::class, 'index'])->name('denda.index');
Route::post('denda/{id}/bayar', [DendaController::class, 'bayar'])->name('denda.bayar');
Route::get('log', [LogController::class, 'index'])->name('log.index');
