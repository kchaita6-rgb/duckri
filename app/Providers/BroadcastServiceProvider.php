<?php

namespace App\Providers;

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\ServiceProvider;

/**
 * Service Provider สำหรับลงทะเบียน Broadcast routes และ channel (WebSocket / Pusher)
 * คงไว้ตามโครงสร้างมาตรฐานของ Laravel
 */
class BroadcastServiceProvider extends ServiceProvider
{
    /**
     * ลงทะเบียน route สำหรับตรวจสิทธิ์การเชื่อมต่อ channel และโหลดไฟล์ routes/channels.php
     *
     * @return void
     */
    public function boot()
    {
        Broadcast::routes();

        require base_path('routes/channels.php');
    }
}
