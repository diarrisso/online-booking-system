<?php

use App\Http\Controllers\Patient\PatientDashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Patient Routes
|--------------------------------------------------------------------------
|
| Routes for patient portal (authenticated patients only)
|
*/

Route::middleware(['auth', 'verified'])->prefix('patient')->name('patient.')->group(function () {

    // Patient Dashboard/Profile (main page with tabs)
    Route::get('/profile', [PatientDashboardController::class, 'index'])->name('profile');

    // Redirects to profile with specific tab (for navigation links)
    Route::get('/documents', function () {
        return redirect('/patient/profile#documents');
    })->name('documents');

    Route::get('/appointments', function () {
        return redirect('/patient/profile#appointments');
    })->name('appointments');

    Route::get('/messages', function () {
        return redirect('/patient/profile#messages');
    })->name('messages');

    Route::get('/family', function () {
        return redirect('/patient/profile#family');
    })->name('family');

    // Update Profile & Password
    Route::patch('/profile', [PatientDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::put('/password', [PatientDashboardController::class, 'updatePassword'])->name('password.update');

    // Documents Management
    Route::post('/documents', [PatientDashboardController::class, 'uploadDocument'])->name('documents.upload');
    Route::get('/documents/{id}/download', [PatientDashboardController::class, 'downloadDocument'])->name('documents.download');
    Route::delete('/documents/{id}', [PatientDashboardController::class, 'deleteDocument'])->name('documents.delete');

    // Appointments
    Route::post('/appointments/{id}/cancel', [PatientDashboardController::class, 'cancelAppointment'])->name('appointments.cancel');

    // Family Members
    Route::post('/family/add', [PatientDashboardController::class, 'addFamilyMember'])->name('family.add');
    Route::delete('/family/{id}', [PatientDashboardController::class, 'removeFamilyMember'])->name('family.remove');

    // Messages
    Route::post('/messages/send', [PatientDashboardController::class, 'sendMessage'])->name('messages.send');
});
