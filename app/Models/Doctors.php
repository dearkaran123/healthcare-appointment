<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Model;

class Doctors extends Model
{
    protected $fillable = [
        'id',
		'name',
		'specialization',
		'availability_schedule',
    ];
	protected $casts = [
		'availability_schedule' => 'array',
	];
	const TABLE = "doctors";
    protected $table = 'doctors';
}
