<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CourseController;

Route::apiResource('categories', CategoryController::class);

Route::apiResource('courses', CourseController::class);
