<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\BankAccountController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\RenterController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\PageController;
use App\Http\Controllers\Renter\VehicleController as RenterVehicleController;
use App\Http\Controllers\Renter\RentalController as RenterRentalController;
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

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/home', [PageController::class, 'adminhome'])
        ->name('home');

    Route::get('/renters', [RenterController::class, 'index'])->name('renter.index');
    Route::put('/renters/{id}/approve', [RenterController::class, 'approve'])->name('renter.approve');
    Route::put('/renters/{id}/reject', [RenterController::class, 'reject'])->name('renter.reject');
    Route::get('/renters/{id}', [RenterController::class, 'show'])->name('renter.show');

    Route::get('/cities', [CityController::class, 'index'])->name('city.index');
    Route::get('/cities/create', [CityController::class, 'create'])->name('city.create');
    Route::post('/cities/store', [CityController::class, 'store'])->name('city.store');
    Route::get('/cities/{id}/edit', [CityController::class, 'edit'])->name('city.edit');
    Route::put('/cities/{id}/update', [CityController::class, 'update'])->name('city.update');
    Route::delete('/cities/{id}/destroy', [CityController::class, 'destroy'])->name('city.destroy');

    Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicle.index');
    Route::get('/vehicles/create', [VehicleController::class, 'create'])->name('vehicle.create');
    Route::post('/vehicles/store', [VehicleController::class, 'store'])->name('vehicle.store');
    Route::get('/vehicles/{id}/edit', [VehicleController::class, 'edit'])->name('vehicle.edit');
    Route::put('/vehicles/{id}/update', [VehicleController::class, 'update'])->name('vehicle.update');
    Route::delete('/vehicles/{id}/destroy', [VehicleController::class, 'destroy'])->name('vehicle.destroy');

    Route::get('/bank_accounts', [BankAccountController::class, 'index'])->name('bankaccount.index');
    Route::get('/bank_accounts/create', [BankAccountController::class, 'create'])->name('bankaccount.create');
    Route::post('/bank_accounts/store', [BankAccountController::class, 'store'])->name('bankaccount.store');
    Route::get('/bank_accounts/{id}/edit', [BankAccountController::class, 'edit'])->name('bankaccount.edit');
    Route::put('/bank_accounts/{id}/update', [BankAccountController::class, 'update'])->name('bankaccount.update');
    Route::delete('/bank_accounts/{id}/destroy', [BankAccountController::class, 'destroy'])->name('bankaccount.destroy');

    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcement.index');
    Route::get('/announcements/create', [AnnouncementController::class, 'create'])->name('announcement.create');
    Route::post('/announcements/store', [AnnouncementController::class, 'store'])->name('announcement.store');
    Route::get('/announcements/{id}/edit', [AnnouncementController::class, 'edit'])->name('announcement.edit');
    Route::put('/announcements/{id}/update', [AnnouncementController::class, 'update'])->name('announcement.update');
    Route::delete('/announcements/{id}/destroy', [AnnouncementController::class, 'destroy'])->name('announcement.destroy');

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

    Route::get('/vehicles', [RenterVehicleController::class, 'index'])->name('vehicle.index');
    Route::get('/vehicles/{id}', [RenterVehicleController::class, 'show'])->name('vehicle.show');

    Route::get('/rentals', [RenterRentalController::class, 'index'])->name('rental.index');
    Route::get('/rentals/create/{vehicle}', [RenterRentalController::class, 'create'])->name('rental.create');
    Route::post('/rentals/store', [RenterRentalController::class, 'store'])->name('rental.store');
    Route::get('/rentals/{id}', [RenterRentalController::class, 'show'])->name('rental.show');
});

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
