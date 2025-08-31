<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;

// Routes untuk User
Route::get('/', [UserController::class, 'landing'])->name('user.landing');
Route::get('/login', [UserController::class, 'login'])->name('user.login');
Route::get('/register', [UserController::class, 'register'])->name('user.register');
Route::get('/user/artikel', [UserController::class, 'artikel'])->name('user.artikel');
Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
Route::get('/user/jurnal', [UserController::class, 'jurnal'])->name('user.jurnal');


// Routes untuk Admin
Route::get('/admin/home', [AdminController::class, 'home'])->name('admin.home');

Route::get('/admin/artikel', [AdminController::class, 'artikel'])->name('admin.artikel');
Route::post('/admin/artikel/create', [AdminController::class, 'createArtikel'])->name('admin.artikel.create');
Route::get('/admin/artikel/{id}/edit', [AdminController::class, 'editArtikel'])->name('admin.artikel.edit');
Route::put('/admin/artikel/{id}', [AdminController::class, 'updateArtikel'])->name('admin.artikel.update');
Route::delete('/admin/artikel/{id}', [AdminController::class, 'deleteArtikel'])->name('admin.artikel.delete');

Route::get('/admin/statistik', [AdminController::class, 'statistik'])->name('admin.statistik');

