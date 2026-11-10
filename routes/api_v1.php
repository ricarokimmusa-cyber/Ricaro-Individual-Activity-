<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BoardingHouseController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Api\V1\UserBoardingHousesController;
use Illuminate\Support\Facades\Route;

// Public authentication routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes - JWT Authentication required
Route::middleware('auth:api')->group(function () {

    // Users
    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/{id}', [UserController::class, 'show']);

    // User Boarding Houses
    Route::get(
        '/users/{user}/boarding-houses',
        [UserBoardingHousesController::class, 'index']
    );

    Route::post(
        '/users/{user}/boarding-houses',
        [UserBoardingHousesController::class, 'store']
    );

    // Authentication
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Boarding House CRUD
    Route::get(
        '/boarding-houses',
        [BoardingHouseController::class, 'index']
    )->name('boarding-houses.index');

    Route::post(
        '/boarding-houses',
        [BoardingHouseController::class, 'store']
    )->name('boarding-houses.store');

    Route::get(
        '/boarding-houses/{boarding_house}',
        [BoardingHouseController::class, 'show']
    )->name('boarding-houses.show');

    // PUT - Full replacement
    Route::put(
        '/boarding-houses/{boarding_house}',
        [BoardingHouseController::class, 'replace']
    )->name('boarding-houses.replace');

    // PATCH - Partial update
    Route::patch(
        '/boarding-houses/{boarding_house}',
        [BoardingHouseController::class, 'update']
    )->name('boarding-houses.update');

    // DELETE
    Route::delete(
        '/boarding-houses/{boarding_house}',
        [BoardingHouseController::class, 'destroy']
    )->name('boarding-houses.destroy');
});
