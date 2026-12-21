<?php

/*
|--------------------------------------------------------------------------
| Migration: สร้างตาราง audit_logs
|--------------------------------------------------------------------------
| เก็บประวัติการใช้งานสำคัญฝั่งหลังบ้าน (ใครทำอะไร กับข้อมูลไหน IP/User Agent)
| แสดงผลในหน้า /backend/audit-logs เฉพาะสิทธิ์ ADMIN / PROGRAMMER
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAuditLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('audit_logs')) {
            Schema::create('audit_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->tinyInteger('user_type')->nullable();
                $table->string('action', 100)->index();
                $table->string('target_type', 100)->nullable();
                $table->string('target_id', 64)->nullable();
                $table->text('details')->nullable();
                $table->string('ip_address', 45)->nullable();
                $table->string('user_agent', 512)->nullable();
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
        Schema::dropIfExists('audit_logs');
    }
}
