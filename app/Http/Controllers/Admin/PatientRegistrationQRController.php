<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

class PatientRegistrationQRController extends Controller
{
    /**
     * Display QR code page for patient registration
     */
    public function show(): Response
    {
        $clinicName = config('app.name', 'Cabinet Médical');
        $registrationUrl = route('register');

        return Inertia::render('Admin/PatientRegistrationQR', [
            'clinicName' => $clinicName,
            'registrationUrl' => $registrationUrl,
        ]);
    }
}
