<?php

/*
|--------------------------------------------------------------------------
| Migration: สร้างตารางของรางวัลมินิเกม FujiMAC และประวัติการเคลมสิทธิ์
|--------------------------------------------------------------------------
| - game_gifts       : รายการของรางวัลและจำนวนคงเหลือ (ใส่ข้อมูลเริ่มต้น 2 รายการทันทีตอนสร้างตาราง)
| - game_gift_claims : ประวัติการขอรับสิทธิ์ของผู้เล่น (เก็บ contact_hash, pdpa_accepted_at, claim_code)
| ข้อควรระวัง: ลบตาราง game_gifts ไม่ได้หากยังมีแถวใน game_gift_claims อ้างอิงอยู่ (onDelete restrict)
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateGameGiftsTables extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('game_gifts')) {
            Schema::create('game_gifts', function (Blueprint $table) {
                $table->increments('id');
                $table->string('sku', 64)->unique();
                $table->string('name_th', 191);
                $table->string('description_th', 255)->nullable();
                $table->unsignedInteger('stock_total')->default(50);
                $table->unsignedInteger('stock_remaining')->default(50);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });

            DB::table('game_gifts')->insert([
                [
                    'sku' => 'FM-FLT-001',
                    'name_th' => 'ไส้กรองอากาศแท้ FujiMAC (Air Filter)',
                    'description_th' => 'อะไหล่ไส้กรองอากาศแท้สำหรับปั๊มลม FujiMAC จัดส่งพร้อมออเดอร์ถัดไป',
                    'stock_total' => 50,
                    'stock_remaining' => 50,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'sku' => 'DRD-BRS-012',
                    'name_th' => 'ข้อต่อสายลมทองเหลือง (Brass Fitting)',
                    'description_th' => 'ข้อต่อสายลมคุณภาพสูงสำหรับงานติดตั้งระบบเติมอากาศ จัดส่งพร้อมออเดอร์ถัดไป',
                    'stock_total' => 50,
                    'stock_remaining' => 50,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        if (!Schema::hasTable('game_gift_claims')) {
            Schema::create('game_gift_claims', function (Blueprint $table) {
                $table->increments('id');
                $table->string('claim_code', 32)->unique();
                $table->string('game_slug', 64)->index();
                $table->unsignedInteger('gift_id');
                $table->string('contact_value', 191);
                $table->string('contact_hash', 64)->index();
                $table->timestamp('pdpa_accepted_at')->nullable();
                $table->string('ip_address', 64)->nullable();
                $table->string('status', 32)->default('issued')->index();
                $table->string('order_ref', 64)->nullable();
                $table->timestamp('expires_at')->nullable();
                $table->timestamps();

                $table->foreign('gift_id')->references('id')->on('game_gifts')->onDelete('restrict');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('game_gift_claims');
        Schema::dropIfExists('game_gifts');
    }
}
