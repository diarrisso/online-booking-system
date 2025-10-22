<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Consultation;
use App\Models\Doctor;
use App\Models\InternalMessage;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ConsultationController extends Controller
{
    /**
     * Start or continue a consultation
     */
    public function start(Request $request, Appointment $appointment)
    {
        $user = $request->user();
        $doctor = Doctor::where('user_id', $user->id)->first();

        if (! $doctor) {
            abort(403, 'Doctor profile not found');
        }

        // Verify appointment belongs to this doctor
        if ($appointment->doctor_id !== $doctor->id) {
            abort(403, 'You do not have access to this appointment');
        }

        // Find or create consultation
        $consultation = Consultation::firstOrCreate(
            [
                'appointment_id' => $appointment->id,
            ],
            [
                'doctor_id' => $doctor->id,
                'patient_id' => $appointment->patient_id,
                'started_at' => now(),
                'status' => 'in_progress',
            ]
        );

        // Load patient with full history
        $patient = Patient::with([
            'user',
            'insurances',
            'medicalRecords' => function ($q) use ($doctor) {
                $q->where('doctor_id', $doctor->id)
                    ->orderBy('record_date', 'desc')
                    ->limit(5);
            },
            'prescriptions' => function ($q) use ($doctor) {
                $q->where('doctor_id', $doctor->id)
                    ->orderBy('prescription_date', 'desc')
                    ->limit(5);
            },
            'appointments' => function ($q) use ($doctor) {
                $q->where('doctor_id', $doctor->id)
                    ->orderBy('appointment_date', 'desc')
                    ->limit(10);
            },
        ])->find($appointment->patient_id);

        // Get secretaries for messaging
        $secretaries = User::whereHas('roles', function ($q) {
            $q->where('name', 'secretary');
        })->get();

        // Get recent internal messages for this patient
        $recentMessages = InternalMessage::where('from_user_id', $user->id)
            ->where('patient_id', $patient->id)
            ->with(['toUser', 'processedBy'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return Inertia::render('Doctor/Consultation/InProgress', [
            'consultation' => $consultation,
            'appointment' => $appointment->load(['appointmentType', 'timeSlot']),
            'patient' => $patient,
            'secretaries' => $secretaries,
            'recentMessages' => $recentMessages,
        ]);
    }

    /**
     * Update consultation notes in real-time
     */
    public function update(Request $request, Consultation $consultation)
    {
        $user = $request->user();
        $doctor = Doctor::where('user_id', $user->id)->first();

        if (! $doctor || $consultation->doctor_id !== $doctor->id) {
            abort(403);
        }

        $validated = $request->validate([
            'chief_complaint' => 'nullable|string',
            'symptoms' => 'nullable|string',
            'diagnosis' => 'nullable|string',
            'treatment_plan' => 'nullable|string',
            'notes' => 'nullable|string',
            'prescriptions_notes' => 'nullable|string',
            'follow_up_notes' => 'nullable|string',
            'next_appointment_date' => 'nullable|date',
            'vital_signs' => 'nullable|array',
        ]);

        $consultation->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Consultation mise à jour',
            'consultation' => $consultation->fresh(),
        ]);
    }

    /**
     * Complete the consultation
     */
    public function complete(Request $request, Consultation $consultation)
    {
        $user = $request->user();
        $doctor = Doctor::where('user_id', $user->id)->first();

        if (! $doctor || $consultation->doctor_id !== $doctor->id) {
            abort(403);
        }

        $validated = $request->validate([
            'chief_complaint' => 'nullable|string',
            'symptoms' => 'nullable|string',
            'diagnosis' => 'required|string',
            'treatment_plan' => 'nullable|string',
            'notes' => 'nullable|string',
            'prescriptions_notes' => 'nullable|string',
            'follow_up_notes' => 'nullable|string',
            'next_appointment_date' => 'nullable|date',
            'vital_signs' => 'nullable|array',
        ]);

        // Calculate duration
        $startedAt = $consultation->started_at;
        $completedAt = now();
        $durationMinutes = $startedAt->diffInMinutes($completedAt);

        $consultation->update(array_merge($validated, [
            'completed_at' => $completedAt,
            'duration_minutes' => $durationMinutes,
            'status' => 'completed',
        ]));

        // Update appointment status
        $consultation->appointment()->update([
            'status' => 'completed',
        ]);

        return redirect()->route('doctor.dashboard')->with('success', 'Consultation terminée avec succès');
    }

    /**
     * Send internal message to secretary
     */
    public function sendMessage(Request $request, Consultation $consultation)
    {
        $user = $request->user();
        $doctor = Doctor::where('user_id', $user->id)->first();

        if (! $doctor || $consultation->doctor_id !== $doctor->id) {
            abort(403);
        }

        $validated = $request->validate([
            'to_user_id' => 'nullable|exists:users,id',
            'to_role' => 'nullable|string|in:secretary,admin',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'priority' => 'required|in:low,normal,high,urgent',
            'type' => 'required|in:general,prescription,appointment,certificate,urgent',
        ]);

        $message = InternalMessage::create([
            'from_user_id' => $user->id,
            'to_user_id' => $validated['to_user_id'] ?? null,
            'to_role' => $validated['to_role'] ?? 'secretary',
            'patient_id' => $consultation->patient_id,
            'appointment_id' => $consultation->appointment_id,
            'consultation_id' => $consultation->id,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'priority' => $validated['priority'],
            'type' => $validated['type'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Message envoyé à la secrétaire',
            'internal_message' => $message->load(['toUser', 'patient']),
        ]);
    }

    /**
     * Get consultation history for a patient
     */
    public function history(Request $request, Patient $patient)
    {
        $user = $request->user();
        $doctor = Doctor::where('user_id', $user->id)->first();

        if (! $doctor) {
            abort(403);
        }

        $consultations = Consultation::where('doctor_id', $doctor->id)
            ->where('patient_id', $patient->id)
            ->with(['appointment.appointmentType'])
            ->orderBy('started_at', 'desc')
            ->paginate(10);

        return response()->json($consultations);
    }
}
