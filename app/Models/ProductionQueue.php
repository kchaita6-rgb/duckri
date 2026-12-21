<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model: ProductionQueue
 * แมปกับตาราง `production_queues` สำหรับเก็บคิวงานผลิตในระบบปฏิบัติการหลังบ้าน
 *
 * ข้อมูลหลักที่เก็บ:
 * - queue_code (unique), title, customer_name, qty, completed_qty
 * - status (queued/in_progress/qc/completed/delayed), priority (normal/high/urgent)
 * - machine_name, assigned_to, start_date, due_date, notes
 *
 * ความสัมพันธ์ (อ้างอิงผ่าน FK ในระดับ Query ไม่ได้ประกาศเมธอด Eloquent):
 * - product_id (nullable) -> ตาราง `product`
 * - order_id (nullable) -> ตาราง `purchase_order`
 */
class ProductionQueue extends Model
{
    protected $table = 'production_queues';
    protected $fillable = [
        'queue_code', 'product_id', 'order_id', 'title', 'customer_name',
        'qty', 'completed_qty', 'status', 'priority', 'machine_name',
        'assigned_to', 'start_date', 'due_date', 'notes'
    ];
}
