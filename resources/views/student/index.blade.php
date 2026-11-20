
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOEAMS | Student Portal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .dashboard-card {
            transition: 0.2s;
        }

        .dashboard-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2) !important;
        }

        .category-link {
            text-decoration: none;
            color: inherit;
        }

        .category-icon {
            font-size: 35px;
            margin-bottom: 15px;
        }
    </style>

    @include('partials.theme')
</head>
<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('student.dashboard') }}">
            SOEAMS | Student Portal
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm">
                Logout
            </button>
        </form>
    </div>
</nav>

<div class="container py-5">

    <h3 class="fw-bold">
        Welcome, {{ Auth::user()->name }}!
    </h3>

    <p class="text-muted">
        Welcome to the Student Organization Event and Attendance Management System.
    </p>

    <hr class="my-4">

    <h4 class="fw-bold mb-4">Student Portal</h4>

    <div class="row g-4">

        <!-- Organizations -->
        <div class="col-md-4">
            <a href="{{ route('student.organizations') }}" class="category-link">
                <div class="card dashboard-card h-100">
                    <div class="card-body p-4">
                        <div class="category-icon">🏛️</div>
                        <h5 class="fw-bold">Organizations</h5>
                        <p class="text-muted">
                            View student organizations.
                        </p>
                        <span class="btn btn-primary btn-sm">View Organizations</span>
                    </div>
                </div>
            </a>
        </div>

        <!-- Events -->
        <div class="col-md-4">
            <a href="{{ route('student.events') }}" class="category-link">
                <div class="card dashboard-card h-100">
                    <div class="card-body p-4">
                        <div class="category-icon">📅</div>
                        <h5 class="fw-bold">Events</h5>
                        <p class="text-muted">
                            View upcoming organization events.
                        </p>
                        <span class="btn btn-primary btn-sm">View Events</span>
                    </div>
                </div>
            </a>
        </div>

        <!-- My Attendance -->
        <div class="col-md-4">
            <a href="{{ route('student.attendance') }}" class="category-link">
                <div class="card dashboard-card h-100">
                    <div class="card-body p-4">
                        <div class="category-icon">📋</div>
                        <h5 class="fw-bold">My Attendance</h5>
                        <p class="text-muted">
                            View your event attendance.
                        </p>
                        <span class="btn btn-primary btn-sm">View Attendance</span>
                    </div>
                </div>
            </a>
        </div>

        <!-- Report / Concerns -->
        <div class="col-md-4">
            <a href="{{ route('student.reports.create') }}" class="category-link">
                <div class="card dashboard-card h-100">
                    <div class="card-body p-4">
                        <div class="category-icon">📢</div>
                        <h5 class="fw-bold">Report / Concerns</h5>
                        <p class="text-muted">
                            Submit anonymous or identified reports about ongoing events.
                        </p>
                        <span class="btn btn-primary btn-sm">Submit a Report</span>
                    </div>
                </div>
            </a>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>


