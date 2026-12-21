<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model: CustomerNotification
 * แมปกับตาราง `customer_notifications` สำหรับเก็บรายการแจ้งเตือนฝั่งลูกค้า (เช่น อัปเดตสถานะออเดอร์/ใบเสนอราคา)
 *
 * ข้อมูลหลักที่เก็บ:
 * - user_id (อ้างอิงสมาชิกในตาราง `users`), ข้อความแจ้งเตือน และสถานะการอ่าน (is_read, read_at)
 * - แปลงชนิดข้อมูลอัตโนมัติ: is_read เป็น boolean และ read_at เป็น datetime
 *
 * Query Scopes ที่มีให้ใช้:
 * - forUser($userId): กรองเฉพาะแจ้งเตือนของลูกค้ารายนั้น
 * - unread(): กรองเฉพาะรายการที่ยังไม่ได้อ่าน
 *
 * หมายเหตุ: ไม่ได้ประกาศเมธอด belongsTo('users') ไว้ในคลาสนี้ ให้ใช้ scopeForUser() หรือ query ตรงตามต้องการ
 */
class CustomerNotification extends Model
{
    protected $table = 'customer_notifications';

    protected $guarded = ['id'];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }
}
