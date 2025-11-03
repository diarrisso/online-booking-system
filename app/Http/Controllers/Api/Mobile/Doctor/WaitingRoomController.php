<?php

namespace App\Http\Controllers\Api\Mobile\Doctor;

use App\Events\WaitingRoomUpdated;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\WaitingRoomEntry;
use Carbon\Carbon;
use Illuminate\Http\Request;

class WaitingRoomController extends Controller
{
    /**
     * @OA\Get(
     *     path="/doctor/waiting-room",
     *     summary="File d'attente du médecin avec mise à jour temps réel",
     *     tags={"Doctor Mobile"},
     *     security={{"sanctum":{}}},
     *
     *     @OA\Response(
     *         response=200,
     *         description="File d'attente récupérée avec succès",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="statistics", type="object",
     *                     @OA\Property(property="total_waiting", type="integer", example=5),
     *                     @OA\Property(property="average_wait_time_minutes", type="integer", example=12),
     *                     @OA\Property(property="current_consultation", type="object")
     *                 ),
     *                 @OA\Property(property="queue", type="array",
     *
     *                     @OA\Items(
     *
     *                         @OA\Property(property="id", type="integer"),
     *                         @OA\Property(property="queue_number", type="integer", example=1),
     *                         @OA\Property(property="status", type="string", example="waiting"),
     *                         @OA\Property(property="wait_time_minutes", type="integer", example=15),
     *                         @OA\Property(property="checked_in_at", type="string", format="datetime"),
     *                         @OA\Property(property="appointment", type="object",
     *                             @OA\Property(property="id", type="integer"),
     *                             @OA\Property(property="reference", type="string"),
     *                             @OA\Property(property="appointment_time", type="string"),
     *                             @OA\Property(property="reason", type="string"),
     *                             @OA\Property(property="patient", type="object",
     *                                 @OA\Property(property="id", type="integer"),
     *                                 @OA\Property(property="name", type="string"),
     *                                 @OA\Property(property="phone", type="string")
     *                             )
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
                'message' => 'Utilisateur non associé à un médecin',
            ], 403);
        }

        // Get today's waiting room entries for this doctor
        $entries = WaitingRoomEntry::with([
            'appointment.patient.user',
            'appointment.appointmentType',
        ])
            ->whereHas('appointment', function ($query) use ($doctor) {
                $query->where('doctor_id', $doctor->id)
                    ->whereDate('appointment_date', Carbon::today());
            })
            ->whereIn('status', ['waiting', 'called', 'in_consultation'])
            ->orderBy('queue_number')
            ->get();

        // Calculate statistics
        $waitingEntries = $entries->where('status', 'waiting');
        $averageWaitTime = $waitingEntries->avg(function ($entry) {
            return Carbon::parse($entry->checked_in_at)->diffInMinutes(now());
        });

        // Find current consultation
        $currentConsultation = $entries->firstWhere('status', 'in_consultation');

        // Format queue
        $formattedQueue = $entries->map(function ($entry) {
            $waitTimeMinutes = Carbon::parse($entry->checked_in_at)->diffInMinutes(now());

            return [
                'id' => $entry->id,
                'queue_number' => $entry->queue_number,
                'status' => $entry->status,
                'priority_level' => $entry->priority_level,
                'wait_time_minutes' => $waitTimeMinutes,
                'checked_in_at' => $entry->checked_in_at,
                'called_at' => $entry->called_at,
                'consultation_started_at' => $entry->consultation_started_at,
                'appointment' => [
                    'id' => $entry->appointment->id,
                    'reference' => $entry->appointment->reference,
                    'appointment_date' => $entry->appointment->appointment_date,
                    'appointment_time' => $entry->appointment->appointment_time,
                    'reason' => $entry->appointment->reason,
                    'is_first_visit' => (bool) $entry->appointment->is_first_visit,
                    'patient' => [
                        'id' => $entry->appointment->patient->id,
                        'name' => $entry->appointment->patient->user->name,
                        'phone' => $entry->appointment->patient->phone,
                        'date_of_birth' => $entry->appointment->patient->date_of_birth,
                        'profile_photo_url' => $entry->appointment->patient->user->profile_photo_url ?? null,
                    ],
                ],
            ];
        });

        $statistics = [
            'total_waiting' => $waitingEntries->count(),
            'average_wait_time_minutes' => (int) round($averageWaitTime ?? 0),
            'current_consultation' => $currentConsultation ? [
                'id' => $currentConsultation->id,
                'queue_number' => $currentConsultation->queue_number,
                'patient_name' => $currentConsultation->appointment->patient->user->name,
                'started_at' => $currentConsultation->consultation_started_at,
            ] : null,
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'statistics' => $statistics,
                'queue' => $formattedQueue,
            ],
        ]);
    }

    /**
     * @OA\Post(
     *     path="/doctor/waiting-room/{appointment}/call",
     *     summary="Appeler un patient de la file d'attente",
     *     tags={"Doctor Mobile"},
     *     security={{"sanctum":{}}},
     *
     *     @OA\Parameter(
     *         name="appointment",
     *         in="path",
     *         required=true,
     *         description="ID du rendez-vous",
     *
     *         @OA\Schema(type="integer")
     *     ),
     *
     *     @OA\Response(
     *         response=200,
     *         description="Patient appelé avec succès",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Patient appelé avec succès"),
     *             @OA\Property(property="data", type="object")
     *         )
     *     ),
     *
     *     @OA\Response(response=404, description="Patient non trouvé dans la file d'attente"),
     *     @OA\Response(response=422, description="Patient déjà appelé ou en consultation")
     * )
     */
    public function callPatient(Request $request, Appointment $appointment)
    {
        $doctor = $request->user()->doctor;

        if (! $doctor) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non associé à un médecin',
            ], 403);
        }

        // Verify appointment belongs to this doctor
        if ($appointment->doctor_id !== $doctor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Ce rendez-vous ne vous appartient pas',
            ], 403);
        }

        // Find waiting room entry
        $entry = WaitingRoomEntry::where('appointment_id', $appointment->id)
            ->whereIn('status', ['waiting'])
            ->first();

        if (! $entry) {
            return response()->json([
                'success' => false,
                'message' => 'Patient non trouvé dans la file d\'attente',
            ], 404);
        }

        // Update entry status
        $entry->update([
            'status' => 'called',
            'called_at' => now(),
        ]);

        // Broadcast event for real-time update
        broadcast(new WaitingRoomUpdated($doctor->id, [
            'action' => 'patient_called',
            'entry_id' => $entry->id,
            'queue_number' => $entry->queue_number,
            'patient_name' => $appointment->patient->user->name,
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Patient appelé avec succès',
            'data' => [
                'entry_id' => $entry->id,
                'queue_number' => $entry->queue_number,
                'status' => $entry->status,
                'called_at' => $entry->called_at,
            ],
        ]);
    }
}
