<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Model: product
 * แมปกับตาราง `product` สำหรับเก็บรายการสินค้าหลักบนหน้าเว็บไซต์และระบบสั่งซื้อ
 *
 * ข้อมูลหลักที่เก็บ:
 * - name (และคอลัมน์ภาษาอังกฤษจาก migration), model_name, amount_units (จำนวนสต๊อกหน้าเว็บ)
 * - original_price, sale_price, about, description, status (เปิด/ปิดการขาย)
 * - เปิดใช้ timestamps (created_at / updated_at)
 *
 * ความสัมพันธ์ (อ้างอิงผ่าน FK ในระดับ Controller/Query ไม่ได้ประกาศเมธอด Eloquent):
 * - product_type_id -> ตาราง `product_type`
 * - product_category_id -> ตาราง `product_category`
 * - product_brand_id -> ตาราง `product_brand`
 * - ถูกอ้างอิงโดย `product_picture.product_id`, `relate_order_product.product_id`,
 *   `production_queues.product_id`, `inventory_stocks.product_id` และ `drd_stock_items.webProductId`
 */
class product extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'product';
    //public $timestamps = false; // variable for without timestamps.
    
}
