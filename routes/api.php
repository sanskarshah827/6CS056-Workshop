<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\CourseController;

// Students CRUD API
Route::apiResource('students', StudentController::class);

// Courses CRUD API
Route::apiResource('courses', CourseController::class);

