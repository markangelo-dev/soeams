
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOEAMS | Event QR Code</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    @include('partials.theme')
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">

            <div class="card p-4 text-center">
                <h2 class="mb-2">Event Attendance QR Code</h2>

                <p class="text-secondary">
                    Students can scan this QR code to record their attendance.
                </p>

                <hr>

                <h4>{{ $event->event_name }}</h4>

                <p class="mb-1">
                    <strong>Organization:</strong>
                    {{ $event->organization?->acronym ?? $event->organization?->name ?? 'N/A' }}
                </p>

                <p class="mb-1">
                    <strong>Date:</strong>
                    {{ \Carbon\Carbon::parse($event->event_date)->format('F d, Y') }}
                </p>

                <p>
                    <strong>Location:</strong>
                    {{ $event->location }}
                </p>

                <!-- QR CODE -->
                <div class="my-4">
                    <div class="d-inline-block bg-white p-3 rounded">
                        {!! $qrCode !!}
                    </div>
                </div>

                <p class="text-secondary small">
                    Scan this QR code using your phone camera.
                    Students must be logged in to their SOEAMS account.
                </p>

                <hr>

                <!-- SCAN URL -->
                <h6 class="text-info">QR Code Scan URL</h6>

                <div class="bg-dark rounded p-3 mb-3">
                    <p class="text-white small mb-0 text-break">
                        {{ $scanUrl }}
                    </p>
                </div>

                <button
                    onclick="navigator.clipboard.writeText('{{ $scanUrl }}')"
                    class="btn btn-outline-info btn-sm mb-3">
                    Copy Scan URL
                </button>

                <!-- BUTTONS -->
                <div class="d-grid gap-2">
                    <button onclick="window.print()" class="btn btn-info">
                        Print QR Code
                    </button>

                    <a href="{{ route('attendance.index') }}" class="btn btn-outline-light">
                        Back to Attendance
                    </a>
                </div>

            </div>

        </div>
    </div>
</div>

</body>
</html>

