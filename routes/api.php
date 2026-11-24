<?php

use App\Http\Controllers\Api\V1\AdminController;
use App\Http\Controllers\Api\V1\ArticleController;
use App\Http\Controllers\Api\V1\AssessmentController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ContactController;
use App\Http\Controllers\Api\V1\HealthController;
use App\Http\Controllers\Api\V1\PuskesmasDirectoryController;
use App\Http\Controllers\Api\V1\TestimonialController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('health', HealthController::class);

    Route::post('auth/login', [AuthController::class, 'login'])->middleware('throttle:login');
    Route::post('auth/register', [AuthController::class, 'register'])->middleware('throttle:register');
    Route::post('contact', [ContactController::class, 'store'])->middleware('throttle:contact');

    Route::get('articles', [ArticleController::class, 'index']);
    Route::get('articles/{slug}', [ArticleController::class, 'show']);
    Route::get('testimonials', [TestimonialController::class, 'index']);

    Route::get('puskesmas', [PuskesmasDirectoryController::class, 'index']);
    Route::get('puskesmas/{slug}', [PuskesmasDirectoryController::class, 'show']);
    Route::get('recommendation-rules', [PuskesmasDirectoryController::class, 'rules']);

    Route::get('assessments', [AssessmentController::class, 'index']);
    Route::get('assessments/{slug}', [AssessmentController::class, 'show']);
    Route::post('assessments', [AssessmentController::class, 'store'])->middleware('throttle:assessments');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::get('auth/me', [AuthController::class, 'me']);
        Route::get('admin/submissions', [AdminController::class, 'submissions']);
        Route::get('admin/puskesmas', [AdminController::class, 'puskesmas']);
    });
});
