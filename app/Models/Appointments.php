<?php

namespace App\Models;

use App\Models\Doctors;
use App\Models\Patients;
use App\User;
use Illuminate\Database\Eloquent\Model;

class Appointments extends Model
{
	const STATUS_PENDING   = 'pending';
    const STATUS_CONFIRMED = 'confirmed';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';
	
    protected $fillable = [
        'id',
        'doctor_id',
        'patient_id',
        'appointment_date',
        'status',
        'notes',
    ];

    public function doctors()
    {
        return $this->belongsTo(Doctors::class, 'doctor_id');
    }

    public function patients()
    {
        return $this->belongsTo(Patients::class, 'patient_id');
    }
	
	public function canBeCancelled(): bool
	{
		return now()->diffInHours(
			Carbon::parse($this->appointment_date),
			false
		) >= 24;
	}
}
