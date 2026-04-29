<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\HealthReportController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/profile', [AuthController::class, 'profile']);
    Route::put('/profile/fcm-token', [AuthController::class, 'updateFcmToken']);

    Route::get('/tasks', [TaskController::class, 'index']);
    Route::patch('/tasks/{task}/done', [TaskController::class, 'done']);

    Route::get('/health-reports', [HealthReportController::class, 'index']);
    Route::post('/health-reports', [HealthReportController::class, 'store']);

    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markRead']);
    Route::patch('/notifications/read-all', [NotificationController::class, 'markAllRead']);
});
