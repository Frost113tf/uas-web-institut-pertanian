<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\CommodityController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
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

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    // Dapat dibuka admin dan editor.
    Route::middleware('role:admin,editor')->group(function () {
        Route::get('/', Admin\DashboardController::class)->name('dasbor');

        Route::resource('berita', Admin\PostController::class)
            ->parameters(['berita' => 'post'])->whereNumber('post')->except('show');
        Route::resource('pengumuman', Admin\AnnouncementController::class)
            ->parameters(['pengumuman' => 'announcement'])->whereNumber('announcement')->except('show');
        Route::resource('komoditas', Admin\CommodityController::class)
            ->parameters(['komoditas' => 'commodity'])->whereNumber('commodity')->except('show');
    });

    // Hanya admin. Editor mendapat 403.
    Route::middleware('role:admin')->group(function () {
        Route::resource('program-studi', Admin\StudyProgramController::class)
            ->parameters(['program-studi' => 'studyProgram'])->whereNumber('studyProgram')->except('show');
        Route::resource('fasilitas', Admin\FacilityController::class)
            ->parameters(['fasilitas' => 'facility'])->whereNumber('facility')->except('show');
        Route::resource('pengguna', Admin\UserController::class)
            ->parameters(['pengguna' => 'user'])->whereNumber('user')->except('show');

        Route::get('/pengaturan', [Admin\SettingController::class, 'edit'])->name('pengaturan.edit');
        Route::put('/pengaturan', [Admin\SettingController::class, 'update'])->name('pengaturan.update');
    });
});
