<?php

namespace App\Http\Controllers\Api\Settings;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\VideoConference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class VideoConferenceController extends Controller
{
    /**
     * Display a listing of video conferences
     */
    public function index(Request $request): Response
    {
        $user = Auth::user();

        $query = VideoConference::with(['host', 'patient.user', 'appointment.appointmentType'])
            ->orderBy('scheduled_at', 'desc');

        // Filter based on user role
        if ($user->hasRole('patient')) {
            $patient = Patient::where('user_id', $user->id)->first();
            if ($patient) {
                $query->where('patient_id', $patient->id);
            }
        } elseif ($user->hasRole('doctor')) {
            $query->where('host_id', $user->id);
        }

        $conferences = $query->paginate(15);

        return Inertia::render('Settings/VideoConferences/Index', [
            'conferences' => $conferences,
        ]);
    }

    /**
     * Store a newly created video conference
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'appointment_id' => 'nullable|exists:appointments,id',
            'patient_id' => 'required|exists:patients,id',
            'scheduled_at' => 'required|date|after:now',
            'notes' => 'nullable|string',
        ]);

        $videoConference = VideoConference::create([
            'appointment_id' => $validated['appointment_id'] ?? null,
            'host_id' => Auth::id(),
            'patient_id' => $validated['patient_id'],
            'scheduled_at' => $validated['scheduled_at'],
            'notes' => $validated['notes'] ?? null,
            'meeting_link' => '', // Will be generated in model
        ]);

        // Generate meeting link
        $videoConference->meeting_link = $videoConference->generateMeetingLink();
        $videoConference->save();

        return back()->with('success', 'Vidéo conférence créée avec succès');
    }

    /**
     * Display the specified video conference
     */
    public function show(VideoConference $videoConference): Response
    {
        $conference = $videoConference->load(['host', 'patient.user', 'appointment.appointmentType']);

        // Check authorization
        $user = Auth::user();
        $patient = Patient::where('user_id', $user->id)->first();

        if ($conference->host_id !== $user->id &&
            (! $patient || $conference->patient_id !== $patient->id)) {
            abort(403, 'Unauthorized');
        }

        return Inertia::render('Settings/VideoConferences/Show', [
            'conference' => $conference,
        ]);
    }

    /**
     * Join a video conference
     */
    public function join(VideoConference $videoConference)
    {
        $conference = $videoConference;

        // Check authorization
        $user = Auth::user();
        $patient = Patient::where('user_id', $user->id)->first();

        if ($conference->host_id !== $user->id &&
            (! $patient || $conference->patient_id !== $patient->id)) {
            abort(403, 'Unauthorized');
        }

        // Auto-start if not started
        if ($conference->status === 'scheduled') {
            $conference->start();
        }

        return Inertia::render('Settings/VideoConferences/Room', [
            'conference' => $conference,
            'meeting_link' => $conference->meeting_link,
            'is_host' => $conference->host_id === $user->id,
        ]);
    }

    /**
     * Start a video conference
     */
    public function start(VideoConference $videoConference)
    {
        $conference = $videoConference;

        // Only host can start
        if ($conference->host_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $conference->start();

        return response()->json([
            'success' => true,
            'conference' => $conference,
        ]);
    }

    /**
     * End a video conference
     */
    public function end(VideoConference $videoConference)
    {
        $conference = $videoConference;

        // Only host can end
        if ($conference->host_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $conference->end();

        return response()->json([
            'success' => true,
            'conference' => $conference,
        ]);
    }

    /**
     * Cancel a video conference
     */
    public function cancel(VideoConference $videoConference)
    {
        $conference = $videoConference;

        // Only host can cancel
        if ($conference->host_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $conference->cancel();

        return back()->with('success', 'Vidéo conférence annulée');
    }

    /**
     * Get upcoming conferences
     */
    public function upcoming()
    {
        $user = Auth::user();

        $query = VideoConference::with(['host', 'patient.user', 'appointment.appointmentType'])
            ->upcoming()
            ->orderBy('scheduled_at', 'asc');

        if ($user->hasRole('patient')) {
            $patient = Patient::where('user_id', $user->id)->first();
            if ($patient) {
                $query->where('patient_id', $patient->id);
            }
        } elseif ($user->hasRole('doctor')) {
            $query->where('host_id', $user->id);
        }

        $conferences = $query->limit(5)->get();

        return response()->json($conferences);
    }
}
