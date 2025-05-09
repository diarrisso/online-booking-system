<?php

namespace App\Http\Controllers\Api;

use Exception;
use Inertia\Inertia;
use App\Models\Patient;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\PatientRequest;

class PatientProfileController extends Controller
{
    public function index()
    {


        $currentPatientProfile = Patient::where('user_id', Auth::user()->id)->get();

        return Inertia::render('auth/patients/Index', [
            'currentPatientProfile' => $currentPatientProfile
        
        ]);

    }


    public function create()
    {
        return Inertia::render('Patient/Create');
    }

    
    public function edit($id)
    {
        $patient = Patient::findOrFail($id);
        
        return Inertia::render('Patient/Edit', [
            'patient' => $patient
        ]);
    }


    public function store(PatientRequest $request){
        
        $validated = $request->validated();
        
        try{
            
            $patient = Patient::create($validated);
            
        } catch(Exception $e) {

            return back()->withErrors([
                'error' => 'An unexpected error occurred: ' . $e->getMessage()
            ]);
        }


        return redirect()->route('patient-profile.index', $patient->id)
            ->with('success', 'Patient profile created successfully!')
            ->with('patient', $patient);
    }
}