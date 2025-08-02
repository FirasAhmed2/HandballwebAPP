<?php

use Illuminate\Support\Facades\Route;
use Modules\Federation\Http\Controllers\FederationController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('federations', FederationController::class)->names('federation');
});


Route::post('/competitions/{competition}/players/submit', [FederationController::class, 'submitPlayers']); // Submit players for a competition