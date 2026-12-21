<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Model: solution_picture
 * แมปกับตาราง `solution_picture` สำหรับเก็บรูปภาพประกอบของโซลูชัน/เครื่องจักร (ไม่มี timestamps)
 *
 * ข้อมูลหลักที่เก็บ:
 * - solution_id, name (ชื่อไฟล์รูปภาพ)
 *
 * ความสัมพันธ์ (อ้างอิงผ่าน FK ในระดับ Query ไม่ได้ประกาศเมธอด Eloquent):
 * - solution_id -> ตาราง `solution`
 */
class solution_picture extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'solution_picture';
    public $timestamps = false; // variable for without timestamps.
    
}
