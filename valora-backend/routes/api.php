<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClientProfileController;
use App\Http\Controllers\Api\PrestataireProfileController;
use App\Http\Controllers\Api\OfferController;
use App\Http\Controllers\Api\ServiceRequestController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\EvaluationController;
use App\Http\Controllers\Api\BadgeController;
use App\Http\Controllers\Api\JobHistoryController;
use App\Http\Controllers\Api\AvailabilityController;
use App\Http\Controllers\Api\AdminUserController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\AdminController;

// ... (Imports)
// Auth publiques
// ----------------------
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// ----------------------
// Routes protégées (auth:sanctum)
// ----------------------
Route::middleware('auth:sanctum')->group(function() {

    // Auth
    Route::get('me', [AuthController::class, 'me']);
    Route::put('me', [AuthController::class, 'updateProfile']);
    Route::delete('me', [AuthController::class, 'destroyAccount']);
    Route::post('logout', [AuthController::class, 'logout']);

    // Profils Clients
    Route::apiResource('clients', ClientProfileController::class);

    // Profils Prestataires
    Route::apiResource('prestataires', PrestataireProfileController::class);
    Route::get('prestataires/{id}/categories', [PrestataireProfileController::class, 'getCategories']);
    Route::post('prestataires/{id}/categories', [PrestataireProfileController::class, 'updateCategories']);

    // Offres
    Route::apiResource('offers', OfferController::class);

    // Demandes de service
    Route::apiResource('service-requests', ServiceRequestController::class);
    Route::post('service-requests/{id}/accept', [ServiceRequestController::class, 'accept']);
    Route::post('service-requests/{id}/refuse', [ServiceRequestController::class, 'refuse']);

    // Messagerie
    Route::apiResource('messages', MessageController::class);

    // Évaluations
    Route::apiResource('evaluations', EvaluationController::class);

    // Historique emplois (lecture seule)
    Route::apiResource('jobs', JobHistoryController::class)->only(['index', 'show']);

    // Disponibilités
    Route::apiResource('availabilities', AvailabilityController::class);

// Public Read / Admin Write Resources
    // (Inside Auth group, we need to remove public read if we want them truly public)
    // But wait, the test tries to access /api/categories without token. So it MUST be outside.
    
    // Admin (gestion globale sécurisée)
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('dashboard', [AdminController::class, 'index']);
        Route::apiResource('users', AdminUserController::class);
        
        // Admin Write Access
        Route::apiResource('categories', CategoryController::class)->except(['index', 'show']);
        Route::apiResource('badges', BadgeController::class)->except(['index', 'show']);
    });
});

// ----------------------
// Routes publiques (Moved outside auth)
// ----------------------
// Search Routes
Route::get('search/prestataires', [\App\Http\Controllers\Api\SearchController::class, 'prestataires']);
Route::get('search/offers', [\App\Http\Controllers\Api\SearchController::class, 'offers']);

// Categories: Public List/Show
Route::get('categories', [CategoryController::class, 'index']);
Route::get('categories/{id}', [CategoryController::class, 'show']);

// Badges: Public List/Show
Route::get('badges', [BadgeController::class, 'index']);
Route::get('badges/{id}', [BadgeController::class, 'show']);
