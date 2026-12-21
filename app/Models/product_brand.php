<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Model: product_brand
 * แมปกับตาราง `product_brand` สำหรับเก็บข้อมูลแบรนด์สินค้า (ไม่มี created_at / updated_at)
 *
 * ข้อมูลหลักที่เก็บ:
 * - name (และคอลัมน์เสริมภาษาอังกฤษถ้ามีจาก migration)
 *
 * ความสัมพันธ์ (อ้างอิงผ่าน FK ในระดับ Query ไม่ได้ประกาศเมธอด Eloquent):
 * - ถูกอ้างอิงโดย `product.product_brand_id`
 */
class product_brand extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'product_brand';
    public $timestamps = false; // variable for without timestamps.
    
}
