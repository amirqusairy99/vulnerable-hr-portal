<?php

use App\Http\Controllers\Api\ApiController;
use App\Http\Controllers\Api\TokenController;
use Illuminate\Support\Facades\Route;

Route::post('/tokens', [TokenController::class, 'issue']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/leave', [ApiController::class, 'leave']);
    Route::get('/claims', [ApiController::class, 'claims']);
    Route::get('/profile', [ApiController::class, 'profile']);
    Route::get('/payroll/summary', [ApiController::class, 'payrollSummary']);
});
