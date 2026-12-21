<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Model: address
 * แมปกับตาราง `address` สำหรับเก็บที่อยู่จัดส่ง/ติดต่อของสมาชิก
 *
 * ข้อมูลหลักที่เก็บ:
 * - ชื่อ-นามสกุลผู้รับ (first_name, last_name), ที่อยู่ 3 บรรทัด (address1-3), รหัสไปรษณีย์ (postcode), เบอร์โทร (phone)
 * - เปิดใช้ timestamps (created_at / updated_at)
 *
 * ความสัมพันธ์ (อ้างอิงผ่าน FK ในระดับ Controller/Query ไม่ได้ประกาศเมธอด Eloquent):
 * - user_id -> ตาราง `users` (สมาชิกเจ้าของที่อยู่)
 *
 * หมายเหตุ: ใช้ $guarded = ['id'] เพื่อให้ mass-assign คอลัมน์อื่นได้ยกเว้น id
 */
class address extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'address';
    //public $timestamps = false; // variable for without timestamps.
    
}
