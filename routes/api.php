
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StudentProfileController;
use App\Http\Controllers\Api\ScholarshipController;
use App\Http\Controllers\Api\ScholarshipMatchingController;
use App\Http\Controllers\Api\ScholarshipApplicationController;

// Authentication
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Public scholarship routes
Route::get('/scholarships', [ScholarshipController::class, 'index']);
Route::get('/scholarships/{id}', [ScholarshipController::class, 'show']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {

    // Authentication
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);

    // Student profile
    Route::get('/student-profile', [StudentProfileController::class, 'show']);
    Route::post('/student-profile', [StudentProfileController::class, 'store']);
    Route::put('/student-profile', [StudentProfileController::class, 'update']);
    Route::delete('/student-profile', [StudentProfileController::class, 'destroy']);

    // Scholarship management
    Route::post('/scholarships', [ScholarshipController::class, 'store']);
    Route::put('/scholarships/{id}', [ScholarshipController::class, 'update']);
    Route::delete('/scholarships/{id}', [ScholarshipController::class, 'destroy']);

    // Smart scholarship matching
    Route::get('/scholarship-recommendations', [ScholarshipMatchingController::class, 'recommendations']);

    // Scholarship applications
    Route::post('/scholarships/{scholarshipId}/apply', [ScholarshipApplicationController::class, 'store']);
    Route::get('/my-applications', [ScholarshipApplicationController::class, 'index']);
    Route::get('/my-applications/{id}', [ScholarshipApplicationController::class, 'show']);
    Route::delete('/my-applications/{id}', [ScholarshipApplicationController::class, 'destroy']);
});
