<?php

namespace App\Http\Controllers;

use App\Models\Patients;
use App\Models\Doctors;
use App\Models\Appointments;

use Illuminate\Http\Request;
use DateTime;
use URL;
use Illuminate\Support\Facades\File; 
use \Cache;
use Carbon\Carbon;
use DateTimeZone, DB;
use Illuminate\Validation\Rule;
use App\Mail\AppointmentConfirmedMail;
use Illuminate\Support\Facades\Mail;
use App\Http\Resources\AppointmentResource;

class AppointmentsController extends Controller
{
	public function index(Request $request)
    {
        $appointments = Appointments::with(['doctors', 'patients'])
            ->orderBy('appointment_date', 'desc')
            ->paginate(10);

        return AppointmentResource::collection($appointments);
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'patient_id' => 'required|exists:patients,id',
            'appointment_date' => 'required|date|after:now',
            'notes' => 'nullable|string'
        ]);

        // Double booking prevention
        if (Appointments::where('doctor_id',$data['doctor_id'])
            ->where('appointment_date',$data['appointment_date'])->exists()) {
            return response()->json(['message'=>'Doctor already booked'], 409);
        }

        $appointment = Appointments::create($data);
		return response()->json($appointment, 201);
    }

    public function show(Appointments $appointment)
    {
		return response()->json($appointment, 201);
    }
	
	public function update(Request $request, Appointments $appointment) {
		$data = $request->validate([
			'doctor_id'        => 'required|exists:doctors,id',
			'patient_id'       => 'required|exists:patients,id',
			'appointment_date' => 'required|date|after:now',
			'notes'            => 'nullable|string',
		]);

		$exists = Appointments::where('doctor_id', $data['doctor_id'])
			->where('appointment_date', $data['appointment_date'])
			->where('id', '!=', $appointment->id)
			->exists();

		if ($exists) {
			return response()->json([
				'message' => 'Doctor already booked for this time'
			], 409);
		}

		$appointment->update($data);
		

		return response()->json($appointment, 201);
	}

    public function destroy(Appointments $appointment)
    {
        if (now()->diffInHours($appointment->appointment_date, false) < 24) {
            return response()->json(['message'=>'Cannot cancel within 24 hours'], 422);
        }

        $appointment->update(['status'=>'cancelled']);
		
		return response()->json([
			'status'  => true,
			'message' => 'Appointment deleted successfully'
		], 200);
        //return response()->json(null, 204);
    }
	
	public function updateStatus(Request $request, $appointment)
{
		$appointment = Appointments::find($appointment);
		//echo '<pre>';print_r($appointment);die;
		$data = $request->validate([
			'status' => [
				'required',
				Rule::in([
					Appointments::STATUS_PENDING,
					Appointments::STATUS_CONFIRMED,
					Appointments::STATUS_COMPLETED,
					Appointments::STATUS_CANCELLED,
				])
			]
		]);

		
		
		if($appointment) {
		
			$current = $appointment->status;
			$next    = $data['status'];
			
			if (!$this->isValidTransition($current, $next)) {
				return response()->json([
					'status'  => false,
					'message' => "Invalid status transition from {$current} to {$next}"
				], 422);
			}
			
			if ($next === Appointments::STATUS_CANCELLED) {

				$hoursLeft = Carbon::now()->diffInHours(Carbon::parse($appointment->appointment_date), false);

				//if ($hoursLeft < 24) {
				if ($next === Appointments::STATUS_CANCELLED && !$appointment->canBeCancelled()) {
					return response()->json([
						'status'  => false,
						'message' => 'Appointments can only be cancelled at least 24 hours before the scheduled time.'
					], 422);
				}
			}

			$appointment->update(['status' => $next]);
			
			if ($next === Appointments::STATUS_CONFIRMED) {
				Mail::to($appointment->patients->email)->send(new AppointmentConfirmedMail($appointment));
			}

			return response()->json([
				'status'  => true,
				'message' => "Appointment status updated to {$next}",
				'data'    => $appointment
			], 200);
		} else {
			return response()->json([
				'status'  => false,
				'message' => "Appointment not found"
			], 404);
		}
	}
	
	private function isValidTransition(string $from, string $to): bool {
		$map = [
			Appointments::STATUS_PENDING => [
				Appointments::STATUS_CONFIRMED,
				Appointments::STATUS_CANCELLED,
			],
			Appointments::STATUS_CONFIRMED => [
				Appointments::STATUS_COMPLETED,
				Appointments::STATUS_CANCELLED,
			],
			Appointments::STATUS_COMPLETED => [],
			Appointments::STATUS_CANCELLED => [],
		];

		return in_array($to, $map[$from] ?? [], true);
	}
}

?>