
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOEAMS | Admin Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Official SOEAMS Theme -->
    <link rel="stylesheet" href="{{ asset('css/soeams-theme.css') }}">

    <style>
        .brand {
            font-size: 25px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #fff;
            text-shadow: 0 0 12px rgba(0, 220, 255, .5);
        }

        .content {
            padding: 30px;
        }

        .logout-btn {
            color: #e5faff !important;
            padding: 13px 18px !important;
            border: 1px solid rgba(0, 220, 255, .45) !important;
            border-radius: 14px !important;
            background: rgba(255, 255, 255, .035) !important;
            transition: all .3s ease;
        }

        .logout-btn:hover {
            background: rgba(255, 70, 90, .15) !important;
            border-color: #ff6378 !important;
            box-shadow: 0 0 12px rgba(255, 70, 90, .25);
        }

        .stat-card {
            transition: all .3s ease;
        }

        .stat-card:hover {
            border-color: rgba(0, 220, 255, .7) !important;
            box-shadow: 0 0 18px rgba(0, 200, 255, .15);
            transform: translateY(-4px);
        }

        .admin-badge {
            background: rgba(0, 200, 255, .13);
            color: #75eaff;
            border: 1px solid rgba(0, 220, 255, .5);
            border-radius: 20px;
        }

        .footer-text {
            color: #7895a9;
        }

        @media (max-width: 767px) {
            .content {
                padding: 20px 15px;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar p-3">

            <div class="brand mb-4">SOEAMS</div>

            <small class="text-secondary">MAIN MENU</small>

            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('students.index') }}"
               class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
                Students
            </a>

            <a href="{{ route('organizations.index') }}"
               class="{{ request()->routeIs('organizations.*') ? 'active' : '' }}">
                Organizations
            </a>

            <a href="{{ route('events.index') }}"
               class="{{ request()->routeIs('events.*') ? 'active' : '' }}">
                Events
            </a>

            <a href="{{ route('attendance.index') }}"
               class="{{ request()->routeIs('attendance.*') ? 'active' : '' }}">
                Attendance
            </a>

            <a href="{{ route('reports.index') }}"
               class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
                Reports
            </a>

            <hr>

            <form action="{{ route('logout') }}" method="POST" class="mt-2">
                @csrf
                <button type="submit" class="btn w-100 text-start logout-btn">
                    Logout
                </button>
            </form>

        </div>

        <!-- MAIN CONTENT -->
        <div class="col-md-10 content">

            <!-- HEADER -->
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                <div>
                    <h2 class="fw-bold">Admin Dashboard</h2>
                    <p class="text-muted mb-0">
                        Student Organization Event and Attendance Management System
                    </p>
                </div>

                <span class="badge admin-badge p-2">
                    Administrator
                </span>
            </div>

            <!-- STATISTICS -->
            <div class="row g-4 mb-4">

                <div class="col-md-3 col-sm-6">
                    <div class="card stat-card p-3 h-100">
                        <h6>Total Students</h6>
                        <h2>{{ $totalStudents ?? 0 }}</h2>
                        <small>Registered students</small>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="card stat-card p-3 h-100">
                        <h6>Organizations</h6>
                        <h2>{{ $totalOrganizations ?? 0 }}</h2>
                        <small>Registered organizations</small>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="card stat-card p-3 h-100">
                        <h6>Upcoming Events</h6>
                        <h2>{{ $totalEvents ?? 0 }}</h2>
                        <small>Upcoming events</small>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="card stat-card p-3 h-100">
                        <h6>Attendance</h6>
                        <h2>0</h2>
                        <small>Recorded attendance</small>
                    </div>
                </div>

            </div>

            <!-- RECENT EVENTS -->
            <div class="card stat-card p-4 mb-4">

                <h5 class="fw-bold mb-3">Recent Events</h5>

                <div class="table-responsive">
                    <table class="table table-hover">

                        <thead>
                            <tr>
                                <th>Event Name</th>
                                <th>Date</th>
                                <th>Location</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($recentEvents ?? [] as $event)
                                <tr>
                                    <td>
                                        <strong>{{ $event->event_name }}</strong>
                                    </td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}
                                    </td>

                                    <td>
                                        {{ $event->location }}
                                    </td>

                                    <td>
                                        @if($event->status === 'upcoming')
                                            <span class="badge bg-primary">Upcoming</span>
                                        @elseif($event->status === 'ongoing')
                                            <span class="badge bg-success">Ongoing</span>
                                        @elseif($event->status === 'completed')
                                            <span class="badge bg-secondary">Completed</span>
                                        @elseif($event->status === 'cancelled')
                                            <span class="badge bg-danger">Cancelled</span>
                                        @else
                                            <span class="badge bg-secondary">
                                                {{ ucfirst($event->status) }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        No events available yet.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>

            <!-- FOOTER -->
            <div class="text-center footer-text mt-5">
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





