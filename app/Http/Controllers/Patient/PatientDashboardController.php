<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\FamilyMember;
use App\Models\Message;
use App\Models\Patient;
use App\Models\PatientDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class PatientDashboardController extends Controller
{
    /**
     * Display patient health dashboard
     */
    public function dashboard(): Response
    {
        $user = Auth::user();
        $patient = Patient::with([
            'primaryDoctor.user',
            'primaryDoctor.specialization',
        ])->where('user_id', $user->id)->first();

        if (! $patient) {
            return Inertia::render('patient/Dashboard', [
                'healthMetrics' => [
                    'weight' => [],
                    'bloodPressure' => [],
                    'medications' => [],
                ],
                'consultations' => [],
                'upcomingAppointments' => [],
                'unreadMessages' => 0,
            ]);
        }

        // Sample health metrics data (replace with actual data from database)
        $healthMetrics = [
            'weight' => $this->getSampleWeightData(),
            'bloodPressure' => $this->getSampleBloodPressureData(),
            'medications' => $this->getSampleMedicationReminders($patient),
        ];

        // Get consultations (completed appointments) - OPTIMIZED with eager loading
        $consultations = Appointment::query()
            ->select(['appointments.id', 'appointments.appointment_date', 'appointments.notes', 'appointments.status', 'appointments.doctor_id', 'appointments.appointment_type_id'])
            ->with([
                'doctor' => fn ($q) => $q->select(['id', 'user_id', 'specialization_id'])->with([
                    'user' => fn ($q) => $q->select(['id', 'name']),
                    'specialization' => fn ($q) => $q->select(['id', 'name']),
                ]),
                'appointmentType' => fn ($q) => $q->select(['id', 'name']),
            ])
            ->where('patient_id', $patient->id)
            ->where('status', 'completed')
            ->orderBy('appointment_date', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($apt) {
                return [
                    'id' => $apt->id,
                    'date' => $apt->appointment_date ?
                        (is_string($apt->appointment_date) ? $apt->appointment_date : $apt->appointment_date->format('Y-m-d H:i:s'))
                        : now()->format('Y-m-d H:i:s'),
                    'doctor' => $apt->doctor->user->name ?? 'N/A',
                    'doctorSpecialization' => $apt->doctor->specialization->name ?? 'Médecin Généraliste',
                    'reason' => $apt->appointmentType->name ?? 'Consultation',
                    'type' => $this->getConsultationType($apt),
                    'notes' => $apt->notes ?? '',
                    'appointmentId' => $apt->id,
                ];
            })
            ->toArray();

        // Get upcoming appointments - OPTIMIZED with eager loading
        $upcomingAppointments = Appointment::query()
            ->select(['appointments.id', 'appointments.appointment_date', 'appointments.status', 'appointments.doctor_id', 'appointments.appointment_type_id', 'appointments.time_slot_id'])
            ->with([
                'doctor' => fn ($q) => $q->select(['id', 'user_id'])->with([
                    'user' => fn ($q) => $q->select(['id', 'name']),
                ]),
                'appointmentType' => fn ($q) => $q->select(['id', 'name']),
                'timeSlot' => fn ($q) => $q->select(['id', 'start_time', 'end_time']),
            ])
            ->where('patient_id', $patient->id)
            ->where('status', 'confirmed')
            ->where('appointment_date', '>=', now())
            ->orderBy('appointment_date', 'asc')
            ->limit(5)
            ->get()
            ->map(function ($apt) {
                return [
                    'id' => $apt->id,
                    'date' => $apt->appointment_date ?
                        (is_string($apt->appointment_date) ? $apt->appointment_date : $apt->appointment_date->format('Y-m-d'))
                        : null,
                    'time' => $apt->timeSlot ? $apt->timeSlot->start_time : 'N/A',
                    'doctor' => $apt->doctor->user->name ?? 'N/A',
                    'type' => $apt->appointmentType->name ?? 'Consultation',
                    'status' => $apt->status,
                ];
            })
            ->toArray();

        // Count unread messages
        $unreadMessages = 0;
        if ($patient->primaryDoctor) {
            $unreadMessages = Message::where('recipient_id', $user->id)
                ->where('sender_id', $patient->primaryDoctor->user_id)
                ->whereNull('read_at')
                ->count();
        }

        // Get last checkup date - OPTIMIZED with select
        $lastCheckup = Appointment::select(['appointment_date'])
            ->where('patient_id', $patient->id)
            ->where('status', 'completed')
            ->orderBy('appointment_date', 'desc')
            ->first();

        return Inertia::render('patient/Dashboard', [
            'healthMetrics' => $healthMetrics,
            'consultations' => $consultations,
            'upcomingAppointments' => $upcomingAppointments,
            'unreadMessages' => $unreadMessages,
            'lastCheckup' => $lastCheckup ? $lastCheckup->appointment_date : null,
            'primaryDoctor' => $patient->primaryDoctor ? [
                'name' => $patient->primaryDoctor->user->name,
                'specialization' => $patient->primaryDoctor->specialization->name ?? 'Médecin Généraliste',
                'phone' => $patient->primaryDoctor->phone ?? 'N/A',
            ] : null,
        ]);
    }

    /**
     * Display patient profile with all sections
     */
    public function index(): Response
    {
        $user = Auth::user();
        $patient = Patient::with([
            'primaryDoctor.user',
            'primaryDoctor.specialization',
            'familyMembers',
        ])->where('user_id', $user->id)->first();

        if (! $patient) {
            return Inertia::render('patient/Profile', [
                'patient' => null,
                'needsProfile' => true,
            ]);
        }

        // Get documents ordered by date (chronological)
        $documents = PatientDocument::where('patient_id', $patient->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($doc) {
                return [
                    'id' => $doc->id,
                    'type' => $doc->file_type_label,
                    'name' => $doc->title ?? $doc->file_name,
                    'date' => $doc->created_at->format('Y-m-d'),
                    'size' => $doc->file_size_human,
                    'path' => $doc->file_path,
                ];
            });

        // Get appointments
        $appointments = Appointment::with(['doctor.user', 'appointmentType', 'timeSlot'])
            ->where('patient_id', $patient->id)
            ->orderBy('appointment_date', 'desc')
            ->get()
            ->map(function ($apt) {
                return [
                    'id' => $apt->id,
                    'date' => $apt->appointment_date ?
                        (is_string($apt->appointment_date) ? $apt->appointment_date : $apt->appointment_date->format('Y-m-d'))
                        : null,
                    'time' => $apt->timeSlot ? $apt->timeSlot->start_time : 'N/A',
                    'doctor' => $apt->doctor->user->name ?? 'N/A',
                    'type' => $apt->appointmentType->name ?? 'Consultation',
                    'status' => $apt->status,
                ];
            });

        // Get family members
        $familyMembers = $patient->familyMembers->map(function ($member) {
            return [
                'id' => $member->id,
                'name' => $member->full_name,
                'relationship' => $member->relationship,
                'dob' => $member->date_of_birth ?
                    (is_string($member->date_of_birth) ? $member->date_of_birth : $member->date_of_birth->format('Y-m-d'))
                    : null,
                'phone' => $member->phone ?? '-',
                'age' => $member->age,
            ];
        });

        // Get messages with primary doctor
        $messages = [];
        if ($patient->primaryDoctor) {
            $primaryDoctorUserId = $patient->primaryDoctor->user_id;
            $messages = Message::with(['sender', 'recipient'])
                ->where(function ($query) use ($user, $primaryDoctorUserId) {
                    $query->where('sender_id', $user->id)
                        ->where('recipient_id', $primaryDoctorUserId);
                })
                ->orWhere(function ($query) use ($user, $primaryDoctorUserId) {
                    $query->where('sender_id', $primaryDoctorUserId)
                        ->where('recipient_id', $user->id);
                })
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get()
                ->map(function ($msg) use ($user) {
                    return [
                        'id' => $msg->id,
                        'from' => $msg->sender_id === $user->id ? 'Moi' : $msg->sender->name,
                        'subject' => $msg->subject ?? 'Sans objet',
                        'message' => $msg->message,
                        'date' => $msg->created_at->format('d/m/Y H:i'),
                        'unread' => $msg->recipient_id === $user->id && ! $msg->read_at,
                    ];
                });
        }

        return Inertia::render('patient/Profile', [
            'patient' => [
                'first_name' => $patient->first_name,
                'last_name' => $patient->last_name,
                'email' => $patient->user->email,
                'phone' => $patient->phone,
                'date_of_birth' => $patient->date_of_birth ?
                    (is_string($patient->date_of_birth) ? $patient->date_of_birth : $patient->date_of_birth->format('Y-m-d'))
                    : null,
                'gender' => $patient->gender,
                'address' => $patient->address,
                'blood_type' => $patient->blood_type,
                'allergies' => $patient->allergies,
                'chronic_diseases' => $patient->chronic_diseases ?? 'Aucune',
                'primary_doctor' => $patient->primaryDoctor ? [
                    'id' => $patient->primaryDoctor->user_id,
                    'name' => $patient->primaryDoctor->user->name,
                    'specialization' => $patient->primaryDoctor->specialization->name ?? 'Médecin Généraliste',
                    'phone' => $patient->primaryDoctor->phone ?? 'N/A',
                ] : null,
            ],
            'documents' => $documents,
            'appointments' => $appointments,
            'messages' => $messages,
            'familyMembers' => $familyMembers,
        ]);
    }

    /**
     * Update patient profile
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $patient = Patient::where('user_id', $user->id)->firstOrFail();

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'phone' => 'required|string|max:20',
            'date_of_birth' => 'required|date',
            'gender' => 'nullable|string',
            'address' => 'nullable|string',
            'blood_type' => 'nullable|string',
            'allergies' => 'nullable|string',
        ]);

        // Update user email
        $user->update(['email' => $validated['email']]);

        // Update patient info
        $patient->update([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'phone' => $validated['phone'],
            'date_of_birth' => $validated['date_of_birth'],
            'gender' => $validated['gender'],
            'address' => $validated['address'],
            'blood_type' => $validated['blood_type'],
            'allergies' => $validated['allergies'],
        ]);

        return back()->with('success', 'Profil mis à jour avec succès');
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'new_password' => 'required|min:8|confirmed',
        ]);

        Auth::user()->update([
            'password' => bcrypt($validated['new_password']),
        ]);

        return back()->with('success', 'Mot de passe mis à jour avec succès');
    }

    /**
     * Upload document
     */
    public function uploadDocument(Request $request)
    {
        $user = Auth::user();
        $patient = Patient::where('user_id', $user->id)->firstOrFail();

        $validated = $request->validate([
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240', // 10MB max
            'document_type' => 'required|string|in:prescription,lab_result,scan,invoice,other',
        ]);

        $file = $request->file('file');
        $path = $file->store('patient-documents/'.$patient->id, 'public');

        PatientDocument::create([
            'patient_id' => $patient->id,
            'title' => $file->getClientOriginalName(),
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_type' => $validated['document_type'],
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'uploaded_by' => $user->id,
            'is_shared_with_patient' => true,
        ]);

        return back()->with('success', 'Document uploadé avec succès');
    }

    /**
     * Download document
     */
    public function downloadDocument($id)
    {
        $user = Auth::user();
        $patient = Patient::where('user_id', $user->id)->firstOrFail();

        $document = PatientDocument::where('patient_id', $patient->id)
            ->findOrFail($id);

        return Storage::disk('public')->download($document->file_path, $document->file_name);
    }

    /**
     * Delete document
     */
    public function deleteDocument($id)
    {
        $user = Auth::user();
        $patient = Patient::where('user_id', $user->id)->firstOrFail();

        $document = PatientDocument::where('patient_id', $patient->id)
            ->findOrFail($id);

        // Delete file from storage
        Storage::disk('public')->delete($document->file_path);

        // Delete record
        $document->delete();

        return back()->with('success', 'Document supprimé avec succès');
    }

    /**
     * Cancel appointment
     */
    public function cancelAppointment(Request $request, $id)
    {
        $user = Auth::user();
        $patient = Patient::where('user_id', $user->id)->firstOrFail();

        $appointment = Appointment::with(['doctor.user', 'appointmentType', 'timeSlot'])
            ->where('patient_id', $patient->id)
            ->where('status', 'confirmed')
            ->findOrFail($id);

        $appointment->update(['status' => 'cancelled']);

        // Send email confirmation
        \Mail::to($user->email)->send(new \App\Mail\AppointmentCancelled($appointment));

        return back()->with('success', 'Rendez-vous annulé. Un email de confirmation vous a été envoyé.');
    }

    /**
     * Add family member
     */
    public function addFamilyMember(Request $request)
    {
        $user = Auth::user();
        $patient = Patient::where('user_id', $user->id)->firstOrFail();

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'relationship' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'gender' => 'nullable|string',
            'blood_type' => 'nullable|string',
            'allergies' => 'nullable|string',
        ]);

        FamilyMember::create([
            'patient_id' => $patient->id,
            ...$validated,
        ]);

        return back()->with('success', 'Membre de la famille ajouté avec succès');
    }

    /**
     * Remove family member
     */
    public function removeFamilyMember($id)
    {
        $user = Auth::user();
        $patient = Patient::where('user_id', $user->id)->firstOrFail();

        $familyMember = FamilyMember::where('patient_id', $patient->id)
            ->findOrFail($id);

        $familyMember->delete();

        return back()->with('success', 'Membre de la famille supprimé avec succès');
    }

    /**
     * Send message to primary doctor
     */
    public function sendMessage(Request $request)
    {
        $user = Auth::user();
        $patient = Patient::where('user_id', $user->id)->firstOrFail();

        if (! $patient->primaryDoctor) {
            return back()->withErrors(['error' => 'Aucun médecin de suivi assigné']);
        }

        $validated = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Message::create([
            'sender_id' => $user->id,
            'recipient_id' => $patient->primaryDoctor->user_id,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
        ]);

        return back()->with('success', 'Message envoyé avec succès');
    }

    /**
     * Format bytes to human readable
     */
    private function formatBytes($bytes, $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];

        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision).' '.$units[$i];
    }

    /**
     * Get consultation type based on appointment
     */
    private function getConsultationType(Appointment $appointment): string
    {
        // Determine consultation type based on appointment type name or other criteria
        $typeName = strtolower($appointment->appointmentType->name ?? '');

        if (str_contains($typeName, 'urgence') || str_contains($typeName, 'emergency')) {
            return 'emergency';
        }

        if (str_contains($typeName, 'suivi') || str_contains($typeName, 'follow')) {
            return 'follow-up';
        }

        return 'routine';
    }

    /**
     * Get sample weight data (last 6 months)
     * TODO: Replace with actual data from medical records
     */
    private function getSampleWeightData(): array
    {
        $data = [];
        $baseWeight = 75; // kg

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $variation = rand(-2, 2);
            $data[] = [
                'date' => $date->format('Y-m-d'),
                'value' => $baseWeight + $variation,
            ];
        }

        return $data;
    }

    /**
     * Get sample blood pressure data (last 6 months)
     * TODO: Replace with actual data from medical records
     */
    private function getSampleBloodPressureData(): array
    {
        $data = [];
        $baseSystolic = 120;
        $baseDiastolic = 80;

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $systolicVariation = rand(-5, 10);
            $diastolicVariation = rand(-5, 5);

            $data[] = [
                'date' => $date->format('Y-m-d'),
                'systolic' => $baseSystolic + $systolicVariation,
                'diastolic' => $baseDiastolic + $diastolicVariation,
            ];
        }

        return $data;
    }

    /**
     * Get sample medication reminders
     * TODO: Replace with actual data from prescriptions
     */
    private function getSampleMedicationReminders(Patient $patient): array
    {
        return [
            [
                'id' => 1,
                'name' => 'Aspirine 100mg',
                'dosage' => '1 comprimé par jour',
                'dueDate' => now()->format('Y-m-d'),
                'dueTime' => '08:00',
                'taken' => false,
                'type' => 'medication',
                'priority' => 'high',
                'notes' => 'À prendre le matin à jeun',
            ],
            [
                'id' => 2,
                'name' => 'Renouvellement ordonnance',
                'dosage' => 'Ordonnance mensuelle',
                'dueDate' => now()->addDays(3)->format('Y-m-d'),
                'taken' => false,
                'type' => 'prescription_refill',
                'priority' => 'medium',
                'notes' => 'Contacter votre médecin pour renouveler',
            ],
            [
                'id' => 3,
                'name' => 'Vaccination grippe',
                'dosage' => 'Injection annuelle',
                'dueDate' => now()->addDays(14)->format('Y-m-d'),
                'taken' => false,
                'type' => 'vaccination',
                'priority' => 'medium',
                'notes' => 'Rendez-vous disponible',
            ],
        ];
    }
}
