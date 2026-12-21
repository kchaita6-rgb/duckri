<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model: GameGiftClaim
 * แมปกับตาราง `game_gift_claims` สำหรับเก็บสิทธิ์และประวัติการกดรับของแถมจากมินิเกม
 *
 * ข้อมูลหลักที่เก็บ:
 * - claim_code, game_slug: รหัสรับของแถมและชื่อเกมที่ผู้เล่นกดรับ
 * - gift_id: รหัสของรางวัลที่ผูกกับตาราง `game_gifts`
 * - contact_value, contact_hash: ข้อมูลติดต่อผู้รับสิทธิ์ (hash ใช้ตรวจสิทธิ์ซ้ำ)
 * - pdpa_accepted_at, ip_address: หลักฐานการยินยอม PDPA และ IP ณ เวลากดรับ
 * - status, order_ref, expires_at: สถานะการใช้สิทธิ์, เลขอ้างอิงคำสั่งซื้อที่นำไปใช้ และวันหมดอายุ
 *
 * ความสัมพันธ์ (Eloquent):
 * - gift(): belongsTo ไปยัง GameGift ผ่าน gift_id
 *
 * ข้อควรระวัง: มีข้อมูลส่วนบุคคล (contact_value, ip_address) ไม่ควรส่งออกไปยัง API สาธารณะหรือ AI โดยไม่ปิดบังข้อมูล
 */
class GameGiftClaim extends Model
{
    protected $table = 'game_gift_claims';

    protected $fillable = [
        'claim_code',
        'game_slug',
        'gift_id',
        'contact_value',
        'contact_hash',
        'pdpa_accepted_at',
        'ip_address',
        'status',
        'order_ref',
        'expires_at',
    ];

    protected $casts = [
        'pdpa_accepted_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function gift()
    {
        return $this->belongsTo(GameGift::class, 'gift_id');
    }
}
