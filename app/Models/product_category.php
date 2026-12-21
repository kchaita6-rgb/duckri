<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Model: product_category
 * แมปกับตาราง `product_category` สำหรับเก็บหมวดหมู่สินค้าย่อยภายใต้ประเภทสินค้า (ไม่มี timestamps)
 *
 * ข้อมูลหลักที่เก็บ:
 * - name (และคอลัมน์เสริมภาษาอังกฤษถ้ามีจาก migration)
 *
 * ความสัมพันธ์ (อ้างอิงผ่าน FK ในระดับ Query ไม่ได้ประกาศเมธอด Eloquent):
 * - product_type_id -> ตาราง `product_type`
 * - ถูกอ้างอิงโดย `product.product_category_id`
 */
class product_category extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'product_category';
    public $timestamps = false; // variable for without timestamps.
    
}
