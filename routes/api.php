<?php

use App\Http\Controllers\Api\RecordApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('throttle:120,1')->group(function () {
    Route::get('/meta', [RecordApiController::class, 'meta']);
    Route::get('/records', [RecordApiController::class, 'index']);
    Route::get('/records.csv', [RecordApiController::class, 'csv']);
    Route::get('/records/{uuid}', [RecordApiController::class, 'show']);
});
