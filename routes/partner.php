<?php

use App\Http\Controllers\External\AuthController;
use App\Http\Controllers\External\DashboardController;
use App\Http\Controllers\External\LabResultController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Partner Routes (External Partners - Laboratories)
|--------------------------------------------------------------------------
|
| Routes pour les partenaires externes (laboratoires, centres d'imagerie)
| IMPORTANT: Données patients anonymisées (ID uniquement)
|
*/

// Routes publiques (non authentifiées)
Route::prefix('partner')->name('partner.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Routes protégées (authentification partenaire requise)
Route::prefix('partner')->name('partner.')->middleware(['partner.web'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Gestion des résultats de laboratoire
    Route::prefix('results')->name('results.')->group(function () {
        Route::get('/', [LabResultController::class, 'index'])->name('index');
        Route::get('/create', [LabResultController::class, 'create'])->name('create');
        Route::post('/', [LabResultController::class, 'store'])->name('store');
        Route::get('/{result}', [LabResultController::class, 'show'])->name('show');
        Route::get('/{result}/download', [LabResultController::class, 'download'])->name('download');
    });
});
