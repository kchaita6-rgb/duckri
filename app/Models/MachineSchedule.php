<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model: MachineSchedule
 * แมปกับตาราง `machine_schedules` สำหรับเก็บตารางการใช้งาน/ซ่อมบำรุงเครื่องจักรในระบบหลังบ้าน
 *
 * ข้อมูลหลักที่เก็บ:
 * - machine_code, machine_name: รหัสและชื่อเครื่องจักร
 * - task_title, task_type (production/maintenance/calibration/standby), status (scheduled/running/maintenance/completed/paused)
 * - operator_name, scheduled_start, scheduled_end, utilization_pct, notes
 *
 * ความสัมพันธ์ (อ้างอิงผ่าน FK ในระดับ Query ไม่ได้ประกาศเมธอด Eloquent):
 * - solution_id (nullable) -> ตาราง `solution`
 */
class MachineSchedule extends Model
{
    protected $table = 'machine_schedules';
    protected $fillable = [
        'solution_id', 'machine_code', 'machine_name', 'task_title',
        'task_type', 'status', 'operator_name', 'scheduled_start',
        'scheduled_end', 'utilization_pct', 'notes'
    ];
}
