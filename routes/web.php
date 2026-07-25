<?php

use App\Http\Controllers\AdminMenuContoller;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

// Home page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Menu
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/{id}', [MenuController::class, 'show'])->name('menu.show');

// Reservation
Route::get('/reservation', [ReservationController::class, 'index'])->name('reservation.index');
Route::post('/reservation', [ReservationController::class, 'store'])->name('reservation.store');
Route::delete('/reservation/{id}', [ReservationController::class, 'destroy'])->name('reservation.destroy');


Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/', fn() => view('admin.home'))->name('home');

    Route::get('/menu', [AdminMenuContoller::class, 'index'])->name('menu.index');
    Route::get('/menu/create', fn() => view('admin.menu.create'))->name('menu.create');
    Route::post('/menu', [AdminMenuContoller::class, 'store'])->name('menu.store');

    Route::get('/menu/{id}/edit', [AdminMenuContoller::class, 'edit'])->name('menu.edit');
    Route::put('/menu/{id}', [AdminMenuContoller::class, 'update'])->name('menu.update');
    Route::delete('/menu/{id}', [AdminMenuContoller::class, 'destroy'])->name('menu.destroy');
});
