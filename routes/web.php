<?php

use App\Http\Controllers\AccidentController;
use App\Http\Controllers\ClinicalReviewController;
use App\Http\Controllers\EmergencyDispatchController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

Route::get('/', function () {
  return  redirect()->route('dashboard');
});


Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::put('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::put('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

    // Roles (permission-based authorization)
    Route::middleware('permission:list roles')->group(function () {
        Route::get('/roles', function () {
            $roles = Role::with(['permissions', 'users'])->orderBy('name')->get();
            return view('roles.index', compact('roles'));
        })->name('roles.index');

        Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
        Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
    });

    // Permissions (permission-based authorization)
    Route::get('/permissions', function () {
        $permissions = Permission::with('roles')->orderBy('name')->get();
        return view('permissions.index', compact('permissions'));
    })->middleware('permission:list permissions')->name('permissions.index');

    // Accident Reports
    Route::middleware('permission:view_accident_reports|view_own_accident_reports')->group(function () {
        Route::get('/accidents', [AccidentController::class, 'index'])->name('accidents.index');
        Route::get('/accidents/{id}', [AccidentController::class, 'show'])->name('accidents.show');
    });

    Route::middleware('permission:create_accident_reports')->group(function () {
        Route::get('/accidents/create', [AccidentController::class, 'create'])->name('accidents.create');
        Route::post('/accidents', [AccidentController::class, 'store'])->name('accidents.store');
    });

    // First Aid Guide
    Route::get('/first-aid/guide', function () {
        return view('first-aid.guide');
    })->name('first-aid.guide');

    // Clinical Reviews (Healthcare Professionals)
    Route::middleware('role:admin|healthcare_professional')->group(function () {
        Route::get('/clinical-reviews', [ClinicalReviewController::class, 'index'])->name('clinical-reviews.index');
        Route::get('/clinical-reviews/{id}', [ClinicalReviewController::class, 'show'])->name('clinical-reviews.show');
        Route::get('/clinical-reviews/accident-reports/{accidentReportId}/create', [ClinicalReviewController::class, 'create'])->name('clinical-reviews.create');
        Route::post('/clinical-reviews/accident-reports/{accidentReportId}', [ClinicalReviewController::class, 'store'])->name('clinical-reviews.store');
    });

    // Emergency Dispatches (Emergency Teams)
    Route::middleware('role:admin|emergency_team')->group(function () {
        Route::get('/emergency-dispatches', [EmergencyDispatchController::class, 'index'])->name('emergency-dispatches.index');
        Route::get('/emergency-dispatches/{id}', [EmergencyDispatchController::class, 'show'])->name('emergency-dispatches.show');
        Route::get('/emergency-dispatches/accident-reports/{accidentReportId}/create', [EmergencyDispatchController::class, 'create'])->name('emergency-dispatches.create');
        Route::post('/emergency-dispatches/accident-reports/{accidentReportId}', [EmergencyDispatchController::class, 'store'])->name('emergency-dispatches.store');
        Route::put('/emergency-dispatches/{id}/status', [EmergencyDispatchController::class, 'updateStatus'])->name('emergency-dispatches.update-status');
    });

    // Incident Map (Admin only)
    Route::middleware('role:admin')->get('/incident-map', function () {
        return view('reports.incident-map');
    })->name('incident-map.index');

    // Reports & Analytics (Admin only)
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        // Admin create accident report (uses existing AccidentController)
        Route::get('/accidents/create', [AccidentController::class, 'create'])->name('accidents.create');
        Route::post('/accidents', [AccidentController::class, 'store'])->name('accidents.store');
    });

    Route::middleware('role:admin')->prefix('reports')->name('reports.')->group(function () {
        Route::get('/accident-statistics', [ReportsController::class, 'accidentStatistics'])->name('accident-statistics');
        Route::get('/response-performance', [ReportsController::class, 'responsePerformance'])->name('response-performance');
        Route::get('/incident-heatmap', [ReportsController::class, 'incidentHeatmap'])->name('incident-heatmap');
        Route::get('/incident-latest', [ReportsController::class, 'incidentLatest'])->name('incident-latest');
    });
    Route::resource('users', UserController::class)->middleware('permission:list users');
});

require __DIR__ . '/auth.php';
