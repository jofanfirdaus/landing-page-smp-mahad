<?php

use App\Http\Controllers\AlbumController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PpdbController;
use App\Http\Controllers\SchoolPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/berita', [PostController::class, 'index'])->name('posts.index');
Route::get('/berita/{post}', [PostController::class, 'show'])->name('posts.show');

Route::get('/galeri', [AlbumController::class, 'index'])->name('albums.index');
Route::get('/galeri/{album:slug}', [AlbumController::class, 'show'])->name('albums.show');

Route::get('/ppdb', [PpdbController::class, 'index'])->name('ppdb.index');

Route::get('/pengaduan', [ComplaintController::class, 'create'])->name('complaints.create');
Route::post('/pengaduan', [ComplaintController::class, 'store'])->middleware('throttle:5,1')->name('complaints.store');
Route::get('/pengaduan/berhasil', [ComplaintController::class, 'success'])->name('complaints.success');
Route::get('/pengaduan/cek', [ComplaintController::class, 'track'])->name('complaints.track');
Route::post('/pengaduan/cek', [ComplaintController::class, 'lookup'])->middleware('throttle:10,1')->name('complaints.lookup');

Route::get('/profil/guru-dan-karyawan', [EmployeeController::class, 'index'])->name('employees.index');
Route::get('/profil/{schoolPage:slug}', [SchoolPageController::class, 'show'])->name('profil.show');