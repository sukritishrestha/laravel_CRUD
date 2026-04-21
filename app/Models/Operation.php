<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Operation extends Model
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
}
