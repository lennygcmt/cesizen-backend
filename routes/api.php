<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ExerciceController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\SessionRespirationController;
use Illuminate\Support\Facades\Route;

// ─── Routes publiques ────────────────────────────────────────────────────────
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/password/reset', [AuthController::class, 'resetPassword']);

// Front-office public
Route::get('/menus', [MenuController::class, 'index']);
Route::get('/pages', [PageController::class, 'index']);
Route::get('/pages/{slug}', [PageController::class, 'show']);
Route::get('/exercices', [ExerciceController::class, 'index']);

// ─── Routes authentifiées ────────────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'me']);
    Route::put('/user/profile', [AuthController::class, 'updateProfile']);
    Route::post('/sessions/respiration', [SessionRespirationController::class, 'store']);

    // ─── Routes admin ────────────────────────────────────────────────────────
    Route::middleware(\App\Http\Middleware\AdminMiddleware::class)->prefix('admin')->group(function () {
        // Utilisateurs
        Route::get('/users', [AdminUserController::class, 'index']);
        Route::post('/users', [AdminUserController::class, 'store']);
        Route::put('/users/{id}/toggle', [AdminUserController::class, 'toggle']);
        Route::delete('/users/{id}', [AdminUserController::class, 'destroy']);

        // Pages
        Route::get('/pages', [PageController::class, 'adminIndex']);
        Route::post('/pages', [PageController::class, 'store']);
        Route::put('/pages/{id}', [PageController::class, 'update']);

        // Exercices
        Route::get('/exercices', [ExerciceController::class, 'adminIndex']);
        Route::post('/exercices', [ExerciceController::class, 'store']);
        Route::put('/exercices/{id}/toggle', [ExerciceController::class, 'toggle']);
    });
});
