<!DOCTYPE html>
<html>
<head>
    <title>View Operation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h2>Operation Details</h2>

    <div class="card p-3">
        <p><strong>OT Room:</strong> {{ $operation->ot_room }}</p>
        <p><strong>Patient Name:</strong> {{ ucfirst($operation->patient_name) }}</p>
        <p><strong>Procedure:</strong> {{ ucfirst($operation->procedure) }}</p>
        <p><strong>OT Type:</strong> {{ ucfirst($operation->ot_type) }}</p>
        <p><strong>Status:</strong> {{ ucfirst($operation->ot_status) }}</p>
        <p><strong>Lead Surgeon:</strong> {{ ucfirst($operation->lead_surgeon) }}</p>
        <p><strong>Consultant:</strong> {{ ucfirst($operation->consultant) }}</p>
        <p><strong>Start Time:</strong> {{ $operation->start_time }}</p>
        <p><strong>End Time:</strong> {{ $operation->end_time }}</p>
        <p><strong>Notes:</strong> {{ $operation->notes }}</p>
    </div>

    <a href="{{ route('operations.index') }}" class="btn btn-secondary mt-3">Back</a>

</body>
</html>
