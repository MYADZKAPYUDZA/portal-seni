<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ArtworkController;
use App\Http\Controllers\ExhibitionController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudyProgramController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/profil', [ProfileController::class, 'index'])->name('profile');

Route::get('/program-studi', [StudyProgramController::class, 'index'])->name('study-programs.index');
Route::get('/program-studi/{slug}', [StudyProgramController::class, 'show'])->name('study-programs.show');

Route::get('/fasilitas', [FacilityController::class, 'index'])->name('facilities.index');

Route::get('/berita', [PostController::class, 'index'])->name('posts.index');
Route::get('/berita/{slug}', [PostController::class, 'show'])->name('posts.show');

Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [AnnouncementController::class, 'show'])->name('announcements.show');

Route::get('/galeri-karya', [ArtworkController::class, 'index'])->name('artworks.index');
Route::get('/galeri-karya/{slug}', [ArtworkController::class, 'show'])->name('artworks.show');

Route::get('/pameran', [ExhibitionController::class, 'index'])->name('exhibitions.index');
Route::get('/pameran/{slug}', [ExhibitionController::class, 'show'])->name('exhibitions.show');
