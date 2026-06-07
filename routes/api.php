<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CompanyController;
use App\Http\Controllers\API\ProjectController;
use App\Http\Controllers\API\TaskController;
use App\Http\Controllers\API\DashboardController;
use App\Http\Controllers\API\WorkLogController;
use App\Http\Controllers\API\AuditLogController;

// Auth Routes
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);

    Route::apiResource('companies', CompanyController::class);
    Route::apiResource('projects', ProjectController::class);
    Route::apiResource('tasks', TaskController::class);

    Route::get('dashboard/stats', [DashboardController::class, 'stats']);

    // Work Log Routes
    Route::get('/work-logs', [WorkLogController::class, 'index']);
    Route::post('/work-logs', [WorkLogController::class, 'store']);
    Route::post('/work-logs/{workLog}/reply', [WorkLogController::class, 'reply']);

    // Audit Log Routes
    Route::get('/audit-logs', [AuditLogController::class, 'index']);
});