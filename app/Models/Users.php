<?php

namespace App\Models;

use App\User;
use Illuminate\Database\Eloquent\Model;

class Users extends Model
{
    protected $fillable = [
        'name',
        'email',
        'password',
        'refer_user',
        'remember_token',
        'api_token',
        'is_admin',
        'reset_key',
        'domain_name',
        'phone_number',
        'refer_code',
        'points',
    ];
	
	const TABLE = "users";
    protected $table = 'users';
}
