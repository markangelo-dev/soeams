<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Organization;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    // ADMIN: Display submitted reports
    public function index(Request $request)
    {
        $query = Report::with([
            'organization',
            'event',
            'student'
        ])->latest();

        // Filter by organization
        if ($request->filled('organization_id')) {
            $query->where('organization_id', $request->organization_id);
        }

        // Filter by event
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        // Filter by concern category
        if ($request->filled('concern_type')) {
            $query->where('concern_type', $request->concern_type);
        }

        // Filter by report status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search description and identified reporter
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhereHas('student', function ($studentQuery) use ($search) {
                        $studentQuery->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('student_id', 'like', "%{$search}%");
                    });
            });
        }

        $reports = $query->paginate(10)->withQueryString();

        $organizations = Organization::orderBy('name')->get();

        $events = Event::orderBy('event_name')->get();

        $concernTypes = [
            'Event Hours',
            'Unauthorized Entry',
            'Theft and Vandalism',
            'Bullying, Harassment, and Conflicts',
            'Medical Emergencies',
            'Data and Privacy Leaks',
            'Event Mismanagement',
        ];

        $statuses = [
            'Pending',
            'Reviewing',
            'Resolved',
        ];

        return view('reports.index', compact(
            'reports',
            'organizations',
            'events',
            'concernTypes',
            'statuses'
        ));
    }

    // ADMIN: Update report status
    public function updateStatus(Request $request, Report $report)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'Pending',
                    'Reviewing',
                    'Resolved',
                ]),
            ],
        ]);

        $report->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('reports.index')
            ->with('success', 'Report status updated successfully!');
    }
}
