<?php

use App\Http\Controllers\Web\DashboardController;

Route::get('/', [DashboardController::class, 'index']);
