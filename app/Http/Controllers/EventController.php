<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class EventController extends Controller
{
    // Automatically update event statuses based on start and end time
    private function updateEventStatuses()
    {
        $now = now();

        // Do not automatically change cancelled events
        $events = Event::where('status', '!=', 'cancelled')->get();

        foreach ($events as $event) {

            $eventStart = Carbon::parse(
                $event->event_date . ' ' . ($event->event_time ?? '00:00:00')
            );

            // Existing events without an end time use 11:59 PM
            $eventEnd = Carbon::parse(
                $event->event_date . ' ' . ($event->event_end_time ?? '23:59:59')
            );

            if ($now->lt($eventStart)) {
                $newStatus = 'upcoming';
            } elseif ($now->lt($eventEnd)) {
                $newStatus = 'ongoing';
            } else {
                $newStatus = 'completed';
            }

            if ($event->status !== $newStatus) {
                $event->update([
                    'status' => $newStatus
                ]);
            }
        }
    }

    // Display all events
    public function index()
    {
        $this->updateEventStatuses();

        $events = Event::with('organization')->latest()->get();

        $organizations = Organization::orderBy('name')->get();

        return view('events.index', compact(
            'events',
            'organizations'
        ));
    }

    // Add new event
    public function store(Request $request)
    {
        $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'event_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'required|date',
            'event_time' => 'required|date_format:H:i',
            'event_end_time' => 'required|date_format:H:i|after:event_time',
            'location' => 'required|string|max:255',
        ]);

        Event::create([
            'organization_id' => $request->organization_id,
            'event_name' => $request->event_name,
            'description' => $request->description,
            'event_date' => $request->event_date,
            'event_time' => $request->event_time,
            'event_end_time' => $request->event_end_time,
            'location' => $request->location,
            'status' => 'upcoming',
            'qr_token' => Str::uuid()->toString(),
        ]);

        $this->updateEventStatuses();

        return redirect()->route('events.index')
            ->with('success', 'Event added successfully! QR Code generated automatically.');
    }

    // Update existing event
    public function update(Request $request, Event $event)
    {
        $request->validate([
            'organization_id' => 'required|exists:organizations,id',
            'event_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'required|date',
            'event_time' => 'required|date_format:H:i',
            'event_end_time' => 'required|date_format:H:i|after:event_time',
            'location' => 'required|string|max:255',
        ]);

        // Preserve cancelled status when editing a cancelled event
        $currentStatus = $event->status;

        $event->update([
            'organization_id' => $request->organization_id,
            'event_name' => $request->event_name,
            'description' => $request->description,
            'event_date' => $request->event_date,
            'event_time' => $request->event_time,
            'event_end_time' => $request->event_end_time,
            'location' => $request->location,
            'status' => $currentStatus,
        ]);

        $this->updateEventStatuses();

        return redirect()->route('events.index')
            ->with('success', 'Event updated successfully!');
    }

    // Cancel event manually
    public function cancel(Event $event)
    {
        if ($event->status === 'cancelled') {
            return redirect()->route('events.index')
                ->with('success', 'This event is already cancelled.');
        }

        $event->update([
            'status' => 'cancelled'
        ]);

        return redirect()->route('events.index')
            ->with('success', 'Event cancelled successfully!');
    }

    // Delete event
    public function destroy(Event $event)
    {
        $hasReports = \DB::table('reports')
            ->where('event_id', $event->id)
            ->exists();

        $hasAttendance = \DB::table('attendances')
            ->where('event_id', $event->id)
            ->exists();

        if ($hasReports || $hasAttendance) {
            return redirect()->route('events.index')
                ->with('error', 'Cannot delete this event because it has existing reports or attendance records.');
        }

        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Event deleted successfully!');
    }
}