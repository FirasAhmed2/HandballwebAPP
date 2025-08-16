<?php

use Illuminate\Support\Facades\Route;
use Modules\Player\Http\Controllers\PlayerController;

Route::prefix('players')->group(function () {
    Route::post('/', [PlayerController::class, 'store']);
    Route::put('/{id}', [PlayerController::class, 'update']);
    Route::delete('/{id}', [PlayerController::class, 'destroy']);
    Route::get('/{player}/histories', [PlayerController::class, 'histories']);
});