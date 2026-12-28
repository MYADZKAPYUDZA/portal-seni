<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\ArtworkController as AdminArtworkController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExhibitionController as AdminExhibitionController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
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

Route::get('/login', [AuthController::class, 'create'])->middleware('guest')->name('login');
Route::post('/login', [AuthController::class, 'store'])->middleware(['guest', 'throttle:login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin,editor'])
    ->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('berita', [AdminPostController::class, 'index'])->name('posts.index');
        Route::get('berita/tambah', [AdminPostController::class, 'create'])->name('posts.create');
        Route::post('berita', [AdminPostController::class, 'store'])->name('posts.store');
        Route::get('berita/{post:id}/ubah', [AdminPostController::class, 'edit'])->name('posts.edit');
        Route::put('berita/{post:id}', [AdminPostController::class, 'update'])->name('posts.update');
        Route::delete('berita/{post:id}', [AdminPostController::class, 'destroy'])->name('posts.destroy');

        Route::get('pengumuman', [AdminAnnouncementController::class, 'index'])->name('announcements.index');
        Route::get('pengumuman/tambah', [AdminAnnouncementController::class, 'create'])->name('announcements.create');
        Route::post('pengumuman', [AdminAnnouncementController::class, 'store'])->name('announcements.store');
        Route::get('pengumuman/{announcement:id}/ubah', [AdminAnnouncementController::class, 'edit'])->name('announcements.edit');
        Route::put('pengumuman/{announcement:id}', [AdminAnnouncementController::class, 'update'])->name('announcements.update');
        Route::delete('pengumuman/{announcement:id}', [AdminAnnouncementController::class, 'destroy'])->name('announcements.destroy');

        Route::get('karya', [AdminArtworkController::class, 'index'])->name('artworks.index');
        Route::get('karya/tambah', [AdminArtworkController::class, 'create'])->name('artworks.create');
        Route::post('karya', [AdminArtworkController::class, 'store'])->name('artworks.store');
        Route::get('karya/{artwork:id}/ubah', [AdminArtworkController::class, 'edit'])->name('artworks.edit');
        Route::put('karya/{artwork:id}', [AdminArtworkController::class, 'update'])->name('artworks.update');
        Route::delete('karya/{artwork:id}', [AdminArtworkController::class, 'destroy'])->name('artworks.destroy');

        Route::get('pameran', [AdminExhibitionController::class, 'index'])->name('exhibitions.index');
        Route::get('pameran/tambah', [AdminExhibitionController::class, 'create'])->name('exhibitions.create');
        Route::post('pameran', [AdminExhibitionController::class, 'store'])->name('exhibitions.store');
        Route::get('pameran/{exhibition:id}/ubah', [AdminExhibitionController::class, 'edit'])->name('exhibitions.edit');
        Route::put('pameran/{exhibition:id}', [AdminExhibitionController::class, 'update'])->name('exhibitions.update');
        Route::delete('pameran/{exhibition:id}', [AdminExhibitionController::class, 'destroy'])->name('exhibitions.destroy');

        Route::middleware('role:admin')->group(function (): void {
            Route::get('program-studi', [AdminStudyProgramController::class, 'index'])->name('study-programs.index');
            Route::get('program-studi/tambah', [AdminStudyProgramController::class, 'create'])->name('study-programs.create');
            Route::post('program-studi', [AdminStudyProgramController::class, 'store'])->name('study-programs.store');
            Route::get('program-studi/{studyProgram:id}/ubah', [AdminStudyProgramController::class, 'edit'])->name('study-programs.edit');
            Route::put('program-studi/{studyProgram:id}', [AdminStudyProgramController::class, 'update'])->name('study-programs.update');
            Route::delete('program-studi/{studyProgram:id}', [AdminStudyProgramController::class, 'destroy'])->name('study-programs.destroy');

            Route::get('fasilitas', [AdminFacilityController::class, 'index'])->name('facilities.index');
            Route::get('fasilitas/tambah', [AdminFacilityController::class, 'create'])->name('facilities.create');
            Route::post('fasilitas', [AdminFacilityController::class, 'store'])->name('facilities.store');
            Route::get('fasilitas/{facility:id}/ubah', [AdminFacilityController::class, 'edit'])->name('facilities.edit');
            Route::put('fasilitas/{facility:id}', [AdminFacilityController::class, 'update'])->name('facilities.update');
            Route::delete('fasilitas/{facility:id}', [AdminFacilityController::class, 'destroy'])->name('facilities.destroy');

            Route::get('profil', [AdminProfileController::class, 'index'])->name('profile.index');
            Route::put('profil', [AdminProfileController::class, 'update'])->name('profile.update');

            Route::get('pengguna', [AdminUserController::class, 'index'])->name('users.index');
            Route::get('pengguna/tambah', [AdminUserController::class, 'create'])->name('users.create');
            Route::post('pengguna', [AdminUserController::class, 'store'])->name('users.store');
            Route::get('pengguna/{user:id}/ubah', [AdminUserController::class, 'edit'])->name('users.edit');
            Route::put('pengguna/{user:id}', [AdminUserController::class, 'update'])->name('users.update');
            Route::delete('pengguna/{user:id}', [AdminUserController::class, 'destroy'])->name('users.destroy');
        });
    });
