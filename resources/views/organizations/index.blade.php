
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOEAMS | Organization Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    @include('partials.theme')
</head>

<body>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Organization Management</h2>
            <p class="text-muted">Manage student organizations</p>
        </div>

        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
            Back to Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- Add Organization -->
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-bold">Add New Organization</div>

        <div class="card-body">
            <form action="{{ route('organizations.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Organization Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Acronym</label>
                        <input type="text" name="acronym" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Category</label>
                        <input type="text" name="category" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Description</label>
                        <input type="text" name="description" class="form-control">
                    </div>

                </div>

                <button type="submit" class="btn btn-primary mt-3">
                    Add Organization
                </button>
            </form>
        </div>
    </div>

    <!-- Organization List -->
    <div class="card shadow-sm">
        <div class="card-header fw-bold">Organization List</div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Acronym</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($organizations as $organization)
                        <tr>
                            <td>{{ $organization->name }}</td>
                            <td>{{ $organization->acronym ?? '-' }}</td>
                            <td>{{ $organization->category ?? '-' }}</td>
                            <td>
                                <span class="badge bg-{{ $organization->status === 'active' ? 'success' : 'secondary' }}">
                                    {{ ucfirst($organization->status) }}
                                </span>
                            </td>

                            <td>
                                <form action="{{ route('organizations.destroy', $organization->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Delete this organization?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                No organizations added yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
