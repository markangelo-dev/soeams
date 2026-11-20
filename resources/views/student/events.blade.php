
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOEAMS | Events</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    @include('partials.theme')
</head>
<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('student.dashboard') }}">
            SOEAMS | Student Portal
        </a>

        <a href="{{ route('student.dashboard') }}"
           class="btn btn-outline-light btn-sm">
            Back to Dashboard
        </a>
    </div>
</nav>

<div class="container py-5">

    <h3 class="fw-bold">Organization Events</h3>

    <p class="text-muted">
        View upcoming and ongoing organization events.
    </p>

    <div class="row g-3 mt-3">

        @forelse($events as $event)

            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">

                        <h5 class="fw-bold">
                            {{ $event->event_name }}
                        </h5>

                        <p class="text-primary fw-semibold">
                            {{ $event->organization->name ?? 'No organization assigned' }}
                        </p>

                        <p>
                            {{ $event->description ?? 'No event description available.' }}
                        </p>

                        <p class="mb-1">
                            <strong>Date:</strong>
                            {{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}
                        </p>

                        <p class="mb-1">
                            <strong>Time:</strong>
                            {{ $event->event_time ? \Carbon\Carbon::parse($event->event_time)->format('h:i A') : 'TBA' }}
                        </p>

                        <p class="mb-3">
                            <strong>Location:</strong>
                            {{ $event->location }}
                        </p>

                        @if($event->status === 'upcoming')
                            <span class="badge bg-primary">Upcoming</span>
                        @elseif($event->status === 'ongoing')
                            <span class="badge bg-success">Ongoing</span>
                        @endif

                    </div>
                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-info">
                    No upcoming or ongoing events available yet.
                </div>
            </div>

        @endforelse

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

