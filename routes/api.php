<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WaterLevelController;

Route::post('/store-water-level', [WaterLevelController::class, 'store']);