<?php

use Illuminate\Support\Facades\Route;
use Modules\Federation\Http\Controllers\FederationController;

Route::apiResource('federations', FederationController::class);
