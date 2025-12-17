<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'doctor' => [
                'id' => optional($this->doctors)->id,
                'name' => optional($this->doctors)->name,
            ],
            'patient' => [
                'id' => optional($this->patients)->id,
                'name' => optional($this->patients)->name,
            ],
            'appointment_date' => $this->appointment_date,
            'status' => $this->status,
            'notes' => $this->notes,
            'created_at' => optional($this->created_at)->toDateTimeString(),
        ];
    }
}
