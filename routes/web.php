<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MasyarakatController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\PertanyaanController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfilPerusahaanController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('/login');
});
Route::get('/', [LoginController::class, 'showLogin']);
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/actionLogin', [LoginController::class, 'actionLogin'])->name('actionLogin');
Route::get('/logout', [LoginController::class, 'actionLogout'])->name('actionLogout');

Route::get('/dashboard',[DashboardController::class, 'index'])->name('dashboard.index');
//ini yang admin
Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
Route::get('/admin/create', [AdminController::class, 'create'])->name('admin.create');
Route::post('/admin/simpan', [AdminController::class, 'store'])->name('admin.store');
Route::get('/admin/edit{id}', [AdminController::class, 'edit'])->name('admin.edit');
Route::put('/admin/update{id}', [AdminController::class, 'update'])->name('admin.update');
Route::get('/admin/destroy{id}', [AdminController::class, 'destroy'])->name('admin.destroy');
Route::put('/admin/update2/{id}', [AdminController::class, 'update']);
//ini yang masyarakat
Route::get('/masyarakat', [MasyarakatController::class, 'index'])->name('masyarakat.index');
Route::get('/masyarakat/create', [MasyarakatController::class, 'create'])->name('masyarakat.create');
Route::post('/masyarakat/simpan', [MasyarakatController::class, 'store'])->name('masyarakat.store');
Route::get('/masyarakat/edit{id}', [MasyarakatController::class, 'edit'])->name('masyarakat.edit');
Route::put('/masyarakat/update{id}', [MasyarakatController::class, 'update'])->name('masyarakat.update');
Route::delete('/masyarakat/destroy{id}', [MasyarakatController::class, 'destroy'])->name('masyarakat.destroy');
//ini yang layanan
Route::get('/layanan', [LayananController::class, 'index'])->name('layanan.index');
Route::get('/layanan/create', [LayananController::class, 'create'])->name('layanan.create');
Route::post('/layanan/simpan', [LayananController::class, 'store'])->name('layanan.store');
Route::get('/layanan/edit{id}', [LayananController::class, 'edit'])->name('layanan.edit');
Route::put('/layanan/update{id}', [LayananController::class, 'update'])->name('layanan.update');
Route::delete('/layanan/destroy{id}', [LayananController::class, 'destroy'])->name('layanan.destroy');
Route::get('/laporan', [LayananController::class,'indexLaporan'])->name('laporan.index');
Route::get('/laporan/cetak', [LayananController::class,'cetak'])->name('laporan.cetak');
//ini yang Faq
Route::get('/faq', [FaqController::class, 'index'])->name('faq.index');
Route::get('/faq/create', [FaqController::class, 'create'])->name('faq.create');
Route::post('/faq', [FaqController::class, 'store'])->name('faq.store');
Route::get('/faq/{faq}/edit', [FaqController::class, 'edit'])->name('faq.edit');
Route::put('/faq/{faq}', [FaqController::class, 'update'])->name('faq.update');
Route::delete('/faq/{faq}', [FaqController::class, 'destroy'])->name('faq.destroy');
//ini yang pertanyaan
Route::get('/pertanyaan', [PertanyaanController::class, 'index'])->name('pertanyaan.index');
Route::get('/pertanyaan/create', [PertanyaanController::class, 'create'])->name('pertanyaan.create');
Route::post('/pertanyaan/simpan', [PertanyaanController::class, 'store'])->name('pertanyaan.store');
Route::get('/pertanyaan/edit{id}', [PertanyaanController::class, 'edit'])->name('pertanyaan.edit');
Route::put('/pertanyaan/update{id}', [PertanyaanController::class, 'update'])->name('pertanyaan.update');
Route::delete('/pertanyaan/destroy{id}', [PertanyaanController::class, 'destroy'])->name('pertanyaan.destroy');
Route::get('/laporan/pertanyaan',[PertanyaanController::class,'laporan'])->name('laporan.pertanyaan');
Route::get('/laporan/pertanyaan/cetak',[PertanyaanController::class,'cetak'])->name('laporan.pertanyaan.cetak');
Route::get('/profil', [ProfilPerusahaanController::class, 'index'])->name('profil.index');
Route::get('/profil/edit', [ProfilPerusahaanController::class, 'edit'])->name('profil.edit');
Route::put('/profil/update', [ProfilPerusahaanController::class, 'update'])->name('profil.update');
