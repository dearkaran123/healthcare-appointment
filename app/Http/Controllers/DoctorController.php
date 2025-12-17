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

class DoctorController extends Controller
{
    public function available(Request $request)
    {
        $query = Doctors::query();

        if ($request->filled('specialization')) {
            $query->where('specialization', $request->specialization);
        }

        if ($request->filled('sort')) {
            $query->orderBy($request->sort, $request->get('direction','asc'));
        }
		
		return response()->json($query->paginate(10), 201);

    }
}

?>