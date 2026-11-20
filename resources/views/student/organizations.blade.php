

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOEAMS | Organizations</title>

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

    <h3 class="fw-bold">Student Organizations</h3>

    <p class="text-muted">
        View all active student organizations.
    </p>

    <div class="row g-3 mt-3">

        @forelse($organizations as $organization)

            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">

                        <h5 class="fw-bold">
                            {{ $organization->name }}
                        </h5>

                        <p class="text-primary fw-semibold">
                            {{ $organization->acronym ?? 'No acronym' }}
                        </p>

                        <p>
                            {{ $organization->description ?? 'No description available.' }}
                        </p>

                        <p class="mb-1">
                            <strong>Category:</strong>
                            {{ $organization->category ?? 'N/A' }}
                        </p>

                        <span class="badge bg-success">
                            {{ ucfirst($organization->status) }}
                        </span>

                    </div>
                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-info">
                    No active organizations available yet.
                </div>
            </div>

        @endforelse

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

