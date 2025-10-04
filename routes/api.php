<?php

use App\Http\Controllers\Api\PatientDocumentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Document routes (requires authentication)
Route::middleware(['auth'])->group(function () {

    // Patient Documents
    Route::prefix('documents')->name('api.documents.')->group(function () {
        Route::get('/', [PatientDocumentController::class, 'index'])->name('index');
        Route::post('/', [PatientDocumentController::class, 'store'])->name('store');
        Route::get('/statistics', [PatientDocumentController::class, 'statistics'])->name('statistics');
        Route::get('/{id}', [PatientDocumentController::class, 'show'])->name('show');
        Route::get('/{id}/download', [PatientDocumentController::class, 'download'])->name('download');
        Route::delete('/{id}', [PatientDocumentController::class, 'destroy'])->name('destroy');
    });
});
