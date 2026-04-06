<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StudentController;

// Satu baris ini menggantikan semua Route GET/POST/PUT/DELETE
Route::apiResource('student', StudentController::class);
Route::get('student', [StudentController::class, 'index']); 
Route::put('student/{id}', [StudentController::class, 'update']); 
Route::post('student', [StudentController::class, 'store']); 
Route::get('student/{id}', [StudentController::class, 'show']);