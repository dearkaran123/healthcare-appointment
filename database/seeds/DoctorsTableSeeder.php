<?php

namespace Database\Seeds;

use App\Models\Doctor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DoctorsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable FK checks (important)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Doctor::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        Doctor::insert([
            [
                'name' => 'Dr. John Smith',
                'specialization' => 'Cardiology',
                'availability_schedule' => json_encode([
                    'mon' => ['09:00-12:00', '14:00-17:00'],
                    'tue' => ['10:00-13:00'],
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dr. Emily Brown',
                'specialization' => 'Dermatology',
                'availability_schedule' => json_encode([
                    'wed' => ['09:00-12:00'],
                    'fri' => ['13:00-17:00'],
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
