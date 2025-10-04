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

    /**
     * Update patient profile
     *
     * @param PatientRequest $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function update(PatientRequest $request, $id)
    {
        $patient = Patient::findOrFail($id);

        // Verify user owns this patient profile
        if ($patient->user_id !== Auth::id() && !Auth::user()->is_admin) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to update this patient profile'
            ], 403);
        }

        $validated = $request->validated();

        try {
            $patient->update($validated);

            return redirect()->route('patient-profile.index')
                ->with('success', 'Profil mis à jour avec succès!');

        } catch(Exception $e) {
            return back()->withErrors([
                'error' => 'Erreur lors de la mise à jour: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get current user's patient profile with appointments
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function show()
    {
        $patient = Patient::with(['appointments.appointmentType', 'appointments.timeSlot', 'documents'])
            ->where('user_id', Auth::id())
            ->where('relation', 'self')
            ->first();

        if (!$patient) {
            return response()->json([
                'success' => false,
                'message' => 'Patient profile not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'patient' => $patient
        ]);
    }
}