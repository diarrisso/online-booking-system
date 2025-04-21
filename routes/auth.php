<?php

use App\Http\Controllers\Api\Auth\Appointment\AppointmentController;
use App\Http\Controllers\Api\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Api\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Api\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Api\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Api\Auth\NewPasswordController;
use App\Http\Controllers\Api\Auth\RegisteredUserController;
use App\Http\Controllers\Api\Auth\VerifyEmailController;
use App\Http\Controllers\Api\PatientProfileController;
use App\Http\Resources\PasswordResetLinkController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');


    Route::controller(AppointmentController::class)->group(function () {
        Route::get('/appointments/booking', 'index')->name('appointments.index')->middleware('auth');
        Route::get('/appointments/confirmation/{reference}', 'confirmation')->name('appointment.confirmation');
        Route::post('/appointments/appointment', 'store')->name('appointments.store');
        Route::put('/appointment-requests/{appointmentRequest}/status', 'updateStatus')->name('appointment.status-update');
        Route::get('/appointments', 'create')->name('appointments.create')->middleware('auth');
        Route::get('/doctor-date-slots', 'getDoctorDateSlots')->name('doctor-date-slots');
        Route::get('/appointments/cancel/{appointment}', 'appointmentCancel')->name('appointment-cancel')->middleware('auth');
        Route::post('/appointments/{reference}/resend-confirmation', [AppointmentController::class, 'resendConfirmation'])->name('appointment.resend-confirmation');
    });

    Route::controller(PatientProfileController::class)->group(function () {
        Route::get('/patient-profile', 'index')->name('patient-profile.index')->middleware('appointment.confirmed');

    });


});
