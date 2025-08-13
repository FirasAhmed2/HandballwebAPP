<?php

use Illuminate\Support\Facades\Route;
use Modules\Competition\Http\Controllers\CompetitionController;

Route::apiResource('competitions', CompetitionController::class);

// Custom endpoints
Route::post('/competitions/{competition}/players/{player}', [CompetitionController::class, 'registerPlayer']);
Route::post('/competitions/{competition}/approve-players', [CompetitionController::class, 'bulkApprove']);
