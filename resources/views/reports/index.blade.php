
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reports | SOEAMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    @include('partials.theme')

    <style>
        body {
            min-height: 100vh;
        }

        .main-content {
            min-width: 0;
        }

        .report-card {
            background: rgba(10, 25, 45, 0.72);
            border: 1px solid rgba(0, 220, 255, 0.2);
            border-radius: 16px;
            backdrop-filter: blur(14px);
            box-shadow: 0 0 18px rgba(0, 200, 255, 0.06);
        }

        .report-table {
            --bs-table-bg: transparent;
            --bs-table-color: #e5f4ff;
            --bs-table-border-color: rgba(0, 220, 255, 0.14);
            vertical-align: middle;
        }

        .report-table th {
            color: #79dfff;
            white-space: nowrap;
            font-size: 13px;
        }

        .report-table td {
            font-size: 13px;
        }

        .form-control,
        .form-select {
            background-color: rgba(5, 20, 38, 0.85);
            color: #eaf8ff;
            border: 1px solid rgba(0, 220, 255, 0.25);
        }

        .form-control:focus,
        .form-select:focus {
            background-color: rgba(5, 20, 38, 0.95);
            color: #fff;
            border-color: #00d9ff;
            box-shadow: 0 0 0 0.2rem rgba(0, 217, 255, 0.12);
        }

        .form-select option {
            background: #10243a;
            color: #fff;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-pending {
            color: #ffd166;
            background: rgba(255, 209, 102, 0.12);
        }

        .status-reviewing {
            color: #69c9ff;
            background: rgba(105, 201, 255, 0.12);
        }

        .status-resolved {
            color: #75e6a5;
            background: rgba(117, 230, 165, 0.12);
        }

        .identity-anonymous {
            color: #ffd166;
        }

        .identity-identified {
            color: #75e6a5;
        }

        .pagination {
            --bs-pagination-bg: rgba(5, 20, 38, 0.8);
            --bs-pagination-color: #8de5ff;
            --bs-pagination-border-color: rgba(0, 220, 255, 0.2);
            --bs-pagination-hover-bg: rgba(0, 220, 255, 0.15);
            --bs-pagination-hover-color: white;
            --bs-pagination-active-bg: #007bff;
            --bs-pagination-active-border-color: #007bff;
        }

        .empty-state {
            padding: 45px 15px;
            text-align: center;
            color: #9bb6ca;
        }

        /* REPORT MODAL */
        .report-modal .modal-dialog {
            max-width: 750px;
            margin: 1.75rem auto;
        }

        .report-modal .modal-content {
            background: #10243a !important;
            color: #eaf8ff !important;
            border: 1px solid rgba(0, 220, 255, 0.35) !important;
            border-radius: 16px !important;
            box-shadow: 0 0 30px rgba(0, 200, 255, 0.18);
        }

        .report-modal .modal-header,
        .report-modal .modal-footer {
            border-color: rgba(0, 220, 255, 0.2) !important;
        }

        .report-modal .modal-body {
            max-height: 70vh;
            overflow-y: auto;
        }

        .report-detail-box {
            background: rgba(5, 20, 38, 0.75);
            border: 1px solid rgba(0, 220, 255, 0.15);
            border-radius: 10px;
            padding: 14px;
            height: 100%;
            overflow-wrap: anywhere;
        }

        .report-detail-label {
            color: #79dfff;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .report-detail-value {
            color: #eaf8ff;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .sidebar {
                min-height: auto !important;
            }

            .main-content {
                padding: 18px !important;
            }

            .report-modal .modal-dialog {
                margin: 12px;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar text-white min-vh-100 p-3">

            <h4 class="mb-4 fw-bold">SOEAMS</h4>

            <small class="text-secondary">MAIN MENU</small>

            <a href="{{ route('admin.dashboard') }}"
               class="d-block text-decoration-none p-3">
                Dashboard
            </a>

            <a href="{{ route('students.index') }}"
               class="d-block text-decoration-none p-3">
                Students
            </a>

            <a href="{{ route('organizations.index') }}"
               class="d-block text-decoration-none p-3">
                Organizations
            </a>

            <a href="{{ route('events.index') }}"
               class="d-block text-decoration-none p-3">
                Events
            </a>

            <a href="{{ route('registrations.index') }}"
               class="d-block text-decoration-none p-3">
                Registrations
            </a>

            <a href="{{ route('attendance.index') }}"
               class="d-block text-decoration-none p-3">
                Attendance
            </a>

            <a href="{{ route('reports.index') }}"
               class="d-block text-decoration-none p-3 active">
                Reports
            </a>

            <hr>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-light w-100" type="submit">
                    Logout
                </button>
            </form>

        </div>

        <!-- MAIN CONTENT -->
        <div class="col-md-10 p-4 main-content">

            <h2 class="fw-bold">Reports / Concerns</h2>

            <p class="text-muted">
                Review student-submitted reports and manage their status.
            </p>

            <!-- SUCCESS MESSAGE -->
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- VALIDATION ERRORS -->
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- FILTERS -->
            <div class="report-card p-4 mt-4 mb-4">

                <h5 class="fw-bold mb-3">Filter Reports</h5>

                <form action="{{ route('reports.index') }}" method="GET">

                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="form-label">Search</label>
                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Search description or student..."
                                value="{{ request('search') }}"
                            >
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Organization</label>
                            <select name="organization_id" class="form-select">
                                <option value="">All Organizations</option>

                                @foreach($organizations as $organization)
                                    <option
                                        value="{{ $organization->id }}"
                                        {{ request('organization_id') == $organization->id ? 'selected' : '' }}
                                    >
                                        {{ $organization->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Event</label>
                            <select name="event_id" class="form-select">
                                <option value="">All Events</option>

                                @foreach($events as $event)
                                    <option
                                        value="{{ $event->id }}"
                                        {{ request('event_id') == $event->id ? 'selected' : '' }}
                                    >
                                        {{ $event->event_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Concern Category</label>
                            <select name="concern_type" class="form-select">
                                <option value="">All Categories</option>

                                @foreach($concernTypes as $type)
                                    <option
                                        value="{{ $type }}"
                                        {{ request('concern_type') == $type ? 'selected' : '' }}
                                    >
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="">All Statuses</option>

                                @foreach($statuses as $status)
                                    <option
                                        value="{{ $status }}"
                                        {{ request('status') == $status ? 'selected' : '' }}
                                    >
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4 d-flex align-items-end gap-2">
                            <button type="submit" class="btn btn-primary">
                                Apply Filters
                            </button>

                            <a href="{{ route('reports.index') }}"
                               class="btn btn-outline-light">
                                Reset
                            </a>
                        </div>

                    </div>

                </form>
            </div>

            <!-- REPORTS TABLE -->
            <div class="report-card p-4">

                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

                    <h5 class="fw-bold mb-0">Submitted Reports</h5>

                    <span class="text-info small">
                        {{ $reports->total() }} report(s) found
                    </span>

                </div>

                <div class="table-responsive">

                    <table class="table report-table">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Organization</th>
                                <th>Event</th>
                                <th>Concern</th>
                                <th>Reporter</th>
                                <th>Details</th>
                                <th>Date Submitted</th>
                                <th>Status</th>
                                <th>Update Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($reports as $report)

                                <tr>

                                    <td>{{ $report->id }}</td>

                                    <td>
                                        {{ $report->organization->name ?? 'Unavailable' }}
                                    </td>

                                    <td>
                                        {{ $report->event->event_name ?? 'Unavailable' }}
                                    </td>

                                    <td>{{ $report->concern_type }}</td>

                                    <!-- REPORTER -->
                                    <td>
                                        @if($report->is_anonymous)

                                            <span class="identity-anonymous fw-bold">
                                                Anonymous
                                            </span>

                                        @else

                                            <span class="identity-identified fw-bold">
                                                Identified
                                            </span>

                                            <div class="small mt-1">
                                                @if($report->student)
                                                    {{ $report->student->first_name }}
                                                    {{ $report->student->middle_initial ? $report->student->middle_initial . '.' : '' }}
                                                    {{ $report->student->last_name }}

                                                    <br>

                                                    <span class="text-muted">
                                                        {{ $report->student->student_id }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">
                                                        Student record unavailable
                                                    </span>
                                                @endif
                                            </div>

                                        @endif
                                    </td>

                                    <!-- VIEW DETAILS -->
                                    <td>
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-info"
                                            data-bs-toggle="modal"
                                            data-bs-target="#reportModal{{ $report->id }}"
                                        >
                                            View Details
                                        </button>
                                    </td>

                                    <!-- DATE -->
                                    <td>
                                        {{ $report->created_at->format('M d, Y') }}

                                        <div class="small text-muted">
                                            {{ $report->created_at->format('h:i A') }}
                                        </div>
                                    </td>

                                    <!-- STATUS -->
                                    <td>
                                        <span class="status-badge
                                            @if($report->status === 'Pending')
                                                status-pending
                                            @elseif($report->status === 'Reviewing')
                                                status-reviewing
                                            @elseif($report->status === 'Resolved')
                                                status-resolved
                                            @endif
                                        ">
                                            {{ $report->status }}
                                        </span>
                                    </td>

                                    <!-- UPDATE STATUS -->
                                    <td>
                                        <form
                                            action="{{ route('reports.status', $report->id) }}"
                                            method="POST"
                                            class="d-flex flex-column gap-2"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <select
                                                name="status"
                                                class="form-select form-select-sm"
                                                required
                                            >
                                                @foreach($statuses as $status)
                                                    <option
                                                        value="{{ $status }}"
                                                        {{ $report->status === $status ? 'selected' : '' }}
                                                    >
                                                        {{ $status }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-primary"
                                            >
                                                Update
                                            </button>
                                        </form>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="9">
                                        <div class="empty-state">
                                            <div class="fs-1 mb-2">📭</div>
                                            <h5>No Reports Found</h5>
                                            <p class="mb-0">
                                                Student-submitted reports will appear here.
                                            </p>
                                        </div>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <!-- PAGINATION -->
                <div class="mt-3">
                    {{ $reports->links() }}
                </div>

            </div>

        </div>

    </div>
</div>

<!-- REPORT MODALS: DIRECTLY UNDER BODY -->
@foreach($reports as $report)

    <div
        class="modal fade report-modal"
        id="reportModal{{ $report->id }}"
        tabindex="-1"
        aria-labelledby="reportModalLabel{{ $report->id }}"
        aria-hidden="true"
    >

        <div class="modal-dialog modal-dialog-centered modal-lg">

            <div class="modal-content">

                <div class="modal-header">

                    <div>
                        <h5
                            class="modal-title fw-bold"
                            id="reportModalLabel{{ $report->id }}"
                        >
                            Report Details #{{ $report->id }}
                        </h5>

                        <small class="text-info">
                            Student Concern Report
                        </small>
                    </div>

                    <button
                        type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>

                </div>

                <div class="modal-body">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <div class="report-detail-box">
                                <div class="report-detail-label">
                                    ORGANIZATION
                                </div>

                                <div class="report-detail-value">
                                    {{ $report->organization->name ?? 'Unavailable' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="report-detail-box">
                                <div class="report-detail-label">
                                    EVENT
                                </div>

                                <div class="report-detail-value">
                                    {{ $report->event->event_name ?? 'Unavailable' }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="report-detail-box">
                                <div class="report-detail-label">
                                    CONCERN CATEGORY
                                </div>

                                <div class="report-detail-value">
                                    {{ $report->concern_type }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="report-detail-box">
                                <div class="report-detail-label">
                                    REPORTER
                                </div>

                                <div class="report-detail-value">

                                    @if($report->is_anonymous)

                                        <span class="identity-anonymous fw-bold">
                                            Anonymous
                                        </span>

                                    @else

                                        <span class="identity-identified fw-bold">
                                            Identified
                                        </span>

                                        @if($report->student)
                                            <div class="mt-1">
                                                {{ $report->student->first_name }}
                                                {{ $report->student->middle_initial ? $report->student->middle_initial . '.' : '' }}
                                                {{ $report->student->last_name }}
                                            </div>

                                            <small class="text-secondary">
                                                Student ID:
                                                {{ $report->student->student_id }}
                                            </small>
                                        @else
                                            <div class="small text-secondary">
                                                Student record unavailable
                                            </div>
                                        @endif

                                    @endif

                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="report-detail-box">
                                <div class="report-detail-label">
                                    DATE SUBMITTED
                                </div>

                                <div class="report-detail-value">
                                    {{ $report->created_at->format('F d, Y') }}
                                    <br>
                                    {{ $report->created_at->format('h:i A') }}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="report-detail-box">
                                <div class="report-detail-label">
                                    CURRENT STATUS
                                </div>

                                <div class="report-detail-value">
                                    {{ $report->status }}
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="report-detail-box">

                                <div class="report-detail-label">
                                    FULL DESCRIPTION
                                </div>

                                <div
                                    class="report-detail-value"
                                    style="white-space: pre-wrap;"
                                >{{ $report->description }}</div>

                            </div>
                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-outline-light"
                        data-bs-dismiss="modal"
                    >
                        Close
                    </button>

                </div>

            </div>

        </div>

    </div>

@endforeach

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const reportModals = document.querySelectorAll('.report-modal');

    reportModals.forEach(function (modalElement) {

        // Move modal directly under body to avoid parent CSS conflicts.
        document.body.appendChild(modalElement);

        // Initialize Bootstrap modal.
        const modal = new bootstrap.Modal(modalElement, {
            backdrop: true,
            keyboard: true,
            focus: true
        });

        // Make sure modal is restored cleanly when closed.
        modalElement.addEventListener('hidden.bs.modal', function () {
            document.body.classList.remove('modal-open');
        });

    });

});
</script>

</body>
</html>



