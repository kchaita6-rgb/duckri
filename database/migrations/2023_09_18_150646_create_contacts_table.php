<?php

/*
|--------------------------------------------------------------------------
| Migration: สร้างตาราง contacts
|--------------------------------------------------------------------------
| เก็บรายชื่อผู้ติดต่อสำหรับระบบจัดการผู้ติดต่อฝั่งหลังบ้าน (/backend/contacts)
| มีการเช็ก hasTable ก่อนสร้างเพื่อไม่ให้ชนกับฐานข้อมูลที่มีตารางนี้อยู่แล้ว
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContactsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('contacts')) {
            Schema::create('contacts', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email');
                $table->string('phone');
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
        Schema::dropIfExists('contacts');
    }
}
