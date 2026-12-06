<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FloorController;
use App\Http\Controllers\Admin\ProductCategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Customer\BookingController;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\MenuController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/{product:slug}', [MenuController::class, 'show'])->name('menu.show');

Route::get('/book', [BookingController::class, 'create'])->name('bookings.create');
Route::get('/book/slots', [BookingController::class, 'slots'])->name('bookings.slots');
Route::get('/book/tables', [BookingController::class, 'tables'])->name('bookings.tables');
Route::post('/book/review', [BookingController::class, 'review'])->name('bookings.review');
Route::get('/book/review', [BookingController::class, 'reviewShow'])->name('bookings.review.show');

Route::middleware('auth')->group(function () {
    Route::post('/book', [BookingController::class, 'store'])->name('bookings.store');

    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking:reference}', [BookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking:reference}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:6,1')->name('register.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::resource('categories', ProductCategoryController::class)->except(['create', 'show', 'edit']);
    Route::patch('categories/{category}/toggle', [ProductCategoryController::class, 'toggle'])->name('categories.toggle');

    Route::resource('products', ProductController::class)->except(['show']);
    Route::patch('products/{product}/availability', [ProductController::class, 'toggleAvailability'])->name('products.availability');

    Route::resource('floors', FloorController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::patch('floors/{floor}/toggle', [FloorController::class, 'toggle'])->name('floors.toggle');
    Route::get('floors/{floor}/edit', [FloorController::class, 'edit'])->name('floors.edit');
    Route::post('floors/{floor}/image', [FloorController::class, 'uploadImage'])->name('floors.image');
    Route::put('floors/{floor}/layout', [FloorController::class, 'saveLayout'])->name('floors.layout');

    Route::get('bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::patch('bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.status');
    Route::patch('bookings/{booking}/table', [AdminBookingController::class, 'assignTable'])->name('bookings.table');
});
