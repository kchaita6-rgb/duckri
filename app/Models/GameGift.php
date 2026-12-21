<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model: GameGift
 * แมปกับตาราง `game_gifts` สำหรับเก็บรายการของรางวัล/ของแถมจากมินิเกมหน้าเว็บไซต์
 *
 * ข้อมูลหลักที่เก็บ:
 * - sku, name_th, description_th: รหัส ชื่อ และคำอธิบายของรางวัล
 * - stock_total, stock_remaining: จำนวนสต๊อกทั้งหมดและจำนวนที่เหลือ (cast เป็น integer)
 * - is_active: สถานะเปิด/ปิดการแจก (cast เป็น boolean)
 *
 * ความสัมพันธ์ (Eloquent):
 * - claims(): hasMany ไปยัง GameGiftClaim ผ่าน gift_id (ประวัติการกดรับรางวัลแต่ละสิทธิ์)
 */
class GameGift extends Model
{
    protected $table = 'game_gifts';

    protected $fillable = [
        'sku',
        'name_th',
        'description_th',
        'stock_total',
        'stock_remaining',
        'is_active',
    ];

    protected $casts = [
        'stock_total' => 'integer',
        'stock_remaining' => 'integer',
        'is_active' => 'boolean',
    ];

    public function claims()
    {
        return $this->hasMany(GameGiftClaim::class, 'gift_id');
    }
}
