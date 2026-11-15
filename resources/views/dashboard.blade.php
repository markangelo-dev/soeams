

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOEAMS | Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background: #172b4d;
            color: white;
        }

        .sidebar a {
            color: #dce5f2;
            text-decoration: none;
            display: block;
            padding: 13px 18px;
            border-radius: 8px;
            margin-bottom: 5px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #0d6efd;
            color: white;
        }

        .brand {
            font-size: 21px;
            font-weight: bold;
        }

        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.05);
        }

        .content {
            padding: 30px;
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-3">
            <div class="brand mb-4">SOEAMS</div>

            <small class="text-secondary">MAIN MENU</small>

            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('students.index') }}">Students</a>
            <a href="{{ route('organizations.index') }}">Organizations</a>
            <a href="{{ route('events.index') }}">Events</a>
            <a href="{{ route('registrations.index') }}">Registrations</a>
            <a href="{{ route('attendance.index') }}">Attendance</a>
            <a href="{{ route('reports.index') }}">Reports</a>

            <hr>

            <a href="#">Settings</a>
            <a href="#">Logout</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 content">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold">Admin Dashboard</h2>
                    <p class="text-muted">
                        Student Organization Event and Attendance Management System
                    </p>
                </div>

                <span class="badge bg-primary p-2">
                    Administrator
                </span>
            </div>

            <!-- Statistics -->
            <div class="row g-4 mb-4">

                <!-- Total Students -->
                <div class="col-md-3">
                    <div class="card stat-card p-3">
                        <h6 class="text-muted">Total Students</h6>

                        <h2 class="text-primary">
                            {{ $totalStudents ?? 0 }}
                        </h2>

                        <small>Registered students</small>
                    </div>
                </div>

                <!-- Organizations -->
                <div class="col-md-3">
                    <div class="card stat-card p-3">
                        <h6 class="text-muted">Organizations</h6>
                        <h2 class="text-success">0</h2>
                        <small>Active organizations</small>
                    </div>
                </div>

                <!-- Total Events -->
                <div class="col-md-3">
                    <div class="card stat-card p-3">
                        <h6 class="text-muted">Total Events</h6>
                        <h2 class="text-warning">0</h2>
                        <small>Created events</small>
                    </div>
                </div>

                <!-- Attendance -->
                <div class="col-md-3">
                    <div class="card stat-card p-3">
                        <h6 class="text-muted">Attendance</h6>
                        <h2 class="text-danger">0</h2>
                        <small>Recorded attendance</small>
                    </div>
                </div>

            </div>

            <!-- Recent Events -->
            <div class="card stat-card p-4 mb-4">
                <h5 class="fw-bold mb-3">Recent Events</h5>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Event Name</th>
                                <th>Date</th>
                                <th>Location</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    No events available yet.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="text-center text-muted mt-5">
                <small>
                    © 2026 SOEAMS | Student Organization Event and Attendance Management System
                </small>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
