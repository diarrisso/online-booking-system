<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TimeSlotResource extends JsonResource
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
            'time' => Carbon::parse($this->start_time)->format('H:i') . ' Uhr',
            'doctor' => $this->doctor->full_name,
            'date' =>  Carbon::parse($this->date)->format('Y-m-d')
        ];
    }
}
