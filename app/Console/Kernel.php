<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

/**
 * ศูนย์กลางจัดการคำสั่ง Artisan และงานตั้งเวลา (Cron Scheduler) ของโปรเจกต์
 */
class Kernel extends ConsoleKernel
{
    /**
     * รายการ Artisan Command แบบกำหนดเองที่ลงทะเบียนเพิ่มในแอป
     *
     * @var array
     */
    protected $commands = [
        //
    ];

    /**
     * กำหนดตารางเวลารันคำสั่งอัตโนมัติ (Schedule) เช่น งานประจำชั่วโมง/ประจำวัน
     * ปัจจุบันยังไม่มีงานที่เปิดตั้งเวลาไว้
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
    }

    /**
     * โหลดคำสั่ง Artisan ทั้งหมดจากโฟลเดอร์ app/Console/Commands และไฟล์ routes/console.php
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
