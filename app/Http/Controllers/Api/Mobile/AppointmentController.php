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
        $appointmentDateTime = $validated['appointment_date'] . ' ' . $validated['appointment_time'];
        $existingAppointment = Appointment::where('doctor_id', $validated['doctor_id'])
            ->where('appointment_date', $validated['appointment_date'])
            ->where('appointment_time', $validated['appointment_time'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->exists();

        if ($existingAppointment) {
            return response()->json([
                'success' => false,
                'message' => 'Ce créneau horaire n\'est pas disponible',
            ], 422);
        }

        $appointment = Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $validated['doctor_id'],
            'appointment_date' => $validated['appointment_date'],
            'appointment_time' => $validated['appointment_time'],
            'reason' => $validated['reason'],
            'is_first_visit' => $validated['is_first_visit'] ?? false,
            'status' => 'pending',
            'appointment_reference_number' => 'RDV-' . strtoupper(Str::random(10)),
        ]);

        $appointment->load(['doctor.user']);

        return response()->json([
            'success' => true,
            'message' => 'Rendez-vous créé avec succès',
            'data' => $appointment,
        ], 201);
    }

    public function show(Request $request, int $id)
    {
        $patient = $request->user()->patient;

        $appointment = Appointment::with(['doctor.user', 'patient.user', 'medicalRecords', 'prescriptions'])
            ->where('patient_id', $patient->id)
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $appointment,
        ]);
    }

    public function cancel(Request $request, int $id)
    {
        $patient = $request->user()->patient;

        $appointment = Appointment::where('patient_id', $patient->id)
            ->findOrFail($id);

        if (!in_array($appointment->status, ['pending', 'confirmed'])) {
            return response()->json([
                'success' => false,
                'message' => 'Ce rendez-vous ne peut pas être annulé',
            ], 422);
        }

        // Check if appointment is within 24 hours
        $appointmentDateTime = \Carbon\Carbon::parse($appointment->appointment_date . ' ' . $appointment->appointment_time);
        if ($appointmentDateTime->diffInHours(now()) < 24) {
            return response()->json([
                'success' => false,
                'message' => 'Les rendez-vous ne peuvent être annulés que 24h à l\'avance',
            ], 422);
        }

        $appointment->update([
            'status' => 'cancelled',
            'cancellation_reason' => $request->reason ?? 'Annulé par le patient',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Rendez-vous annulé avec succès',
            'data' => $appointment,
        ]);
    }

    public function availableSlots(Request $request)
    {
        $validated = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'date' => 'required|date|after_or_equal:today',
        ]);

        $doctor = Doctor::findOrFail($validated['doctor_id']);

        // Get time slots for the doctor
        $timeSlots = TimeSlot::where('doctor_id', $doctor->id)
            ->where('day_of_week', \Carbon\Carbon::parse($validated['date'])->dayOfWeek)
            ->where('is_available', true)
            ->get();

        // Get booked appointments for the date
        $bookedSlots = Appointment::where('doctor_id', $doctor->id)
            ->where('appointment_date', $validated['date'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->pluck('appointment_time')
            ->toArray();

        $availableSlots = [];
        foreach ($timeSlots as $slot) {
            $startTime = \Carbon\Carbon::parse($slot->start_time);
            $endTime = \Carbon\Carbon::parse($slot->end_time);

            while ($startTime < $endTime) {
                $timeString = $startTime->format('H:i');
                if (!in_array($timeString, $bookedSlots)) {
                    $availableSlots[] = [
                        'time' => $timeString,
                        'formatted' => $startTime->format('H:i'),
                    ];
                }
                $startTime->addMinutes(30); // 30 min slots
            }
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
