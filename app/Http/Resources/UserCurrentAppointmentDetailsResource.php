<?php

namespace App\Http\Resources;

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
            'doctor' => $this->doctor->name,
            'appointmentType' => $this->appointmentType->name,
            'insurance' => $this->insurance->name,
            'date' => $this->date . '' . $this->timeSlot->time . ' Uhr',
        ];
    }
}
