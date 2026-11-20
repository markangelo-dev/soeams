<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Organization;
use App\Models\Event;
use App\Models\Attendance;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // ADMIN: Display all students
    public function index()
    {
        $students = Student::latest()->get();

        return view('students.index', compact('students'));
    }

    // ADMIN: Add student
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|string|unique:students,student_id',
            'first_name' => 'required|string|max:255',
            'middle_initial' => 'nullable|string|max:10',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'course' => 'required|string|max:255',
            'year_level' => 'required|string',
            'phone' => 'nullable|string|max:20',
        ]);

        Student::create($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student added successfully!');
    }

    // ADMIN: Delete student
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    // STUDENT: View organizations
    public function organizations()
    {
        $organizations = Organization::where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('student.organizations', compact('organizations'));
    }

    // STUDENT: View events
    public function events()
    {
        $events = Event::with('organization')
            ->whereIn('status', ['upcoming', 'ongoing'])
            ->orderBy('event_date')
            ->get();

        return view('student.events', compact('events'));
    }

    // STUDENT: View own attendance
    public function attendance()
    {
        $student = Student::where('email', auth()->user()->email)
            ->first();

        $attendances = collect();

        if ($student) {
            $attendances = Attendance::with('event')
                ->where('student_id', $student->id)
                ->latest('attendance_date')
                ->get();
        }

        return view('student.attendance', compact('attendances'));
    }

    // STUDENT: Display Report / Concerns form
    public function createReport()
    {
        $organizations = Organization::where('status', 'active')
            ->orderBy('name')
            ->get();

        $concernTypes = [
            'Event Hours',
            'Unauthorized Entry',
            'Theft and Vandalism',
            'Bullying, Harassment, and Conflicts',
            'Medical Emergencies',
            'Data and Privacy Leaks',
            'Event Mismanagement',
        ];

        return view('student.reports', compact(
            'organizations',
            'concernTypes'
        ));
    }

    // STUDENT: Get ongoing events of selected organization
    public function getOrganizationEvents(Organization $organization)
    {
        $events = Event::where('organization_id', $organization->id)
            ->where('status', 'ongoing')
            ->orderBy('event_date')
            ->get([
                'id',
                'event_name',
                'event_date',
                'event_time',
            ]);

        return response()->json($events);
    }

    // STUDENT: Submit Report / Concern
    public function storeReport(Request $request)
    {
        $validated = $request->validate([
            'organization_id' => 'required|exists:organizations,id',

            'event_id' => 'required|exists:events,id',

            'concern_type' => [
                'required',
                Rule::in([
                    'Event Hours',
                    'Unauthorized Entry',
                    'Theft and Vandalism',
                    'Bullying, Harassment, and Conflicts',
                    'Medical Emergencies',
                    'Data and Privacy Leaks',
                    'Event Mismanagement',
                ]),
            ],

            'description' => 'required|string|min:10|max:3000',

            'is_anonymous' => 'required|in:0,1',
        ]);

        // Verify that the selected organization is active
        $organization = Organization::where('id', $validated['organization_id'])
            ->where('status', 'active')
            ->first();

        if (!$organization) {
            return back()
                ->withErrors([
                    'organization_id' => 'The selected organization is not available.'
                ])
                ->withInput();
        }

        // Verify that the event belongs to the selected organization
        // and is currently ongoing
        $event = Event::where('id', $validated['event_id'])
            ->where('organization_id', $validated['organization_id'])
            ->where('status', 'ongoing')
            ->first();

        if (!$event) {
            return back()
                ->withErrors([
                    'event_id' => 'Please select a valid ongoing event from the chosen organization.'
                ])
                ->withInput();
        }

        // Anonymous reports must not store student identity
        $studentId = null;

        // Only retrieve student information for identified reports
        if ($validated['is_anonymous'] === '0') {

            $student = Student::where('email', auth()->user()->email)
                ->first();

            if (!$student) {
                return back()
                    ->withErrors([
                        'is_anonymous' => 'Your student record could not be found. Please contact the administrator.'
                    ])
                    ->withInput();
            }

            $studentId = $student->id;
        }

        // Save report
        Report::create([
            'organization_id' => $validated['organization_id'],
            'event_id' => $validated['event_id'],
            'student_id' => $studentId,
            'concern_type' => $validated['concern_type'],
            'description' => $validated['description'],
            'is_anonymous' => $validated['is_anonymous'] === '1',
            'status' => 'Pending',
        ]);

        return redirect()
            ->route('student.reports.create')
            ->with('success', 'Your report has been submitted successfully!');
    }
}



