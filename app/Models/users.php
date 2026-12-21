<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Model: users
 * แมปกับตาราง `users` สำหรับเก็บทั้งบัญชีสมาชิกหน้าเว็บไซต์และบัญชีพนักงานหลังบ้าน
 *
 * ข้อมูลหลักที่เก็บ:
 * - username, email, password (ซ่อนใน $hidden พร้อม remember_token), prefix, firstname, surname, phone
 * - user_type: แยกประเภทผู้ใช้ (เช่น 1 = สมาชิกทั่วไป, 4 = Staff/Admin หลังบ้าน, 8 = Programmer)
 * - level, status (1=ใช้งาน, 0=ปิดใช้งาน), email_verify, email_verified_at
 * - คอลัมน์เสริมสำหรับพนักงานหลังบ้าน (จาก migration ภายหลัง): name, backend_role, position, department_name
 *
 * ความสัมพันธ์ (อ้างอิงผ่าน FK หรือ email ในระดับ Service/Controller):
 * - ถูกอ้างอิงโดย `address.user_id`, `purchase_order.user_id/staff_id`, `quatation.user_id`,
 *   `customer_notifications.user_id`, `audit_logs.user_id`
 * - ซิงก์ข้อมูลพนักงานไปยังตาราง `drd_users` ผ่าน BackendStaffService::syncToDrdUsers() (จับคู่ด้วยอีเมล)
 *
 * ข้อควรระวัง: ใช้ $guarded = ['id'] และไม่ได้ extend Authenticatable (ระบบจัดการ login/session เอง)
 * เวลาแก้ไขสิทธิ์หรือสร้างพนักงานควรทำผ่าน BackendStaffService เสมอเพื่อไม่ให้ข้อมูลกับ drd_users หลุดซิงก์
 */
class users extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'users';
    protected $hidden = ['password', 'remember_token'];
    //public $timestamps = false; // variable for without timestamps.
    
}
