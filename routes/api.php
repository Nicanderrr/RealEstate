<?php

use App\Http\Controllers\Api\AdminVisitController;
use App\Http\Controllers\Api\AdminUserController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ResidentVisitController;
use App\Http\Controllers\Api\SecurityGateController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

    Route::middleware('jwt.auth')->group(function () {
        Route::get('/auth/me', [AuthController::class, 'me']);

        Route::middleware('role:resident')->group(function () {
            Route::get('/resident/visits', [ResidentVisitController::class, 'index']);
            Route::post('/resident/visits', [ResidentVisitController::class, 'store']);
            Route::get('/resident/visits/{visit}', [ResidentVisitController::class, 'show']);
        });

        Route::middleware('role:security')->group(function () {
            Route::post('/security/visits/validate', [SecurityGateController::class, 'validateToken']);
            Route::post('/security/visits/approve', [SecurityGateController::class, 'approve']);
            Route::post('/security/visits/check-in', [SecurityGateController::class, 'checkIn']);
            Route::post('/security/visits/check-out', [SecurityGateController::class, 'checkOut']);
        });

        Route::middleware('role:admin')->group(function () {
            Route::get('/admin/visits', [AdminVisitController::class, 'index']);
            Route::get('/admin/visits/export', [AdminVisitController::class, 'export']);
            Route::get('/admin/visits/analytics', [AdminVisitController::class, 'analytics']);
            Route::post('/admin/visits/{visit}/approve', [AdminVisitController::class, 'approve']);
            Route::post('/admin/visits/{visit}/reject', [AdminVisitController::class, 'reject']);
            Route::post('/admin/users', [AdminUserController::class, 'store']);
        });
    });
});
