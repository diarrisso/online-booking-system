<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\MedicalCertificate;
use App\Models\Patient;
use App\Models\Prescription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PatientSearchController extends Controller
{
    /**
     * Search patients by name (for doctor)
     * Returns patients with statistics and next appointment
     */
    public function search(Request $request): JsonResponse
    {
        $query = trim($request->input('query', ''));

        if (strlen($query) < 2) {
            return response()->json([
                'success' => true,
                'data' => [
                    'patients' => [],
                ],
            ]);
        }

        // Limit query length for security (prevent DoS)
        if (strlen($query) > 100) {
            $query = substr($query, 0, 100);
        }

        $doctorId = auth()->user()->doctor->id;

        // Search patients that have had appointments with this doctor - OPTIMIZED
        $patients = Patient::query()
            ->whereHas('appointments', function ($q) use ($doctorId) {
                $q->where('doctor_id', $doctorId);
            })
            ->where(function ($q) use ($query) {
                $q->where('first_name', 'like', "%{$query}%")
                    ->orWhere('last_name', 'like', "%{$query}%")
                    ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$query}%"]);
            })
            ->with([
                'user' => fn ($q) => $q->select(['id', 'name', 'email']),
                // Eager load next appointment to avoid N+1
                'appointments' => fn ($q) => $q
                    ->select(['id', 'patient_id', 'doctor_id', 'appointment_date', 'appointment_time', 'status'])
                    ->where('doctor_id', $doctorId)
                    ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                    ->whereDate('appointment_date', '>=', today())
                    ->orderBy('appointment_date')
                    ->orderBy('appointment_time')
                    ->limit(1),
            ])
            ->withCount([
                'consultations as total_consultations' => function ($q) use ($doctorId) {
                    $q->whereHas('appointment', function ($q2) use ($doctorId) {
                        $q2->where('doctor_id', $doctorId);
                    });
                },
            ])
            ->select('patients.*')
            ->selectRaw('
                (SELECT COUNT(*) FROM prescriptions
                 WHERE prescriptions.patient_id = patients.id
                 AND prescriptions.doctor_id = ?) as total_prescriptions
            ', [$doctorId])
            ->selectRaw('
                (SELECT COUNT(*) FROM medical_certificates
                 WHERE medical_certificates.patient_id = patients.id
                 AND medical_certificates.doctor_id = ?) as total_certificates
            ', [$doctorId])
            ->selectRaw('
                (SELECT MAX(appointment_date) FROM appointments
                 WHERE appointments.patient_id = patients.id
                 AND appointments.doctor_id = ?
                 AND appointments.status = "completed") as last_visit
            ', [$doctorId])
            ->limit(20)
            ->get();

        // Map next appointment from eager loaded relationship (no additional queries!)
        $patients->each(function ($patient) {
            $patient->next_appointment = $patient->appointments->first();
            unset($patient->appointments); // Remove collection, keep only first
        });

        return response()->json([
            'success' => true,
            'data' => [
                'patients' => $patients,
            ],
        ]);
    }

    /**
     * Get complete patient medical record with all acts
     * Pre-loaded and cached for performance
     */
    public function getMedicalRecord(Patient $patient): JsonResponse
    {
        $doctorId = auth()->user()->doctor->id;

        // Verify doctor has access to this patient
        $hasAccess = Appointment::where('patient_id', $patient->id)
            ->where('doctor_id', $doctorId)
            ->exists();

        if (! $hasAccess) {
            return response()->json([
                'success' => false,
                'message' => 'Vous n\'avez pas accès à ce dossier patient',
            ], 403);
        }

        // Cache key for this patient's medical record
        $cacheKey = "patient_medical_record_{$patient->id}_doctor_{$doctorId}";

        // Try to get from cache (5 minutes TTL)
        $medicalRecord = Cache::remember($cacheKey, 300, function () use ($patient, $doctorId) {
            return $this->loadMedicalRecord($patient, $doctorId);
        });

        return response()->json([
            'success' => true,
            'data' => $medicalRecord,
        ]);
    }

    /**
     * Pre-load patient medical records for today's appointments
     * Called by cron job every hour
     */
    public function preloadTodayAppointments(): JsonResponse
    {
        $doctors = \App\Models\Doctor::all();
        $preloadedCount = 0;

        foreach ($doctors as $doctor) {
            // Get today's appointments for this doctor
            $appointments = Appointment::where('doctor_id', $doctor->id)
                ->whereDate('appointment_date', today())
                ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                ->with('patient')
                ->get();

            foreach ($appointments as $appointment) {
                $cacheKey = "patient_medical_record_{$appointment->patient_id}_doctor_{$doctor->id}";

                // Pre-load and cache the medical record
                Cache::put($cacheKey, $this->loadMedicalRecord($appointment->patient, $doctor->id), 3600);
                $preloadedCount++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Pre-loaded {$preloadedCount} patient records",
        ]);
    }

    /**
     * Load complete medical record for a patient
     */
    private function loadMedicalRecord(Patient $patient, int $doctorId): array
    {
        return [
            'patient' => $patient->load('user'),

            // All appointments with this doctor
            'appointments' => Appointment::where('patient_id', $patient->id)
                ->where('doctor_id', $doctorId)
                ->with(['appointmentType', 'timeSlot'])
                ->orderBy('appointment_date', 'desc')
                ->orderBy('appointment_time', 'desc')
                ->get(),

            // All consultations
            'consultations' => Consultation::whereHas('appointment', function ($q) use ($patient, $doctorId) {
                $q->where('patient_id', $patient->id)
                    ->where('doctor_id', $doctorId);
            })
                ->with(['appointment', 'internalMessages'])
                ->orderBy('created_at', 'desc')
                ->get(),

            // All prescriptions
            'prescriptions' => Prescription::where('patient_id', $patient->id)
                ->where('doctor_id', $doctorId)
                ->with(['medications'])
                ->orderBy('created_at', 'desc')
                ->get(),

            // All medical certificates
            'certificates' => MedicalCertificate::where('patient_id', $patient->id)
                ->where('doctor_id', $doctorId)
                ->orderBy('created_at', 'desc')
                ->get(),

            // All invoices
            'invoices' => \App\Models\Invoice::where('patient_id', $patient->id)
                ->whereHas('appointments', function ($q) use ($doctorId) {
                    $q->where('doctor_id', $doctorId);
                })
                ->with(['payments'])
                ->orderBy('created_at', 'desc')
                ->get(),

            // Medical history summary
            'summary' => [
                'total_visits' => Appointment::where('patient_id', $patient->id)
                    ->where('doctor_id', $doctorId)
                    ->where('status', 'completed')
                    ->count(),
                'total_consultations' => Consultation::whereHas('appointment', function ($q) use ($patient, $doctorId) {
                    $q->where('patient_id', $patient->id)
                        ->where('doctor_id', $doctorId);
                })->count(),
                'total_prescriptions' => Prescription::where('patient_id', $patient->id)
                    ->where('doctor_id', $doctorId)
                    ->count(),
                'total_certificates' => MedicalCertificate::where('patient_id', $patient->id)
                    ->where('doctor_id', $doctorId)
                    ->count(),
                'first_visit' => Appointment::where('patient_id', $patient->id)
                    ->where('doctor_id', $doctorId)
                    ->where('status', 'completed')
                    ->orderBy('appointment_date')
                    ->value('appointment_date'),
                'last_visit' => Appointment::where('patient_id', $patient->id)
                    ->where('doctor_id', $doctorId)
                    ->where('status', 'completed')
                    ->orderBy('appointment_date', 'desc')
                    ->value('appointment_date'),
            ],
        ];
    }

    /**
     * Get quick patient preview (lighter version for agenda)
     */
    public function getQuickPreview(Patient $patient): JsonResponse
    {
        $doctorId = auth()->user()->doctor->id;

        // Verify access
        $hasAccess = Appointment::where('patient_id', $patient->id)
            ->where('doctor_id', $doctorId)
            ->exists();

        if (! $hasAccess) {
            return response()->json([
                'success' => false,
                'message' => 'Accès refusé',
            ], 403);
        }

        $preview = [
            'patient' => $patient->only(['id', 'first_name', 'last_name', 'phone', 'date_of_birth', 'gender', 'allergies']),

            'stats' => [
                'total_visits' => Appointment::where('patient_id', $patient->id)
                    ->where('doctor_id', $doctorId)
                    ->where('status', 'completed')
                    ->count(),
                'last_visit' => Appointment::where('patient_id', $patient->id)
                    ->where('doctor_id', $doctorId)
                    ->where('status', 'completed')
                    ->orderBy('appointment_date', 'desc')
                    ->value('appointment_date'),
            ],

            // Last 3 consultations
            'recent_consultations' => Consultation::whereHas('appointment', function ($q) use ($patient, $doctorId) {
                $q->where('patient_id', $patient->id)
                    ->where('doctor_id', $doctorId);
            })
                ->orderBy('created_at', 'desc')
                ->limit(3)
                ->get(),

            // Active prescriptions
            'active_prescriptions' => Prescription::where('patient_id', $patient->id)
                ->where('doctor_id', $doctorId)
                ->where('valid_until', '>=', now())
                ->orderBy('created_at', 'desc')
                ->limit(3)
                ->get(),
        ];

        return response()->json([
            'success' => true,
            'data' => $preview,
        ]);
    }

    /**
     * Clear patient medical record cache
     */
    public function clearCache(Patient $patient): JsonResponse
    {
        $doctorId = auth()->user()->doctor->id;
        $cacheKey = "patient_medical_record_{$patient->id}_doctor_{$doctorId}";

        Cache::forget($cacheKey);

        return response()->json([
            'success' => true,
            'message' => 'Cache supprimé',
        ]);
    }
}
