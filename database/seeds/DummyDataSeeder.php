<?php

use Illuminate\Database\Seeder;
use App\Models\Doctors;
use App\Models\Patients;
use App\Models\Appointments;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Disable FK checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        Doctors::truncate();
        Patients::truncate();
        Appointments::truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        factory(Doctors::class, 10)->create();
        factory(Patients::class, 10)->create();
		
		DB::table('users')->insert([
            'name'       => 'Test User',
            'email'      => 'test@test.com',
            'password'   => Hash::make('test123'),
			'api_token' => str_random(50),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
