<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\VideoConference;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class VideoConferenceController extends Controller
{
    /**
     * Get all video conferences for authenticated patient
     */
    public function index(): JsonResponse
    {
        $user = Auth::user();
        $patient = Patient::where('user_id', $user->id)->first();

        if (! $patient) {
            return response()->json([
                'success' => false,
                'message' => __('mobile.error.patient_not_found'),
            ], 404);
        }

        $conferences = VideoConference::with(['host', 'appointment.appointmentType'])
            ->where('patient_id', $patient->id)
            ->orderBy('scheduled_at', 'desc')
            ->get()
            ->map(function ($conference) {
                return [
                    'id' => $conference->id,
                    'meeting_id' => $conference->meeting_id,
                    'meeting_link' => $conference->meeting_link,
                    'scheduled_at' => $conference->scheduled_at->toISOString(),
                    'started_at' => $conference->started_at?->toISOString(),
                    'ended_at' => $conference->ended_at?->toISOString(),
                    'duration_minutes' => $conference->duration_minutes,
                    'status' => $conference->status,
                    'notes' => $conference->notes,
                    'host' => [
                        'id' => $conference->host->id,
                        'name' => $conference->host->name,
                    ],
                    'appointment' => $conference->appointment ? [
                        'id' => $conference->appointment->id,
                        'type' => $conference->appointment->appointmentType->name,
                    ] : null,
                ];
            });

        return response()->json([
            'success' => true,
            'conferences' => $conferences,
        ]);
    }

    /**
     * Get upcoming video conferences
     */
    public function upcoming(): JsonResponse
    {
        $user = Auth::user();
        $patient = Patient::where('user_id', $user->id)->first();

        if (! $patient) {
            return response()->json([
                'success' => false,
                'message' => __('mobile.error.patient_not_found'),
            ], 404);
        }

        $conferences = VideoConference::with(['host', 'appointment.appointmentType'])
            ->where('patient_id', $patient->id)
            ->upcoming()
            ->orderBy('scheduled_at', 'asc')
            ->limit(5)
            ->get()
            ->map(function ($conference) {
                return [
                    'id' => $conference->id,
                    'meeting_id' => $conference->meeting_id,
                    'meeting_link' => $conference->meeting_link,
                    'scheduled_at' => $conference->scheduled_at->toISOString(),
                    'status' => $conference->status,
                    'notes' => $conference->notes,
                    'host' => [
                        'id' => $conference->host->id,
                        'name' => $conference->host->name,
                    ],
                ];
            });

        return response()->json([
            'success' => true,
            'conferences' => $conferences,
        ]);
    }

    /**
     * Get a specific video conference
     */
    public function show(int $id): JsonResponse
    {
        $user = Auth::user();
        $patient = Patient::where('user_id', $user->id)->first();

        if (! $patient) {
            return response()->json([
                'success' => false,
                'message' => __('mobile.error.patient_not_found'),
            ], 404);
        }

        $conference = VideoConference::with(['host', 'appointment.appointmentType'])
            ->where('id', $id)
            ->where('patient_id', $patient->id)
            ->first();

        if (! $conference) {
            return response()->json([
                'success' => false,
                'message' => __('mobile.video.not_found'),
            ], 404);
        }

        return response()->json([
            'success' => true,
            'conference' => [
                'id' => $conference->id,
                'meeting_id' => $conference->meeting_id,
                'meeting_link' => $conference->meeting_link,
                'scheduled_at' => $conference->scheduled_at->toISOString(),
                'started_at' => $conference->started_at?->toISOString(),
                'ended_at' => $conference->ended_at?->toISOString(),
                'duration_minutes' => $conference->duration_minutes,
                'status' => $conference->status,
                'notes' => $conference->notes,
                'host' => [
                    'id' => $conference->host->id,
                    'name' => $conference->host->name,
                ],
                'appointment' => $conference->appointment ? [
                    'id' => $conference->appointment->id,
                    'type' => $conference->appointment->appointmentType->name,
                    'date' => $conference->appointment->appointment_date,
                    'time_slot' => $conference->appointment->timeSlot?->start_time,
                ] : null,
            ],
        ]);
    }

    /**
     * Join a video conference (returns meeting link)
     */
    public function join(int $id): JsonResponse
    {
        $user = Auth::user();
        $patient = Patient::where('user_id', $user->id)->first();

        if (! $patient) {
            return response()->json([
                'success' => false,
                'message' => __('mobile.error.patient_not_found'),
            ], 404);
        }

        $conference = VideoConference::where('id', $id)
            ->where('patient_id', $patient->id)
            ->first();

        if (! $conference) {
            return response()->json([
                'success' => false,
                'message' => __('mobile.video.not_found'),
            ], 404);
        }

        // Check if conference is scheduled or active
        if (! in_array($conference->status, ['scheduled', 'active'])) {
            return response()->json([
                'success' => false,
                'message' => __('mobile.video.not_available'),
            ], 400);
        }

        return response()->json([
            'success' => true,
            'meeting_link' => $conference->meeting_link,
            'meeting_id' => $conference->meeting_id,
            'status' => $conference->status,
            'scheduled_at' => $conference->scheduled_at->toISOString(),
        ]);
    }
}
