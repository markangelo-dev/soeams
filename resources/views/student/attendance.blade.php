
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOEAMS | My Attendance</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    @include('partials.theme')
</head>
<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('student.dashboard') }}">
            SOEAMS | Student Portal
        </a>

        <a href="{{ route('student.dashboard') }}" class="btn btn-outline-light btn-sm">
            Back to Dashboard
        </a>
    </div>
</nav>

<div class="container py-5">

    <h3 class="fw-bold">My Attendance</h3>
    <p class="text-muted">View your attendance records for organization events.</p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm mt-4">
        <div class="card-body">

            <div class="d-flex justify-content-between mb-3">
                <h5 class="fw-bold">Attendance History</h5>
                <span class="badge bg-info text-dark">
                    {{ $attendances->count() }} Record(s)
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Event Name</th>
                            <th>Date</th>
                            <th>Time In</th>
                            <th>Attendance Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($attendances as $attendance)
                            <tr>
                                <td>
                                    {{ $attendance->event->event_name ?? 'Event unavailable' }}
                                </td>
                                <td>
                                    {{ $attendance->attendance_date
                                        ? \Carbon\Carbon::parse($attendance->attendance_date)->format('M d, Y')
                                        : 'N/A' }}
                                </td>
                                <td>
                                    {{ $attendance->time_in
                                        ? \Carbon\Carbon::parse($attendance->time_in)->format('h:i A')
                                        : 'N/A' }}
                                </td>
                                <td>
                                    <span class="badge
                                        {{ $attendance->status === 'present' ? 'bg-success' : 'bg-secondary' }}">
                                        {{ ucfirst($attendance->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    No attendance records available yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


