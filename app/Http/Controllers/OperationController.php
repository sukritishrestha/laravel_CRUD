<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Operation;

class OperationController extends Controller
{
    protected $fillable = [
    'ot_room',
    'patient_name',
    'procedure',
    'ot_type',
    'ot_status',
    'lead_surgeon',
    'consultant',
    'start_time',
    'end_time',
    'notes',
];
   public function index(Request $request)
{
    $query = Operation::query();

    if ($request->filled('ot_room')) {
        $query->where('ot_room', $request->ot_room);
    }

    if ($request->filled('ot_type')) {
        $query->where('ot_type', $request->ot_type);
    }

    if ($request->filled('ot_status')) {
        $query->where('ot_status', $request->ot_status);
    }

    if ($request->filled('search')) {
        $query->where(function ($q) use ($request) {
            $q->where('patient_name', 'like', '%' . $request->search . '%')
              ->orWhere('procedure', 'like', '%' . $request->search . '%');
        });
    }

$operations = $query->orderBy('id', 'asc')->paginate(8);

    return view('operations.index', compact('operations'));
}

    public function create()
    {
        return view('operations.create');
    }

   public function store(Request $request)
{
    $request->validate([
        'ot_room' => 'required|string|max:255',
        'patient_name' => 'required|string|max:255',
        'procedure' => 'required|string|max:255',
        'ot_type' => 'required|string|max:255',
        'ot_status' => 'required|string|max:255',
        'lead_surgeon' => 'nullable|string|max:255',
        'consultant' => 'nullable|string|max:255',
        'start_time' => 'nullable|date',
        'end_time' => 'nullable|date',
        'notes' => 'nullable|string',
    ]);

    Operation::create($request->except('_token'));

    return redirect()->route('operations.index');
}
public function show($id)
{
    $operation = Operation::findOrFail($id);
    return view('operations.show', compact('operation'));
}
public function edit($id)
{
    $operation = Operation::findOrFail($id);
    return view('operations.edit', compact('operation'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'ot_room' => 'required',
        'patient_name' => 'required',
        'procedure' => 'required',
        'ot_type' => 'required',
        'ot_status' => 'required',
    ]);

    $operation = Operation::findOrFail($id);
    $operation->update($request->except('_token', '_method'));

    return redirect()->route('operations.index')->with('success', 'Operation updated successfully');
}
}
