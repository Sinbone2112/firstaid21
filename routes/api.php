<?php

use App\Http\Controllers\AccidentController;
use App\Http\Controllers\Auth\ApiAuthController;
use App\Http\Controllers\ClinicalReviewController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmergencyDispatchController;
use App\Http\Controllers\FirstAidController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportsController;
use Illuminate\Support\Facades\Route;

// Internal First Aid API (Prolog-based symptom checker)
Route::post('/internal-first-aid', [FirstAidController::class, 'getInternalAdvice']);
Route::get('/internal-first-aid/health', [FirstAidController::class, 'healthCheck']);

// Authentication routes (public)
Route::post('/register', [ApiAuthController::class, 'register']);
Route::post('/login', [ApiAuthController::class, 'login']);
Route::post('/auth/google', [ApiAuthController::class, 'googleAuth']);

// Protected routes (require authentication)
Route::middleware(['auth:sanctum'])->group(function () {
    // Authentication
    Route::post('/logout', [ApiAuthController::class, 'logout']);
    Route::get('/user', [ApiAuthController::class, 'user']);

    // Dashboard
    Route::get('/dashboard/statistics', [DashboardController::class, 'statistics']);

    // First Aid Guidance (separate from accident reporting)
    Route::post('/first-aid/guidance', [AccidentController::class, 'getFirstAidGuidance']);

    // Accident Reports
    Route::post('/accidents', [AccidentController::class, 'store']);
    Route::get('/accidents', [AccidentController::class, 'index']);
    Route::get('/accidents/{id}', [AccidentController::class, 'show']);

    // Clinical Reviews (Healthcare Professionals)
    Route::prefix('clinical-reviews')->group(function () {
        Route::get('/', [ClinicalReviewController::class, 'index']);
        Route::post('/accident-reports/{accidentReportId}', [ClinicalReviewController::class, 'store']);
        Route::put('/{id}', [ClinicalReviewController::class, 'update']);
        Route::get('/{id}', [ClinicalReviewController::class, 'show']);
    });

    // Emergency Dispatches (Emergency Teams)
    Route::prefix('emergency-dispatches')->group(function () {
        Route::get('/', [EmergencyDispatchController::class, 'index']);
        Route::post('/accident-reports/{accidentReportId}', [EmergencyDispatchController::class, 'store']);
        Route::put('/{id}/status', [EmergencyDispatchController::class, 'updateStatus']);
        Route::get('/{id}', [EmergencyDispatchController::class, 'show']);
    });

    // Notifications
    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationController::class, 'index']);
        Route::get('/unread-count', [NotificationController::class, 'unreadCount']);
        Route::put('/{id}/read', [NotificationController::class, 'markAsRead']);
        Route::put('/mark-all-read', [NotificationController::class, 'markAllAsRead']);
        Route::delete('/{id}', [NotificationController::class, 'destroy']);
    });

    // Reports and Analytics (Admin only)
    Route::prefix('reports')->middleware('role:admin')->group(function () {
        Route::get('/accident-statistics', [ReportsController::class, 'accidentStatistics']);
        Route::get('/response-performance', [ReportsController::class, 'responsePerformance']);
        Route::get('/incident-heatmap', [ReportsController::class, 'incidentHeatmap']);
    });
});
