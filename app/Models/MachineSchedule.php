<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MachineSchedule extends Model
{
    protected $table = 'machine_schedules';
    protected $fillable = [
        'solution_id', 'machine_code', 'machine_name', 'task_title',
        'task_type', 'status', 'operator_name', 'scheduled_start',
        'scheduled_end', 'utilization_pct', 'notes'
    ];
}
