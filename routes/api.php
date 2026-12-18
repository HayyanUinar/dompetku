<?php

use App\Http\Controllers\Api\DompiBotController;
use Illuminate\Support\Facades\Route;

Route::prefix('bot')->middleware('throttle:60,1')->group(function () {
    Route::post('/transactions', [DompiBotController::class, 'storeTransaction']);
    Route::get('/summary', [DompiBotController::class, 'summary']);
});
