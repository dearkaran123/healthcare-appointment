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

class PatientController extends Controller
{
    public function allPatient()
    {	
		$query = Patients::query()->orderBy('id', 'desc');
		
		return response()->json($query->paginate(10), 201);
    }
	
	public function appointments(Request $request, Patients $patient)
    {
        $appointments = Appointments::with(['doctors'])
            ->where('patient_id', $patient->id)
            ->orderBy('appointment_date', 'desc')
            ->paginate(10);

        return response()->json([
            'status' => true,
            'patient' => [
                'id'   => $patient->id,
                'name' => $patient->name,
            ],
            'appointments' => $appointments
        ], 200);
    }
}

?>