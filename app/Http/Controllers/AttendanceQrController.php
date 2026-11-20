<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Student;
use App\Models\Attendance;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AttendanceQrController extends Controller
{
    // Generate QR Code for an Event
    public function generate(Event $event)
    {
        // Generate a unique QR token if none exists
        if (!$event->qr_token) {
            $event->qr_token = Str::uuid()->toString();
            $event->save();
        }

        // Use the laptop Wi-Fi IP address for mobile scanning
        $baseUrl = 'http://192.168.11.207:8000';

        $scanUrl = $baseUrl . '/attendance/scan/' . $event->qr_token;

        // Generate QR Code
        $qrCode = QrCode::size(300)
            ->margin(2)
            ->generate($scanUrl);

        return view('attendance.qr', compact(
            'event',
            'qrCode',
            'scanUrl'
        ));
    }

    // Scan QR Code and Record Attendance
    public function scan(string $token)
    {
        $user = Auth::user();

        // Check if the student is logged in
        if (!$user) {
            return redirect()
                ->route('student.login')
                ->with('error', 'Please log in to your student account first.');
        }

        // Find the student using the logged-in school email
        $student = Student::where('email', $user->email)->first();

        if (!$student) {
            return redirect()
                ->route('student.attendance')
                ->with('error', 'Your student record was not found.');
        }

        // Find the event using its unique QR token
        $event = Event::where('qr_token', $token)->first();

        if (!$event) {
            return redirect()
                ->route('student.attendance')
                ->with('error', 'Invalid QR code.');
        }

        // Allow attendance only for ongoing events
        if ($event->status !== 'ongoing') {
            return redirect()
                ->route('student.attendance')
                ->with('error', 'Attendance scanning is only available for ongoing events.');
        }

        // Prevent duplicate attendance
        $existingAttendance = Attendance::where('event_id', $event->id)
            ->where('student_id', $student->id)
            ->first();

        if ($existingAttendance) {
            return redirect()
                ->route('student.attendance')
                ->with('error', 'You have already recorded attendance for this event.');
        }

        // Record attendance
        Attendance::create([
            'event_id' => $event->id,
            'student_id' => $student->id,
            'attendance_date' => now()->toDateString(),
            'time_in' => now()->format('H:i:s'),
            'status' => 'present',
        ]);

        return redirect()
            ->route('student.attendance')
            ->with('success', 'Attendance recorded successfully!');
    }
}



