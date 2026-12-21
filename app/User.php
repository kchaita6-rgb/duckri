<?php

namespace App;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * โมเดลผู้ใช้มาตรฐานของ Laravel (ตาราง users)
 * หมายเหตุ: ฝั่งระบบหลักของ DuckRiders นิยมใช้ App\Models\users เป็นหลัก
 * ไฟล์นี้คงไว้ตามโครงสร้างเริ่มต้นของ Laravel สำหรับระบบ Authentication และ Notification
 */
class User extends Authenticatable
{
    use Notifiable;

    /**
     * ฟิลด์ที่อนุญาตให้บันทึกแบบ Mass Assignment (create / fill / update)
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password',
    ];

    /**
     * ฟิลด์ที่ซ่อนไว้เมื่อแปลงข้อมูลเป็น Array หรือ JSON (เช่น password เพื่อความปลอดภัย)
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * ฟิลด์ที่ให้ Laravel แปลงชนิดข้อมูลให้อัตโนมัติ (Type Casting)
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
