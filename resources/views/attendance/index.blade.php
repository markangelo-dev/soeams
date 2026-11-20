
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOEAMS | Attendance Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    @include('partials.theme')

    <style>
        body {
            min-height: 100vh;
            background: #071426;
            color: #fff;
        }

        .main-content {
            padding: 35px;
        }

        .glass-card {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(0,220,255,0.25);
            backdrop-filter: blur(15px);
            border-radius: 15px;
            padding: 22px;
            box-shadow: 0 0 15px rgba(0,220,255,0.05);
        }

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: #fff;
            --bs-table-border-color: rgba(255,255,255,0.12);
        }

        .table th {
            color: #00d9ff;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        .btn-cyan {
            background: #00c8e8;
            color: #071426;
            border: none;
            font-weight: 600;
        }

        .btn-cyan:hover {
            background: #00e5ff;
            color: #071426;
        }

        .btn-view {
            border: 1px solid #00d9ff;
            color: #00d9ff;
            font-weight: 600;
        }

        .btn-view:hover {
            background: #00d9ff;
            color: #071426;
        }

        .stat-number {
            font-size: 30px;
            font-weight: bold;
            color: #00d9ff;
        }

        .text-muted-custom {
            color: #aebdce;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid main-content">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h2 class="fw-bold">Attendance Management</h2>
            <p class="text-muted-custom mb-0">
                Manage and monitor student attendance through QR Code scanning.
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-info">
            Back to Dashboard
        </a>
    </div>

    <!-- Notifications -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <!-- Statistics -->
    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="glass-card">
                <p class="text-muted-custom mb-1">Total Events</p>
                <div class="stat-number">{{ $events->count() }}</div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="glass-card">
                <p class="text-muted-custom mb-1">Total Attendance Records</p>
                <div class="stat-number">{{ $totalAttendance }}</div>
            </div>
        </div>

    </div>

    <!-- Event Attendance Table -->
    <div class="glass-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-1">Event Attendance</h5>
                <p class="text-muted-custom mb-0">
                    Select an event to view attendance records or generate its QR code.
                </p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>Organization</th>
                        <th>Event Date</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Attendance</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($events as $event)
                        <tr>
                            <td>{{ $event->event_name }}</td>

                            <td>
                                {{ $event->organization?->acronym
                                    ?? $event->organization?->name
                                    ?? 'N/A' }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}
                            </td>

                            <td>{{ $event->location }}</td>

                            <td>
                                @if($event->status === 'ongoing')
                                    <span class="badge bg-success">Ongoing</span>
                                @elseif($event->status === 'completed')
                                    <span class="badge bg-secondary">Completed</span>
                                @elseif($event->status === 'cancelled')
                                    <span class="badge bg-danger">Cancelled</span>
                                @else
                                    <span class="badge bg-info text-dark">Upcoming</span>
                                @endif
                            </td>

                            <td>
                                <span class="badge bg-success">
                                    {{ $event->attendances_count }}
                                    {{ $event->attendances_count == 1 ? 'Record' : 'Records' }}
                                </span>
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <!-- View Attendance -->
                                    <a href="{{ route('attendance.records', $event->id) }}"
                                       class="btn btn-view btn-sm">
                                        View Attendance
                                    </a>

                                    <!-- Generate QR -->
                                    <a href="{{ route('attendance.qr', $event->id) }}"
                                       class="btn btn-cyan btn-sm">
                                        Generate QR
                                    </a>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted-custom">
                                No events available yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>


