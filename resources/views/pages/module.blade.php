
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title }} | SOEAMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container-fluid">
    <div class="row">

        <div class="col-md-2 bg-dark text-white min-vh-100 p-3">
            <h4 class="mb-4">SOEAMS</h4>

            <a href="{{ route('dashboard') }}"
               class="d-block text-white text-decoration-none p-3">
                Dashboard
            </a>

            <a href="{{ route('students.index') }}"
               class="d-block text-white text-decoration-none p-3">
                Students
            </a>

            <a href="{{ route('organizations.index') }}"
               class="d-block text-white text-decoration-none p-3">
                Organizations
            </a>

            <a href="{{ route('events.index') }}"
               class="d-block text-white text-decoration-none p-3">
                Events
            </a>

            <a href="{{ route('registrations.index') }}"
               class="d-block text-white text-decoration-none p-3">
                Registrations
            </a>

            <a href="{{ route('attendance.index') }}"
               class="d-block text-white text-decoration-none p-3">
                Attendance
            </a>

            <a href="{{ route('reports.index') }}"
               class="d-block text-white text-decoration-none p-3">
                Reports
            </a>
        </div>

        <div class="col-md-10 p-4">

            <h2 class="fw-bold">{{ $title }}</h2>

            <p class="text-muted">
                Welcome to SOEAMS - Student Organization
                Event and Attendance Management System.
            </p>

            <div class="card border-0 shadow-sm p-4 mt-4">
                <h5>{{ $title }}</h5>

                <p class="text-muted mb-0">
                    This module is ready for development.
                    Features and database functions will be added next.
                </p>
            </div>

        </div>

    </div>
</div>

</body>
</html>
