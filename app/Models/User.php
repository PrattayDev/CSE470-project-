<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = [
        'student_or_faculty_id',
        'name',
        'email',
        'password',
        'role',
        'section',
    ];

    protected $hidden = ['password'];

}
