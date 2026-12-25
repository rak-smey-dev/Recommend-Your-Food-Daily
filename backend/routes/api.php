
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\FoodCategoryController;
use App\Http\Controllers\Api\PreferencesController;
use App\Http\Controllers\Api\ProfileController;

// Public authentication routes
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/user', [AuthController::class, 'user']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Profile API
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);

    // User Preferences API
    Route::get('/preferences', [PreferencesController::class, 'show']);
    Route::put('/preferences', [PreferencesController::class, 'update']);

    // Food Categories
Route::get('/food-categories', [FoodCategoryController::class, 'index']);
Route::get('/food-categories/{id}', [FoodCategoryController::class, 'show']);

// Admin-only routes (authorization will be added next)
Route::post('/food-categories', [FoodCategoryController::class, 'store']);
Route::put('/food-categories/{id}', [FoodCategoryController::class, 'update']);
Route::delete('/food-categories/{id}', [FoodCategoryController::class, 'destroy']);
});
