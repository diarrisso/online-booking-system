<?php

use App\Http\Controllers\Api\Auth\Appointment\AppointmentController;
use App\Http\Controllers\Api\Auth\Appointment\InsuranceController;
use App\Models\TimeSlot;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', static function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('dashboard', static function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::controller(AppointmentController::class)->group(function () {
    Route::get('/appointments/booking', 'index')->name('appointments.index')->middleware('auth');
    Route::get('/appointments/confirmation/{reference}', 'confirmation')->name('appointment.confirmation');
    Route::post('/appointments/create', 'store')->name('appointment.store');
    Route::post('/appointments/appointment', 'store')->name('appointments.store');
    Route::put('/appointment-requests/{appointmentRequest}/status', 'updateStatus')->name('appointment.status-update');
    Route::get('/appointments', 'create')->name('appointments.create');
    Route::get('/doctor-date-slots', 'getDoctorDateSlots')->name('doctor-date-slots');
});

Route::controller(InsuranceController::class)->group(function () {
    Route::get('/insurances/{insurance}/appointment-types', [InsuranceController::class, 'getAppointmentTypesByInsurance']);
    Route::get('/insurances/{insurance}/covered-appointment-types', [InsuranceController::class, 'getCoveredAppointmentTypes']);
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
