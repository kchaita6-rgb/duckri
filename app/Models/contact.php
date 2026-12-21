<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model: contact
 * แมปกับตาราง `contacts` (ใช้ชื่อตารางตามค่าเริ่มต้นของ Eloquent จากชื่อคลาสพหูพจน์)
 *
 * ข้อมูลหลักที่เก็บ:
 * - ข้อมูลผู้ติดต่อทั่วไป: name, email, phone และ timestamps (created_at / updated_at)
 *
 * ความสัมพันธ์: ไม่มี FK ผูกกับตารางอื่น
 * หมายเหตุ: ใช้ $guarded = ['id'] เพื่อให้บันทึกข้อมูลผ่าน mass-assignment ได้ทุกฟิลด์ยกเว้น id
 */
class contact extends Model
{
    //
    protected $guarded = ['id'];
}
