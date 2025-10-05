<?php

use App\Http\Controllers\Admin\MedicalCertificateController;
use App\Http\Controllers\Api\Auth\VerifyEmailController;
use App\Http\Controllers\Api\PatientDocumentController;
use App\Http\Controllers\Api\PatientProfileController;
use App\Http\Controllers\Api\UserAppointmentController;
use App\Http\Controllers\Api\SearchController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Email Verification Route (public with signed URL)
Route::get('/verify-email/{id}/{hash}', VerifyEmailController::class)
    ->middleware(['auth', 'signed', 'throttle:6,1'])
    ->name('verification.verify');

// Public Certificate Verification (no auth required)
Route::match(['GET', 'POST'], '/certificates/verify', [MedicalCertificateController::class, 'verify'])
    ->middleware(['throttle:20,1'])
    ->name('certificates.verify');

// Routes requiring authentication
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

    // User Appointments Management
    Route::prefix('my-appointments')->name('api.my-appointments.')->group(function () {
        Route::get('/', [UserAppointmentController::class, 'index'])->name('index');
        Route::get('/statistics', [UserAppointmentController::class, 'statistics'])->name('statistics');
        Route::get('/available-slots', [UserAppointmentController::class, 'availableSlots'])->name('available-slots');
        Route::get('/{id}', [UserAppointmentController::class, 'show'])->name('show');
        Route::put('/{id}', [UserAppointmentController::class, 'update'])->name('update');
        Route::post('/{id}/cancel', [UserAppointmentController::class, 'cancel'])->name('cancel');
    });

    // Patient Profile
    Route::prefix('profile')->name('api.profile.')->group(function () {
        Route::get('/', [PatientProfileController::class, 'show'])->name('show');
        Route::put('/{id}', [PatientProfileController::class, 'update'])->name('update');
    });

    // Quick Search
    Route::get('/patients/search', [SearchController::class, 'searchPatients'])->name('api.patients.search');
});
