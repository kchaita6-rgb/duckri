<?php

/*
|--------------------------------------------------------------------------
| Migration: สร้างตาราง users พื้นฐาน
|--------------------------------------------------------------------------
| สร้างตารางผู้ใช้งานหลักหากยังไม่มี (เช็ก Schema::hasTable เพื่อไม่ให้ชนฐานข้อมูลเดิม)
| คอลัมน์เสริมของ DuckRiders จะถูกเพิ่มต่อใน migration 2019_12_01 และ 2026_12_15
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name')->nullable()->default('');
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->rememberToken();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
