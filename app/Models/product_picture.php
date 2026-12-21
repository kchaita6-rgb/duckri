<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Model: product_picture
 * แมปกับตาราง `product_picture` สำหรับเก็บรูปภาพประกอบของสินค้า (ไม่มี timestamps)
 *
 * ข้อมูลหลักที่เก็บ:
 * - product_id, type (เช่น รูปปก/รูปแกลเลอรี), name (ชื่อไฟล์รูปภาพ)
 *
 * ความสัมพันธ์ (อ้างอิงผ่าน FK ในระดับ Query ไม่ได้ประกาศเมธอด Eloquent):
 * - product_id -> ตาราง `product`
 */
class product_picture extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'product_picture';
    public $timestamps = false; // variable for without timestamps.
    
}
