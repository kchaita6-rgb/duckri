<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Model: purchase_order
 * แมปกับตาราง `purchase_order` สำหรับเก็บคำสั่งซื้อสินค้าของลูกค้าบนหน้าเว็บไซต์
 *
 * ข้อมูลหลักที่เก็บ:
 * - order_number, ข้อมูลผู้รับ/ที่อยู่จัดส่ง (first_name, last_name, address1-3, postcode, phone, email)
 * - ยอดเงิน (sub_total, vat, total_cost), สลิปโอนเงิน (img_pay_slip), เลขพัสดุ/หมายเหตุแอดมิน (จาก migration เสริม)
 * - status: 0=รอชำระเงิน, 1=ชำระเงินแล้ว, 2=กำลังเตรียมสินค้า, 3=จัดส่งแล้ว, 4=ยกเลิก
 * - เปิดใช้ timestamps (created_at / updated_at)
 *
 * ความสัมพันธ์ (อ้างอิงผ่าน FK ในระดับ Controller/Service ไม่ได้ประกาศเมธอด Eloquent):
 * - user_id -> ตาราง `users` (ผู้สั่งซื้อ)
 * - staff_id -> ตาราง `users` (เจ้าหน้าที่ผู้ดูแลออเดอร์)
 * - ถูกอ้างอิงโดย `relate_order_product.purchase_order_id`, `production_queues.order_id`
 *   และ `drd_projects` (sourceType = 'PURCHASE_ORDER', sourceRefId = id)
 */
class purchase_order extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'purchase_order';
    //public $timestamps = false; // variable for without timestamps.
    
}
