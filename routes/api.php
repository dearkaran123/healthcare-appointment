<?php
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentsController;
use App\Http\Controllers\PatientController;

Route::post('/auth/token', 'Api\AuthController@getAccessToken');
Route::post('/auth/tokenForFrontend', 'Api\AuthController@getAccessTokenForFrontend');

Route::middleware('auth:api')->group(function () {
    //Route::apiResource('appointments', App\Http\Controllers\AppointmentsController::class);
	
	Route::get('doctors/available', [DoctorController::class, 'available']);
    Route::get('patients/{patient}/appointments', [PatientController::class, 'appointments']);
	
	Route::delete('/appointments/{appointment}', [AppointmentsController::class, 'destroy']);
	
	Route::post('/appointments', [AppointmentsController::class, 'store']);
	Route::get('/appointments', [AppointmentsController::class, 'index']);
	Route::put('/appointments/{appointment}', [AppointmentsController::class, 'update']);
	Route::get('/appointments/{appointment}', [AppointmentsController::class, 'show']);
	
	Route::get('/allPatients', [PatientController::class, 'allPatient']);
	Route::get('/patients/{patient}/appointments', [PatientController::class, 'appointments']);
	
	Route::patch('/appointments/{appointment}/status', [AppointmentsController::class, 'updateStatus']);

});
