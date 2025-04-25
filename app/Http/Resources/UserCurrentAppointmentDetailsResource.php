<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserCurrentAppointmentDetailsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'date' => $this->date,
            'time' => $this->time,
            'status' => $this->status,
            'formatted_date' => Carbon::parse($this->appointment_date)->translatedFormat('l, d. F Y'),
            'doctor' => new DoctorResource($this->whenLoaded('doctor')),
            'insurance' => new InsuranceResource($this->whenLoaded('insurance')),
            'appointmentType' => new AppointmentTypeResource($this->whenLoaded('appointmentType')),

        ];
    }
}