<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Student;
use App\Models\Event;

class Attendance extends Model
{
    protected $fillable = [
        'event_id',
        'student_id',
        'attendance_date',
        'time_in',
        'status',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
