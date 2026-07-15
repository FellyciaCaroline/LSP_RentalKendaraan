<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RenterController;
use Illuminate\Support\Facades\Route;

// Route::get('/',[AuthController::class,'login'])->name('login');
// Route::post('proses_login',[AuthController::class,'proses_login'])->name('proses_login');
// Route::get('logout',[AuthController::class,'logout'])->name('logout');
// Route::get('register',[AuthController::class,'register'])->name('register');
// Route::post('proses_register',[AuthController::class,'proses_register'])->name('proses_register');

Route::get('/login', [AuthController::class, 'login'])->name('login');

Route::post('/login', [AuthController::class, 'proses_login']);

Route::get('/register', [AuthController::class, 'register'])->name('register');

Route::post('/register', [AuthController::class, 'proses_register'])->name('register.store');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        Route::get('/home', [PageController::class, 'adminhome'])
            ->name('home');
        Route::resource('renters', RenterController::class);
        // Route::resource('vehicles', App\Http\Controllers\Admin\VehicleController::class);
        // Route::resource('cities', App\Http\Controllers\Admin\CityController::class);
        // Route::resource('rentals', App\Http\Controllers\Admin\RentalController::class);
        // Route::resource('payments', App\Http\Controllers\Admin\PaymentController::class);
        // Route::resource('announcements', App\Http\Controllers\Admin\AnnouncementController::class);
        // Route::resource('bank-accounts', App\Http\Controllers\Admin\BankAccountController::class);

    });

Route::prefix('renter')->name('renter.')->middleware(['auth', 'role:renter'])->group(function () {

    Route::get('/home', [PageController::class, 'renterhome'])
        ->name('home');
});

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');