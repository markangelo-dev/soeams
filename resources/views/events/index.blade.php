
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOEAMS | Event Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .page-title {
            font-weight: 700;
        }

        .event-time {
            white-space: nowrap;
        }

        .action-buttons {
            min-width: 220px;
        }
    </style>

    @include('partials.theme')
</head>
<body>

<nav class="navbar navbar-dark px-4 py-3">
    <span class="navbar-brand fw-bold">SOEAMS | Event Management</span>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-sm">
        Back to Dashboard
    </a>
</nav>

<div class="container py-4">

    <h3 class="page-title mb-4">Event Management</h3>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Error Message --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Add Event Form -->
    <div class="card mb-4">
        <div class="card-header fw-bold py-3">
            Add New Event
        </div>

        <div class="card-body">
            <form action="{{ route('events.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Event Name</label>
                        <input type="text" name="event_name"
                               class="form-control"
                               value="{{ old('event_name') }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Department / Organization</label>
                        <select name="organization_id" class="form-select" required>
                            <option value="">Select Organization</option>

                            @foreach($organizations as $organization)
                                <option value="{{ $organization->id }}"
                                    {{ old('organization_id') == $organization->id ? 'selected' : '' }}>
                                    {{ $organization->name }}
                                    @if($organization->acronym)
                                        ({{ $organization->acronym }})
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Location</label>
                        <input type="text" name="location"
                               class="form-control"
                               value="{{ old('location') }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Event Date</label>
                        <input type="date" name="event_date"
                               class="form-control"
                               value="{{ old('event_date') }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Start Time</label>
                        <input type="time" name="event_time"
                               class="form-control"
                               value="{{ old('event_time') }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">End Time</label>
                        <input type="time" name="event_end_time"
                               class="form-control"
                               value="{{ old('event_end_time') }}" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description"
                                  class="form-control"
                                  rows="3">{{ old('description') }}</textarea>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            Add Event
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- Events Table -->
    <div class="card">
        <div class="card-header fw-bold py-3">
            Events List
        </div>

        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Event Name</th>
                        <th>Organization</th>
                        <th>Date</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($events as $event)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong>{{ $event->event_name }}</strong>

                                @if($event->description)
                                    <br>
                                    <small class="text-muted">
                                        {{ $event->description }}
                                    </small>
                                @endif
                            </td>

                            <td>
                                @if($event->organization)
                                    {{ $event->organization->name }}

                                    @if($event->organization->acronym)
                                        <br>
                                        <small class="text-muted">
                                            ({{ $event->organization->acronym }})
                                        </small>
                                    @endif
                                @else
                                    <span class="text-muted">
                                        No organization assigned
                                    </span>
                                @endif
                            </td>

                            <td>{{ $event->event_date }}</td>

                            <td class="event-time">
                                {{ $event->event_time
                                    ? \Carbon\Carbon::parse($event->event_time)->format('h:i A')
                                    : 'N/A' }}
                            </td>

                            <td class="event-time">
                                {{ $event->event_end_time
                                    ? \Carbon\Carbon::parse($event->event_end_time)->format('h:i A')
                                    : 'N/A' }}
                            </td>

                            <td>{{ $event->location }}</td>

                            <td>
                                <span class="badge
                                    @if($event->status == 'upcoming') bg-primary
                                    @elseif($event->status == 'ongoing') bg-success
                                    @elseif($event->status == 'completed') bg-secondary
                                    @else bg-danger
                                    @endif">

                                    {{ ucfirst($event->status) }}

                                </span>
                            </td>

                            <td class="action-buttons">

                                <!-- Edit Button -->
                                <button class="btn btn-warning btn-sm mb-1"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editEvent{{ $event->id }}">
                                    Edit
                                </button>

                                <!-- Cancel Event Button -->
                                @if($event->status != 'cancelled' && $event->status != 'completed')

                                    <form action="{{ route('events.cancel', $event->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to cancel this event?')">

                                        @csrf

                                        <button type="submit" class="btn btn-secondary btn-sm mb-1">
                                            Cancel Event
                                        </button>

                                    </form>

                                @endif

                                <!-- Delete Button -->
                                <form action="{{ route('events.destroy', $event->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Delete this event permanently?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm mb-1">
                                        Delete
                                    </button>

                                </form>

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                No events available yet.
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

</div>

<!-- Edit Event Modals -->
@foreach($events as $event)

    <div class="modal fade" id="editEvent{{ $event->id }}" tabindex="-1">

        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <form action="{{ route('events.update', $event->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="modal-header">
                        <h5 class="modal-title">Edit Event</h5>

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="modal">
                        </button>
                    </div>

                    <div class="modal-body">

                        <div class="mb-3">
                            <label class="form-label">Event Name</label>

                            <input type="text"
                                   name="event_name"
                                   class="form-control"
                                   value="{{ $event->event_name }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Department / Organization
                            </label>

                            <select name="organization_id"
                                    class="form-select"
                                    required>

                                <option value="">Select Organization</option>

                                @foreach($organizations as $organization)

                                    <option value="{{ $organization->id }}"
                                        {{ $event->organization_id == $organization->id ? 'selected' : '' }}>

                                        {{ $organization->name }}

                                        @if($organization->acronym)
                                            ({{ $organization->acronym }})
                                        @endif

                                    </option>

                                @endforeach

                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>

                            <textarea name="description"
                                      class="form-control"
                                      rows="3">{{ $event->description }}</textarea>
                        </div>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">Event Date</label>

                                <input type="date"
                                       name="event_date"
                                       class="form-control"
                                       value="{{ $event->event_date }}"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Start Time</label>

                                <input type="time"
                                       name="event_time"
                                       class="form-control"
                                       value="{{ $event->event_time
                                            ? \Carbon\Carbon::parse($event->event_time)->format('H:i')
                                            : '' }}"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">End Time</label>

                                <input type="time"
                                       name="event_end_time"
                                       class="form-control"
                                       value="{{ $event->event_end_time
                                            ? \Carbon\Carbon::parse($event->event_end_time)->format('H:i')
                                            : '' }}"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Location</label>

                                <input type="text"
                                       name="location"
                                       class="form-control"
                                       value="{{ $event->location }}"
                                       required>
                            </div>

                        </div>

                    </div>

                    <div class="modal-footer">

                        <button type="button"
                                class="btn btn-secondary"
                                data-bs-dismiss="modal">
                            Close
                        </button>

                        <button type="submit" class="btn btn-primary">
                            Save Changes
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>

@endforeach

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
