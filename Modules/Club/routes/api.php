<?php

use Illuminate\Support\Facades\Route;
use Modules\Club\Http\Controllers\ClubController;

Route::apiResource('clubs', ClubController::class);
