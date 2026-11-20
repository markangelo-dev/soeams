
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report / Concerns | SOEAMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    @include('partials.theme')

    <style>
        body {
            min-height: 100vh;
            background: #07111f;
            color: #eaf7ff;
        }

        .report-container {
            max-width: 850px;
            margin: 45px auto;
            padding: 0 18px;
        }

        .report-card {
            background: rgba(12, 29, 48, .78);
            border: 1px solid rgba(0, 220, 255, .28);
            border-radius: 20px;
            padding: 30px;
            backdrop-filter: blur(16px);
            box-shadow: 0 0 25px rgba(0, 200, 255, .08);
        }

        .form-label {
            color: #dff8ff;
            font-weight: 600;
        }

        .form-control, .form-select {
            background-color: rgba(4, 17, 31, .85);
            color: white;
            border: 1px solid rgba(0, 220, 255, .25);
            border-radius: 10px;
            padding: 12px;
        }

        .form-control:focus, .form-select:focus {
            background-color: rgba(4, 17, 31, .95);
            color: white;
            border-color: #00d9ff;
            box-shadow: 0 0 10px rgba(0, 217, 255, .2);
        }

        .form-select option {
            background: #10243a;
            color: white;
        }

        .form-control::placeholder {
            color: #8da8bb;
        }

        .identity-option {
            background: rgba(4, 17, 31, .65);
            border: 1px solid rgba(0, 220, 255, .2);
            border-radius: 12px;
            padding: 15px;
            height: 100%;
        }

        .identity-option input {
            accent-color: #00d9ff;
        }

        .btn-submit {
            background: #00bcd4;
            color: #04111f;
            border: none;
            font-weight: 700;
            border-radius: 10px;
            padding: 12px 25px;
        }

        .btn-submit:hover {
            background: #40e8ff;
            color: #04111f;
        }

        .btn-back {
            color: #72eaff;
            text-decoration: none;
        }

        .btn-back:hover {
            color: white;
        }

        .muted-text {
            color: #9db5c8;
            font-size: .9rem;
        }
    </style>
</head>
<body>

<div class="report-container">

    <a href="{{ route('student.dashboard') }}" class="btn-back">
        ← Back to Student Dashboard
    </a>

    <div class="report-card mt-3">

        <h2 class="fw-bold mb-2">Report / Concerns</h2>
        <p class="muted-text mb-4">
            Submit a concern regarding an ongoing student organization event.
        </p>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Please check the following:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('student.reports.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Organization</label>
                <select name="organization_id" id="organization"
                        class="form-select" required>
                    <option value="">Select organization</option>
                    @foreach($organizations as $organization)
                        <option value="{{ $organization->id }}"
                            @selected(old('organization_id') == $organization->id)>
                            {{ $organization->name }}
                        </option>
                    @endforeach
                </select>
                <small class="muted-text">
                    Choose the organization hosting the event.
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">Ongoing Event</label>
                <select name="event_id" id="event"
                        class="form-select" required disabled>
                    <option value="">Select an organization first</option>
                </select>
                <small class="muted-text">
                    Only ongoing events from the selected organization will appear.
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">Concern Category</label>
                <select name="concern_type" class="form-select" required>
                    <option value="">Select concern category</option>
                    @foreach($concernTypes as $type)
                        <option value="{{ $type }}"
                            @selected(old('concern_type') == $type)>
                            {{ $type }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control"
                          rows="5" minlength="10" maxlength="3000"
                          placeholder="Describe your concern in detail..."
                          required>{{ old('description') }}</textarea>
                <small class="muted-text">
                    Minimum 10 characters, maximum 3000 characters.
                </small>
            </div>

            <div class="mb-4">
                <label class="form-label d-block mb-2">
                    Submission Identity
                </label>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="identity-option d-block">
                            <input type="radio" name="is_anonymous"
                                   value="1"
                                   @checked(old('is_anonymous', '1') == '1')
                                   required>
                            <strong class="ms-2">Anonymous</strong>
                            <p class="muted-text mt-2 mb-0">
                                Your student identity will not be stored in the report record or shown to administrators.
                            </p>
                        </label>
                    </div>

                    <div class="col-md-6">
                        <label class="identity-option d-block">
                            <input type="radio" name="is_anonymous"
                                   value="0"
                                   @checked(old('is_anonymous') == '0')
                                   required>
                            <strong class="ms-2">Identified</strong>
                            <p class="muted-text mt-2 mb-0">
                                Your student identity will be attached to the report and visible to authorized administrators.
                            </p>
                        </label>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 justify-content-end">
                <a href="{{ route('student.dashboard') }}"
                   class="btn btn-outline-info">
                    Cancel
                </a>

                <button type="submit" class="btn-submit">
                    Submit Report
                </button>
            </div>

        </form>
    </div>
</div>

<script>
    const organizationSelect = document.getElementById('organization');
    const eventSelect = document.getElementById('event');
    const eventsBaseUrl = @json(url('/student/reports/events'));
    const oldEventId = @json(old('event_id'));

    async function loadEvents(organizationId, selectedEvent = '') {
        eventSelect.innerHTML = '';

        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = organizationId
            ? 'Loading ongoing events...'
            : 'Select an organization first';

        eventSelect.appendChild(placeholder);
        eventSelect.disabled = true;

        if (!organizationId) return;

        try {
            const response = await fetch(
                `${eventsBaseUrl}/${encodeURIComponent(organizationId)}`,
                {
                    headers: { 'Accept': 'application/json' }
                }
            );

            if (!response.ok) {
                throw new Error('Unable to load events.');
            }

            const events = await response.json();
            eventSelect.innerHTML = '';

            const firstOption = document.createElement('option');
            firstOption.value = '';
            firstOption.textContent = events.length
                ? 'Select ongoing event'
                : 'No ongoing events available';

            eventSelect.appendChild(firstOption);

            events.forEach(event => {
                const option = document.createElement('option');
                option.value = event.id;

                let label = event.event_name;

                if (event.event_date) {
                    label += ` — ${event.event_date}`;
                }

                option.textContent = label;
                option.selected = String(event.id) === String(selectedEvent);

                eventSelect.appendChild(option);
            });

            eventSelect.disabled = events.length === 0;

        } catch (error) {
            eventSelect.innerHTML = '';
            const option = document.createElement('option');
            option.value = '';
            option.textContent = 'Failed to load events. Please try again.';
            eventSelect.appendChild(option);
            eventSelect.disabled = true;
        }
    }

    organizationSelect.addEventListener('change', function () {
        loadEvents(this.value);
    });

    if (organizationSelect.value) {
        loadEvents(organizationSelect.value, oldEventId);
    }
</script>

</body>
</html>
