<?php

use App\Http\Controllers\External\PartnerPortalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| External Partner Web Routes
|--------------------------------------------------------------------------
|
| Web interface routes for external partners (laboratories, imaging centers)
| to upload patient results via browser interface.
|
*/

Route::prefix('partners')->name('external.')->group(function () {
    // Public routes (no authentication)
    Route::middleware('guest')->group(function () {
        Route::get('/login', [PartnerPortalController::class, 'login'])->name('login');
        Route::post('/login', [PartnerPortalController::class, 'authenticate'])->name('authenticate');
    });

    // Protected routes (require session authentication)
    Route::middleware(['web'])->group(function () {
        Route::get('/dashboard', [PartnerPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/upload', [PartnerPortalController::class, 'uploadForm'])->name('upload.form');
        Route::post('/upload', [PartnerPortalController::class, 'uploadResults'])->name('upload.submit');
        Route::post('/logout', [PartnerPortalController::class, 'logout'])->name('logout');
    });
});
