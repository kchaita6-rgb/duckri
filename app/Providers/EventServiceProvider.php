<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;

/**
 * Service Provider สำหรับจับคู่ Event กับ Listener ของแอปพลิเคชัน
 */
class EventServiceProvider extends ServiceProvider
{
    /**
     * ตารางจับคู่ Event กับ Listener ที่ต้องทำงานเมื่อเกิด Event นั้นๆ
     * หมายเหตุ: เปลี่ยนจาก SendEmailVerificationNotification มาใช้ MessageSigningListener แทน
     *
     * @var array
     */
    protected $listen = [
        Registered::class => [
            //SendEmailVerificationNotification::class,
            MessageSigningListener::class,
        ],
    ];

    /**
     * ลงทะเบียน Event เพิ่มเติมของแอปพลิเคชัน
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        //
    }
}
