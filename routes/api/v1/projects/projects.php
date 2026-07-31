<?php

use App\Http\Controllers\Api\V1\Projects\DeleteProjectController;
use App\Http\Controllers\Api\V1\Projects\ListProjectsController;
use App\Http\Controllers\Api\V1\Projects\ShowProjectController;
use App\Http\Controllers\Api\V1\Projects\StoreProjectController;
use App\Http\Controllers\Api\V1\Projects\UpdateProjectController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/', ListProjectsController::class);
    Route::post('/', StoreProjectController::class);
    Route::get('/{project}', ShowProjectController::class);
    Route::put('/{project}', UpdateProjectController::class);
    Route::patch('/{project}', UpdateProjectController::class);
    Route::delete('/{project}', DeleteProjectController::class);
});
