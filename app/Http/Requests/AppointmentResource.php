<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'               => $this->id,
            'doctor_id'        => $this->doctor_id,
            'patient_id'       => $this->patient_id,
            'appointment_date'=> $this->appointment_date,
            'status'           => $this->status,
            'notes'            => $this->notes,
        ];
    }
}
