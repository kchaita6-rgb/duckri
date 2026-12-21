<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model: InventoryStock
 * แมปกับตาราง `inventory_stocks` สำหรับเก็บสต๊อกสินค้า/วัตถุดิบในโมดูลปฏิบัติการหลังบ้าน (Laravel Operations)
 *
 * ข้อมูลหลักที่เก็บ:
 * - sku (unique), item_name, category_name: รหัส ชื่อ และหมวดหมู่รายการ
 * - current_qty, min_qty, unit, location: ยอดคงเหลือ จุดสั่งซื้อขั้นต่ำ หน่วยนับ และตำแหน่งจัดเก็บ
 * - last_restocked_at: วันเวลาที่เติมสต๊อกล่าสุด
 *
 * ความสัมพันธ์ (อ้างอิงผ่าน FK ในระดับ Query ไม่ได้ประกาศเมธอด Eloquent):
 * - product_id (nullable) -> ตาราง `product`
 *
 * ข้อควรระวัง: ระบบ DRD SPA มีตารางสต๊อกแยกชื่อ `drd_stock_items` (พร้อมระบบจอง/BOM/PO อะไหล่)
 * ก่อนแก้ไขควรตรวจสอบให้แน่ใจว่าหน้างานที่แก้ใช้ตารางไหน
 */
class InventoryStock extends Model
{
    protected $table = 'inventory_stocks';
    protected $fillable = [
        'product_id', 'sku', 'item_name', 'category_name',
        'current_qty', 'min_qty', 'unit', 'location', 'last_restocked_at'
    ];
}
