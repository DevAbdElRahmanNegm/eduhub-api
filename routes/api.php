<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::controller(AuthController::class)->group(function () {
    Route::post('register', 'register');
    Route::post('login', 'login');
    Route::post('logout', 'logout')->middleware('auth:api');
    Route::post('refresh', 'refresh')->middleware('auth:api');
    Route::get('profile', 'profile')->middleware('auth:api');
});

Route::controller(CourseController::class)->prefix('courses')->middleware('auth:api')->group(function () {
    Route::get('/', 'index');
    Route::post('{id}/enroll', 'enroll');
    Route::get('{id}/progress', 'progress');
});

Route::controller(UserController::class)->prefix('users')->middleware('auth:api')->group(function () {
    Route::get('{id}/courses', 'getUserCourses');
});

Route::controller(LessonController::class)->prefix('lessons')->middleware('auth:api')->group(function () {
    Route::post('{id}/complete', 'complete');
});
