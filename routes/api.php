<?php

use App\Http\Controllers\AccidentController;
use App\Http\Controllers\FirstAidController;
use Illuminate\Support\Facades\Route;

Route::post('/accidents', [AccidentController::class, 'store']);

// Internal First Aid API (Prolog-based symptom checker)
Route::post('/internal-first-aid', [FirstAidController::class, 'getInternalAdvice']);
Route::get('/internal-first-aid/health', [FirstAidController::class, 'healthCheck']);
