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
use App\Http\Controllers\Api\AdminController;

// ----------------------
// Routes publiques
// ----------------------
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// ----------------------
// Routes protégées (auth:sanctum)
// ----------------------
Route::middleware('auth:sanctum')->group(function() {

    // Auth
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);

    // Profils Clients
    Route::apiResource('clients', ClientProfileController::class);

    // Profils Prestataires
    Route::apiResource('prestataires', PrestataireProfileController::class);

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

    // Badges
    Route::apiResource('badges', BadgeController::class);

    // Historique emplois (lecture seule)
    Route::apiResource('jobs', JobHistoryController::class)->only(['index', 'show']);

    // Disponibilités
    Route::apiResource('availabilities', AvailabilityController::class);

    // Admin (gestion globale)
    Route::apiResource('admin', AdminController::class);
});
