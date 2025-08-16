<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlayerController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth:sanctum', 'role:club_admin'])->group(function () {
    Route::post('/players', [PlayerController::class, 'store']);
});
