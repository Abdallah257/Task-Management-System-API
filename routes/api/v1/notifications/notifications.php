<?php

use App\Http\Controllers\Api\V1\Notifications\ListNotificationsController;
use App\Http\Controllers\Api\V1\Notifications\MarkNotificationReadController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/', ListNotificationsController::class);
    Route::patch('/{id?}/read', MarkNotificationReadController::class);
});
