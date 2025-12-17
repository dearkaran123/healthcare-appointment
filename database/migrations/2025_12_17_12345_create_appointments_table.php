<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppointmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('appointments', function (Blueprint $table) {
			$table->id();
			$table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
			$table->foreignId('patient_id')->constrained()->cascadeOnDelete();
			$table->dateTime('appointment_date');
			$table->enum('status', ['pending','confirmed','completed','cancelled'])->default('pending');
			$table->text('notes')->nullable();
			$table->timestamps();

			$table->unique(['doctor_id','appointment_date']); // Prevent double booking
		});

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('appointments');
    }
}
