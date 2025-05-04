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
            'time' => new TimeSlotResource($this->whenLoaded('timeSlot')),
            'status' => $this->status,
            'insurance' => new InsuranceResource($this->whenLoaded('insurance')),
            'appointmentType' => new AppointmentTypeResource($this->whenLoaded('appointmentType')),
        ];
    }
}
