<?php

use App\Http\Controllers\Staff\LeaveRequestController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Staff Routes
|--------------------------------------------------------------------------
|
| Routes for staff members (nurses, receptionists, technicians, etc.)
| These routes require authentication and staff role.
|
*/

Route::middleware(['auth', 'role:staff'])->prefix('staff')->name('staff.')->group(function () {
    // Leave Requests
    Route::prefix('leaves')->name('leaves.')->group(function () {
        Route::get('/', [LeaveRequestController::class, 'index'])->name('index');
        Route::post('/', [LeaveRequestController::class, 'store'])->name('store');
        Route::delete('/{leave}', [LeaveRequestController::class, 'destroy'])->name('destroy');
    });
});
