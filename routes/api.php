<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StatisticsController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\TyreController;
use App\Http\Controllers\Api\VehicleController;
use App\Http\Controllers\Api\ContactMessageController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Routes publiques
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/register', [AuthController::class, 'register']);

// Routes protégées par authentification
Route::middleware('auth:sanctum')->group(function () {
    // Authentification
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    
    // Statistiques publiques (pour tous les utilisateurs connectés)
    Route::get('/statistics/dashboard', [StatisticsController::class, 'dashboard']);
    Route::get('/statistics/users', [StatisticsController::class, 'users']);
    Route::get('/statistics/tyres', [StatisticsController::class, 'tyres']);
    Route::get('/statistics/vehicles', [StatisticsController::class, 'vehicles']);
    
    // Gestion des utilisateurs (admin seulement)
    Route::middleware('role:direction')->group(function () {
        Route::get('/admin/users', [AuthController::class, 'listUsers']);
        Route::post('/admin/users', [AuthController::class, 'createUser']);
        Route::put('/admin/users/{user}', [UserController::class, 'update']);
        Route::delete('/admin/users/{user}', [UserController::class, 'destroy']);
        
        // Messages de contact
        Route::get('/admin/contact-messages', [ContactMessageController::class, 'index']);
        Route::get('/admin/contact-messages/{message}', [ContactMessageController::class, 'show']);
        Route::delete('/admin/contact-messages/{message}', [ContactMessageController::class, 'destroy']);
    });
    
    // Gestion des pneus (logistique + direction)
    Route::middleware('role:logistique,direction')->group(function () {
        Route::get('/tyres', [TyreController::class, 'index']);
        Route::post('/tyres', [TyreController::class, 'store']);
        Route::get('/tyres/{tyre}', [TyreController::class, 'show']);
        Route::put('/tyres/{tyre}', [TyreController::class, 'update']);
        Route::delete('/tyres/{tyre}', [TyreController::class, 'destroy']);
    });
    
    // Gestion des véhicules (bureau + direction)
    Route::middleware('role:bureau,direction')->group(function () {
        Route::get('/vehicles', [VehicleController::class, 'index']);
        Route::post('/vehicles', [VehicleController::class, 'store']);
        Route::get('/vehicles/{vehicle}', [VehicleController::class, 'show']);
        Route::put('/vehicles/{vehicle}', [VehicleController::class, 'update']);
        Route::delete('/vehicles/{vehicle}', [VehicleController::class, 'destroy']);
    });
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
