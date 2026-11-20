<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Event;

class AttendanceController extends Controller
{
    // Display all events and attendance totals
    public function index()
    {
        $events = Event::with('organization')
            ->withCount('attendances')
            ->latest('event_date')
            ->get();

        $totalAttendance = Attendance::count();

        return view('attendance.index', compact(
            'events',
            'totalAttendance'
        ));
    }

    // Display attendance records for a selected event
    public function records(Event $event)
    {
        $attendances = Attendance::with('student')
            ->where('event_id', $event->id)
            ->orderBy('time_in')
            ->get();

        return view('attendance.records', compact(
            'event',
            'attendances'
        ));
    }
}


