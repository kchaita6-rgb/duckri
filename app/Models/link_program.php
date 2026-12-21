<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Model: link_program
 * แมปกับตาราง `link_program` สำหรับเก็บลิงก์ดาวน์โหลดโปรแกรม/เครื่องมือและระดับสิทธิ์การเข้าถึง
 *
 * ข้อมูลหลักที่เก็บ:
 * - program_name, link: ชื่อโปรแกรมและ URL ปลายทาง
 * - level: ระดับสิทธิ์ผู้ใช้ที่มองเห็น/ดาวน์โหลดได้, status: สถานะเปิด/ปิดการแสดงผล
 * - เปิดใช้ timestamps (created_at / updated_at)
 *
 * ความสัมพันธ์: ไม่มี FK ผูกกับตารางอื่นโดยตรง
 */
class link_program extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'link_program';
    //public $timestamps = false; // variable for without timestamps.
    
}
