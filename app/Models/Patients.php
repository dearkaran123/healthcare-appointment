<?php

namespace App\Models;

use App\Models\Post;
use Illuminate\Database\Eloquent\Model;

class Patients extends Model
{
   protected $fillable = [
        'id',
		'name',
		'email',
		'phone',
		'date_of_birth',
    ];
	
	const TABLE = "patients";
    protected $table = 'patients';
}
