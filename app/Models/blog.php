<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Model: blog
 * แมปกับตาราง `blog` สำหรับเก็บบทความ ข่าวสาร และคอนเทนต์หน้าเว็บไซต์
 *
 * ข้อมูลหลักที่เก็บ:
 * - title, description, content (และคอลัมน์เสริมจาก migration เช่น ภาษาอังกฤษ/canvas), รูปปก (img), สถานะเผยแพร่ (status)
 * - เปิดใช้ timestamps (created_at / updated_at)
 *
 * ความสัมพันธ์: ไม่มี FK ผูกกับตารางอื่นโดยตรง
 * หมายเหตุ: ใช้ $guarded = ['id'] ตามสไตล์ legacy model ของโปรเจกต์
 */
class blog extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'blog';
    //public $timestamps = false; // variable for without timestamps.
    
}
