<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Patient;
use Illuminate\Http\Request;
use Inertia\Inertia;

class WaitingRoomController extends Controller
{
    public function index(Request $request)
    {
        // Get appointments for today
        $today = now()->toDateString();

        $query = Appointment::query()
            ->with(['patient.user', 'doctor.user'])
            ->whereDate('appointment_date', $today)
            ->orderBy('check_in_time', 'asc')
            ->orderBy('appointment_time', 'asc');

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

        $appointments = $query->get();

        // Calculate statistics
        $stats = [
            'waiting' => Appointment::whereDate('appointment_date', $today)
                ->whereIn('status', ['checked_in', 'waiting'])
                ->count(),
            'in_consultation' => Appointment::whereDate('appointment_date', $today)
                ->where('status', 'in_consultation')
                ->count(),
            'completed' => Appointment::whereDate('appointment_date', $today)
                ->where('status', 'completed')
                ->count(),
            'total' => Appointment::whereDate('appointment_date', $today)
                ->whereIn('status', ['checked_in', 'waiting', 'in_consultation', 'completed'])
                ->count(),
        ];

        // Calculate average waiting time
        $completedToday = Appointment::whereDate('appointment_date', $today)
            ->where('status', 'completed')
            ->whereNotNull('check_in_time')
            ->whereNotNull('start_time')
            ->get();

        $totalWaitingMinutes = 0;
        foreach ($completedToday as $apt) {
            if ($apt->check_in_time && $apt->start_time) {
                $checkIn = \Carbon\Carbon::parse($apt->check_in_time);
                $start = \Carbon\Carbon::parse($apt->start_time);
                $totalWaitingMinutes += $checkIn->diffInMinutes($start);
            }
        }

        $stats['avg_waiting_time'] = $completedToday->count() > 0
            ? round($totalWaitingMinutes / $completedToday->count())
            : 0;

        return Inertia::render('Admin/WaitingRoom/Index', [
            'appointments' => $appointments,
            'stats' => $stats,
            'filters' => $request->only(['status', 'doctor_id']),
        ]);
    }

    public function checkIn(Request $request, Appointment $appointment)
    {
        if ($appointment->status !== 'confirmed') {
            return redirect()
                ->route('admin.waiting-room.index')
                ->with('error', 'Seuls les rendez-vous confirmés peuvent être enregistrés.');
        }

        $appointment->update([
            'status' => 'checked_in',
            'check_in_time' => now(),
        ]);

        return redirect()
            ->route('admin.waiting-room.index')
            ->with('success', 'Patient enregistré dans la salle d\'attente.');
    }

    public function callPatient(Appointment $appointment)
    {
        if (!in_array($appointment->status, ['checked_in', 'waiting'])) {
            return redirect()
                ->route('admin.waiting-room.index')
                ->with('error', 'Ce patient ne peut pas être appelé.');
        }

        $appointment->update([
            'status' => 'in_consultation',
            'start_time' => now(),
        ]);

        // TODO: Send notification to patient (SMS/Email)
        // TODO: Update waiting room display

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

        $appointment->update([
            'status' => 'completed',
            'end_time' => now(),
            'notes' => $validated['notes'] ?? $appointment->notes,
        ]);

        return redirect()
            ->route('admin.waiting-room.index')
            ->with('success', 'Consultation terminée.');
    }

    public function noShow(Appointment $appointment)
    {
        if (!in_array($appointment->status, ['confirmed', 'checked_in', 'waiting'])) {
            return redirect()
                ->route('admin.waiting-room.index')
                ->with('error', 'Impossible de marquer ce rendez-vous comme absent.');
        }

        $appointment->update([
            'status' => 'no_show',
            'no_show_time' => now(),
        ]);

        return redirect()
            ->route('admin.waiting-room.index')
            ->with('success', 'Patient marqué comme absent.');
    }

    public function updateQueue(Request $request)
    {
        $validated = $request->validate([
            'appointments' => 'required|array',
            'appointments.*.id' => 'required|exists:appointments,id',
            'appointments.*.queue_position' => 'required|integer|min:1',
        ]);

        foreach ($validated['appointments'] as $aptData) {
            Appointment::where('id', $aptData['id'])->update([
                'queue_position' => $aptData['queue_position'],
            ]);
        }

        return redirect()
            ->route('admin.waiting-room.index')
            ->with('success', 'Ordre de la file d\'attente mis à jour.');
    }

    public function display()
    {
        // Public display for waiting room (no authentication required)
        $today = now()->toDateString();

        $waiting = Appointment::with(['patient.user', 'doctor.user'])
            ->whereDate('appointment_date', $today)
            ->whereIn('status', ['checked_in', 'waiting'])
            ->orderBy('queue_position', 'asc')
            ->orderBy('check_in_time', 'asc')
            ->get()
            ->map(function ($apt) {
                // Anonymize patient names for privacy
                return [
                    'id' => $apt->id,
                    'patient_initials' => $this->getInitials($apt->patient->user->name),
                    'doctor_name' => 'Dr. ' . $apt->doctor->user->name,
                    'queue_position' => $apt->queue_position,
                    'estimated_time' => $apt->appointment_time,
                ];
            });

        $inConsultation = Appointment::with(['patient.user', 'doctor.user'])
            ->whereDate('appointment_date', $today)
            ->where('status', 'in_consultation')
            ->get()
            ->map(function ($apt) {
                return [
                    'id' => $apt->id,
                    'patient_initials' => $this->getInitials($apt->patient->user->name),
                    'doctor_name' => 'Dr. ' . $apt->doctor->user->name,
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
            if (!empty($part)) {
                $initials .= strtoupper(substr($part, 0, 1)) . '.';
            }
        }

        return $initials;
    }

    public function stats(Request $request)
    {
        $startDate = $request->get('start_date', now()->subDays(30)->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        $appointments = Appointment::whereBetween('appointment_date', [$startDate, $endDate])
            ->whereNotNull('check_in_time')
            ->whereNotNull('start_time')
            ->get();

        // Calculate waiting times
        $waitingTimes = [];
        foreach ($appointments as $apt) {
            if ($apt->check_in_time && $apt->start_time) {
                $checkIn = \Carbon\Carbon::parse($apt->check_in_time);
                $start = \Carbon\Carbon::parse($apt->start_time);
                $waitingTimes[] = $checkIn->diffInMinutes($start);
            }
        }

        // Calculate consultation times
        $consultationTimes = [];
        foreach ($appointments as $apt) {
            if ($apt->start_time && $apt->end_time) {
                $start = \Carbon\Carbon::parse($apt->start_time);
                $end = \Carbon\Carbon::parse($apt->end_time);
                $consultationTimes[] = $start->diffInMinutes($end);
            }
        }

        $stats = [
            'total_patients' => $appointments->count(),
            'avg_waiting_time' => count($waitingTimes) > 0 ? round(array_sum($waitingTimes) / count($waitingTimes)) : 0,
            'max_waiting_time' => count($waitingTimes) > 0 ? max($waitingTimes) : 0,
            'min_waiting_time' => count($waitingTimes) > 0 ? min($waitingTimes) : 0,
            'avg_consultation_time' => count($consultationTimes) > 0 ? round(array_sum($consultationTimes) / count($consultationTimes)) : 0,
            'no_shows' => Appointment::whereBetween('appointment_date', [$startDate, $endDate])
                ->where('status', 'no_show')
                ->count(),
        ];

        return response()->json($stats);
    }
}
