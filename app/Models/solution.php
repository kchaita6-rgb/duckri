<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Model: solution
 * แมปกับตาราง `solution` สำหรับเก็บรายการโซลูชัน/เครื่องจักรสั่งทำที่แสดงบนหน้าเว็บไซต์
 *
 * ข้อมูลหลักที่เก็บ:
 * - name (และคอลัมน์ภาษาอังกฤษจาก migration), price, about, description, status
 * - เปิดใช้ timestamps (created_at / updated_at)
 *
 * ความสัมพันธ์ (อ้างอิงผ่าน FK ในระดับ Query ไม่ได้ประกาศเมธอด Eloquent):
 * - ถูกอ้างอิงโดย `solution_picture.solution_id`, `quatation.solution_id`,
 *   `machine_schedules.solution_id` และ `drd_stock_items.webSolutionId`
 */
class solution extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'solution';
    //public $timestamps = false; // variable for without timestamps.
    
}
