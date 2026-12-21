<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Model: quatation (คงชื่อสะกดตามตารางเดิมในฐานข้อมูล ห้ามเปลี่ยนชื่อคลาส/ตาราง)
 * แมปกับตาราง `quatation` สำหรับเก็บคำขอใบเสนอราคาและข้อมูลใบเสนอราคาจากลูกค้า
 *
 * ข้อมูลหลักที่เก็บ:
 * - user_id, name, email, solution_id, detail, status (0=รอดำเนินการ, 1=ส่งใบเสนอราคาแล้ว, 2=ยกเลิก)
 * - คอลัมน์เสริมจาก migration ภายหลัง: quote_number, company, quote_type, items_json,
 *   total_amount, pdf_path, sent_at, admin_note ฯลฯ
 * - เปิดใช้ timestamps (created_at / updated_at)
 *
 * ความสัมพันธ์ (อ้างอิงผ่าน FK ในระดับ Controller/Service ไม่ได้ประกาศเมธอด Eloquent):
 * - user_id -> ตาราง `users` (0 หมายถึงลูกค้าที่ไม่ได้ล็อกอิน/Guest)
 * - solution_id -> ตาราง `solution`
 * - ถูกอ้างอิงโดย `drd_projects` (sourceType = 'QUOTATION', sourceRefId = id)
 */
class quatation extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'quatation';
    //public $timestamps = false; // variable for without timestamps.
    
}
