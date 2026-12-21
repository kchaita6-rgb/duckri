<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Model: relate_order_product
 * แมปกับตาราง `relate_order_product` ซึ่งเป็นตารางเชื่อม (pivot/line items) ระหว่างคำสั่งซื้อและสินค้า (ไม่มี timestamps)
 *
 * ข้อมูลหลักที่เก็บ:
 * - purchase_order_id, product_id, amount (จำนวนที่สั่ง), price (ราคาต่อหน่วย ณ เวลาสั่งซื้อ)
 *
 * ความสัมพันธ์ (อ้างอิงผ่าน FK ในระดับ Query ไม่ได้ประกาศเมธอด Eloquent):
 * - purchase_order_id -> ตาราง `purchase_order`
 * - product_id -> ตาราง `product`
 */
class relate_order_product extends Model
{
    //
    protected $guarded = ['id'];
    protected $table = 'relate_order_product';
    public $timestamps = false; // variable for without timestamps.
    
}
