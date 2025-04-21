<?php

namespace App\Http\Controllers\Api\Auth\Appointment;

use App\Http\Controllers\Controller;
use App\Http\Resources\AppointmentTypeResource;
use App\Models\Insurance;

class InsuranceController extends Controller
{

    public function getAppointmentTypesByInsurance(Insurance $insurance): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {

            $appointmentType = $insurance->appointmentTypes;

        return  AppointmentTypeResource::collection($appointmentType);
    }

    public function getCoveredAppointmentTypes(Insurance $insurance)
    {
        $coveredTypes = $this->getCoveredAppointmentTypes($insurance);

        return AppointmentTypeResource::collection($coveredTypes);

    }
}
