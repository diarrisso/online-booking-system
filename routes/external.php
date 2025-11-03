<?php

use App\Http\Controllers\Api\External\LaboratoryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| External Partner API Routes
|--------------------------------------------------------------------------
|
| Routes for external partners (laboratories, imaging centers, pharmacies)
| to submit results and interact with the system.
|
| Authentication: Bearer token via AuthenticateExternalPartner middleware
| Scopes: Define permissions for each endpoint
|
*/

// Laboratory endpoints
Route::prefix('laboratory')->middleware(['partner.auth:laboratory'])->group(function () {
    // Submit test results
    Route::post('/results', [LaboratoryController::class, 'submitResults'])
        ->name('external.laboratory.results.submit');

    // Get pending orders for this laboratory
    Route::get('/orders/pending', [LaboratoryController::class, 'getPendingOrders'])
        ->name('external.laboratory.orders.pending');

    // Update order status
    Route::patch('/orders/{orderId}/status', [LaboratoryController::class, 'updateOrderStatus'])
        ->name('external.laboratory.orders.update-status');

    // Get patient info by identifier (RGPD compliant - ID only)
    Route::get('/patients/{identifier}', [LaboratoryController::class, 'getPatientInfo'])
        ->name('external.laboratory.patients.show');
});

// Imaging Center endpoints (similar structure)
Route::prefix('imaging')->middleware(['partner.auth:imaging'])->group(function () {
    Route::post('/results', [LaboratoryController::class, 'submitResults'])
        ->name('external.imaging.results.submit');

    Route::get('/orders/pending', [LaboratoryController::class, 'getPendingOrders'])
        ->name('external.imaging.orders.pending');
});

// Pharmacy endpoints (for prescription fulfillment)
Route::prefix('pharmacy')->middleware(['partner.auth:pharmacy'])->group(function () {
    Route::post('/prescriptions/{prescriptionId}/dispense', [LaboratoryController::class, 'dispensePrescription'])
        ->name('external.pharmacy.prescriptions.dispense');

    Route::get('/prescriptions/pending', [LaboratoryController::class, 'getPendingPrescriptions'])
        ->name('external.pharmacy.prescriptions.pending');
});

// General partner endpoints (all types)
Route::middleware(['partner.auth'])->group(function () {
    // Health check
    Route::get('/health', function () {
        return response()->json([
            'status' => 'ok',
            'timestamp' => now()->toIso8601String(),
        ]);
    })->name('external.health');

    // Partner information
    Route::get('/partner/info', function () {
        $partner = request()->get('external_partner');

        return response()->json([
            'partner_id' => $partner->id,
            'name' => $partner->name,
            'type' => $partner->type,
            'status' => $partner->status,
        ]);
    })->name('external.partner.info');
});
