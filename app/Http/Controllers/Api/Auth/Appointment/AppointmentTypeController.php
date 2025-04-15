<?php

namespace App\Http\Controllers\Api\Auth\Appointment;

use App\Http\Controllers\Controller;
use App\Models\Insurance;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AppointmentTypeController extends Controller
{
    public function index(): void
    {

    }

    public function getByInsurance(Request $request, $insuranceId): JsonResponse
    {


        $insurance = Insurance::findOrFail($insuranceId);

        $coveredTypes = $insurance->appointmentTypes()
            ->wherePivot('is_covered', true)
            ->withPivot('is_covered', 'coverage_percentage', 'patient_cost')
            ->get();

        $notCoveredTypes = $insurance->appointmentTypes()
            ->wherePivot('is_covered', false)
            ->withPivot('is_covered', 'coverage_percentage', 'patient_cost')
            ->get();

        $allAppointmentTypes = $coveredTypes->concat($notCoveredTypes);

        return response()->json($allAppointmentTypes);
    }
}
