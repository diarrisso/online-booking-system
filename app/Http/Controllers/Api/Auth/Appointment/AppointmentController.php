<?php

namespace App\Http\Controllers\Api\Auth\Appointment;

use App\Enums\Gender;
use App\Events\AppointmentCompleted;
use App\Http\Controllers\Controller;
use App\Http\Resources\AppointmentTypeResource;
use App\Http\Resources\DoctorResource;
use App\Http\Resources\InsuranceResource;
use App\Models\Appointment;
use App\Models\AppointmentRequest;
use App\Models\AppointmentType;
use App\Models\Doctor;
use App\Models\Insurance;
use App\Models\Patient;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Random\RandomException;
use Validator;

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
     */
    public function store(Request $request): ?RedirectResponse
    {
        try {
            $data = $request->has(0) ? $request->get(0) : $request->all();

            $rules = [
                'firstName' => 'required|string|max:255',
                'lastname' => 'required|string|max:255',
                'gender' => ['required', 'string', Rule::in(Gender::values())],
                'birthDate' => 'required|date',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:20',
                'message' => 'nullable|string',
                'insurance' => 'required|exists:insurances,id',
                'appointmentType' => 'required|exists:appointment_types,id',
                'doctor' => 'required|exists:doctors,id',
                'date' => 'required|date|after_or_equal:today',
                'slot.id' => 'required|exists:time_slots,id',
                'patient_id' => 'nullable|exists:patients,id',
                'user_id' => 'nullable|exists:users,id',
            ];

            $validator = Validator::make($data, $rules);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $validated = $validator->validated();
            $referenceNumber = 'APT-' . random_int(100000, 999999);
            $slotId = $validated['slot']['id'];
            $timeSlot = TimeSlot::findOrFail($slotId);
            if (!$timeSlot->is_available) {

                return back()->withErrors([
                    'warning' => 'This slot time is reserved .'
                ]);
            }


            $patient = null;
            if (!empty($validated['email'])) {
                if ($this->checkEmailExists($validated['email'])) {
                    return back()->withErrors([
                        'warning' => 'This email is already in use.'
                    ]);
                }

                $patient = Patient::create([
                    'first_name' => $validated['firstName'],
                    'last_name' => $validated['lastname'],
                    'gender' => $validated['gender'],
                    'date_of_birth' => $validated['birthDate'],
                    'phone' => $validated['phone'],
                    'comment' => $validated['message'],
                    'email' => $validated['email'],
                    'user_id' => $validated['user_id'] ?? 1,
                    'relation' => 'fils',
                    'primary_insurance_id' => $validated['insurance'] ?? null
                ]);

                if (!$patient) {
                    return redirect()->back()->with('toast', [
                        'type' => 'error',
                        'title' => 'Error',
                        'message' => 'Failed to create patient record'
                    ]);
                }
            }

            if ($this->isUserFamilyAdmin()) {
                $patient->update([
                    'relation' => 'family_admin'
                ]);
            }
            $isFirstVisit = !Appointment::where('patient_id', $patient->id)->exists();

            if ($patient !== null) {

                Appointment::create([
                    'note' => $validated['message'] ?? null,
                    'insurance_id' => $validated['insurance'],
                    'appointment_type_id' => $validated['appointmentType'],
                    'appointment_date' => $validated['date'],
                    'time_slot_id' => $validated['slot']['id'],
                    'formatted_date' => $validated['date'] . ' ' . $data['slot']['time'],
                    'status' => 'ausstehend',
                    'is_first_visit' => $isFirstVisit ?? false,
                    'patient_id' => $patient->id ?? ($validated['patient_id'] ?? null),
                    'user_id' => $validated['user_id'] ?? 1,
                    'reference_number' => $referenceNumber,
                ]);

                $timeSlot->is_available = false;
                $timeSlot->updated_at = now();
                $timeSlot->save();
            }

            return redirect()->back()->with('toast', [
                    'type' => 'success',
                    'title' => 'Success',
                    'message' => 'Your appointment has been successfully created.',
                    'data' => ['references' => $referenceNumber],
            ]);

        } catch (\Exception $e) {
            return redirect()->back()->with('toast', [
                'type' => 'error',
                'title' => 'Error',
                'message' => 'An unexpected error occurred: ' . $e->getMessage()
            ]);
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

}


