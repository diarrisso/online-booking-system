<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PatientProfileController extends Controller
{
    public function index()
    {


        // resrource patient
        // resrource appointments
        return Inertia::render('auth/patients/Profile');

    }


    public function store(Request $request)
    {
        dd($request->all());
    }


}
