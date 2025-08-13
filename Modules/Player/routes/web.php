<?php

use Illuminate\Support\Facades\Route;
use Modules\Player\Http\Controllers\PlayerController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('players', PlayerController::class)->names('player');
});
