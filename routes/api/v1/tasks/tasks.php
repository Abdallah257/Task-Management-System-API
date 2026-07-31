<?php

use App\Http\Controllers\Api\V1\Tasks\DeleteTaskController;
use App\Http\Controllers\Api\V1\Tasks\ListTasksController;
use App\Http\Controllers\Api\V1\Tasks\ShowTaskController;
use App\Http\Controllers\Api\V1\Tasks\StoreTaskController;
use App\Http\Controllers\Api\V1\Tasks\UpdateTaskController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/', ListTasksController::class);
    Route::post('/', StoreTaskController::class);
    Route::get('/{task}', ShowTaskController::class);
    Route::put('/{task}', UpdateTaskController::class);
    Route::patch('/{task}', UpdateTaskController::class);
    Route::delete('/{task}', DeleteTaskController::class);
});
