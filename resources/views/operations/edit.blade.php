<!DOCTYPE html>
<html>
<head>
    <title>Edit Operation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Edit Operation</h2>

<form method="POST" action="{{ route('operations.update', $operation->id) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>OT Room</label>
        <input type="text" name="ot_room" class="form-control" value="{{ $operation->ot_room }}">
    </div>

    <div class="mb-3">
        <label>Patient Name</label>
        <input type="text" name="patient_name" class="form-control" value="{{ $operation->patient_name }}">
    </div>

    <div class="mb-3">
        <label>Procedure</label>
        <input type="text" name="procedure" class="form-control" value="{{ $operation->procedure }}">
    </div>

    <div class="mb-3">
        <label>OT Type</label>
        <input type="text" name="ot_type" class="form-control" value="{{ $operation->ot_type }}">
    </div>

    <div class="mb-3">
        <label>Status</label>
        <select name="ot_status" class="form-control">
            <option value="Pending" {{ $operation->ot_status == 'Pending' ? 'selected' : '' }}>Pending</option>
            <option value="Ongoing" {{ $operation->ot_status == 'Ongoing' ? 'selected' : '' }}>Ongoing</option>
            <option value="Completed" {{ $operation->ot_status == 'Completed' ? 'selected' : '' }}>Completed</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Lead Surgeon</label>
        <input type="text" name="lead_surgeon" class="form-control" value="{{ $operation->lead_surgeon }}">
    </div>

    <div class="mb-3">
        <label>Consultant</label>
        <input type="text" name="consultant" class="form-control" value="{{ $operation->consultant }}">
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('operations.index') }}" class="btn btn-secondary">Cancel</a>

</form>

</body>
</html>
