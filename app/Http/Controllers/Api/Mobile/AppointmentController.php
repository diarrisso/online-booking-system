<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\TimeSlot;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AppointmentController extends Controller
{
    /**
     * @OA\Get(
     *     path="/appointments",
     *     summary="Liste des rendez-vous du patient",
     *     tags={"Appointments"},
     *     security={{"sanctum":{}}},
     *
     *     @OA\Parameter(
     *         name="status",
     *         in="query",
     *         description="Filtrer par statut (pending, confirmed, completed, cancelled)",
     *
     *         @OA\Schema(type="string")
     *     ),
     *
     *     @OA\Parameter(
     *         name="filter",
     *         in="query",
     *         description="Filtrer par période (upcoming, past)",
     *
     *         @OA\Schema(type="string", enum={"upcoming", "past"})
     *     ),
     *
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Nombre d'éléments par page",
     *
     *         @OA\Schema(type="integer", default=20)
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Liste des rendez-vous récupérée avec succès",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Appointment")),
     *                 @OA\Property(property="current_page", type="integer"),
     *                 @OA\Property(property="total", type="integer")
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(response=401, description="Non authentifié")
     * )
     */
    public function index(Request $request)
    {
        $patient = $request->user()->patient;

        $query = Appointment::with(['doctor.user', 'patient.user'])
            ->where('patient_id', $patient->id);

        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Filter upcoming/past
        if ($request->filter === 'upcoming') {
            $query->where('appointment_date', '>=', now());
        } elseif ($request->filter === 'past') {
            $query->where('appointment_date', '<', now());
        }

        $appointments = $query->orderBy('appointment_date', 'desc')
            ->paginate($request->per_page ?? 20);

        return response()->json([
            'success' => true,
            'data' => $appointments,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/appointments",
     *     summary="Créer un nouveau rendez-vous",
     *     tags={"Appointments"},
     *     security={{"sanctum":{}}},
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             required={"doctor_id", "appointment_date", "appointment_time", "reason"},
     *
     *             @OA\Property(property="doctor_id", type="integer", example=1),
     *             @OA\Property(property="appointment_date", type="string", format="date", example="2025-10-25"),
     *             @OA\Property(property="appointment_time", type="string", format="time", example="14:30"),
     *             @OA\Property(property="reason", type="string", example="Consultation de suivi"),
     *             @OA\Property(property="is_first_visit", type="boolean", example=false)
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=201,
     *         description="Rendez-vous créé avec succès",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Rendez-vous créé avec succès"),
     *             @OA\Property(property="data", ref="#/components/schemas/Appointment")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Validation échouée ou créneau non disponible",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Error")
     *     )
     * )
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'appointment_date' => 'required|date|after:now',
            'appointment_time' => 'required|date_format:H:i',
            'reason' => 'required|string|max:500',
            'is_first_visit' => 'boolean',
        ]);

        $patient = $request->user()->patient;

        // Check if time slot is available
        $appointmentDateTime = $validated['appointment_date'].' '.$validated['appointment_time'];
        $existingAppointment = Appointment::where('doctor_id', $validated['doctor_id'])
            ->where('appointment_date', $validated['appointment_date'])
            ->where('appointment_time', $validated['appointment_time'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($existingAppointment) {
            return response()->json([
                'success' => false,
                'message' => __('mobile.appointment.slot_unavailable'),
            ], 422);
        }

        // Get default appointment type and insurance if not specified
        $appointmentTypeId = $validated['appointment_type_id'] ?? \App\Models\AppointmentType::first()?->id;
        $insuranceId = $patient->insurance_id ?? \App\Models\Insurance::first()?->id;

        $appointment = Appointment::create([
            'user_id' => $request->user()->id,
            'patient_id' => $patient->id,
            'doctor_id' => $validated['doctor_id'],
            'appointment_type_id' => $appointmentTypeId,
            'insurance_id' => $insuranceId,
            'appointment_date' => $validated['appointment_date'],
            'appointment_time' => $validated['appointment_time'],
            'reason' => $validated['reason'],
            'is_first_visit' => $validated['is_first_visit'] ?? false,
            'status' => 'pending',
            'reference' => 'RDV-'.strtoupper(Str::random(10)),
        ]);

        $appointment->load(['doctor.user']);

        return response()->json([
            'success' => true,
            'message' => __('mobile.appointment.created'),
            'data' => $appointment,
        ], 201);
    }

    public function show(Request $request, int $id)
    {
        $patient = $request->user()->patient;

        $appointment = Appointment::with([
            'doctor.user',
            'patient.user',
            'appointmentType',
            'timeSlot',
            'medicalRecords',
            'prescriptions',
        ])
            ->where('patient_id', $patient->id)
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $appointment,
        ]);
    }

    /**
     * @OA\Post(
     *     path="/appointments/{id}/cancel",
     *     summary="Annuler un rendez-vous",
     *     tags={"Appointments"},
     *     security={{"sanctum":{}}},
     *
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="ID du rendez-vous",
     *
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\RequestBody(
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="reason", type="string", example="Empêchement imprévu")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Rendez-vous annulé avec succès",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Rendez-vous annulé avec succès"),
     *             @OA\Property(property="data", ref="#/components/schemas/Appointment")
     *         )
     *     ),
     *
     *     @OA\Response(
     *         response=422,
     *         description="Rendez-vous non annulable (dans moins de 24h)",
     *
     *         @OA\JsonContent(ref="#/components/schemas/Error")
     *     ),
     *
     *     @OA\Response(response=404, description="Rendez-vous non trouvé")
     * )
     */
    public function cancel(Request $request, int $id)
    {
        $patient = $request->user()->patient;

        $appointment = Appointment::where('patient_id', $patient->id)
            ->findOrFail($id);

        if (! in_array($appointment->status, ['pending', 'confirmed'])) {
            return response()->json([
                'success' => false,
                'message' => __('mobile.appointment.cannot_cancel'),
            ], 422);
        }

        // Check if appointment is within 24 hours
        $appointmentDateTime = \Carbon\Carbon::parse($appointment->appointment_date.' '.$appointment->appointment_time);
        if ($appointmentDateTime->isPast() || $appointmentDateTime->diffInHours(now(), false) < 24) {
            return response()->json([
                'success' => false,
                'message' => __('mobile.appointment.cancel_24h_required'),
            ], 422);
        }

        $appointment->update([
            'status' => 'cancelled',
            'cancellation_reason' => $request->reason ?? __('mobile.appointment.cancelled_by_patient'),
        ]);

        return response()->json([
            'success' => true,
            'message' => __('mobile.appointment.cancelled'),
            'data' => $appointment,
        ]);
    }

    /**
     * @OA\Get(
     *     path="/appointments/available-slots",
     *     summary="Créneaux horaires disponibles pour un médecin",
     *     tags={"Appointments"},
     *     security={{"sanctum":{}}},
     *
     *     @OA\Parameter(
     *         name="doctor_id",
     *         in="query",
     *         required=true,
     *         description="ID du médecin",
     *
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\Parameter(
     *         name="date",
     *         in="query",
     *         required=true,
     *         description="Date souhaitée (YYYY-MM-DD)",
     *
     *         @OA\Schema(type="string", format="date")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Créneaux disponibles récupérés",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="date", type="string", example="2025-10-25"),
     *                 @OA\Property(property="doctor", ref="#/components/schemas/Doctor"),
     *                 @OA\Property(property="available_slots", type="array",
     *
     *                     @OA\Items(
     *
     *                         @OA\Property(property="time", type="string", example="14:30"),
     *                         @OA\Property(property="formatted", type="string", example="14:30")
     *                     )
     *                 )
     *             )
     *         )
     *     )
     * )
     */
    public function availableSlots(Request $request)
    {
        $validated = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'date' => 'required|date|after_or_equal:today',
        ]);

        $doctor = Doctor::findOrFail($validated['doctor_id']);

        // Get time slots for the doctor on the specific date
        $timeSlots = TimeSlot::where('doctor_id', $doctor->id)
            ->where('date', $validated['date'])
            ->where('is_available', true)
            ->whereNotNull('start_time')
            ->orderBy('start_time')
            ->get();

        // Get booked appointments for the date
        $bookedTimeSlots = Appointment::where('doctor_id', $doctor->id)
            ->where('appointment_date', $validated['date'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->pluck('time_slot_id')
            ->toArray();

        $availableSlots = [];
        foreach ($timeSlots as $slot) {
            // Skip if this slot is already booked
            if (in_array($slot->id, $bookedTimeSlots)) {
                continue;
            }

            $startTime = \Carbon\Carbon::parse($slot->start_time);
            $availableSlots[] = [
                'id' => $slot->id,
                'time' => $startTime->format('H:i'),
                'formatted' => $startTime->format('H:i'),
                'start_time' => $slot->start_time,
                'end_time' => $slot->end_time,
            ];
        }

        return response()->json([
            'success' => true,
            'data' => [
                'date' => $validated['date'],
                'doctor' => $doctor->load('user'),
                'available_slots' => $availableSlots,
            ],
        ]);
    }

    public function doctors(Request $request)
    {
        $query = Doctor::with(['user', 'specialization']);

        if ($request->specialization_id) {
            $query->where('specialization_id', $request->specialization_id);
        }

        if ($request->search) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%");
            });
        }

        $doctors = $query->paginate($request->per_page ?? 20);

        return response()->json([
            'success' => true,
            'data' => $doctors,
        ]);
    }
}
