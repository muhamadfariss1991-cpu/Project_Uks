<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/siswas', [SiswaController::class, 'index'])->name('siswas.index');
Route::get('/siswas/create', [SiswaController::class, 'create'])->name('siswas.create');
Route::post('/siswas', [SiswaController::class, 'store'])->name('siswas.store');
Route::get('/siswas/{siswa}/edit', [SiswaController::class, 'edit'])->name('siswas.edit');
Route::put('/siswas/{siswa}', [SiswaController::class, 'update'])->name('siswas.update');
Route::patch('/siswas/{siswa}', [SiswaController::class, 'update']);
Route::delete('/siswas/{siswa}', [SiswaController::class, 'destroy'])->name('siswas.destroy');
Route::get('/siswas/{siswa}', [SiswaController::class, 'show'])->name('siswas.show');

Route::get('/obats', [ObatController::class, 'index'])->name('obats.index');
Route::get('/obats/create', [ObatController::class, 'create'])->name('obats.create');
Route::post('/obats', [ObatController::class, 'store'])->name('obats.store');
Route::get('/obats/{obat}/edit', [ObatController::class, 'edit'])->name('obats.edit');
Route::put('/obats/{obat}', [ObatController::class, 'update'])->name('obats.update');
Route::patch('/obats/{obat}', [ObatController::class, 'update']);
Route::delete('/obats/{obat}', [ObatController::class, 'destroy'])->name('obats.destroy');
Route::get('/obats/{obat}', [ObatController::class, 'show'])->name('obats.show');

Route::get('/kunjungans/export/pdf', [KunjunganController::class, 'exportPdf'])->name('kunjungans.export.pdf');
Route::get('/kunjungans/export/excel', [KunjunganController::class, 'exportExcel'])->name('kunjungans.export.excel');
Route::get('/kunjungans', [KunjunganController::class, 'index'])->name('kunjungans.index');
Route::get('/kunjungans/create', [KunjunganController::class, 'create'])->name('kunjungans.create');
Route::post('/kunjungans', [KunjunganController::class, 'store'])->name('kunjungans.store');
Route::get('/kunjungans/{kunjungan}/edit', [KunjunganController::class, 'edit'])->name('kunjungans.edit');
Route::put('/kunjungans/{kunjungan}', [KunjunganController::class, 'update'])->name('kunjungans.update');
Route::patch('/kunjungans/{kunjungan}', [KunjunganController::class, 'update']);
Route::delete('/kunjungans/{kunjungan}', [KunjunganController::class, 'destroy'])->name('kunjungans.destroy');
Route::get('/kunjungans/{kunjungan}', [KunjunganController::class, 'show'])->name('kunjungans.show');
