<?php

use App\Http\Controllers\Api\Admin\ActivityController;
use App\Http\Controllers\Api\Admin\AwardController;
use App\Http\Controllers\Api\Admin\BootstrapController;
use App\Http\Controllers\Api\Admin\EducationController;
use App\Http\Controllers\Api\Admin\MessageController;
use App\Http\Controllers\Api\Admin\ProfileController;
use App\Http\Controllers\Api\Admin\ProjectController;
use App\Http\Controllers\Api\Admin\SkillController;
use App\Http\Controllers\Api\Admin\UploadController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\PortfolioController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/health', function () {
    try {
        DB::connection()->getPdo();
        return response()->json(['status' => 'ok', 'service' => 'citu-portfolio-laravel', 'database' => 'connected']);
    } catch (\Throwable $e) {
        return response()->json(['status' => 'error', 'service' => 'citu-portfolio-laravel', 'database' => 'disconnected'], 503);
    }
});

Route::get('/portfolio', [PortfolioController::class, 'index']);
Route::get('/branding', [PortfolioController::class, 'branding']);
Route::get('/projects/{idOrSlug}', [PortfolioController::class, 'showProject']);
Route::post('/contact', [ContactController::class, 'store']);

// Admin authentication
Route::post('/admin/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

// Protected Admin CMS routes
Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/bootstrap', [BootstrapController::class, 'index']);

    Route::post('/upload', [UploadController::class, 'store']);

    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);

    Route::apiResource('/projects', ProjectController::class)->except(['show']);
    Route::apiResource('/activities', ActivityController::class)->except(['show']);
    Route::apiResource('/educations', EducationController::class)->except(['show']);
    Route::apiResource('/skills', SkillController::class)->except(['show']);
    Route::apiResource('/awards', AwardController::class)->except(['show']);

    Route::get('/messages', [MessageController::class, 'index']);
    Route::patch('/messages/{message}', [MessageController::class, 'markRead']);
    Route::delete('/messages/{message}', [MessageController::class, 'destroy']);
});
