<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model: AuditLog
 * แมปกับตาราง `audit_logs` สำหรับบันทึกประวัติการใช้งานและการกระทำสำคัญของผู้ดูแลระบบ (Audit Trail)
 *
 * ข้อมูลหลักที่เก็บ:
 * - user_id, user_type: ผู้ที่ทำรายการ (อ้างอิงจาก session หลังบ้าน เช่น 4 = Staff/Admin, 8 = Programmer)
 * - action: ชื่อเหตุการณ์ เช่น login, update_order, save_staff
 * - target_type / target_id: ประเภทและรหัสข้อมูลที่ถูกกระทำ (polymorphic แบบหลวมๆ ไม่ได้ผูก relation ตายตัว)
 * - details: รายละเอียดเพิ่มเติมในรูปแบบ JSON (cast เป็น array โดยข้อมูลอ่อนไหวจะถูก redact ผ่าน AuditLogger ก่อนบันทึก)
 * - ip_address, user_agent: ข้อมูลเครือข่ายและเบราว์เซอร์ของผู้ใช้ ณ เวลาที่ทำรายการ
 *
 * หมายเหตุ: แนะนำให้บันทึกผ่าน App\Services\AuditLogger::log() แทนการ create() ตรงๆ
 * เพื่อให้ระบบสร้างตารางให้อัตโนมัติหากยังไม่มี และตัดข้อมูลลับ/PII ออกก่อนลงฐานข้อมูล
 */
class AuditLog extends Model
{
    protected $table = 'audit_logs';

    protected $fillable = [
        'user_id',
        'user_type',
        'action',
        'target_type',
        'target_id',
        'details',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'user_type' => 'integer',
        'details' => 'array',
    ];
}
