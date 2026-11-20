<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Records | SOEAMS</title>
    @include('partials.theme')

    <style>
        body {
            background: #07111f;
            color: #e5f7ff;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .card {
            background: rgba(12, 31, 49, .78);
            border: 1px solid rgba(0, 220, 255, .25);
            border-radius: 16px;
            padding: 25px;
            margin-top: 20px;
            box-shadow: 0 0 20px rgba(0, 200, 255, .08);
        }

        h1 { color: #67e8f9; }
        .muted { color: #9bb7c8; }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            margin: 5px 5px 5px 0;
            font-weight: bold;
        }

        .btn-back {
            background: #164e63;
            color: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid rgba(103, 232, 249, .15);
            text-align: left;
        }

        th { color: #67e8f9; }
        .status {
            color: #86efac;
            font-weight: bold;
            text-transform: capitalize;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #9bb7c8;
        }

        @media(max-width: 700px) {
            body { padding: 12px; }
            .card { padding: 15px; overflow-x: auto; }
            table { min-width: 650px; }
        }
    </style>
</head>
<body>
<div class="container">

    <a href="{{ route('attendance.index') }}" class="btn btn-back">
        ← Back to Attendance
    </a>

    <div class="card">
        <h1>Attendance Records</h1>
        <h3>{{ $event->event_name }}</h3>

        <p class="muted">
            Organization: {{ $event->organization->name ?? 'N/A' }}<br>
            Date: {{ \Carbon\Carbon::parse($event->event_date)->format('F d, Y') }}<br>
            Location: {{ $event->location ?? 'N/A' }}
        </p>

        <h3>Total Attendees: {{ $attendances->count() }}</h3>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Student ID</th>
                    <th>Student Name</th>
                    <th>Email</th>
                    <th>Time In</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $attendance)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $attendance->student->student_id ?? 'N/A' }}</td>
                        <td>
                            {{ $attendance->student->first_name ?? '' }}
                            {{ $attendance->student->middle_initial ?? '' }}
                            {{ $attendance->student->last_name ?? '' }}
                        </td>
                        <td>{{ $attendance->student->email ?? 'N/A' }}</td>
                        <td>
                            {{ $attendance->time_in
                                ? \Carbon\Carbon::parse($attendance->time_in)->format('h:i A')
                                : 'N/A' }}
                        </td>
                        <td class="status">
                            {{ $attendance->status }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            No attendance records found for this event.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
</body>
</html>