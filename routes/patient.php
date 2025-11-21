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

Route::middleware(['auth', 'verified', 'role:patient'])->prefix('patient')->name('patient.')->group(function () {

    // Patient Health Dashboard (main page with charts and health tracking)
    Route::get('/dashboard', [PatientDashboardController::class, 'dashboard'])->name('dashboard');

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

    // Video Conferences - Patient can view and join conferences scheduled by their doctor
    Route::prefix('video-conferences')->name('video-conferences.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\Settings\VideoConferenceController::class, 'index'])->name('index');
        Route::get('/upcoming', [\App\Http\Controllers\Api\Settings\VideoConferenceController::class, 'upcoming'])->name('upcoming');
        Route::get('/{videoConference}', [\App\Http\Controllers\Api\Settings\VideoConferenceController::class, 'show'])->name('show');
        Route::get('/{videoConference}/join', [\App\Http\Controllers\Api\Settings\VideoConferenceController::class, 'join'])->name('join');
    });

    // Invoices - Patient can view their invoices
    Route::get('/invoices', function () {
        $user = Auth::user();
        $patient = \App\Models\Patient::where('user_id', $user->id)->first();

        if (! $patient) {
            return redirect()->route('patient.profile')->with('error', 'Profil patient non trouvé');
        }

        $invoices = \App\Models\Invoice::with(['patient', 'payments'])
            ->where('patient_id', $patient->id)
            ->orderBy('invoice_date', 'desc')
            ->get();

        return Inertia::render('patient/Invoices', [
            'invoices' => $invoices,
        ]);
    })->name('invoices');

    // Medical Intake Form - Patient Portal
    Route::prefix('intake-form')->name('intake-form.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Patient\PatientIntakeFormController::class, 'index'])->name('index');
        Route::post('/', [\App\Http\Controllers\Patient\PatientIntakeFormController::class, 'store'])->name('store');
        Route::get('/status', [\App\Http\Controllers\Patient\PatientIntakeFormController::class, 'checkStatus'])->name('status');
    });

    // Patient Consents - GDPR compliance
    Route::prefix('consents')->name('consents.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Patient\PatientConsentController::class, 'index'])->name('index');
        Route::get('/{consent}', [\App\Http\Controllers\Patient\PatientConsentController::class, 'show'])->name('show');
        Route::post('/{consent}/sign', [\App\Http\Controllers\Patient\PatientConsentController::class, 'sign'])->name('sign');
        Route::post('/{consent}/revoke', [\App\Http\Controllers\Patient\PatientConsentController::class, 'revoke'])->name('revoke');
    });
});
