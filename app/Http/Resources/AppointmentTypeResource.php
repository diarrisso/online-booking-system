<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentTypeResource extends JsonResource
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
            'name' =>  $this->name,

            'pivot' => $this->whenPivotLoaded('insurance_appointment_type', function () {
                return [
                    'is_covered' => (bool) $this->pivot->is_covered,
                    'coverage_percentage' => $this->pivot->coverage_percentage,
                    'patient_cost' => $this->pivot->patient_cost,
                    'notes' => $this->pivot->notes,
                ];
            }),
        ];
    }
}
