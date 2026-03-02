<?php

use App\Http\Controllers\AccidentController;
use Illuminate\Support\Facades\Route;

Route::post('/accidents', [AccidentController::class, 'store']);
