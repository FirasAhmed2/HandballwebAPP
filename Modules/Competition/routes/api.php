<?php

use Illuminate\Support\Facades\Route;
use Modules\Competition\Http\Controllers\CompetitionController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('competitions', CompetitionController::class)->names('competition');
});

Route::post('/competitions/{competition}/players', [CompetitionController::class, 'registerPlayer']);//->middleware('auth:sanctum');