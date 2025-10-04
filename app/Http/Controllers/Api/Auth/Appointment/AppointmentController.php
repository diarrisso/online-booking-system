<?php

namespace App\Http\Controllers\Api\Auth\Appointment;

use Exception;
use Throwable;
use Carbon\Carbon;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\TimeSlot;
use App\Models\Insurance;
use App\Models\Appointment;
use Illuminate\Support\Str;
use Random\RandomException;
use Illuminate\Http\Request;
use App\Models\AppointmentType;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Http\Resources\DoctorResource;
use App\Http\Resources\InsuranceResource;
use App\Mail\AppointmentConfirmationMail;
use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Resources\AppointmentTypeResource;
use LaravelIdea\Helper\App\Models\_IH_Patient_C;
use App\Http\Resources\UserCurrentAppointmentDetailsResource;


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
            'appointmentTypes' => AppointmentTypeResource::collection(AppointmentType::all()),
            'currentAppointmentDetails' => Auth::user()->currentAppointment
                ? new UserCurrentAppointmentDetailsResource(Auth::user()->currentAppointment)
                : null,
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

        Log::info('Appointment booking request', [
            'request' => $validated,
            'user_id' => Auth::id(),
        ]);

        try {

            DB::beginTransaction();
            $slotId = $validated['slot']['id'];
            $timeSlot = TimeSlot::lockForUpdate()->findOrFail($slotId);

            if (!$timeSlot->is_available) {
                throw new RuntimeException('This time slot is already reserved');
            }


        // Try to find or create patient
        $patient = !empty($validated['email'])
            ? $this->createPatient($validated)
            : Patient::where('user_id', Auth::id())
                     ->where('patients.relation', 'self')
                     ->first();

        // If no patient found, create one from authenticated user data
        if (empty($patient)) {
            $user = Auth::user();

            $patient = Patient::create([
                'first_name' => $user->name ?? 'Unknown',
                'last_name' => $user->last_name ?? '',
                'gender' => $validated['gender'] ?? 'other',
                'date_of_birth' => $validated['date_of_birth'] ?? null,
                'phone' => $validated['phone'] ?? '',
                'comment' => $validated['comment'] ?? null,
                'email' => $user->email,
                'user_id' => $user->id,
                'relation' => 'self',
                'primary_insurance_id' => $validated['insurance']['id'] ?? null
            ]);

            Log::info('Patient created from user data', [
                'patient_id' => $patient->id,
                'user_id' => $user->id
            ]);
        }

            $isFirstVisit = !Appointment::where('patient_id', $patient->id)->exists();
            $appointment = $this->createAppointment($validated, $isFirstVisit, $patient);


            Log::info('Appointment created', [
                'appointment' => $appointment,
                'patient_id' => $patient->id,
                'time_slot_id' => $slotId,
            ]);

            $timeSlot->update([
                'is_available' => false,
                'updated_at' => now()
            ]);

            $appointment->generateConfirmAppointmentToken();

            // Send confirmation email to patient
            $patientEmail = $patient->email ?? Auth::user()->email;
            Log::info('Sending appointment confirmation email', [
                'patient_email' => $patientEmail,
                'appointment_id' => $appointment->id,
            ]);

            Mail::to($patientEmail)->send(new AppointmentConfirmationMail($appointment));

            Log::info('Appointment confirmation email sent successfully', [
                'patient_email' => $patientEmail,
                'appointment_id' => $appointment->id,
            ]);
            DB::commit();

            return response()->json([
                'message' => 'Appointment created successfully',
                'appointment' => $appointment
            ], 201);

        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Error creating appointment backend',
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


    /**
     * Cancel an appointment and free up the time slot
     *
     * @param int $id Appointment ID
     * @return bool
     */
    public function appointmentCancel($id): bool
    {
        DB::beginTransaction();

        try {
            $currentAppointment = Appointment::findOrFail($id);

            // Verify user owns this appointment
            if ($currentAppointment->user_id !== Auth::id()) {
                throw new \RuntimeException('Unauthorized to cancel this appointment');
            }

            // Free up the time slot
            $timeSlot = TimeSlot::find($currentAppointment->time_slot_id);
            if ($timeSlot) {
                $timeSlot->is_available = true;
                $timeSlot->save();

                Log::info('Time slot freed after appointment cancellation', [
                    'time_slot_id' => $timeSlot->id,
                    'appointment_id' => $currentAppointment->id
                ]);
            }

            // Mark appointment as cancelled before soft delete
            $currentAppointment->status = 'cancelled';
            $currentAppointment->save();

            // Soft delete the appointment
            $deleted = $currentAppointment->delete();

            DB::commit();

            Log::info('Appointment cancelled successfully', [
                'appointment_id' => $currentAppointment->id,
                'user_id' => Auth::id()
            ]);

            return $deleted;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to cancel appointment', [
                'appointment_id' => $id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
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

       Log::info("create albums");

        return Patient::create([
            'first_name' => $validated['firstName'],
            'last_name' => $validated['lastname'],
            'gender' => $validated['gender'],
            'date_of_birth' => $validated['birthDate'],
            'phone' => $validated['phone'],
            'comment' => $validated['message'],
            'email' => $validated['email'],
            'user_id' => Auth::id() ,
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
            'user_id' => Auth::id()
        ]);
    }

    public function resendConfirmation(Request $request, $reference): JsonResponse
    {
        $appointment = Appointment::where('reference', $reference)->first();

        if (!$appointment) {
            return response()->json([
                'success' => false,
                'message' => 'appointment not fund'
            ], 404);
        }

        if (!$appointment->confirmation_token) {
            $appointment->confirmation_token = Str::random(60);
            $appointment->save();
        }

        // Send confirmation email to patient
        $patient = $appointment->patient;
        $patientEmail = $patient->email ?? $appointment->user->email;

        Mail::to($patientEmail)->send(new AppointmentConfirmationMail($appointment));

        return response()->json([
            'success' => true,
            'message' => 'The confirmation email was sent. Please check your reception box.'
        ]);

    }


    /**
     * Get current user's appointment details
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getCurrentUserAppointmentDetail(Request $request)
    {
        $userId = Auth::id();

        $appointments = Appointment::with(['patient', 'timeSlot', 'appointmentType', 'insurance'])
            ->where('user_id', $userId)
            ->orderBy('appointment_date', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'appointments' => $appointments
        ]);
    }

}