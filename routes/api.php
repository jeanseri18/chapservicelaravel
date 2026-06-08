<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TypeMagasinController;
use App\Http\Controllers\Api\TypeServiceController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\MagasinController;
use App\Http\Controllers\Api\MagasinProduitController;
use App\Http\Controllers\Api\CommandesMagasinController;
use App\Http\Controllers\Api\PrestationController;
use App\Http\Controllers\Api\NotificationController;

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/types-magasin', [TypeMagasinController::class, 'index']);
Route::get('/magasins', [MagasinController::class, 'index']);
Route::get('/types-services', [TypeServiceController::class, 'index']);

Route::get('/services', [ServiceController::class, 'index']);
Route::get('/services/{service}', [ServiceController::class, 'show']);
Route::get('/services/{service}/offres', [ServiceController::class, 'offres']);

Route::get('/magasin-produits', [MagasinProduitController::class, 'index']);
Route::get('/types-magasin/{typeMagasin}/produits', [MagasinProduitController::class, 'byType']);

// Protected routes (Bearer Sanctum obligatoire pour résoudre l’utilisateur)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    Route::apiResource('commandes', CommandesMagasinController::class);

    // Prestations : CRUD authentifié (sinon $request->user() est null et la création échoue)
    Route::apiResource('prestations', PrestationController::class);

    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])
        ->whereNumber('id');
});
