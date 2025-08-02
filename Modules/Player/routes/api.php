<?php

use Illuminate\Support\Facades\Route;
use Modules\Player\Http\Controllers\PlayerController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('players', PlayerController::class)->names('player');
});


//players api route
Route::post('/players', [PlayerController::class, 'store']);