<?php

use App\Http\Controllers\Api\V1\Dashboard\GetDashboardStatsController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/', GetDashboardStatsController::class);
});
