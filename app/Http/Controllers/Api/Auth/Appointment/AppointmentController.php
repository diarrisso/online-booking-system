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
use App\Models\TimeSlot;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Random\RandomException;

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
            // Extraire les données du premier élément si nécessaire
            $data = $request->has(0) ? $request->get(0) : $request->all();

            // Valider avec les données extraites
            $rules = [
                'firstName' => 'required|string|max:255',
                'lastname' => 'required|string|max:255',
                'gendre' => ['required', 'string', Rule::in(Gender::values())],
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

            $validator = \Illuminate\Support\Facades\Validator::make($data, $rules);

            if ($validator->fails()) {
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput();
            }

            /// il faut mettre le creneau occuper dans la tabe de crenaeau
            /// et crere le patient aussi ety siu c'est c'est  il les donne comme lastNAME ET Autre il faut les faire un neau patient rattacher a  un user sinon crerer.
            ///
            ///
            ///
            ///
            $validated = $validator->validated();

            $referenceNumber = 'APT-' . random_int(100000, 999999);

            Appointment::create([
                'note' => $validated['message'] ?? null,
                'insurance_id' => $validated['insurance'],
                'appointment_type_id' => $validated['appointmentType'],
                'appointment_date' => $validated['date'],
                'time_slot_id' => $validated['slot']['id'],
                'formatted_date' => $validated['date'] . ' ' . $data['slot']['time'], // Utiliser $data ici
                'status' => 'ausstehend',
                'is_first_visit' => true,
                'patient_id' => 1,
                'user_id' => $validated['user_id'] ?? 1,
                'reference_number' => $referenceNumber,
            ]);

            return redirect()->back()
                ->with('toast', [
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
}
