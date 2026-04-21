<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Operation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>OT Form</h2>
        <a href="{{ route('operations.index') }}" class="btn btn-secondary">Back</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
            <form action="{{ route('operations.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">OT Room</label>
                        <input type="text" name="ot_room" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Patient Name</label>
                        <input type="text" name="patient_name" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Procedure</label>
                        <input type="text" name="procedure" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">OT Type</label>
                        <input type="text" name="ot_type" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">OT Status</label>
                        <select name="ot_status" class="form-select" required>
                            <option value="">Select Status</option>
                            <option value="Pending">Pending</option>
                            <option value="Ongoing">Ongoing</option>
                            <option value="Completed">Completed</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Lead Surgeon</label>
                        <input type="text" name="lead_surgeon" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Consultant</label>
                        <input type="text" name="consultant" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Start Time</label>
                        <input type="datetime-local" name="start_time" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">End Time</label>
                        <input type="datetime-local" name="end_time" class="form-control">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="4"></textarea>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
