<?php

use App\Http\Controllers\Api\Settings\MessageController;
use App\Http\Controllers\Api\Settings\VideoConferenceController;
use App\Http\Controllers\Doctor\AppointmentController;
use App\Http\Controllers\Doctor\ConsultationController;
use App\Http\Controllers\Doctor\DashboardController;
use App\Http\Controllers\Doctor\PatientController;
use App\Http\Controllers\Doctor\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Doctor Routes
|--------------------------------------------------------------------------
|
| Routes accessible by users with the 'doctor' role.
| These routes are for doctors to manage their patients, appointments, etc.
|
*/

Route::middleware(['auth', 'role:doctor', 'log.access'])->prefix('doctor')->name('doctor.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Patients Management
    Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');
    Route::get('/patients/{patient}', [PatientController::class, 'show'])->name('patients.show');

    // Appointments
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/{appointment}', [AppointmentController::class, 'show'])->name('appointments.show');
    Route::patch('/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.update-status');

    // Agenda
    Route::get('/agenda', [AppointmentController::class, 'agenda'])->name('agenda');

    // Waiting Room
    Route::get('/waiting-room', [AppointmentController::class, 'waitingRoom'])->name('waiting-room');

    // Consultations
    Route::get('/consultations/{appointment}/start', [ConsultationController::class, 'start'])->name('consultations.start');
    Route::patch('/consultations/{consultation}', [ConsultationController::class, 'update'])->name('consultations.update');
    Route::post('/consultations/{consultation}/complete', [ConsultationController::class, 'complete'])->name('consultations.complete');
    Route::post('/consultations/{consultation}/message', [ConsultationController::class, 'sendMessage'])->name('consultations.send-message');
    Route::get('/patients/{patient}/consultations', [ConsultationController::class, 'history'])->name('patients.consultations');

    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/user', [ProfileController::class, 'updateUser'])->name('profile.update-user');
    Route::post('/profile/photo', [ProfileController::class, 'uploadPhoto'])->name('profile.photo');
    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto'])->name('profile.photo.delete');

    // Messages (moved from settings)
    Route::prefix('messages')->name('messages.')->group(function () {
        Route::get('/', [MessageController::class, 'index'])->name('index');
        Route::get('/conversation/{userId}', [MessageController::class, 'conversation'])->name('conversation');
        Route::post('/', [MessageController::class, 'store'])->name('store');
        Route::get('/doctors', [MessageController::class, 'getDoctors'])->name('doctors');
        Route::post('/{id}/read', [MessageController::class, 'markAsRead'])->name('read');
        Route::get('/unread-count', [MessageController::class, 'unreadCount'])->name('unread-count');
    });

    // Video Conferences (moved from settings, fixed route parameters)
    Route::prefix('video-conferences')->name('video-conferences.')->group(function () {
        Route::get('/', [VideoConferenceController::class, 'index'])->name('index');
        Route::post('/', [VideoConferenceController::class, 'store'])->name('store');
        Route::get('/upcoming', [VideoConferenceController::class, 'upcoming'])->name('upcoming');
        Route::get('/{videoConference}', [VideoConferenceController::class, 'show'])->name('show');
        Route::get('/{videoConference}/join', [VideoConferenceController::class, 'join'])->name('join');
        Route::post('/{videoConference}/start', [VideoConferenceController::class, 'start'])->name('start');
        Route::post('/{videoConference}/end', [VideoConferenceController::class, 'end'])->name('end');
        Route::post('/{videoConference}/cancel', [VideoConferenceController::class, 'cancel'])->name('cancel');
    });
});
