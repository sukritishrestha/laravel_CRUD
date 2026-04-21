<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operations List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>OT Records</h2>
        <a href="{{ route('operations.create') }}" class="btn btn-primary">Add Operation</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('operations.index') }}" class="row mb-4">
    <div class="col-md-2">
        <input type="text" name="ot_room" class="form-control" placeholder="OT Room">
    </div>

    <div class="col-md-2">
        <input type="text" name="ot_type" class="form-control" placeholder="OT Type">
    </div>

    <div class="col-md-2">
        <select name="ot_status" class="form-select">
            <option value="">Status</option>
            <option value="Pending">Pending</option>
            <option value="Ongoing">Ongoing</option>
            <option value="Completed">Completed</option>
        </select>
    </div>

    <div class="col-md-3">
        <input type="text" name="search" class="form-control" placeholder="Search patient or procedure">
    </div>

    <div class="col-md-3">
        <button class="btn btn-primary">Search</button>
        <a href="{{ route('operations.index') }}" class="btn btn-secondary">Reset</a>
    </div>
</form>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>OT Room</th>
                        <th>Patient Name</th>
                        <th>Procedure</th>
                        <th>OT Type</th>
                        <th>OT Status</th>
                        <th>Lead Surgeon</th>
                        <th>Consultant</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($operations as $operation)
                        <tr>
                            <td>{{ $operation->id }}</td>
                            <td>{{ $operation->ot_room }}</td>
                            <td>{{ $operation->patient_name }}</td>
                            <td>{{ $operation->procedure }}</td>
                            <td>{{ $operation->ot_type }}</td>
                            <td>{{ $operation->ot_status }}</td>
                            <td>{{ $operation->lead_surgeon }}</td>
                            <td>{{ $operation->consultant }}</td>
  <td>
    <a href="{{ route('operations.show', $operation->id) }}"
       class="btn btn-info btn-sm">View</a>

    <a href="{{ route('operations.edit', $operation->id) }}"
       class="btn btn-warning btn-sm">Edit</a>
</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">No records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-3">
    {{ $operations->links() }}
</div>
        </div>
    </div>
</div>
</body>
</html>
