<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\CommodityController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudyProgramController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('beranda');
Route::get('/profil', ProfileController::class)->name('profil');

Route::get('/berita', [PostController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [PostController::class, 'show'])->name('berita.show');

Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('pengumuman.index');
Route::get('/pengumuman/{slug}', [AnnouncementController::class, 'show'])->name('pengumuman.show');

Route::get('/program-studi', [StudyProgramController::class, 'index'])->name('program-studi.index');
Route::get('/program-studi/{slug}', [StudyProgramController::class, 'show'])->name('program-studi.show');

Route::get('/fasilitas', [FacilityController::class, 'index'])->name('fasilitas.index');

Route::get('/komoditas', [CommodityController::class, 'index'])->name('komoditas.index');
Route::get('/komoditas/{slug}', [CommodityController::class, 'show'])->name('komoditas.show');
