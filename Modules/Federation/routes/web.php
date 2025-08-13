<?php

use Illuminate\Support\Facades\Route;
use Modules\Federation\Http\Controllers\FederationController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('federations', FederationController::class)->names('federation');
});
