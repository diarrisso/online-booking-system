<?php

namespace App\Http\Controllers\Api\Auth\Appointment;

use App\Enums\Gender;
use App\Events\AppointmentCompleted;
use App\Http\Controllers\Controller;
use App\Http\Resources\AppointmentTypeResource;
use App\Http\Resources\DoctorResource;
use App\Http\Resources\InsuranceResource;
use App\Models\AppointmentRequest;
use App\Models\AppointmentType;
use App\Models\Doctor;
use App\Models\Insurance;
use App\Models\TimeSlot;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use mysql_xdevapi\Exception;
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
    public function store(Request $request): ?\Illuminate\Http\RedirectResponse
    {
        if (is_string($request->getContent()) && json_validate($request->getContent())) {
            $data = json_decode($request->getContent(), true, 512, JSON_THROW_ON_ERROR);
            $request = new Request($data);
        }

     try {

         $validated = $request->validate([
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
             'slot' => 'required|array',
             'slot.time' => 'required|string',
         ]);

         $referenceNumber = 'APT-' . random_int(100000, 999999);

         $slotTime = $request->input('slot.time');
         if (str_contains($slotTime, ' Uhr')) {
             $slotTime = str_replace(' Uhr', '', $slotTime);
         }

          AppointmentRequest::create([
             'first_name' => $validated['firstName'],
             'last_name' => $validated['lastname'],
             'gender' => $validated['gendre'],
             'birth_date' => $validated['birthDate'],
             'email' => $validated['email'],
             'phone' => $validated['phone'],
             'message' => $validated['message'],
             'insurance_type' => $validated['insurance'],
             'appointment_type_id' => $validated['appointmentType'],
             'doctor_id' => $validated['doctor'],
             'appointment_date' => $validated['date'],
             'appointment_time' => $slotTime,
             'formatted_date' => $validated['date'] . ' ' . $slotTime,
             'status' => 'ausstehend',
             'reference_number' => $referenceNumber,
         ]);

         return redirect()->back()
             ->with('toast', [
                 'type' => 'success',
                 'title' => 'Success',
                 'message' => 'Your appointment has been successfully created.',
                 'data' => ['references' => $referenceNumber],

             ]);
     } catch (QueryException $exception) {
            return  redirect()->back()->with('toast', [
                'type' => 'error',
                'title' => 'Database Error',
                'message' => 'An error occurred while saving the appointment: ' . $exception->getMessage()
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
