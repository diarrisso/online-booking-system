<?php

use App\Http\Controllers\Api\Mobile\AuthController;
use App\Http\Controllers\Api\Mobile\AppointmentController;
use App\Http\Controllers\Api\Mobile\DocumentController;
use App\Http\Controllers\Api\Mobile\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Mobile API Routes (v1)
|--------------------------------------------------------------------------
| API endpoints for mobile application (patients only)
*/

// Public routes (no authentication)
Route::prefix('v1')->name('mobile.v1.')->group(function () {
    // Authentication
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
});

// Protected routes (require Sanctum authentication)
Route::prefix('v1')->name('mobile.v1.')->middleware(['auth:sanctum', 'role:patient'])->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/me', [AuthController::class, 'me'])->name('me');
    Route::post('/refresh-token', [AuthController::class, 'refreshToken'])->name('refresh-token');

    // Appointments
    Route::prefix('appointments')->name('appointments.')->group(function () {
        Route::get('/', [AppointmentController::class, 'index'])->name('index');
        Route::post('/', [AppointmentController::class, 'store'])->name('store');
        Route::get('/{id}', [AppointmentController::class, 'show'])->name('show');
        Route::post('/{id}/cancel', [AppointmentController::class, 'cancel'])->name('cancel');
        Route::get('/available-slots', [AppointmentController::class, 'availableSlots'])->name('available-slots');
    });

    // Doctors
    Route::get('/doctors', [AppointmentController::class, 'doctors'])->name('doctors');

    // Documents
    Route::prefix('documents')->name('documents.')->group(function () {
        Route::get('/', [DocumentController::class, 'index'])->name('index');
        Route::get('/{id}', [DocumentController::class, 'show'])->name('show');
        Route::get('/{id}/download', [DocumentController::class, 'download'])->name('download');
        Route::get('/statistics', [DocumentController::class, 'statistics'])->name('statistics');
    });

    // Prescriptions
    Route::prefix('prescriptions')->name('prescriptions.')->group(function () {
        Route::get('/', [DocumentController::class, 'prescriptions'])->name('index');
        Route::get('/{id}/download', [DocumentController::class, 'prescriptionDownload'])->name('download');
    });

    // Medical Certificates
    Route::prefix('certificates')->name('certificates.')->group(function () {
        Route::get('/', [DocumentController::class, 'certificates'])->name('index');
        Route::get('/{id}/download', [DocumentController::class, 'certificateDownload'])->name('download');
    });

    // Invoices
    Route::prefix('invoices')->name('invoices.')->group(function () {
        Route::get('/', [DocumentController::class, 'invoices'])->name('index');
        Route::get('/{id}/download', [DocumentController::class, 'invoiceDownload'])->name('download');
    });

    // Profile
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'show'])->name('show');
        Route::put('/', [ProfileController::class, 'update'])->name('update');
        Route::post('/password', [ProfileController::class, 'updatePassword'])->name('update-password');
        Route::get('/medical-history', [ProfileController::class, 'medicalHistory'])->name('medical-history');
        Route::get('/notification-preferences', [ProfileController::class, 'notificationPreferences'])->name('notification-preferences');
        Route::put('/notification-preferences', [ProfileController::class, 'updateNotificationPreferences'])->name('update-notification-preferences');
        Route::delete('/delete-account', [ProfileController::class, 'deleteAccount'])->name('delete-account');
    });
});
