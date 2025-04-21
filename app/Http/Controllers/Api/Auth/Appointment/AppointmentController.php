<?php

namespace App\Http\Controllers\Api\Auth\Appointment;

use App\Events\AppointmentCompleted;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Resources\AppointmentTypeResource;
use App\Http\Resources\DoctorResource;
use App\Http\Resources\InsuranceResource;
use App\Mail\AppointmentConfirmationMail;
use App\Models\Appointment;
use App\Models\AppointmentType;
use App\Models\Doctor;
use App\Models\Insurance;
use App\Models\Patient;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;
use Inertia\Response;
use LaravelIdea\Helper\App\Models\_IH_Patient_C;
use Random\RandomException;
use RuntimeException;
use Throwable;


class AppointmentController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(): Response
    {
        return Inertia::render('auth/appointments/AppointmentIndex');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {

        return Inertia::render('auth/appointments/AppointmentBookingCreate', [
            'doctors' => DoctorResource::collection(Doctor::all()),
            'insurances' => InsuranceResource::collection(Insurance::all()),
            'appointmentTypes' => AppointmentTypeResource::collection(AppointmentType::all())
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * @throws \JsonException
     * @throws RandomException
     * @throws Throwable
     * @throws Throwable
     * @throws Exception
     */
    public function store(StoreAppointmentRequest $request): JsonResponse
    {

        $validated = $request->validated();

        try {

            DB::beginTransaction();
            $slotId = $validated['slot']['id'];
            $timeSlot = TimeSlot::lockForUpdate()->findOrFail($slotId);

            if (!$timeSlot->is_available) {
                throw new RuntimeException('This time slot is already reserved');
            }

            $patient = !empty($validated['email']) ? $this->createPatient($validated) : Patient::findOrFail($validated['user']['id']);
            $isFirstVisit = !Appointment::where('patient_id', $patient->id)->exists();
            $appointment = $this->createAppointment($validated, $isFirstVisit, $patient);

            $timeSlot->update([
                'is_available' => false,
                'updated_at' => now()
            ]);

            $appointment->generateConfirmAppointmentToken();
            Mail::to(Auth::user())->send(new AppointmentConfirmationMail($appointment));
            DB::commit();

            return response()->json([
                'message' => 'Appointment created successfully',
                'appointment' => $appointment
            ], 201);

        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Error creating appointment',
                'error' => $e->getMessage()
            ], 500);
        }

    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function getDoctorDateSlots(Request $request): JsonResponse
    {
        $doctorId = $request->doctorId;
        $date = $request->date;


        $request->validate([
            'doctorId' => 'required|exists:doctors,id',
            'date' => 'required|date_format:Y-m-d'
        ]);

        $slots = TimeSlot::where('doctor_id', $doctorId)
            ->where('date', $date)
            ->where('is_available', true)
            ->whereNotNull('start_time')
            ->get();


        if ($slots->isEmpty()) {
            return response()->json([]);
        }


        $formattedSlots = $slots->map(function($slot) {
            return [
                'id' => $slot->id,
                'time' => Carbon::parse($slot->start_time)->format('H:i') . ' Uhr',
                'doctor' => $slot->doctor->full_name,
                'date' =>  Carbon::parse($slot->date)->format('Y-m-d')
            ];
        });

        return response()->json($formattedSlots);
    }


    public function updateStatus(Request $request, AppointmentRequest $appointmentRequest): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:ausstehend,bestätigt,abgesagt,abgeschlossen',
        ]);

        $appointmentRequest->update([
            'status' => $validated['status']
        ]);

        if ($validated['status'] === 'abgeschlossen') {

            event(new AppointmentCompleted($appointmentRequest));
        }

        return response()->json([
            'message' => 'Status updated successfully',
            'appointment_request' => $appointmentRequest
        ]);
    }

    public function checkEmailExists($email): bool
    {
        return Patient::where('email', $email)->exists();
    }

    public function isUserFamilyAdmin(): bool
    {
        $user = request()->user();

        if (!$user) {
            return false;
        }

        $patient = Patient::where('user_id', $user->id)->first();

        return $patient && $patient->relation === 'family_admin';
    }


    public function appointmentCancel($id): bool
    {

        $currentAppointment = Appointment::findOrFail($id);

        $timeSlot = TimeSlot::findOrFail($currentAppointment->time_slot_id);

        if (count($timeSlot) > 0) {
            $timeSlot->is_available = true;
        }

        return $currentAppointment->delete();

    }


    public function confirmAppointment($token): Response
    {
        $appointment = Appointment::where('appointments.confirmation_token', $token)->first();

        if (!$appointment) {
            return Inertia::render('auth/appointments/confirmationToken', [
                'message' => 'your appointment link ist invalid'
            ]);
        }

        if (!$appointment->isConfirmAppointmentValid()) {

            return Inertia::render('auth/appointments/ExpiredAtToken', [
                'message' => 'your appointment link at expired'
            ]);
        }

        $appointment->appointmentConfirm();


        return Inertia::render('auth/appointments/Confirmed', [
            'message' => 'your appointment has been successfully confirmed',
            'appointment' => $appointment
        ]);

    }

    /**
     * @param array $validated
     * @return Patient
     */
    public function createPatient(array $validated): Patient
    {
        return Patient::create([
            'first_name' => $validated['firstName'],
            'last_name' => $validated['lastname'],
            'gender' => $validated['gender'],
            'date_of_birth' => $validated['birthDate'],
            'phone' => $validated['phone'],
            'comment' => $validated['message'],
            'email' => $validated['email'],
            'user_id' => $validated['user']['id'] ?? null,
            'relation' => 'fils',
            'primary_insurance_id' => $validated['insurance'] ?? null
        ]);
    }


    /**
     * @param array $validated
     * @param bool $isFirstVisit
     * @param Patient|array|_IH_Patient_C $patient
     * @param Request $request
     * @return Appointment
     */
    public function createAppointment(array $validated, bool $isFirstVisit, Patient|array|_IH_Patient_C $patient): Appointment
    {
        return Appointment::create([
            'note' => $validated['message'] ?? null,
            'insurance_id' => $validated['insurance'],
            'appointment_type_id' => $validated['appointmentType'],
            'appointment_date' => $validated['date'],
            'time_slot_id' => $validated['slot']['id'],
            'status' => 'ausstehend',
            'is_first_visit' => $isFirstVisit ?? false,
            'patient_id' => $patient->id ?? ($validated['patient_id'] ?? null),
            'user_id' => $validated['user_id'] ?? 1,
        ]);
    }

    public function resendConfirmation(Request $request, $reference)
    {
        $appointment = Appointment::where('reference', $reference)->first();

        if (!$appointment) {
            return response()->json([
                'success' => false,
                'message' => 'Rendez-vous non trouvé'
            ], 404);
        }

        if (!$appointment->confirmation_token) {
            $appointment->confirmation_token = \Str::random(60);
            $appointment->save();
        }

        $appointment->user->notify(new AppointmentConfirmation($appointment));

        return response()->json([
            'success' => true,
            'message' => 'L\'email de confirmation a été envoyé. Veuillez vérifier votre boîte de réception.'
        ]);
    }

}


