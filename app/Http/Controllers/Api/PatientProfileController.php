<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class PatientProfileController extends Controller
{
    public function index()
    {


        // resrource patient
        // resrource appointments
        return Inertia::render('auth/users/patients/Profile');

    }


}
