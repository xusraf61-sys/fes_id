<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\GroupController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\FaceController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\ReportController;
use Illuminate\Support\Facades\Route;

// Public auth endpoint
Route::post('/auth/login', [AuthController::class, 'login']);

// Public Face Recognition Kiosk for scanning students
Route::post('/attendance/face-recognize', [FaceController::class, 'verifyAndCheckIn']);

// Authenticated Routes via JWT
Route::middleware(['jwt'])->group(function () {
    // Current User Profile
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Student specific routes
    Route::middleware(['role:student'])->group(function () {
        Route::get('/student/attendance', [AttendanceController::class, 'studentHistory']);
    });

    // Admin & Teacher routes
    Route::middleware(['role:admin,teacher'])->group(function () {
        Route::get('/dashboard/stats', [AttendanceController::class, 'dashboardStats']);
        Route::get('/users', [UserController::class, 'index']);
        Route::post('/face/register', [FaceController::class, 'register']);
        Route::get('/attendance', [AttendanceController::class, 'index']);
        Route::get('/reports', [ReportController::class, 'index']);
        Route::get('/reports/export', [ReportController::class, 'export']);
    });

    // Admin only routes
    Route::middleware(['role:admin'])->group(function () {
        Route::apiResource('/admin/users', UserController::class);
        Route::apiResource('/admin/groups', GroupController::class);
        Route::apiResource('/admin/students', StudentController::class);
    });
});
