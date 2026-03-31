<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\JobEventController;


Route::post('/v1/jobs/events', [JobEventController::class, 'store']);

Route::middleware('auth:sanctum')->get(
    '/v1/jobs',
    [JobEventController::class, 'index']
);