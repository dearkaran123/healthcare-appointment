<?php

use Faker\Generator as Faker;
use App\Models\Doctors;

$factory->define(Doctors::class, function (Faker $faker) {
    return [
        'name' => $faker->name,
        'specialization' => $faker->randomElement([
            'Cardiology', 'Dermatology', 'Orthopedics', 'Neurology'
        ]),
        'availability_schedule' => json_encode([
            'mon' => ['09:00-12:00', '14:00-17:00'],
            'tue' => ['10:00-13:00'],
        ]),
        'created_at' => now(),
        'updated_at' => now(),
    ];
});
