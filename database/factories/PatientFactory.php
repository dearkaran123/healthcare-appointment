<?php

use App\Models\Patients;
use Faker\Generator;

$factory->define(Patients::class, function (Generator $faker) {
	
	return [
            'name' => $faker->name,
            'email' => $faker->unique()->safeEmail,
            'phone' => $faker->phoneNumber,
            'date_of_birth' => $faker->date(),
        ];
});


