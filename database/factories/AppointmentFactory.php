<?php

use App\Models\Appointments;
use App\Models\Patients;
use App\Models\Doctors;
use Faker\Generator;

$factory->define(Appointments::class, function (Generator $faker) {
    
    return [
            'doctor_id' => Doctors::inRandomOrder()->first()->id,
            'patient_id' => Patients::inRandomOrder()->first()->id,
            'appointment_date' => now()->addDays(rand(1, 10)),
            'status' => 'confirmed',
            'notes' => $faker->sentence,
        ];
});


?>