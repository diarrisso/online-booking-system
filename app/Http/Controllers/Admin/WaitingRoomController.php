<?php

namespace App\Http\Controllers\Admin;

use App\Events\PatientCalled;
use App\Events\PatientCheckedIn;
use App\Events\WaitingRoomUpdated;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\WaitingRoom;
use Illuminate\Http\Request;
use Inertia\Inertia;

class WaitingRoomController extends Controller
{
    public function index(Request $request)
    {
        // Get waiting room entries for today
        $today = now()->toDateString();

        $query = WaitingRoom::query()
            ->with(['appointment.timeSlot', 'patient.user', 'doctor.user'])
            ->whereHas('appointment', function ($q) use ($today) {
                $q->whereDate('appointment_date', $today);
            })
            // Priority-based ordering: urgent first, then by queue position and check-in time
            ->orderByRaw("CASE
                WHEN priority = 'urgent' THEN 1
                WHEN priority = 'high' THEN 2
                WHEN priority = 'normal' THEN 3
                WHEN priority = 'low' THEN 4
                ELSE 5
            END")
            ->orderBy('queue_position', 'asc')
            ->orderBy('checked_in_at', 'asc');

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        } else {
            // Default: show waiting and in_consultation
            $query->whereIn('status', ['checked_in', 'waiting', 'in_consultation']);
        }

        // Filter by doctor
        if ($request->has('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }

        // Filter by priority
        if ($request->has('priority')) {
            $query->where('priority', $request->priority);
        }

        $waitingRoomEntries = $query->get();

        // Calculate statistics
        $stats = [
            'waiting' => WaitingRoom::whereHas('appointment', function ($q) use ($today) {
                $q->whereDate('appointment_date', $today);
            })
                ->whereIn('status', ['checked_in', 'waiting'])
                ->count(),
            'in_consultation' => WaitingRoom::whereHas('appointment', function ($q) use ($today) {
                $q->whereDate('appointment_date', $today);
            })
                ->where('status', 'in_consultation')
                ->count(),
            'completed' => WaitingRoom::whereHas('appointment', function ($q) use ($today) {
                $q->whereDate('appointment_date', $today);
            })
                ->where('status', 'completed')
                ->count(),
            'total' => WaitingRoom::whereHas('appointment', function ($q) use ($today) {
                $q->whereDate('appointment_date', $today);
            })
                ->count(),
            'urgent' => WaitingRoom::whereHas('appointment', function ($q) use ($today) {
                $q->whereDate('appointment_date', $today);
            })
                ->where('priority', 'urgent')
                ->whereIn('status', ['checked_in', 'waiting'])
                ->count(),
            'high' => WaitingRoom::whereHas('appointment', function ($q) use ($today) {
                $q->whereDate('appointment_date', $today);
            })
                ->where('priority', 'high')
                ->whereIn('status', ['checked_in', 'waiting'])
                ->count(),
        ];

        // Calculate average waiting time
        $completedToday = WaitingRoom::whereHas('appointment', function ($q) use ($today) {
            $q->whereDate('appointment_date', $today);
        })
            ->where('status', 'completed')
            ->whereNotNull('wait_time_minutes')
            ->get();

        $stats['avg_waiting_time'] = $completedToday->count() > 0
            ? round($completedToday->avg('wait_time_minutes'))
            : 0;

        return Inertia::render('Admin/WaitingRoom/Index', [
            'waitingRoomEntries' => $waitingRoomEntries,
            'stats' => $stats,
            'filters' => $request->only(['status', 'doctor_id', 'priority']),
        ]);
    }

    public function checkIn(Request $request, Appointment $appointment)
    {
        if ($appointment->status !== 'confirmed') {
            return redirect()
                ->route('admin.waiting-room.index')
                ->with('error', 'Seuls les rendez-vous confirmés peuvent être enregistrés.');
        }

        $validated = $request->validate([
            'priority' => 'nullable|in:low,normal,high,urgent',
            'patient_notes' => 'nullable|string|max:500',
            'is_urgent' => 'nullable|boolean',
        ]);

        // Create waiting room entry
        $maxQueuePosition = WaitingRoom::whereHas('appointment', function ($q) {
            $q->whereDate('appointment_date', today());
        })->max('queue_position') ?? 0;

        // Determine priority
        $priority = $validated['priority'] ?? 'normal';
        $isUrgent = $validated['is_urgent'] ?? false;

        // If marked as urgent, set priority to urgent
        if ($isUrgent) {
            $priority = 'urgent';
        }

        $waitingRoom = WaitingRoom::create([
            'appointment_id' => $appointment->id,
            'patient_id' => $appointment->patient_id,
            'doctor_id' => $appointment->doctor_id ?? $appointment->user_id, // Fallback to user_id if doctor_id not set
            'status' => 'checked_in',
            'checked_in_at' => now(),
            'queue_position' => $maxQueuePosition + 1,
            'checkin_method' => 'receptionist',
            'checked_in_by' => auth()->id(),
            'priority' => $priority,
            'is_urgent' => $isUrgent,
            'patient_notes' => $validated['patient_notes'] ?? null,
        ]);

        // Update appointment status
        $appointment->update([
            'status' => 'checked_in',
        ]);

        // Load relationships for broadcast
        $waitingRoom->load(['patient.user', 'doctor.user', 'appointment']);

        // Broadcast patient checked in event
        broadcast(new PatientCheckedIn(
            $waitingRoom,
            $appointment->patient->user->name,
            $priority
        ))->toOthers();

        // Broadcast waiting room updated event
        $this->broadcastWaitingRoomUpdate();

        return redirect()
            ->route('admin.waiting-room.index')
            ->with('success', 'Patient enregistré dans la salle d\'attente.');
    }

    public function callPatient(Appointment $appointment)
    {
        if (! in_array($appointment->status, ['checked_in', 'waiting'])) {
            return redirect()
                ->route('admin.waiting-room.index')
                ->with('error', 'Ce patient ne peut pas être appelé.');
        }

        // Update waiting room entry
        $waitingRoom = WaitingRoom::where('appointment_id', $appointment->id)->first();

        if ($waitingRoom) {
            $waitTime = $waitingRoom->checked_in_at->diffInMinutes(now());

            $waitingRoom->update([
                'status' => 'in_consultation',
                'called_at' => now(),
                'consultation_started_at' => now(),
                'wait_time_minutes' => $waitTime,
                'called_by_staff' => auth()->id(),
            ]);

            // Load relationships for broadcast
            $waitingRoom->load(['patient.user', 'doctor.user']);

            // Broadcast patient called event
            broadcast(new PatientCalled(
                $waitingRoom,
                $appointment->patient->user->name,
                'Dr. '.$waitingRoom->doctor->user->name
            ))->toOthers();

            // Broadcast waiting room updated event
            $this->broadcastWaitingRoomUpdate();
        }

        // Update appointment status
        $appointment->update([
            'status' => 'in_consultation',
        ]);

        return redirect()
            ->route('admin.waiting-room.index')
            ->with('success', 'Patient appelé pour consultation.');
    }

    public function completeConsultation(Request $request, Appointment $appointment)
    {
        if ($appointment->status !== 'in_consultation') {
            return redirect()
                ->route('admin.waiting-room.index')
                ->with('error', 'Cette consultation n\'est pas en cours.');
        }

        $validated = $request->validate([
            'notes' => 'nullable|string',
        ]);

        // Update waiting room entry
        $waitingRoom = WaitingRoom::where('appointment_id', $appointment->id)->first();

        if ($waitingRoom && $waitingRoom->consultation_started_at) {
            $consultationDuration = $waitingRoom->consultation_started_at->diffInMinutes(now());

            $waitingRoom->update([
                'status' => 'completed',
                'consultation_ended_at' => now(),
                'consultation_duration_minutes' => $consultationDuration,
                'staff_notes' => $validated['notes'] ?? $waitingRoom->staff_notes,
            ]);
        }

        // Update appointment
        $appointment->update([
            'status' => 'completed',
            'notes' => $validated['notes'] ?? $appointment->notes,
        ]);

        // Broadcast waiting room updated event
        $this->broadcastWaitingRoomUpdate();

        return redirect()
            ->route('admin.waiting-room.index')
            ->with('success', 'Consultation terminée.');
    }

    public function noShow(Appointment $appointment)
    {
        if (! in_array($appointment->status, ['confirmed', 'checked_in', 'waiting'])) {
            return redirect()
                ->route('admin.waiting-room.index')
                ->with('error', 'Impossible de marquer ce rendez-vous comme absent.');
        }

        // Update waiting room entry if exists
        $waitingRoom = WaitingRoom::where('appointment_id', $appointment->id)->first();
        if ($waitingRoom) {
            $waitingRoom->update([
                'status' => 'no_show',
            ]);
        }

        // Update appointment
        $appointment->update([
            'status' => 'no_show',
        ]);

        // Broadcast waiting room updated event
        $this->broadcastWaitingRoomUpdate();

        return redirect()
            ->route('admin.waiting-room.index')
            ->with('success', 'Patient marqué comme absent.');
    }

    public function updateQueue(Request $request)
    {
        $validated = $request->validate([
            'entries' => 'required|array',
            'entries.*.id' => 'required|exists:waiting_rooms,id',
            'entries.*.queue_position' => 'required|integer|min:1',
        ]);

        foreach ($validated['entries'] as $entryData) {
            WaitingRoom::where('id', $entryData['id'])->update([
                'queue_position' => $entryData['queue_position'],
            ]);
        }

        return redirect()
            ->route('admin.waiting-room.index')
            ->with('success', 'Ordre de la file d\'attente mis à jour.');
    }

    public function updatePriority(Request $request, WaitingRoom $waitingRoom)
    {
        $validated = $request->validate([
            'priority' => 'required|in:low,normal,high,urgent',
            'patient_notes' => 'nullable|string|max:500',
        ]);

        // Update priority
        $waitingRoom->update([
            'priority' => $validated['priority'],
            'is_urgent' => $validated['priority'] === 'urgent',
            'patient_notes' => $validated['patient_notes'] ?? $waitingRoom->patient_notes,
        ]);

        // If upgraded to urgent, notify staff
        if ($validated['priority'] === 'urgent') {
            // TODO: Send notification to medical staff
        }

        return redirect()
            ->route('admin.waiting-room.index')
            ->with('success', 'Priorité mise à jour.');
    }

    public function callNextPatient(Request $request)
    {
        $validated = $request->validate([
            'doctor_id' => 'nullable|exists:doctors,id',
        ]);

        $today = now()->toDateString();

        // Get next patient by priority
        $query = WaitingRoom::with(['appointment', 'patient.user', 'doctor.user'])
            ->whereHas('appointment', function ($q) use ($today) {
                $q->whereDate('appointment_date', $today);
            })
            ->whereIn('status', ['checked_in', 'waiting'])
            ->orderByRaw("CASE
                WHEN priority = 'urgent' THEN 1
                WHEN priority = 'high' THEN 2
                WHEN priority = 'normal' THEN 3
                WHEN priority = 'low' THEN 4
                ELSE 5
            END")
            ->orderBy('queue_position', 'asc')
            ->orderBy('checked_in_at', 'asc');

        // Filter by doctor if specified
        if (isset($validated['doctor_id'])) {
            $query->where('doctor_id', $validated['doctor_id']);
        }

        $nextPatient = $query->first();

        if (! $nextPatient) {
            return redirect()
                ->route('admin.waiting-room.index')
                ->with('error', 'Aucun patient en attente.');
        }

        // Call the patient
        $waitTime = $nextPatient->checked_in_at->diffInMinutes(now());

        $nextPatient->update([
            'status' => 'in_consultation',
            'called_at' => now(),
            'consultation_started_at' => now(),
            'wait_time_minutes' => $waitTime,
            'called_by_staff' => auth()->id(),
        ]);

        // Update appointment status
        $nextPatient->appointment->update([
            'status' => 'in_consultation',
        ]);

        // Broadcast patient called event
        broadcast(new PatientCalled(
            $nextPatient,
            $nextPatient->patient->user->name,
            'Dr. '.$nextPatient->doctor->user->name
        ))->toOthers();

        // Broadcast waiting room updated event
        $this->broadcastWaitingRoomUpdate();

        return redirect()
            ->route('admin.waiting-room.index')
            ->with('success', 'Prochain patient appelé : '.$nextPatient->patient->user->name);
    }

    public function display()
    {
        // Public display for waiting room (no authentication required)
        $today = now()->toDateString();

        $waiting = WaitingRoom::with(['appointment.timeSlot', 'patient.user', 'doctor.user'])
            ->whereHas('appointment', function ($q) use ($today) {
                $q->whereDate('appointment_date', $today);
            })
            ->whereIn('status', ['checked_in', 'waiting'])
            ->orderBy('queue_position', 'asc')
            ->orderBy('checked_in_at', 'asc')
            ->get()
            ->map(function ($entry) {
                // Anonymize patient names for privacy
                return [
                    'id' => $entry->id,
                    'patient_initials' => $this->getInitials($entry->patient->user->name),
                    'doctor_name' => 'Dr. '.$entry->doctor->user->name,
                    'queue_position' => $entry->queue_position,
                    'estimated_time' => $entry->appointment->timeSlot?->start_time ?? null,
                ];
            });

        $inConsultation = WaitingRoom::with(['appointment', 'patient.user', 'doctor.user'])
            ->whereHas('appointment', function ($q) use ($today) {
                $q->whereDate('appointment_date', $today);
            })
            ->where('status', 'in_consultation')
            ->get()
            ->map(function ($entry) {
                return [
                    'id' => $entry->id,
                    'patient_initials' => $this->getInitials($entry->patient->user->name),
                    'doctor_name' => 'Dr. '.$entry->doctor->user->name,
                ];
            });

        return Inertia::render('Public/WaitingRoomDisplay', [
            'waiting' => $waiting,
            'in_consultation' => $inConsultation,
            'current_time' => now()->format('H:i'),
        ]);
    }

    private function getInitials(string $name): string
    {
        $parts = explode(' ', $name);
        $initials = '';

        foreach ($parts as $part) {
            if (! empty($part)) {
                $initials .= strtoupper(substr($part, 0, 1)).'.';
            }
        }

        return $initials;
    }

    /**
     * Broadcast waiting room update to all connected clients
     */
    private function broadcastWaitingRoomUpdate(): void
    {
        $today = now()->toDateString();

        // Get all waiting room entries
        $entries = WaitingRoom::with(['appointment.timeSlot', 'patient.user', 'doctor.user'])
            ->whereHas('appointment', function ($q) use ($today) {
                $q->whereDate('appointment_date', $today);
            })
            ->whereIn('status', ['checked_in', 'waiting', 'in_consultation'])
            ->orderByRaw("CASE
                WHEN priority = 'urgent' THEN 1
                WHEN priority = 'high' THEN 2
                WHEN priority = 'normal' THEN 3
                WHEN priority = 'low' THEN 4
                ELSE 5
            END")
            ->orderBy('queue_position', 'asc')
            ->orderBy('checked_in_at', 'asc')
            ->get()
            ->toArray();

        // Calculate statistics
        $stats = [
            'waiting' => WaitingRoom::whereHas('appointment', function ($q) use ($today) {
                $q->whereDate('appointment_date', $today);
            })
                ->whereIn('status', ['checked_in', 'waiting'])
                ->count(),
            'in_consultation' => WaitingRoom::whereHas('appointment', function ($q) use ($today) {
                $q->whereDate('appointment_date', $today);
            })
                ->where('status', 'in_consultation')
                ->count(),
            'completed' => WaitingRoom::whereHas('appointment', function ($q) use ($today) {
                $q->whereDate('appointment_date', $today);
            })
                ->where('status', 'completed')
                ->count(),
            'total' => WaitingRoom::whereHas('appointment', function ($q) use ($today) {
                $q->whereDate('appointment_date', $today);
            })
                ->count(),
            'urgent' => WaitingRoom::whereHas('appointment', function ($q) use ($today) {
                $q->whereDate('appointment_date', $today);
            })
                ->where('priority', 'urgent')
                ->whereIn('status', ['checked_in', 'waiting'])
                ->count(),
        ];

        // Broadcast update
        broadcast(new WaitingRoomUpdated($stats, $entries))->toOthers();
    }

    public function stats(Request $request)
    {
        $startDate = $request->get('start_date', now()->subDays(30)->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        $waitingRooms = WaitingRoom::whereHas('appointment', function ($q) use ($startDate, $endDate) {
            $q->whereBetween('appointment_date', [$startDate, $endDate]);
        })
            ->whereNotNull('wait_time_minutes')
            ->get();

        // Calculate waiting times
        $waitingTimes = $waitingRooms->pluck('wait_time_minutes')->toArray();

        // Calculate consultation times
        $consultationTimes = $waitingRooms
            ->whereNotNull('consultation_duration_minutes')
            ->pluck('consultation_duration_minutes')
            ->toArray();

        // Count no shows
        $noShows = WaitingRoom::whereHas('appointment', function ($q) use ($startDate, $endDate) {
            $q->whereBetween('appointment_date', [$startDate, $endDate]);
        })
            ->where('status', 'no_show')
            ->count();

        $stats = [
            'total_patients' => $waitingRooms->count(),
            'avg_waiting_time' => count($waitingTimes) > 0 ? round(array_sum($waitingTimes) / count($waitingTimes)) : 0,
            'max_waiting_time' => count($waitingTimes) > 0 ? max($waitingTimes) : 0,
            'min_waiting_time' => count($waitingTimes) > 0 ? min($waitingTimes) : 0,
            'avg_consultation_time' => count($consultationTimes) > 0 ? round(array_sum($consultationTimes) / count($consultationTimes)) : 0,
            'no_shows' => $noShows,
        ];

        return response()->json($stats);
    }
}
