<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TourController;
use App\Http\Controllers\PaymentController;

Route::get('/', fn() => redirect('/tour'));

// Auth
Route::get('/login', fn() => view('login'))->name('login');
Route::post('/login/process', [AuthController::class, 'login'])->name('login.process');
Route::get('/register', fn() => view('register'))->name('register');
Route::post('/register/process', [AuthController::class, 'register'])->name('register.process');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout.process');

// Publik
Route::get('/home', [TourController::class, 'home'])->name('home');
Route::get('/tour', [TourController::class, 'index'])->name('tour');
Route::get('/detail', [TourController::class, 'detail'])->name('detail');
Route::get('/about', fn() => view('about'))->name('about');

// User login
Route::middleware('auth.user')->group(function () {
    Route::get('/book', [TourController::class, 'book'])->name('book');
    Route::post('/payment/order', [PaymentController::class, 'order'])->name('payment.order');
    Route::get('/payment', [PaymentController::class, 'index'])->name('payment');
});

// Admin only
Route::middleware('auth.admin')->group(function () {
    Route::get('/tour/add', [TourController::class, 'addForm'])->name('tour.add.form');
    Route::post('/tour/add', [TourController::class, 'add'])->name('tour.add');
    Route::get('/tour/edit', [TourController::class, 'editForm'])->name('tour.edit.form');
    Route::post('/tour/edit', [TourController::class, 'edit'])->name('tour.edit');
    Route::delete('/tour/delete', [TourController::class, 'delete'])->name('tour.delete');
    Route::get('/payment/admin', [PaymentController::class, 'adminIndex'])->name('payment.admin');
    Route::post('/payment/confirm', [PaymentController::class, 'confirm'])->name('payment.confirm');
});
