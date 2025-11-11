<?php

use App\Http\Controllers\Api\Auth\Appointment\AppointmentController;
use App\Http\Controllers\Api\Auth\Appointment\InsuranceController;
use App\Http\Controllers\Api\LanguageController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', static function () {
    return Inertia::render('Welcome');
})->name('home');

// Offline Page
Route::get('/offline', static function () {
    return Inertia::render('Offline');
})->name('offline');

// Marketing Pages
Route::get('/features', static function () {
    return Inertia::render('Features');
})->name('features');

Route::get('/about', static function () {
    return Inertia::render('About');
})->name('about');

Route::get('/pricing', static function () {
    return Inertia::render('Pricing');
})->name('pricing');

Route::get('/contact', static function () {
    return Inertia::render('Contact');
})->name('contact');

Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

Route::get('dashboard', static function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Language Switching (web route with CSRF protection and session)
Route::post('/language/switch', [LanguageController::class, 'switch'])->name('language.switch');

Route::get('/appointments/confirm/{token}', [AppointmentController::class, 'confirmAppointment'])->name('appointment-confirm');
Route::get('/insurances/{insurance}/appointment-types', [InsuranceController::class, 'getAppointmentTypesByInsurance']);
Route::get('/insurances/{insurance}/covered-appointment-types', [InsuranceController::class, 'getCoveredAppointmentTypes']);

Route::controller(AppointmentController::class)->group(function () {
    Route::get('/doctor-date-slots', 'getDoctorDateSlots')->name('doctor-date-slots');
    Route::get('/getCurrentUserAppointemnt', 'getCurrentUserAppointmentDetail')->name('detail-appointment-user-current');
});

// Medical Intake Form - Public Access (via QR code/token)
Route::prefix('intake-form')->name('intake-form.')->group(function () {
    Route::get('/{token}', [\App\Http\Controllers\IntakeFormController::class, 'show'])->name('show');
    Route::post('/{token}', [\App\Http\Controllers\IntakeFormController::class, 'store'])->name('store');
    Route::get('/{token}/completed', [\App\Http\Controllers\IntakeFormController::class, 'completed'])->name('completed');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
require __DIR__.'/patient.php';
require __DIR__.'/staff.php';
