<?php

namespace App\Http\Controllers\Api\Mobile\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    /**
     * @OA\Get(
     *     path="/doctor/agenda",
     *     summary="Agenda du médecin pour une date donnée",
     *     tags={"Doctor Mobile"},
     *     security={{"sanctum":{}}},
     *
     *     @OA\Parameter(
     *         name="date",
     *         in="query",
     *         description="Date de l'agenda (YYYY-MM-DD). Par défaut: aujourd'hui",
     *
     *         @OA\Schema(type="string", format="date")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Agenda récupéré avec succès",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="date", type="string", example="2025-10-26"),
     *                 @OA\Property(property="statistics", type="object",
     *                     @OA\Property(property="total", type="integer", example=8),
     *                     @OA\Property(property="pending", type="integer", example=3),
     *                     @OA\Property(property="in_progress", type="integer", example=1),
     *                     @OA\Property(property="completed", type="integer", example=4)
     *                 ),
     *                 @OA\Property(property="appointments", type="array",
     *
     *                     @OA\Items(
     *
     *                         @OA\Property(property="id", type="integer", example=123),
     *                         @OA\Property(property="reference", type="string", example="RDV-ABC123"),
     *                         @OA\Property(property="appointment_time", type="string", example="14:30"),
     *                         @OA\Property(property="status", type="string", example="confirmed"),
     *                         @OA\Property(property="is_first_visit", type="boolean", example=false),
     *                         @OA\Property(property="reason", type="string", example="Consultation de suivi"),
     *                         @OA\Property(property="patient", type="object",
     *                             @OA\Property(property="id", type="integer"),
     *                             @OA\Property(property="name", type="string"),
     *                             @OA\Property(property="phone", type="string"),
     *                             @OA\Property(property="date_of_birth", type="string", format="date"),
     *                             @OA\Property(property="profile_photo_url", type="string")
     *                         )
     *                     )
     *                 )
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(response=401, description="Non authentifié"),
     *     @OA\Response(response=403, description="Non autorisé (pas un médecin)")
     * )
     */
    public function index(Request $request)
    {
        $doctor = $request->user()->doctor;

        if (! $doctor) {
            return response()->json([
                'success' => false,
                'message' => __('mobile.doctor.not_associated'),
            ], 403);
        }

        $date = $request->input('date', Carbon::today()->toDateString());

        // Validate date format
        try {
            $parsedDate = Carbon::parse($date);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('mobile.doctor.invalid_date_format'),
            ], 422);
        }

        // Get all appointments for the doctor on this date
        $appointments = Appointment::with([
            'patient.user',
            'appointmentType',
        ])
            ->where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', $parsedDate)
            ->orderBy('appointment_time')
            ->get();

        // Calculate statistics
        $statistics = [
            'total' => $appointments->count(),
            'pending' => $appointments->where('status', 'pending')->count(),
            'confirmed' => $appointments->where('status', 'confirmed')->count(),
            'in_progress' => $appointments->where('status', 'in_progress')->count(),
            'completed' => $appointments->where('status', 'completed')->count(),
            'cancelled' => $appointments->where('status', 'cancelled')->count(),
        ];

        // Format appointments for mobile
        $formattedAppointments = $appointments->map(function ($appointment) {
            return [
                'id' => $appointment->id,
                'reference' => $appointment->reference,
                'appointment_date' => $appointment->appointment_date,
                'appointment_time' => $appointment->appointment_time,
                'status' => $appointment->status,
                'is_first_visit' => (bool) $appointment->is_first_visit,
                'reason' => $appointment->reason,
                'notes' => $appointment->notes,
                'patient' => [
                    'id' => $appointment->patient->id,
                    'name' => $appointment->patient->user->name,
                    'email' => $appointment->patient->user->email,
                    'phone' => $appointment->patient->phone,
                    'date_of_birth' => $appointment->patient->date_of_birth,
                    'profile_photo_url' => $appointment->patient->user->profile_photo_url ?? null,
                ],
                'appointment_type' => $appointment->appointmentType ? [
                    'id' => $appointment->appointmentType->id,
                    'name' => $appointment->appointmentType->name,
                    'duration' => $appointment->appointmentType->duration,
                    'color' => $appointment->appointmentType->color,
                ] : null,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'date' => $parsedDate->toDateString(),
                'statistics' => $statistics,
                'appointments' => $formattedAppointments,
            ],
        ]);
    }
}
