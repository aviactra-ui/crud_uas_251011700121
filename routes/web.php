<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DessertController;
use App\Http\Controllers\LaporanController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');
Route::get('/dessert/{dessert}', [HomeController::class, 'show'])
    ->name('dessert.show');
Route::get('/katalog', [HomeController::class, 'katalog'])
    ->name('katalog');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    Route::resource('desserts', DessertController::class);

    Route::get('/laporan/pdf', [LaporanController::class, 'export'])
        ->name('laporan.pdf');
});
