
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOEAMS | Student Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            background: #172b4d;
            min-height: 100vh;
        }

        .sidebar .nav-link {
            display: block;
            padding: 13px 15px;
            border-radius: 8px;
            color: white !important;
            text-decoration: none;
        }

        .sidebar .nav-link:hover {
            background: #0d6efd;
        }

        .content {
            padding: 30px;
        }

        .card {
            border: none;
            border-radius: 12px;
        }
    </style>
</head>

<body>
<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-3">
            <h4 class="text-white mb-4">SOEAMS</h4>
            <small class="text-secondary">MAIN MENU</small>

            <nav class="nav flex-column">
                <a class="nav-link" href="/">Dashboard</a>
                <a class="nav-link active" href="/students">Students</a>
                <a class="nav-link" href="/organizations">Organizations</a>
                <a class="nav-link" href="/events">Events</a>
                <a class="nav-link" href="/registrations">Registrations</a>
                <a class="nav-link" href="/attendance">Attendance</a>
                <a class="nav-link" href="/reports">Reports</a>
            </nav>

            <hr class="text-white">
        </div>

        <!-- Main Content -->
        <div class="col-md-10 content">

            <h2 class="fw-bold">Student Management</h2>
            <p class="text-muted">Manage student information and records.</p>

            <!-- Success Message -->
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Error Messages -->
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Add Student Form -->
            <div class="card shadow-sm p-4 mb-4">
                <h5 class="fw-bold mb-3">Add New Student</h5>

                <form action="/students" method="POST">
                    @csrf

                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="form-label">Student ID</label>
                            <input
                                type="text"
                                name="student_id"
                                class="form-control"
                                value="{{ old('student_id') }}"
                                required
                            >
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">First Name</label>
                            <input
                                type="text"
                                name="first_name"
                                class="form-control"
                                value="{{ old('first_name') }}"
                                required
                            >
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Last Name</label>
                            <input
                                type="text"
                                name="last_name"
                                class="form-control"
                                value="{{ old('last_name') }}"
                                required
                            >
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Email</label>
                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                value="{{ old('email') }}"
                                required
                            >
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Course</label>
                            <input
                                type="text"
                                name="course"
                                class="form-control"
                                value="{{ old('course') }}"
                                required
                            >
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Year Level</label>
                            <select name="year_level" class="form-select" required>
                                <option value="">Select Year</option>
                                <option value="1st Year">1st Year</option>
                                <option value="2nd Year">2nd Year</option>
                                <option value="3rd Year">3rd Year</option>
                                <option value="4th Year">4th Year</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Phone Number</label>
                            <input
                                type="text"
                                name="phone"
                                class="form-control"
                                value="{{ old('phone') }}"
                            >
                        </div>

                    </div>

                    <button type="submit" class="btn btn-primary mt-4">
                        Add Student
                    </button>
                </form>
            </div>

            <!-- Student Records -->
            <div class="card shadow-sm p-4">
                <h5 class="fw-bold mb-3">Student Records</h5>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead class="table-primary">
                            <tr>
                                <th>Student ID</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Course</th>
                                <th>Year Level</th>
                                <th>Phone</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($students as $student)
                                <tr>
                                    <td>{{ $student->student_id }}</td>
                                    <td>{{ $student->first_name }} {{ $student->last_name }}</td>
                                    <td>{{ $student->email }}</td>
                                    <td>{{ $student->course }}</td>
                                    <td>{{ $student->year_level }}</td>
                                    <td>{{ $student->phone ?? 'N/A' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        No student records found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>

            <!-- Footer -->
            <p class="text-center text-muted mt-4">
                © 2026 SOEAMS - Student Management System
            </p>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
