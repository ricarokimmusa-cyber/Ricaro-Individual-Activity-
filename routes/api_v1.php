<?php

use App\Http\Controllers\Api\V1\BoardingHouseController;
use Illuminate\Support\Facades\Route;

// Version 1 Boarding House API
Route::apiResource('boarding-houses', BoardingHouseController::class);
