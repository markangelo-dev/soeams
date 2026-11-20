<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'student_id',
        'first_name',
        'middle_initial',
        'last_name',
        'email',
        'course',
        'year_level',
        'phone',
    ];
}
