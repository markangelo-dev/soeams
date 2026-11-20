<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Organization;
use App\Models\Attendance;

class Event extends Model
{
    protected $fillable = [
        'organization_id',
        'event_name',
        'description',
        'event_date',
        'event_time',
        'event_end_time',
        'location',
        'status',
        'qr_token',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}


