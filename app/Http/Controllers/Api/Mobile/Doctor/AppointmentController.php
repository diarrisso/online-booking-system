<?php

namespace App\Http\Controllers\Api\Mobile\Doctor;

use App\Events\WaitingRoomUpdated;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\WaitingRoomEntry;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    /**
     * @OA\Post(
     *     path="/doctor/appointments/{appointment}/start-consultation",
     *     summary="Démarrer une consultation depuis un rendez-vous",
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
     *         description="Consultation démarrée avec succès",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Consultation démarrée avec succès"),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="appointment_id", type="integer"),
     *                 @OA\Property(property="status", type="string", example="in_progress"),
     *                 @OA\Property(property="started_at", type="string", format="datetime")
     *             )
     *         )
     *     ),
     *
     *     @OA\Response(response=404, description="Rendez-vous non trouvé"),
     *     @OA\Response(response=403, description="Non autorisé"),
     *     @OA\Response(response=422, description="Consultation déjà démarrée")
     * )
     */
    public function startConsultation(Request $request, Appointment $appointment)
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

        // Check if consultation already started
        if ($appointment->status === 'in_progress') {
            return response()->json([
                'success' => false,
                'message' => 'La consultation a déjà été démarrée',
            ], 422);
        }

        // Update appointment status
        $appointment->update([
            'status' => 'in_progress',
        ]);

        // Update waiting room entry if exists
        $entry = WaitingRoomEntry::where('appointment_id', $appointment->id)
            ->whereIn('status', ['waiting', 'called'])
            ->first();

        if ($entry) {
            $entry->update([
                'status' => 'in_consultation',
                'consultation_started_at' => now(),
            ]);

            // Broadcast event for real-time update
            broadcast(new WaitingRoomUpdated($doctor->id, [
                'action' => 'consultation_started',
                'entry_id' => $entry->id,
                'appointment_id' => $appointment->id,
                'patient_name' => $appointment->patient->user->name,
            ]));
        }

        return response()->json([
            'success' => true,
            'message' => 'Consultation démarrée avec succès',
            'data' => [
                'appointment_id' => $appointment->id,
                'status' => $appointment->status,
                'started_at' => now()->toIso8601String(),
                'waiting_room_entry' => $entry ? [
                    'id' => $entry->id,
                    'queue_number' => $entry->queue_number,
                    'status' => $entry->status,
                    'consultation_started_at' => $entry->consultation_started_at,
                ] : null,
            ],
        ]);
    }
}
