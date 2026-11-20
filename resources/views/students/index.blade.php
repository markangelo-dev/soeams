
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOEAMS | Student Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .content {
            padding: 30px;
        }

        .delete-btn {
            border-radius: 8px;
        }
    </style>

    @include('partials.theme')
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-3">

            <h4 class="text-white fw-bold mb-4">SOEAMS</h4>

            <small class="text-secondary">MAIN MENU</small>

            <a href="{{ url('/admin/dashboard') }}">Dashboard</a>
            <a href="{{ route('students.index') }}" class="active">Students</a>
            <a href="{{ url('/organizations') }}">Organizations</a>
            <a href="{{ url('/events') }}">Events</a>
            <a href="{{ url('/registrations') }}">Registrations</a>
            <a href="{{ url('/attendance') }}">Attendance</a>
            <a href="{{ url('/reports') }}">Reports</a>

            <hr>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-light w-100" type="submit">
                    Logout
                </button>
            </form>

        </div>

        <!-- Main Content -->
        <div class="col-md-10 content">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold">Student Management</h2>
                    <p class="text-muted">
                        Manage registered students in SOEAMS.
                    </p>
                </div>

                <button class="btn btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#addStudentModal">
                    + Add Student
                </button>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}

                    <button type="button" class="btn-close"
                            data-bs-dismiss="alert"></button>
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

            <!-- Students Table -->
            <div class="card p-4">

                <h5 class="fw-bold mb-3">Registered Students</h5>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>Student ID</th>
                                <th>First Name</th>
                                <th>Middle Initial</th>
                                <th>Last Name</th>
                                <th>Email</th>
                                <th>Course</th>
                                <th>Year Level</th>
                                <th>Phone</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($students as $student)
                                <tr>
                                    <td>{{ $student->student_id }}</td>
                                    <td>{{ $student->first_name }}</td>
                                    <td>{{ $student->middle_initial ?: 'N/A' }}</td>
                                    <td>{{ $student->last_name }}</td>
                                    <td>{{ $student->email }}</td>
                                    <td>{{ $student->course }}</td>
                                    <td>{{ $student->year_level }}</td>
                                    <td>{{ $student->phone ?? 'N/A' }}</td>

                                    <!-- Delete Button -->
                                    <td>
                                        <form action="{{ route('students.destroy', $student->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this student? This action cannot be undone.');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm delete-btn">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted">
                                        No students registered yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <small class="text-muted">
                    Total Students: {{ $students->count() }}
                </small>

            </div>

        </div>
    </div>
</div>

<!-- Add Student Modal -->
<div class="modal fade" id="addStudentModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form action="{{ route('students.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Add New Student</h5>

                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">Student ID</label>
                            <input type="text" name="student_id"
                                   class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email"
                                   class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">First Name</label>
                            <input type="text" name="first_name"
                                   class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Middle Initial</label>
                            <input type="text" name="middle_initial"
                                   class="form-control"
                                   maxlength="10"
                                   placeholder="e.g. G.">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="last_name"
                                   class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Course</label>
                            <input type="text" name="course"
                                   class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Year Level</label>
                            <select name="year_level" class="form-select" required>
                                <option value="">Select Year Level</option>
                                <option value="1st Year">1st Year</option>
                                <option value="2nd Year">2nd Year</option>
                                <option value="3rd Year">3rd Year</option>
                                <option value="4th Year">4th Year</option>
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone"
                                   class="form-control">
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Save Student
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>



