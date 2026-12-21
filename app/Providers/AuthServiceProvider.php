<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

/**
 * Service Provider สำหรับลงทะเบียน Policy และ Gate ของระบบสิทธิ์ (Authorization)
 * หมายเหตุ: ฝั่ง /backend ของโปรเจกต์นี้ตรวจสิทธิ์หลักผ่าน CheckMaster, CheckBackendAccess และ BackendRole
 */
class AuthServiceProvider extends ServiceProvider
{
    /**
     * ตารางจับคู่ Model กับ Policy ของแอปพลิเคชัน
     *
     * @var array
     */
    protected $policies = [
        // 'App\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * ลงทะเบียน Policy และบริการด้าน Authentication / Authorization
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        //
    }
}
