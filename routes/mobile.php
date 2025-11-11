<?php

use App\Http\Controllers\Api\Mobile\AppointmentController;
use App\Http\Controllers\Api\Mobile\AuthController;
use App\Http\Controllers\Api\Mobile\DocumentController;
use App\Http\Controllers\Api\Mobile\FamilyMemberController;
use App\Http\Controllers\Api\Mobile\MessageController;
use App\Http\Controllers\Api\Mobile\PrivacyController;
use App\Http\Controllers\Api\Mobile\ProfileController;
use App\Http\Controllers\Api\Mobile\VideoConferenceController;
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

    // Public appointment endpoints (no auth required to browse)
    Route::prefix('appointments')->name('appointments.')->group(function () {
        Route::get('/doctors', [AppointmentController::class, 'doctors'])->name('doctors');
        Route::get('/available-slots', [AppointmentController::class, 'availableSlots'])->name('available-slots');
    });
});

// Protected routes (require Sanctum authentication)
// In development: auto-login middleware logs you in as admin automatically
Route::prefix('v1')->name('mobile.v1.')->middleware(['dev.autologin', 'auth:sanctum', 'role:patient', 'throttle:api'])->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/me', [AuthController::class, 'me'])->name('me');
    Route::post('/refresh-token', [AuthController::class, 'refreshToken'])->name('refresh-token');

    // Appointments (authenticated actions only)
    Route::prefix('appointments')->name('appointments.')->group(function () {
        Route::get('/', [AppointmentController::class, 'index'])->name('index');
        Route::post('/', [AppointmentController::class, 'store'])->name('store');
        Route::get('/{id}', [AppointmentController::class, 'show'])->name('show');
        Route::post('/{id}/cancel', [AppointmentController::class, 'cancel'])->name('cancel');
    });

    // Documents
    Route::prefix('documents')->name('documents.')->group(function () {
        // Specific routes MUST come before wildcard routes
        Route::get('/statistics', [DocumentController::class, 'statistics'])->name('statistics');

        Route::get('/', [DocumentController::class, 'index'])->name('index');
        Route::get('/{id}', [DocumentController::class, 'show'])->name('show');
        Route::get('/{id}/download', [DocumentController::class, 'download'])->name('download');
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
        Route::post('/password', [ProfileController::class, 'updatePassword'])->name('update-password')->middleware('throttle:api-sensitive');
        Route::post('/photo', [ProfileController::class, 'uploadPhoto'])->name('upload-photo')->middleware('throttle:api-upload');
        Route::delete('/photo', [ProfileController::class, 'deletePhoto'])->name('delete-photo');
        Route::get('/medical-history', [ProfileController::class, 'medicalHistory'])->name('medical-history');
        Route::get('/notification-preferences', [ProfileController::class, 'notificationPreferences'])->name('notification-preferences');
        Route::put('/notification-preferences', [ProfileController::class, 'updateNotificationPreferences'])->name('update-notification-preferences');
        Route::delete('/delete-account', [ProfileController::class, 'deleteAccount'])->name('delete-account')->middleware('throttle:api-critical');
    });

    // Messages (Communication patient-doctor)
    Route::prefix('messages')->name('messages.')->group(function () {
        Route::get('/', [MessageController::class, 'index'])->name('index');
        Route::get('/conversation/{userId}', [MessageController::class, 'conversation'])->name('conversation');
        Route::post('/', [MessageController::class, 'store'])->name('store');
        Route::get('/doctors', [MessageController::class, 'getDoctors'])->name('doctors');
        Route::post('/{id}/read', [MessageController::class, 'markAsRead'])->name('read');
        Route::get('/unread-count', [MessageController::class, 'unreadCount'])->name('unread-count');
    });

    // Family Members
    Route::prefix('family-members')->name('family.')->group(function () {
        Route::get('/', [FamilyMemberController::class, 'index'])->name('index');
        Route::post('/', [FamilyMemberController::class, 'store'])->name('store');
        Route::get('/{id}', [FamilyMemberController::class, 'show'])->name('show');
        Route::put('/{id}', [FamilyMemberController::class, 'update'])->name('update');
        Route::delete('/{id}', [FamilyMemberController::class, 'destroy'])->name('destroy');
    });

    // Video Conferences
    Route::prefix('video-conferences')->name('video-conferences.')->group(function () {
        Route::get('/', [VideoConferenceController::class, 'index'])->name('index');
        Route::get('/upcoming', [VideoConferenceController::class, 'upcoming'])->name('upcoming');
        Route::get('/{id}', [VideoConferenceController::class, 'show'])->name('show');
        Route::post('/{id}/join', [VideoConferenceController::class, 'join'])->name('join');
    });

    // Privacy & GDPR
    Route::prefix('privacy')->name('privacy.')->group(function () {
        Route::get('/consents', [PrivacyController::class, 'getConsents'])->name('consents');
        Route::post('/consents/{id}', [PrivacyController::class, 'updateConsent'])->name('update-consent');
        Route::post('/export-data', [PrivacyController::class, 'exportData'])->name('export-data')->middleware('throttle:api-export');
        Route::post('/delete-account', [PrivacyController::class, 'deleteAccount'])->name('delete-account')->middleware('throttle:api-critical');
        Route::get('/policy', [PrivacyController::class, 'getPrivacyPolicy'])->name('policy');
        Route::get('/data-retention', [PrivacyController::class, 'getDataRetentionPolicy'])->name('data-retention');
    });
});

// Doctor routes (mobile app)
Route::prefix('v1/doctor')->name('mobile.v1.doctor.')->middleware(['auth:sanctum', 'role:doctor', 'throttle:api'])->group(function () {
    // Patient Search & Medical Records
    Route::prefix('patients')->name('patients.')->group(function () {
        Route::get('/search', [\App\Http\Controllers\Doctor\PatientSearchController::class, 'search'])->name('search');
        Route::get('/{patient}/medical-record', [\App\Http\Controllers\Doctor\PatientSearchController::class, 'getMedicalRecord'])->name('medical-record');
        Route::get('/{patient}/quick-preview', [\App\Http\Controllers\Doctor\PatientSearchController::class, 'getQuickPreview'])->name('quick-preview');
        Route::delete('/{patient}/cache', [\App\Http\Controllers\Doctor\PatientSearchController::class, 'clearCache'])->name('clear-cache');
    });

    // Agenda
    Route::get('/agenda', [\App\Http\Controllers\Api\Mobile\Doctor\AgendaController::class, 'index'])->name('agenda');

    // Waiting Room
    Route::get('/waiting-room', [\App\Http\Controllers\Api\Mobile\Doctor\WaitingRoomController::class, 'index'])->name('waiting-room.index');
    Route::post('/waiting-room/{appointment}/call', [\App\Http\Controllers\Api\Mobile\Doctor\WaitingRoomController::class, 'callPatient'])->name('waiting-room.call');

    // Appointments
    Route::post('/appointments/{appointment}/start-consultation', [\App\Http\Controllers\Api\Mobile\Doctor\AppointmentController::class, 'startConsultation'])->name('appointments.start-consultation');
});
