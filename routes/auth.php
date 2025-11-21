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
use App\Http\Controllers\Auth\PhoneAuthController;
use App\Http\Resources\PasswordResetLinkController;
use Illuminate\Support\Facades\Route;

// Registration POST route outside guest middleware to allow auto-login
Route::post('register', [RegisteredUserController::class, 'store']);

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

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

    // Phone Authentication Routes
    Route::prefix('phone')->name('phone.')->group(function () {
        // API Endpoints
        Route::post('send-code', [PhoneAuthController::class, 'sendCode'])->name('send-code');
        Route::post('verify-code', [PhoneAuthController::class, 'verifyCode'])->name('verify-code');
        Route::post('complete-registration', [PhoneAuthController::class, 'completeRegistration'])->name('complete-registration');
        Route::post('check', [PhoneAuthController::class, 'checkPhone'])->name('check');
        Route::get('countries', [PhoneAuthController::class, 'getCountries'])->name('countries');

        // Pages (Inertia)
        Route::get('verify', static function () {
            $phoneNumber = request()->query('phone', '');
            $purpose = request()->query('purpose', 'login');

            return \Inertia\Inertia::render('auth/OtpVerification', [
                'phoneNumber' => $phoneNumber,
                'purpose' => $purpose,
                'expiresAt' => now()->addMinutes(5)->toISOString(),
            ]);
        })->name('verify');

        Route::get('complete', static function () {
            $phoneNumber = request()->query('phone', '');

            // Get password rules from config
            $passwordRules = [
                'min' => config('fortify.password_rules.min', 8),
                'mixedCase' => config('fortify.password_rules.mixed_case', false),
                'numbers' => config('fortify.password_rules.numbers', false),
                'symbols' => config('fortify.password_rules.symbols', false),
                'uncompromised' => config('fortify.password_rules.uncompromised', false),
            ];

            return \Inertia\Inertia::render('auth/CompleteRegistration', [
                'phoneNumber' => $phoneNumber,
                'appliedRules' => $passwordRules,
            ]);
        })->name('complete');
    });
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

    Route::controller(AppointmentController::class)->middleware('verified')->group(function () {
        // Routes requiring consent check before booking
        Route::middleware('consent.check')->group(function () {
            Route::get('/appointments/booking', 'index')->name('appointments.index');
            Route::get('/appointments', 'create')->name('appointments.create');
            Route::post('/appointments/appointment', 'store')->name('appointments.store');
        });

        // Routes that don't require consent check
        Route::post('/appointments/{reference}/resend-confirmation', 'resendConfirmation')->name('appointment.resend-confirmation');
        Route::get('/appointments/confirm/{token}', 'confirmAppointment')->name('appointments.confirm');
        Route::get('/appointments/cancel/{appointment}', 'appointmentCancel')->name('appointment-cancel');
    });

    Route::controller(PatientProfileController::class)->group(function () {
        // Route::get('/patient-profile', 'index')->name('patient-profile.index')->middleware('appointment.confirmed');
        Route::get('/patient-profile', 'index')->name('patient-profile.index');
        Route::post('/patient-profile/create', 'store')->name('patient-profile.store');
        Route::put('/patients/{id}', 'update')->name('patient-profile.update');
        Route::get('/patients/patient/{id}', 'edit')->name('patient-profile.edit');
    });

});
