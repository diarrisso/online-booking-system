<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PatientController extends Controller
{
    /**
     * Display a listing of the doctor's patients.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Get the doctor record
        $doctor = Doctor::where('user_id', $user->id)->first();

        if (! $doctor) {
            abort(403, 'Doctor profile not found');
        }

        // Get patients who have had appointments with this doctor
        $query = Patient::whereHas('appointments', function ($q) use ($doctor) {
            $q->where('doctor_id', $doctor->id);
        })
            ->with(['user', 'primaryDoctor'])
            ->withCount([
                'appointments' => function ($q) use ($doctor) {
                    $q->where('doctor_id', $doctor->id);
                },
                'medicalRecords' => function ($q) use ($doctor) {
                    $q->where('doctor_id', $doctor->id);
                },
            ]);

        // Search filter
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // Gender filter
        if ($request->has('gender') && $request->gender) {
            $query->where('gender', $request->gender);
        }

        // Age range filter
        if ($request->has('age_min') && $request->age_min) {
            $query->whereRaw('TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) >= ?', [$request->age_min]);
        }
        if ($request->has('age_max') && $request->age_max) {
            $query->whereRaw('TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) <= ?', [$request->age_max]);
        }

        $patients = $query->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Doctor/Patients/Index', [
            'patients' => $patients,
            'filters' => $request->only(['search', 'gender', 'age_min', 'age_max']),
            'statistics' => [
                'total_patients' => Patient::whereHas('appointments', function ($q) use ($doctor) {
                    $q->where('doctor_id', $doctor->id);
                })->count(),
                'new_this_month' => Patient::whereHas('appointments', function ($q) use ($doctor) {
                    $q->where('doctor_id', $doctor->id)
                        ->whereMonth('created_at', now()->month);
                })->count(),
            ],
        ]);
    }

    /**
     * Display the specified patient.
     */
    public function show(Request $request, Patient $patient)
    {
        $user = $request->user();

        // Get the doctor record
        $doctor = Doctor::where('user_id', $user->id)->first();

        if (! $doctor) {
            abort(403, 'Doctor profile not found');
        }

        // Verify doctor has treated this patient
        $hasAppointments = $patient->appointments()
            ->where('doctor_id', $doctor->id)
            ->exists();

        if (! $hasAppointments) {
            abort(403, 'You do not have access to this patient');
        }

        // Load patient with relationships
        $patient->load([
            'user',
            'primaryDoctor',
            'insurances',
            'familyMembers',
            'appointments' => function ($q) use ($doctor) {
                $q->where('doctor_id', $doctor->id)
                    ->with(['timeSlot', 'appointmentType'])
                    ->orderBy('appointment_date', 'desc')
                    ->limit(20);
            },
            'medicalRecords' => function ($q) use ($doctor) {
                $q->where('doctor_id', $doctor->id)
                    ->orderBy('record_date', 'desc')
                    ->limit(10);
            },
            'prescriptions' => function ($q) use ($doctor) {
                $q->where('doctor_id', $doctor->id)
                    ->orderBy('prescription_date', 'desc')
                    ->limit(10);
            },
            'certificates' => function ($q) use ($doctor) {
                $q->where('doctor_id', $doctor->id)
                    ->orderBy('issue_date', 'desc')
                    ->limit(10);
            },
            'documents' => function ($q) {
                $q->orderBy('created_at', 'desc')
                    ->limit(10);
            },
        ]);

        // Calculate statistics
        $statistics = [
            'total_appointments' => $patient->appointments()->where('doctor_id', $doctor->id)->count(),
            'completed_appointments' => $patient->appointments()->where('doctor_id', $doctor->id)->where('status', 'completed')->count(),
            'cancelled_appointments' => $patient->appointments()->where('doctor_id', $doctor->id)->where('status', 'cancelled')->count(),
            'total_prescriptions' => $patient->prescriptions()->where('doctor_id', $doctor->id)->count(),
            'total_certificates' => $patient->certificates()->where('doctor_id', $doctor->id)->count(),
            'total_records' => $patient->medicalRecords()->where('doctor_id', $doctor->id)->count(),
        ];

        return Inertia::render('Doctor/Patients/Show', [
            'patient' => $patient,
            'statistics' => $statistics,
        ]);
    }
}
